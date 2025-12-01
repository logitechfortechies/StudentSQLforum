<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Admin - <?=$title ?? 'Student Forum'?></title>
</head>
<body>

    <div class="page-wrapper">

        <header class="main-header">
            <div class="container">
                <h1><a href="index.php">Admin Panel</a></h1>
                <nav class="main-nav">
                    <ul>
                        <li><a href="index.php">Admin Home</a></li>
                        <li><a href="posts.php">Manage Posts</a></li>
                        <li><a href="modules.php">Manage Modules</a></li>
                        <li><a href="../logout.php">Log Out (Public)</a></li>
                    </ul>
                </nav>
            </div>
        </header>

        <main class="container">
            <div class="content-box">
                <?=$output?>
            </div>
        </main>

        <footer class="main-footer">
            &copy; <?php echo date('Y'); ?> Student Forum - Admin Area
        </footer>

    </div>

</body>
</html>