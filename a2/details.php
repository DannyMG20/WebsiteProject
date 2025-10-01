<?php 
//details.php
$title = "Details";
include("includes/db_connect.inc");
include("includes/header.inc");
include("includes/nav.inc"); 

// Get skill ID from query parameter
$skillId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($skillId <= 0) {
    http_response_code(400);
  echo '<main class="container py-5"><div class="alert alert-danger">Invalid skill ID.</div></main>';
    include("includes/footer.inc");
    exit;
}
// Fetch skill details from database
$sql = "SELECT skill_id, title, description, category, image_path, rate_per_hr, level FROM skills WHERE skill_id = ?";
$stmt = mysqli_prepare($mysqli, $sql);
mysqli_stmt_bind_param($stmt, 'i', $skillId);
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

// Prepare data for display
$img = htmlspecialchars($skill['image_path']);
$skillTitle = htmlspecialchars($skill['title']);
$desc = htmlspecialchars($skill['description']);
$cat = htmlspecialchars($skill['category']);
$level = htmlspecialchars($skill['level']);
$rate = number_format($skill['rate_per_hr'], 2);
?>

    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1><?= $skillTitle ?></h1>
                <img src="<?= $img ?>" class="img-fluid">
                <p class="mt-3"><?= $desc ?></p>
                <p class="card-title">Category: <?= $cat ?></p>
                <p class="card-title">Level: <?= $level ?></p>
                <p class="card-title">Rate: <?= $rate ?></p>
                
            </div>
        </div>
    </main>




    <script src="assets/js/scripts.js"></script>
<?php include("includes/footer.inc"); ?>