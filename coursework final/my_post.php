<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';


if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

$posts = getPostsByAuthor($pdo, $_SESSION['user_id']);

$title = 'My Dashboard';
ob_start();
include 'templates/user_posts.html.php'; 
$output = ob_get_clean();

include 'templates/layout.html.php';
?>