<?php
session_start();
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('location: ../login.php');
    exit();
}

// Handle Add Module
if (isset($_POST['add_module'])) {
    try {
        // Table is 'module', column is 'moduleName'
        $sql = 'INSERT INTO module (moduleName) VALUES (:name)';
        $stmt = $pdo->prepare($sql);
        $stmt->bindValue(':name', $_POST['module_name']);
        $stmt->execute();
        header('location: modules.php');
        exit();
    } catch (PDOException $e) {
        $error = "Error adding module: " . $e->getMessage();
    }
}

// Handle Delete Module
if (isset($_POST['delete_module'])) {
    $sql = 'DELETE FROM module WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindValue(':id', $_POST['id']);
    $stmt->execute();
    header('location: modules.php');
    exit();
}

// Fetch Data
$modules = getAllModules($pdo);

// Load Template
$title = 'Manage Modules';
ob_start();
include '../templates/admin_modules.html.php';
$output = ob_get_clean();

include '../templates/admin_layout.html.php';
?>