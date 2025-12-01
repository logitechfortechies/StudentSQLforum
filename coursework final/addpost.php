<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('location: login.php');
    exit();
}

include 'includes/DatabaseConnection.php';
include 'includes/DatabaseFunctions.php';
include 'includes/uploadFile.php';

try {
    if (isset($_POST['posttext'])) {
        $imagePath = uploadFile('image'); 
        
        $post = [
            'id' => null, 
            'posttext' => $_POST['posttext'],
            'image' => $imagePath,
            'moduleid' => $_POST['moduleid'],
            'creatorid' => $_SESSION['user_id']
        ];

        savePost($pdo, $post); 

        header('location: my_post.php');
        exit();

    } else {
        $title = 'Add a New Post';
        $modules = getAllModules($pdo);

        ob_start();
        include 'templates/addpost.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>