<?php
session_start();

if (!isset($_SESSION['user_id']) || !isset($_SESSION['is_admin']) || $_SESSION['is_admin'] !== true) {
    header('location: ../login.php');
    exit();
}

$title = 'Admin Dashboard';

ob_start();
include '../templates/admin_dashboard.html.php';
$output = ob_get_clean();
include '../templates/admin_layout.html.php';
?>