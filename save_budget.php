<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Include database connection
include 'db.php';

// Check if form is submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate inputs
    $user_id = $_SESSION['user_id'];
    $category = $_POST['category'] ?? '';
    $amount = $_POST['amount'] ?? '';

    // Validate inputs
    if (empty($category) || empty($amount) || !is_numeric($amount)) {
        $_SESSION['error'] = 'Invalid category or amount';
        header('Location: budget.php');
        exit();
    }

    try {
        // Check if budget for this category already exists
        $check_sql = "SELECT * FROM budgets WHERE user_id = :user_id AND category = :category";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->execute([
            ':user_id' => $user_id,
            ':category' => $category
        ]);
        $existing_budget = $check_stmt->fetch(PDO::FETCH_ASSOC);

        if ($existing_budget) {
            // Update existing budget
            $update_sql = "UPDATE budgets SET amount = :amount WHERE user_id = :user_id AND category = :category";
            $update_stmt = $conn->prepare($update_sql);
            $update_stmt->execute([
                ':amount' => $amount,
                ':user_id' => $user_id,
                ':category' => $category
            ]);
            $_SESSION['success'] = 'Budget updated successfully';
        } else {
            // Insert new budget
            $insert_sql = "INSERT INTO budgets (user_id, category, amount) VALUES (:user_id, :category, :amount)";
            $insert_stmt = $conn->prepare($insert_sql);
            $insert_stmt->execute([
                ':user_id' => $user_id,
                ':category' => $category,
                ':amount' => $amount
            ]);
            $_SESSION['success'] = 'Budget added successfully';
        }

        // Redirect back to budget page
        header('Location: budget.php');
        exit();

    } catch(PDOException $e) {
        // Handle database errors
        $_SESSION['error'] = 'Database error: ' . $e->getMessage();
        header('Location: budget.php');
        exit();
    }
} else {
    // If accessed directly without POST
    header('Location: budget.php');
    exit();
}
?>