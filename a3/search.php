<?php
// search.php
$page_title = "Search";
require_once 'includes/header.inc';
require_once 'includes/nav.inc';
require_once 'includes/db_connect.inc';
require_once 'includes/flash.inc';

if (session_status() === PHP_SESSION_NONE) session_start();

//where user came from for redirect
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';

//read and trim query
$q = trim($_GET['q'] ?? '');

//validation for empty search
if ($q === '') {
    back_with('info', 'Please enter something to search.', $back);
}

//build search pattern once
$pattern = "%{$q}%";

//find matches
$sql = "SELECT skill_id, title, image_path, rate_per_hr, created_at FROM skills WHERE title LIKE ? OR description LIKE ? ORDER BY created_at DESC";

$skills = [];
if ($stmt = mysqli_prepare($conn, $sql)) {
    //bind twice because there are TWO placeholders (?) in the WHERE clause
    mysqli_stmt_bind_param($stmt, 'ss', $pattern, $pattern);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $skills[] = $row;
        }
        mysqli_free_result($result);
    }
    mysqli_stmt_close($stmt);
}

//zero/one/many handling
$count = count($skills);
if ($count === 0) {
    back_with('info', 'No matching skills found.', $back);
}
if ($count === 1) {
    $only = (int)$skills[0]['skill_id'];
    header('Location: details.php?id=' . $only);
    exit;
}

//render results (many)
?>
<main class="container-fluid d-flex flex-column pb-5 details">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-10">
            <h1>Search Results</h1>
            <p class="mb-3">
                <?= htmlspecialchars($count, ENT_QUOTES, 'UTF-8') ?> skill<?= $count===1?'':'s' ?> found for: “<?= htmlspecialchars($q, ENT_QUOTES, 'UTF-8') ?>”
            </p>

            <div class="skills my-4">
                <div class="row g-4">
                    <?php foreach ($skills as $s):
                        $sid   = (int)$s['skill_id'];
                        $title = htmlspecialchars($s['title'] ?? '', ENT_QUOTES, 'UTF-8');
                        $rate  = isset($s['rate_per_hr']) ? number_format((float)$s['rate_per_hr'], 2) : '0.00';
                        $img   = htmlspecialchars($s['image_path'] ?? '', ENT_QUOTES, 'UTF-8');
                    ?>
                    <div class="col-12 col-sm-6 col-lg-3">
                        <div class="card h-100">
                            <?php if ($img): ?>
                                <img src="<?= $img ?>" class="card-img-top object-fit-cover" alt="<?= $title ?>">
                            <?php endif; ?>
                            <div class="card-body d-flex flex-column">
                                <h5 class="card-title mb-2"><?= $title ?></h5>
                                <p class="text-muted mb-3">Rate: $<?= $rate ?>/hr</p>
                                <a class="btn btn-ss mt-auto align-self-start" href="details.php?id=<?= $sid ?>">View</a>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div> <!-- /.row -->
            </div> <!-- /.skills -->
        </div>
    </div>
</main>
<script src="assets/js/scripts.js"></script>
<?php require_once 'includes/footer.inc'; ?>
