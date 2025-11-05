<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $expense_id = $_POST['id'];
    $user_id = $_SESSION['user_id'];
    $expense_date = $_POST['expense_date'];
    $category = $_POST['category'];
    $amount = $_POST['amount'];
    $description = $_POST['description'];

    $sql = "UPDATE expenses SET expense_date = :expense_date, category = :category, amount = :amount, description = :description WHERE id = :id AND user_id = :user_id";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':expense_date' => $expense_date,
        ':category' => $category,
        ':amount' => $amount,
        ':description' => $description,
        ':id' => $expense_id,
        ':user_id' => $user_id
    ]);

    header('Location: view_expenses.php');
    exit();
}
?>