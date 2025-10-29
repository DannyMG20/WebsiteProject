<?php
    //search.php
    $page_title = "Search";
    require_once 'includes/header.inc';
    require_once 'includes/nav.inc';
    require_once 'includes/db_connect.inc';
    require_once 'includes/flash.inc';

    // Get skills ID from query parameter
    $skill_ids[] = isset($_GET['id']) ? (int) $_GET['id'] : 0;
    if ($skill_ids <= 0) {
        http_response_code(400);
        echo '<main class="container py-5"><div class="alert alert-danger">Invalid skill ID.</div></main>';
        require_once 'includes/footer.inc';
        exit;
    }

    //grab skills for search
    $skills = [];
    if ($stmt = mysqli_prepare($conn, "SELECT skill_id, title, image_path, rate_per_hr, created_at FROM skills ORDER BY created_at DESC")) {
        mysqli_stmt_bind_param($stmt, 'i', $skill_ids);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        while ($result && ($row = mysqli_fetch_assoc($result))) $skills[] = $row;
        mysqli_stmt_close($stmt);
    }
?>
    <main class="container-fluid d-flex flex-column pb-5 details">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>Search Results</h1>
                <p><?= nl2br($u_bio) ?></p>
                <h2>Skills Offered</h2>
                <div class="skills my-4">
                    <?php if (empty($skills)): ?>
                        <div class="alert alert-info">This instructor has no listed skills yet.</div>
                    <?php else: ?>
                        <div class="row g-4">
                            <?php foreach ($skills as $s):
                                $sid   = (int)$s['skill_id'];
                                $title = htmlspecialchars($s['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                $rate  = isset($s['rate_per_hr']) ? number_format((float)$s['rate_per_hr'], 2) : '0.00';
                                $img   = htmlspecialchars($s['image_path'] ?? '', ENT_QUOTES, 'UTF-8');
                            ?>
                                <div class="col-12 col-sm-6 col-lg-3">
                                    <div class="card h-100">
                                        <?php if ($img): ?><img src="<?= $img ?>" class="card-img-top object-fit-cover" alt="<?= $title ?>"><?php endif; ?>
                                        <div class="card-body d-flex flex-column">
                                            <h5 class="card-title mb-2"><?= $title ?></h5>
                                            <p class="text-muted mb-3">Rate: $<?= $rate ?>/hr</p>
                                            <a class="btn btn-ss mt-auto align-self-start" href="details.php?id=<?= $sid ?>">View</a>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif ?>
                </div>
            </div>
        </div>
    </main>
    <script src="assets/js/scripts.js"></script>
<?php require_once 'includes/footer.inc'; ?>