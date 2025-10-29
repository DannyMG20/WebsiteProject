<?php 
$page_title = "All Skills";
require_once 'includes/flash.inc';
require_once 'includes/header.inc';
require_once 'includes/nav.inc'; 
require_once 'includes/db_connect.inc';

//Fetch all skills from database, ordered in descending order using id
$sql = "SELECT skill_id, title, category, rate_per_hr, level, created_at FROM skills ORDER BY created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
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
                <h1>All Skills</h1>
                <!-- 2-column layout. Left - banner image, Right - table -->
                <div class="row align-items-start g-4">
                    <div class="col-12 col-md-3">
                        <img src="assets/images/skills_banner.png" alt="Skills Banner" class="img-fluid">
                    </div>
                    <div class="col-12 col-md-9">
                        <table class="table table-striped align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Title</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Level</th>
                                    <th scope="col">Rate ($/hr)</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rows as $row): 
                                    $skillTitle = htmlspecialchars($row['title'] ?? '', ENT_QUOTES, 'UTF-8');
                                    $category = htmlspecialchars($row['category'] ?? '', ENT_QUOTES, 'UTF-8');
                                    $level = htmlspecialchars($row['level'] ?? '', ENT_QUOTES, 'UTF-8');
                                    $rate = number_format($row['rate_per_hr'], 2);
                                ?>
                                <tr>
                                    <td><a href="details.php?id=<?= (int)$row['skill_id'] ?>"><?= $skillTitle ?></a></td>
                                    <td><?= $category ?></td>
                                    <td><?= $level ?></td>
                                    <td><?= $rate ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php require_once 'includes/footer.inc'; ?>