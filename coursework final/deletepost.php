<?php
session_start();
include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

if (isset($_POST['id'])) {
    $post = getPost($pdo, $_POST['id']);
    
    
    $isOwner = ($post['creatorid'] == $_SESSION['user_id']);
    $isAdmin = (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true);

    if ($isOwner || $isAdmin) {
        deletePost($pdo, $_POST['id']);
    }
}

if (isset($_SERVER['HTTP_REFERER'])) {
    header('Location: ' . $_SERVER['HTTP_REFERER']);
} else {
    header('location: my_post.php');
}
exit();
?>