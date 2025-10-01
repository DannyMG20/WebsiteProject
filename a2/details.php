<?php 
//details.php
$page_title = "Details";
include("includes/db_connect.inc");
include("includes/header.inc");
include("includes/nav.inc"); 

// Get skill ID from query parameter
$skill_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($skill_id <= 0) {
    http_response_code(400);
  echo '<main class="container py-5"><div class="alert alert-danger">Invalid skill ID.</div></main>';
    include("includes/footer.inc");
    exit;
}
// Fetch skill details from database
$sql = "SELECT skill_id, title, description, category, image_path, rate_per_hr, level FROM skills WHERE skill_id = ?";
$stmt = mysqli_prepare($mysqli, $sql);
if(!$stmt) {
    http_response_code(500);
  echo '<main class="container py-5"><div class="alert alert-danger">Database error.</div></main>';
    include("includes/footer.inc");
    exit;
} else {
    mysqli_stmt_bind_param($stmt, 'i', $skill_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $skill = $result ? mysqli_fetch_assoc($result) : null;

    if ($result) mysqli_free_result($result);
    mysqli_stmt_close($stmt);

    if (!$skill) {
        http_response_code(404);
    echo '<main class="container py-5"><div class="alert alert-danger">Skill not found.</div></main>';
        include("includes/footer.inc");
        exit;
    }
}
// Prepare data for display
$img = htmlspecialchars($skill['image_path'] ?? '', ENT_QUOTES, 'UTF-8');
$title = htmlspecialchars($skill['title'] ?? '', ENT_QUOTES, 'UTF-8');
$desc = htmlspecialchars($skill['description'] ?? '', ENT_QUOTES, 'UTF-8');
$cat = htmlspecialchars($skill['category'] ?? '', ENT_QUOTES, 'UTF-8');
$level = htmlspecialchars($skill['level'] ?? '', ENT_QUOTES, 'UTF-8');
$rate = number_format((float)($skill['rate_per_hr'] ?? 0), 2);
?>   
    <main class="container-fluid d-flex flex-column pb-5 details">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1><?= $title ?></h1>
                <img src="<?= $img ?>" class="img img-fluid" alt="<?= $title ?>">
                <p class="mt-3"><?= $desc ?></p>
                <p><span>Category:</span> <?= $cat ?></p>
                <p><span>Level:</span> <?= $level ?></p>
                <p><span>Rate:</span> <?= $rate ?></p>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php include("includes/footer.inc"); ?>