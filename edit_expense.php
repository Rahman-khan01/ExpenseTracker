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

$expense_id = $_GET['id'];
$user_id = $_SESSION['user_id'];

// Fetch the expense details
$sql = "SELECT * FROM expenses WHERE id = :id AND user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $expense_id, ':user_id' => $user_id]);
$expense = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$expense) {
    echo "Expense not found or you do not have permission to edit it.";
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Expense</title>
    <link rel="stylesheet" href="assets/style-new.css">
    <link rel="stylesheet" href="assets/dashbtn.css">

    <script>
        function confirmEdit() {
            return confirm("Are you sure you want to update this expense?");
        }
    </script>
</head>
<body>
    <div class="container">
        <h1>Edit Expense <a href="index.php" class="dash-btn">Dashboard</a></h1>
        <form action="update_expense.php" method="post" onsubmit="return confirmEdit()">
            <input type="hidden" name="id" value="<?php echo $expense['id']; ?>">

            <label for="date">Date:</label>
            <input type="date" name="date" value="<?php echo $expense['expense_date']; ?>" required>

            <label for="category">Category:</label>
            <select name="category" required>
                <option value="Food" <?php echo ($expense['category'] == 'Food') ? 'selected' : ''; ?>>Food</option>
                <option value="Transport" <?php echo ($expense['category'] == 'Transport') ? 'selected' : ''; ?>>Transport</option>
                <option value="Entertainment" <?php echo ($expense['category'] == 'Entertainment') ? 'selected' : ''; ?>>Entertainment</option>
                <option value="Utilities" <?php echo ($expense['category'] == 'Utilities') ? 'selected' : ''; ?>>Utilities</option>
                <option value="Other" <?php echo ($expense['category'] == 'Other') ? 'selected' : ''; ?>>Other</option>
            </select>

            <label for="amount">Amount:</label>
            <input type="number" step="0.01" name="amount" value="<?php echo $expense['amount']; ?>" required>

            <label for="description">Description:</label>
            <textarea name="description"><?php echo $expense['description']; ?></textarea>

            <button type="submit">Update Expense</button>
        </form>
    </div>
</body>
</html>