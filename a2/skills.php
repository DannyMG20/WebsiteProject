<?php $title = "All Skills"; ?>
<?php include("includes/db_connect.inc"); ?>
<?php include("includes/header.inc"); ?>
<?php include("includes/nav.inc"); ?>

<!-- Fetch all skills from database, ordered in descending order using id -->
<?php $sql = "SELECT id, skill_title, category, skill_level, rate FROM skills"; 
      $result = $mysqli->query($sql);
?>

    <main class="container-fluid d-flex flex-column pb-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-10 col-lg-10">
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
                                <?php while ($row = $result->fetch_assoc()): 
                                    $skillTitle = htmlspecialchars($row['skill_title']);
                                    $category = htmlspecialchars($row['category']);
                                    $level = htmlspecialchars(ucfirst($row['skill_level']));
                                    $rate = number_format($row['rate'], 2);
                                ?>
                                <tr>
                                    <td><a href="details.php?id=<?= $row['id'] ?>"><?= $skillTitle ?></a></td>
                                    <td><?= $category ?></td>
                                    <td><?= $level ?></td>
                                    <td><?= $rate ?></td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </main>
<?php include("includes/footer.inc"); ?>