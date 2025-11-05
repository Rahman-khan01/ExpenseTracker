<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
?>


<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = :email";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        // Start the session and store user details
        session_start();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username']; // Store the username in the session

        header('Location: index.php');
        exit();
    } else {
        echo "Invalid email or password.";
    }
}
?>

