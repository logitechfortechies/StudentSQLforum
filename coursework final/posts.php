<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

$posts = getAllPosts($pdo);

$title = 'All Posts';
ob_start();
include 'templates/posts.html.php'; 
$output = ob_get_clean();

include 'templates/layout.html.php';
?>