<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php include 'db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register</title>
    <link rel="stylesheet" href="assets/style-new.css">
</head>
<body>
    <div class="container">
        <h1>Register</h1>
        <form action="save_user.php" method="post">
            <label for="username">Username:</label>
            <input type="text" name="username" required>

            <label for="email">Email:</label>
            <input type="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" name="password" required>

            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </div>
</body>
</html>