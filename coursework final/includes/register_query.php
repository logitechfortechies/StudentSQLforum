<?php
session_start();
if (file_exists('DatabaseConnection.php')) {
    require 'DatabaseConnection.php';
} else {
    require '../includes/DatabaseConnection.php';
}

if (isset($_POST['register'])) {
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $pdo->prepare("INSERT INTO `member` (firstname, lastname, username, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$firstname, $lastname, $username, $hashed_password]);
        
        header('location: ../login.php?success=1');
        exit();

    } catch (PDOException $e) {
        
        header('location: ../register.php?error=' . urlencode($e->getMessage()));
        exit();
    }
} else {
    header('location: ../register.php');
    exit();
}
?>