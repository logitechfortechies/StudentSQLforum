<?php
session_start();
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

// 1. Security Check
if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('location: ../login.php');
    exit();
}

// 2. Handle Logic (Delete User)
if (isset($_POST['delete_user'])) {
    try {
        $sql = 'DELETE FROM member WHERE mem_id = :id';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':id', $_POST['id']);
        $stmt->execute();
        $message = "User deleted successfully.";
    } catch (PDOException $e) {
        $error = "Error deleting user: " . $e->getMessage();
    }
}

// 3. Fetch Data for the View
try {
    // We use 'member' table and 'mem_id'
    $sql = 'SELECT * FROM member';
    $users = $pdo->query($sql);
} catch (PDOException $e) {
    $error = 'Error fetching users: ' . $e->getMessage();
}

// 4. Load the Template
$title = 'Manage Users';
ob_start();
include '../templates/admin_users.html.php'; // HTML is in here
$output = ob_get_clean();

include '../templates/admin_layout.html.php';
?>