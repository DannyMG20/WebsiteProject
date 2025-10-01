<?php
//process_add.php
$page_title = "Process Add Skill";
include("includes/header.inc");
include("includes/nav.inc");
include("includes/db_connect.inc");

if (isset($_POST['submit'])) {
    // ---- Collect form data ----
    $title       = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category    = trim($_POST['category']);
    $ratePerHr   = (float) $_POST['rate_per_hr'];
    $level       = $_POST['level'];

    // ---- Image Upload to correct dir ----
    $uploadDir = "assets/images/skills/";

    $fileName  = basename($_FILES["image_path"]["name"]);
    $fileExt   = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    $allowedTypes = ['jpg','jpeg','png','gif','webp'];

    if (in_array($fileExt, $allowedTypes)) {
        // Insert record WITHOUT image path
        $sql = "INSERT INTO skills (title, description, category, rate_per_hr, level, image_path)
                VALUES (?, ?, ?, ?, ?, '')";
        $stmt = mysqli_prepare($conn, $sql);

        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "sssis", $title, $description, $category, $ratePerHr, $level);
            if (mysqli_stmt_execute($stmt)) {
                // Get the auto-generated skill_id
                $newId = mysqli_insert_id($conn);

                // Rename file to skill_id.ext
                $newFileName = $newId . "." . $fileExt;
                $targetFilePath = $uploadDir . $newFileName;

                if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $targetFilePath)) {
                    //Update record with image path
                    $updateSql = "UPDATE skills SET image_path = ? WHERE skill_id = ?";
                    $updateStmt = mysqli_prepare($conn, $updateSql);
                    mysqli_stmt_bind_param($updateStmt, "si", $targetFilePath, $newId);
                    mysqli_stmt_execute($updateStmt);
                    mysqli_stmt_close($updateStmt);

                    echo '<div class="alert alert-success alert-dismissible fade show mt-3">';
                    echo '<button type="button" class="btn-close" data-bs-dismiss="alert" onclick="window.location.href=\'add.php\'"></button>';
                    echo "<p><strong>$title</strong> successfully added to SkillSwap.</p>";
                    echo '</div>';
                } else {
                    echo "<p class='text-danger'>Image upload failed.</p>";
                }
            } else {
                echo "<p class='text-danger'>Database insert failed.</p>";
            }
            mysqli_stmt_close($stmt);
        } else {
            echo "<p class='text-danger'>Failed to prepare SQL insert statement.</p>";
        }
    } else {
        echo "<p class='text-danger'>Invalid file type. Only JPG, PNG, GIF, or WEBP allowed.</p>";
    }
}
include("includes/footer.inc");
?>
