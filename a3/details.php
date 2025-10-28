<?php
    //details.php
    $page_title = "Details";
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
    $sql  = "SELECT s.skill_id, s.title, s.description, s.category, s.image_path, s.rate_per_hr, s.level, s.user_id, u.username, u.email, u.bio FROM skills s LEFT JOIN users u ON u.user_id = s.user_id WHERE s.skill_id = ? LIMIT 1";
    $stmt = mysqli_prepare($conn, $sql);
    if (! $stmt) {
        http_response_code(500);
        echo '<main class="container py-5"><div class="alert alert-danger">Database error.</div></main>';
        require_once 'includes/footer.inc';
        exit;
    } 
    mysqli_stmt_bind_param($stmt, 'i', $skill_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $skill  = $result ? mysqli_fetch_assoc($result) : null;
    if ($result) mysqli_free_result($result);
    mysqli_stmt_close($stmt);
    if (!$skill) {
        http_response_code(404);
        echo '<main class="container py-5"><div class="alert alert-danger">Skill not found.</div></main>';
        require_once 'includes/footer.inc';
        exit;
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
    //Instructor info (can be null)
    $owner_id   = (int)($skill['user_id'] ?? 0);
    $owner_name = htmlspecialchars($skill['username'] ?? '', ENT_QUOTES, 'UTF-8');
    $owner_bio  = htmlspecialchars($skill['bio'] ?? '', ENT_QUOTES, 'UTF-8');
?>
    <main class="container-fluid d-flex flex-column pb-5 details">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1><?php echo $title_esc ?></h1>
                <!-- Thumbnail -->
                <a href="#" data-bs-toggle="modal" data-bs-target="#imageModal" data-full="<?php echo $img_raw ?>" data-alt="<?php echo $title_raw ?>">
                <img src="<?php echo $img_esc ?>" alt="<?php echo $title_esc ?>" class="img-fluid details-thumb" loading="lazy" decoding="async">
                </a>
                <!-- Modal -->
                <div class="modal fade" id="imageModal" tabindex="-1" aria-hidden="true" role="dialog" aria-label="Image Preview">
                    <div class="modal-dialog modal-dialog-centered">
                        <div class="modal-content">
                            <div class="modal-body p-3">
                                <img id="modalImage" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" class="img-fluid d-block mx-auto" alt="Selected Skill">
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
                <p class="mt-3"><?php echo $desc ?></p>
                <p><span>Category: </span><?php echo $cat ?></p>
                <p><span>Level: </span><?php echo $level ?></p>
                <p><span>Rate: </span> $<?php echo $rate ?></p>
                <hr class="my-4">
                <!-- Instructor block -->
                <?php if ($owner_id > 0): ?>
                    <p><span>Instructor: </span><?= $owner_name ?></p>
                <?php if ($owner_bio !== ''): ?>
                    <p class="mb-3"><?= nl2br($owner_bio) ?></p>
                <?php else: ?>
                    <p class="text-muted mb-3">No bio provided.</p>
                <?php endif; ?>
                <a class="btn btn-ss" href="instructor.php?id=<?= $owner_id ?>">View Instructor</a>
                <?php else: ?>
                    <p class="text-muted">Instructor info not available.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php require_once 'includes/footer.inc'; ?>