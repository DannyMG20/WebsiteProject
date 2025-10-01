<?php 
//index.php
$page_title = "Home";
include("includes/db_connect.inc");
include("includes/header.inc");
include("includes/nav.inc");
// Fetch latest 4 skills from database 
$sql = "SELECT skill_id, title, rate_per_hr FROM skills ORDER BY created_at DESC LIMIT 4";
$stmt = mysqli_prepare($mysqli, $sql);
// Execute and fetch results
$rows = [];
if ($stmt) {
    if (mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }
    }
    mysqli_stmt_close($stmt);
}
?>

    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <h1>SkillSwap</h1>
                <p>Browse the latest skills shared by our community.</p>
                <!-- Carousel (static) -->
                <div id="skills-carousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img src="assets/images/skills/1.png" class="d-block" alt="Beginner Guitar Lessons">
                            <div class="carousel-caption d-block">
                                <p>Beginner Guitar Lessons</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/2.png" class="d-block" alt="Intermediate Fingerstyle">
                            <div class="carousel-caption d-block">
                                <p>Intermediate Fingerstyle</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/3.png" class="d-block" alt="Artisan Bread Baking">
                            <div class="carousel-caption d-block">
                                <p>Artisan Bread Baking</p>
                            </div>
                        </div>
                        <div class="carousel-item">
                            <img src="assets/images/skills/4.png" class="d-block" alt="French Pastry Making">
                            <div class="carousel-caption d-block">
                                <p>French Pastry Making</p>
                            </div>
                        </div>
                    </div>
                    <!-- Controls -->
                    <button class="carousel-control-prev" type="button" data-bs-target="#skills-carousel"
                        data-bs-slide="prev">
                        <span class="carousel-control-prev-icon"></span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#skills-carousel"
                        data-bs-slide="next">
                        <span class="carousel-control-next-icon"></span>
                    </button>
                </div>
                <!-- Skills grid -->
                <div class="skills my-5">
                    <div class="row g-4">
                        <?php if (!empty($rows)): ?>
                            <?php foreach ($rows as $row):
                            $id = (int)$row['skill_id'];
                            $skill_title = htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8');
                            $rate = number_format((float)$row['rate_per_hr'], 2);
                            ?>
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="card h-100">
                                    <div class="card-body d-flex flex-column align-items-start">
                                        <p class="card-title mb-2"><?= $skill_title ?></p>
                                        <p class="card-rate text-muted mb-3">Rate: $<?= $rate ?>/hr</p>
                                        <a href="details.php?id=<?= $id ?>" class="btn mt-auto">View Details</a>
                                    </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="col-12">
                            <div class="alert alert-info mb-0">No skills found yet.</div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include("includes/footer.inc"); ?>