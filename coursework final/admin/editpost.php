<?php
session_start();
include '../includes/DatabaseFunctions.php';
include '../includes/DatabaseConnection.php';
include '../includes/uploadFile.php';
try {
    if (isset($_POST['posttext'])) {
        $post = [
            'id' => $_POST['postid'],
            'posttext' => $_POST['posttext'],
            'moduleid' => $_POST['moduleid']
        ];
        
        if (isset($_FILES['imagefile']) && $_FILES['imagefile']['error'] == 0) {
            $post['image'] = uploadFile();
        } else {
            $post['image'] = $_POST['currentimage'];
        }

        savePost($pdo, $post);
        header('location: posts.php');
        exit();

    } else {
        $post = getPost($pdo, $_GET['id']);
        $modules = getAllModules($pdo);
        $title = 'Admin - Edit Post';

        ob_start();
        include '../templates/editpost.html.php';
        $output = ob_get_clean();
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include '../templates/admin_layout.html.php';