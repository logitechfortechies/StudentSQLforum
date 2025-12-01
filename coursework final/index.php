<?php
session_start();

$title = 'Student Forum - Welcome';

ob_start();

include 'templates/welcome.html.php';

$output = ob_get_clean();

include 'templates/layout.html.php';
?>