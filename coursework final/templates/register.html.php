<div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
        <div class="card shadow-lg border-0 rounded-lg mt-5">
            <div class="card-header">
                <h3 class="text-center font-weight-light my-4">Create Account</h3>
            </div>
            <div class="card-body">
                <form action="includes/register_query.php" method="POST">
                    
                    <div class="form-floating mb-3">
                        <input class="form-control" name="firstname" type="text" placeholder="First Name" required />
                        <label>First Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control" name="lastname" type="text" placeholder="Last Name" required />
                        <label>Last Name</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control" name="username" type="text" placeholder="Username" required />
                        <label>Username</label>
                    </div>

                    <div class="form-floating mb-3">
                        <input class="form-control" name="password" type="password" placeholder="Password" required />
                        <label>Password</label>
                    </div>

                    <div class="d-grid gap-2 mt-4 mb-0">
                        <button class="btn btn-primary btn-lg" name="register">Register</button>
                    </div>
                </form>
            </div>
            <div class="card-footer text-center py-3">
                <div class="small"><a href="login.php">Have an account? Go to login</a></div>
            </div>
        </div>
    </div>
</div>