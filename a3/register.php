<?php
    //register.php
    $page_title = "Register";
    require_once 'includes/header.inc';
    require_once 'includes/nav.inc';
    require_once 'includes/db_connect.inc';
?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Register</h1>
                <form id="registerForm" method="post" action="process_register.php">
                <div class="mb-3">
                    <label for="formUsername" class="form-label">Username</label>
                    <input type="text" class="form-control" id="formUsername" name="username" placeholder="Enter username" required>
                </div>
                <div class="mb-3">
                    <label for="formEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="formEmail" name="email" placeholder="Enter email" required>
                    <div id="errorEmail" class="alert alert-danger fade d-none mt-2" role="alert"></div>
                </div>
                <div class="mb-3">
                    <label for="formPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="formPassword" name="password" placeholder="Enter password" required>
                </div>
                <div class="mb-3">
                    <label for="formMatch" class="form-label">Re-enter password</label>
                    <input type="password" class="form-control" id="formMatch" name="match" placeholder="Re-enter password" required>
                    <div id="errorPassword" class="alert alert-danger fade d-none mt-2" role="alert"></div>
                </div>
                <div class="mb-3">
                    <label for="formBio" class="form-label">Bio</label>
                    <textarea class="form-control" id="formBio" name="bio" rows="5" placeholder="Enter bio" required></textarea>
                </div>
                <button type="submit" name="submit" value="Insert" class="btn btn-ss">Register</button>
                <div class="mt-3 text-center">
                <?php
                    require_once 'includes/flash.inc';
                    flash_show();
                ?>
                </div>
                </form>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php require_once 'includes/footer.inc'; ?>