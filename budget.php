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
$sql = "SELECT * FROM budgets WHERE user_id = :user_id"; 
$stmt = $conn->prepare($sql); 
$stmt->execute([':user_id' => $user_id]); 
$budgets = $stmt->fetchAll(PDO::FETCH_ASSOC); 
?> 
<!DOCTYPE html> 
<html lang="en"> 
<head>     
    <meta charset="UTF-8">     
    <title>Set Budget </title>     
    <link rel="stylesheet" href="assets/budget.css"> 
    <link rel="stylesheet" href="assets/dashbtn.css">

</head> 
<body>     
    <div class="container">
        
        <?php
        // Display success message
        if (isset($_SESSION['success'])) {
            echo '<div class="alert success">' . $_SESSION['success'] . '</div>';
            unset($_SESSION['success']);
        }
        
        // Display error message
        if (isset($_SESSION['error'])) {
            echo '<div class="alert error">' . $_SESSION['error'] . '</div>';
            unset($_SESSION['error']);
        }
        ?>

        <h1>Set Budget <a href="index.php" class="dash-btn">Dashboard</a></h1>     
        <form action="save_budget.php" method="post">         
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
            <button type="submit">Set Budget</button>     
        </form>      
        <h2>Your Budgets</h2>     
        <table>         
            <tr>             
                <th>Category</th>             
                <th>Amount</th>         
            </tr>         
            <?php foreach ($budgets as $budget): ?>         
            <tr>             
                <td><?php echo $budget['category']; ?></td>             
                <td><?php echo $budget['amount']; ?></td>         
            </tr>         
            <?php endforeach; ?>     
        </table> 
    </div>
</body> 
</html>