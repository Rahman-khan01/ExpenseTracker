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

$user_id = $_SESSION['user_id'];
$sql = "SELECT category, SUM(amount) as total FROM expenses WHERE user_id = :user_id GROUP BY category";
$stmt = $conn->prepare($sql);
$stmt->execute([':user_id' => $user_id]);
$categories = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Report</title>
    <link rel="stylesheet" href="assets/report.css">
    <link rel="stylesheet" href="assets/dashbtn.css">

</head>
<body>
    <h1> Your Total Expense <a href="index.php" class="dash-btn">Dashboard</a>
</h1>
    <table border="1">
        <tr>
            <th>Category</th>
            <th>Total Amount</th>
        </tr>
        <?php foreach ($categories as $category): ?>
        <tr>
            <td><?php echo $category['category']; ?></td>
            <td><?php echo $category['total']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>