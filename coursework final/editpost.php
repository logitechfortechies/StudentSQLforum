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
        
        $post = [
            'id' => $_POST['postid'],
            'posttext' => $_POST['posttext'],
            'moduleid' => $_POST['moduleid'],
            'creatorid' => $_POST['creatorid'] 
        ];
        
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $post['image'] = uploadFile('image'); 
        } else {
            $post['image'] = $_POST['currentimage'];
        }

        savePost($pdo, $post);
        
        if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true) {
             header('location: admin/posts.php');
        } else {
             header('location: my_post.php');
        }
        exit();

    } else {
        
        if (isset($_GET['id'])) {
            $post = getPost($pdo, $_GET['id']);
            

            $creator = $post['creatorid'] ?? $post['user_id']; 
            
            $isOwner = ($creator == $_SESSION['user_id']);
            $isAdmin = (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] === true);

            if ($isOwner || $isAdmin) {
                
                $modules = getAllModules($pdo);
                $title = 'Edit Post';

                ob_start();
                include 'templates/editpost.html.php';
                $output = ob_get_clean();
            } else {
                // Access Denied
                header('location: my_post.php');
                exit();
            }
        } else {
            header('location: my_post.php');
            exit();
        }
    }
} catch (PDOException $e) {
    $title = 'An error has occurred';
    $output = 'Database error: ' . $e->getMessage();
}

include 'templates/layout.html.php';
?>