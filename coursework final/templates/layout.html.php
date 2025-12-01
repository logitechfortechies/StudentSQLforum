<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?=$title?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/style.css?v=3.2"> 

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lato:wght@400;700&family=Montserrat:wght@600;800&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark mb-5">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> Student Forum
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="posts.php">All Posts</a></li>

                    <?php if (isset($_SESSION['user_id'])): ?>
                        
                        <li class="nav-item"><a class="nav-link" href="my_post.php">My Posts</a></li>

                        <?php if (isset($_SESSION['is_admin']) && $_SESSION['is_admin'] == true): ?>
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle btn btn-outline-light ms-2 border-0" href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-shield-alt"></i> Admin Panel
                                </a>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="admin/users.php">Manage Users</a></li>
                                    <li><a class="dropdown-item" href="admin/modules.php">Manage Modules</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="admin/posts.php">Manage Posts</a></li>
                                </ul>
                            </li>
                        <?php endif; ?>

                        <li class="nav-item">
                            <a class="nav-link btn btn-danger text-white btn-sm ms-3 px-3 rounded-pill shadow-sm" href="includes/logout.php">
                                Logout <i class="fas fa-sign-out-alt"></i>
                            </a>
                        </li>

                    <?php else: ?>
                        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
                        <li class="nav-item">
                            <a class="nav-link btn btn-light text-dark ms-2 px-4 rounded-pill shadow-sm font-weight-bold" href="login.php">Login</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container">
        <?=$output?>
    </div>

    <footer>
        <div class="container">
            <p class="mb-0">&copy; 2025 Student Forum - Connected Learning</p>
            <small class="text-muted">Designed for COMP1841 Coursework</small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>