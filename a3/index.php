<?php 
//index.php
$page_title = "Home";
$show_flash_in_header = true;
require_once 'includes/flash.inc';
require_once 'includes/header.inc';
require_once 'includes/nav.inc';
require_once 'includes/db_connect.inc';
// Fetch latest 4 skills from database 
$sql = "SELECT skill_id, title, description, image_path, rate_per_hr, created_at FROM skills ORDER BY created_at DESC LIMIT 4";
$stmt = mysqli_prepare($conn, $sql);
// Execute and fetch results
$rows = [];
if ($stmt && mysqli_stmt_execute($stmt)) {
        $result = mysqli_stmt_get_result($stmt);
        if ($result) {
            while ($row = mysqli_fetch_assoc($result)) {
                $rows[] = $row;
            }
            mysqli_free_result($result);
        }
    mysqli_stmt_close($stmt);
}
?>
    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
                <?php flash_show(); ?>
                <h1>SkillSwap</h1>
                <p>Browse the latest skills shared by our community.</p>
                <!-- Carousel (dynamic) -->
                <?php if (!empty($rows)):
                    
                        //Build slides
                        $slides = '';
                        foreach ($rows as $idx => $row):
                            $id = (int)$row['skill_id'];
                            $skill_title = htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8');
                            $src = htmlspecialchars($row['image_path'] ?? '', ENT_QUOTES, 'UTF-8');
                            $isActive = ($idx === 0 ? 'active' : '');

                            $slides .= sprintf('<div class="carousel-item %s">
                                                    <img src="%s" class="d-block" alt="%s">
                                                    <div class="carousel-caption d-block">
                                                        <p>%s</p>
                                                    </div>
                                                </div>',
                                                $isActive,
                                                $src,
                                                $skill_title,
                                                $skill_title            
                            );    
                        endforeach; 
                    ?>
                    <div id="skills-carousel" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-inner">
                            <?= $slides ?>
                        </div>
                        <!-- Controls -->
                        <button class="carousel-control-prev" type="button" data-bs-target="#skills-carousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#skills-carousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                <?php else: ?>
                    <div class="col-12">
                    <div class="alert alert-info mb-0">No skills found yet.</div>
                    </div>
                <?php endif; ?>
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
<?php require_once 'includes/footer.inc'; ?>