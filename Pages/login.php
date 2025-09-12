<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $phone    = trim($_POST['phone']);
    $password = $_POST['password'];


    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die('Invalid email format.');
    }

    $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $check->execute([$email]);
    if ($check->rowCount() > 0) {
        die('Email already registered.');
    }


    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $pdo->prepare("INSERT INTO users (username, email, phone, password) VALUES (?, ?, ?, ?)");
    $result = $stmt->execute([$username, $email, $phone, $hashedPassword]);

    if ($result) {
        $user_id = $pdo->lastInsertId();

        $_SESSION['user_id']  = $user_id;
        $_SESSION['username'] = $username;
        $_SESSION['email']    = $email;
        $_SESSION['role']     = 'user';

        header('Location: home.php');
        exit;
    } else {
        die('There was an error during registration. Please try again.');
    }
}
?>
