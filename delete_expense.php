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

$sql = "DELETE FROM expenses WHERE id = :id AND user_id = :user_id";
$stmt = $conn->prepare($sql);
$stmt->execute([':id' => $expense_id, ':user_id' => $user_id]);

header('Location: view_expenses.php');
exit();
?>