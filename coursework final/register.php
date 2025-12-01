<?php
session_start();

$title = 'Create an Account';

ob_start();
include 'templates/register.html.php';
$output = ob_get_clean();
include 'templates/layout.html.php';
?>