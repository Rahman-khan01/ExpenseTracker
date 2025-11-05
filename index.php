<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}
include 'db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/index.css">
</head>
<body>
    <div class="container">
        <!-- Welcome Message -->
        <div class="welcome-message">
            <h2>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h2>
        </div>

        <h1>Dashboard</h1>
        <div class="dashboard-links">
            <a href="add_expense.php">Add Expense</a>
            <a href="view_expenses.php">View Expenses</a>
            <a href="reports.php">Report</a>
            <a href="budget.php">Set Budget</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>
</body>
</html>