<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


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
    <title>Add Expense </title>
    <link rel="stylesheet" href="assets/add.css">
    <link rel="stylesheet" href="assets/dashbtn.css">

</head>
<body>
</div>
    <div class="container">
        <h1>Add Expense <a href="index.php" class="dash-btn">Dashboard</a></h1>
        <form action="save_expense.php" method="post">
            <label for="date">Date:</label>
            <input type="date" name="date" required>

            <label for="category">Category:</label>
            <select name="category" required>
                <option value="Food">Food</option>
                <option value="Transport">Transport</option>
                <option value="Entertainment">Entertainment</option>
                <option value="Utilities">Utilities</option>
                <option value="Other">Other</option>
            </select>

            <label for="amount">Amount:</label>
            <input type="number" step="0.01" name="amount" required>

            <label for="description">Description:</label>
            <textarea name="description"></textarea>

            <button type="submit">Add Expense</button>
        </form>
    </div>
</body>
</html>