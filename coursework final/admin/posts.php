<?php
session_start();
include '../includes/DatabaseConnection.php';
include '../includes/DatabaseFunctions.php';

if (!isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('location: ../login.php');
    exit();
}

if (isset($_POST['delete_post'])) {
    deletePost($pdo, $_POST['id']);
    header('location: posts.php');
    exit();
}
$posts = getAllPosts($pdo);
$title = 'Manage Posts';
ob_start();
include '../templates/admin_posts.html.php';
$output = ob_get_clean();

include '../templates/admin_layout.html.php';
?>