<?php 
//add.php
$page_title = "Register";
include("includes/header.inc");
include("includes/nav.inc");
include("includes/db_connect.inc"); 
?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Regsiter</h1>
                <form action="process_register.php" method="post">
                    <div class="mb-3">
                        <label for="formUsername" class="form-label">Username</label>
                        <input type="text" class="form-control" id="formUsername" name="formUsername" placeholder="Enter username" required>
                        <label for="formEmail" class="form-label">Email</label>
                        <input type="text" class="form-control" id="formEmail" name="formEmail" placeholder="Enter email" required>
                        <label for="formPassword" class="form-label">Password</label>
                        <input type="text" class="form-control" id="formPassword" name="formPassword" placeholder="Enter password" required>
                        <label for="formMatch" class="form-label">Re-enter password</label>
                        <input type="text" class="form-control" id="formMatch" name="formMatch" placeholder="Re-enter password" required>
                        <label for="formBio" class="form-label">Bio</label>
                        <textarea class="form-control" id="formBio" name="formBio" rows="5" placeholder="Enter bio" required></textarea>
                    </div>
                    <button type="register" name="register" value="Insert" class="btn btn-ss">Register</button>
                </form>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php include("includes/footer.inc"); ?>