<?php
    //add.php
    $page_title = "Add New Skill";
    require_once 'includes/flash.inc';
    if (session_status() === PHP_SESSION_NONE) session_start();

    //if not logged in, this will remember where they wanted to go, then redirect to login.php
    if (empty($_SESSION['user_id'])) {
        $_SESSION['return_to'] = $_SERVER['REQUEST_URI'];            
        back_with('danger', 'Please log in to add a skill.', 'login.php');
    }

    require_once 'includes/header.inc';
    require_once 'includes/nav.inc';
    require_once 'includes/db_connect.inc';
?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Add New Skill</h1>
                <form id="addSkillForm" method="post" action="process_add.php" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label for="formTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="formTitle" name="title" placeholder="Enter skill title" required>
                    </div>
                    <div class="mb-3">
                        <label for="formDesc" class="form-label">Description</label>
                        <textarea class="form-control" id="formDesc" name="description" rows="5" placeholder="Enter Description" required></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="formCate" class="form-label">Category</label>
                        <input type="text" class="form-control" id="formCate" name="category" placeholder="Enter skill category"
                            required>
                    </div>
                    <div class="mb-3">
                        <label for="ratePerHour" class="form-label">Rate per Hour ($)</label>
                        <input type="number" class="form-control" id="ratePerHour" name="rate_per_hr" placeholder="Enter rate per hour" step="0.01" min="0" required>
                    </div>
                    <div class="mb-3">
                        <label for="levelSelect" class="form-label">Level</label>
                        <select class="form-select" id="levelSelect" name="level" required>
                            <option selected disabled value="">Please select</option>
                            <option value="beginner">Beginner</option>
                            <option value="intermediate">Intermediate</option>
                            <option value="expert">Expert</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="skillImage" class="form-label">Skill Image</label>
                        <input type="file" class="form-control" id="skillImage" name="image_path" accept=".jpg,.jpeg,.png,.gif,.webp,image/*" required>
                        <div id="errorSkill" class="alert alert-danger fade d-none mt-2" role="alert"></div>
                    </div>
                    <button type="submit" name="submit" value="Insert" class="btn btn-ss">Submit</button>
                    <div class="mt-3 text-center">
                    <?php flash_show(); ?>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php require_once 'includes/footer.inc'; ?>