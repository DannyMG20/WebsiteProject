<?php
    //edit.php
    $page_title = "Edit Skill";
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

    // Get skill ID from query parameter
    $skill_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($skill_id <= 0) {
        http_response_code(400);
        echo '<main class="container py-5"><div class="alert alert-danger">Invalid skill ID.</div></main>';
        require_once 'includes/footer.inc';
        exit;
    }
    // Fetch skill details and instructor from database
    $sql  = "SELECT skill_id, title, description, category, image_path, rate_per_hr, level, user_id FROM skills WHERE skill_id = ?";
    $stmt = mysqli_prepare($conn, $sql);
    if (!$stmt) {
        http_response_code(500);
        echo '<main class="container py-5"><div class="alert alert-danger">Database error.</div></main>';
        require_once 'includes/footer.inc';
        exit;
    }
    mysqli_stmt_bind_param($stmt, 'i', $skill_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $skill  = $result ? mysqli_fetch_assoc($result) : null;
    if ($result) {
        mysqli_free_result($result);
    }

    mysqli_stmt_close($stmt);
    if (! $skill) {
        http_response_code(404);
        echo '<main class="container py-5"><div class="alert alert-danger">Skill not found.</div></main>';
        require_once 'includes/footer.inc';
        exit;
    }


    $owner_id = (int)$skill['user_id'];
    if ($owner_id !== (int)$skill['user_id']) {
        back_with('danger', 'You do not have permission to edit this skill.', 'index.php');
    }

    // Prepare data for display
    // Raw values from database
    $img_raw   = $skill['image_path'] ?? '';
    $title_raw = $skill['title'] ?? '';
    // Escape for HTML output
    $img_esc   = htmlspecialchars($img_raw, ENT_QUOTES, 'UTF-8');
    $title_esc = htmlspecialchars($title_raw, ENT_QUOTES, 'UTF-8');
    //rest of values
    $desc  = htmlspecialchars($skill['description'] ?? '', ENT_QUOTES, 'UTF-8');
    $cat   = htmlspecialchars($skill['category'] ?? '', ENT_QUOTES, 'UTF-8');
    $level = htmlspecialchars($skill['level'] ?? '', ENT_QUOTES, 'UTF-8');
    $rate  = number_format((float) ($skill['rate_per_hr'] ?? 0), 2);
?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Edit Skill</h1>
                <form id="editSkillForm" method="post" action="process_edit.php" enctype="multipart/form-data">
                    <!-- hidden skill id field to update the correct record -->
                    <input type="hidden" name="skill_id" value="<?= $skill_id ?>">
                    <div class="mb-3">
                        <label for="formTitle" class="form-label">Title</label>
                        <input type="text" class="form-control" id="formTitle" name="title" placeholder="<?= $title_raw ?>" >
                    </div>
                    <div class="mb-3">
                        <label for="formDesc" class="form-label">Description</label>
                        <textarea class="form-control" id="formDesc" name="description" rows="5" placeholder="<?= $desc ?>"></textarea>
                    </div>
                    <div class="mb-3">
                        <label for="formCate" class="form-label">Category</label>
                        <input type="text" class="form-control" id="formCate" name="category" placeholder="<?= $cat ?>">
                    </div>
                    <div class="mb-3">
                        <label for="ratePerHour" class="form-label">Rate per Hour ($)</label>
                        <input type="number" class="form-control" id="ratePerHour" name="rate_per_hr" placeholder="<?= $rate ?>" step="0.01" min="0">
                    </div>
                    <div class="mb-3">
                        <?php
                        $levelLower = strtolower($level);
                        ?>
                        <div class="mb-3">
                            <label for="levelSelect" class="form-label">Level</label>
                            <select class="form-select" id="levelSelect" name="level">
                                <option disabled value="">Please select</option>
                                <option value="beginner"     <?= $levelLower === 'beginner'     ? 'selected' : '' ?>>Beginner</option>
                                <option value="intermediate" <?= $levelLower === 'intermediate' ? 'selected' : '' ?>>Intermediate</option>
                                <option value="expert"       <?= $levelLower === 'expert'       ? 'selected' : '' ?>>Expert</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="skillImage" class="form-label">Replace Image (optional)</label>
                        <input type="file" class="form-control" id="skillImage" name="image_path" accept=".jpg,.jpeg,.png,.gif,.webp,image/*">
                        <div id="errorSkill" class="alert alert-danger fade d-none mt-2" role="alert"></div>
                    </div>
                    <button type="submit" name="submit" value="Insert" class="btn btn-ss">Update</button>
                    <div class="mt-3 text-center">
                    <?php flash_show(); ?>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php require_once 'includes/footer.inc'; ?>