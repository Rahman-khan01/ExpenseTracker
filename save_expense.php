<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id = $_SESSION['user_id'];
    $expense_date = $_POST['date']; // Still coming from the form input named 'date'
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];

    $sql = "INSERT INTO expenses (user_id, expense_date, category, amount, description) 
            VALUES (:user_id, :expense_date, :category, :amount, :description)";
    
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':user_id' => $user_id,
        ':expense_date' => $expense_date,
        ':category' => $category,
        ':amount' => $amount,
        ':description' => $description
    ]);

    header('Location: view_expenses.php');
    exit();
}
?>
