<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header">
                <h3 class="text-center font-weight-light my-4">Login</h3>
            </div>
            <div class="card-body">
                
                <?php if (isset($_GET['error'])): ?>
                    <div class="alert alert-danger text-center" role="alert">
                        <i class="fas fa-exclamation-circle"></i> Invalid username or password.
                    </div>
                <?php endif; ?>
                
                <?php if (isset($_GET['success'])): ?>
                    <div class="alert alert-success text-center" role="alert">
                        <i class="fas fa-check-circle"></i> Account created! Please login.
                    </div>
                <?php endif; ?>

                <form action="includes/login_query.php" method="POST">
                    
                    <div class="form-floating mb-3">
                        <input class="form-control" id="username" name="username" type="text" placeholder="Username" required />
                        <label for="username">Username</label>
                    </div>
                    
                    <div class="form-floating mb-3">
                        <input class="form-control" id="password" name="password" type="password" placeholder="Password" required />
                        <label for="password">Password</label>
                    </div>
                    
                    <div class="d-grid gap-2 mt-4 mb-0">
                        <button class="btn btn-primary btn-lg" name="login" type="submit">Login</button>
                    </div>
                </form>
            </div>
            
            <div class="card-footer text-center py-3">
                <div class="small"><a href="register.php">Need an account? Sign up!</a></div>
            </div>
        </div>
    </div>
</div>