<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header text-white text-center py-4" style="background: var(--primary-gradient);">
                <h3 class="font-weight-bold mb-0">Welcome Back!</h3>
            </div>
            
            <div class="card-body text-center p-5">
                <h2 class="mb-3 text-dark">
                    <?=htmlspecialchars($user['firstname'] . " " . $user['lastname'], ENT_QUOTES, 'UTF-8')?>
                </h2>
                
                <p class="text-muted mb-4">You are successfully logged in.</p>
                
                <div class="d-grid gap-3 d-sm-flex justify-content-sm-center">
                    <a href="my_post.php" class="btn btn-primary btn-lg px-4">
                        <i class="fas fa-layer-group"></i> My Posts
                    </a>
                    <a href="addpost.php" class="btn btn-outline-primary btn-lg px-4">
                        <i class="fas fa-plus-circle"></i> Create Post
                    </a>
                </div>

                <hr class="my-4">
                
                <a href="includes/logout.php" class="btn btn-danger">
                    Logout <i class="fas fa-sign-out-alt"></i>
                </a>
            </div>
        </div>
    </div>
</div>