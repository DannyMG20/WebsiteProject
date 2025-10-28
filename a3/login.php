<?php
    //login.php
    $page_title = "Login";
    require_once 'includes/header.inc';
    require_once 'includes/nav.inc';
    require_once 'includes/db_connect.inc';
?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Login</h1>
                <form id="loginForm" method="post" action="process_login.php">
                <div class="mb-3">
                    <label for="formUsernameEmail" class="form-label">Username/Email</label>
                    <input type="text" class="form-control" id="formUsernameEmail" name="usernameEmail" placeholder="Enter username or email" required>
                    <div id="errorUsernameEmail" class="alert alert-danger fade d-none mt-2" role="alert"></div>
                </div>
                <div class="mb-3">
                    <label for="formLoginPassword" class="form-label">Password</label>
                    <input type="password" class="form-control" id="formLoginPassword" name="loginPassword" placeholder="Enter password" required>
                </div>
                <button type="submit" name="submit" value="Insert" class="btn btn-ss">Login</button>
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