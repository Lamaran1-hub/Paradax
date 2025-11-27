<?php
session_start();
require '../config.php';

if (!isset($_SESSION['user_id'])) {

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        $username = $_POST['username'];
        $email = $_POST['email'];
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
        $stmt->execute([$username, $email, $password]);

        header("Location: login.html");
        exit();
    }

} else
{
    header("Location: dashboard.php");
    exit();
}
?>
