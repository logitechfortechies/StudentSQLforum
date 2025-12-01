<?php
session_start();
if (isset($_SESSION['user_id'])) { 
    header('location: index.php');
    exit();
}

$title = 'Login to Student Forum';

ob_start();
include 'templates/login.html.php';
$output = ob_get_clean();

include 'templates/layout.html.php';
?>