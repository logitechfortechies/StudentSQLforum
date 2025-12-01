<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow border-0 rounded-lg mt-5">
            <div class="card-body p-5 text-center">
                
                <h1 class="display-4 fw-bold mb-4 text-dark" style="font-family: 'Montserrat', sans-serif;">
                    Welcome to the Student Forum
                </h1>
                
                <p class="lead text-muted mb-4">
                    A community for students to ask questions, share knowledge, and help each other succeed.
                </p>
                
                <hr class="my-4">

                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="posts.php" class="btn btn-primary btn-lg px-4 gap-3">
                        <i class="fas fa-search"></i> View All Questions
                    </a>
                    
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <a href="register.php" class="btn btn-outline-dark btn-lg px-4">
                            Register an Account
                        </a>
                    <?php else: ?>
                        <a href="my_post.php" class="btn btn-outline-success btn-lg px-4">
                            <i class="fas fa-user"></i> My Dashboard
                        </a>
                    <?php endif; ?>
                </div>

            </div>
        </div>
    </div>
</div>