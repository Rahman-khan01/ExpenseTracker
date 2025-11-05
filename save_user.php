<?php
session_start(); // Start session early

include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);

    $sql = "INSERT INTO users (username, email, password) VALUES (:username, :email, :password)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':username' => $username,
        ':email' => $email,
        ':password' => $password
    ]);
     // Start the session and store the username
     session_start();
     $_SESSION['user_id'] = $conn->lastInsertId(); // Get the last inserted user ID
     $_SESSION['username'] = $username; // Store the username in the session
 
     header('Location: index.php');
     exit();
}
?>