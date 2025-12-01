<?php
session_start();
if (file_exists('DatabaseConnection.php')) {
    require 'DatabaseConnection.php';
} else {
    require '../includes/DatabaseConnection.php';
}

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    try {
        $stmt = $pdo->prepare("SELECT * FROM `member` WHERE `username` = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['mem_id']; 
            $_SESSION['username'] = $user['username'];

            if ($user['username'] === 'admin') { 
                $_SESSION['is_admin'] = true; 
            } else {
                $_SESSION['is_admin'] = false;
            }
            
            header('location: ../index.php');
            exit();

        } else {
            
            header('location: ../login.php?error=invalid');
            exit();
        }

    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
} else {
    header('location: ../login.php');
    exit();
}
?>