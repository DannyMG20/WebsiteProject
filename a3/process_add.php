<?php
//process_add.php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';
if (session_status() === PHP_SESSION_NONE) session_start();

if (empty($_SESSION['user_id'])) {
  back_with('danger', 'Please log in to add a skill.', 'login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  back_with('danger', 'Invalid form submission.', 'add.php');
}

$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$category = trim($_POST['category'] ?? '');
$rate_per_hr = (float) ($_POST['rate_per_hr'] ?? 0);
$level = $_POST['level'] ?? '';

// Validate required fields
if ($title === '' || $description === '' || $category === '' || $rate_per_hr <= 0 || $level === '') {
  back_with('danger', 'Please fill in all required fields.');
}
//upload checks
if (!isset($_FILES['image_path']) || $_FILES['image_path']['error'] !== UPLOAD_ERR_OK) {
  back_with('danger', 'Error uploading file.');
}

$allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$og = basename($_FILES['image_path']['name']);
$ext = strtolower(pathinfo($og, PATHINFO_EXTENSION));
if (!in_array($ext, $allowed)) {
  back_with('danger', 'Invalid file type. Allowed types: JPG, PNG, GIF, WEBP.');
}

$owner_id = (int)($_SESSION['user_id'] ?? 0);
if ($owner_id <= 0) back_with('danger', 'Please login to add a skill.', 'login.php');

$sql = "INSERT INTO skills (user_id, title, description, category, rate_per_hr, level) VALUES (?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
  back_with('danger', 'Database error');
}

mysqli_stmt_bind_param($stmt, 'isssds', $owner_id, $title, $description, $category, $rate_per_hr, $level);
if (!mysqli_stmt_execute($stmt)) {
  mysqli_stmt_close($stmt);
  back_with('danger', 'Error inserting skill.');
}

$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

//file path
$upload_fs_dir = __DIR__ . '/assets/images/skills/';
$public_path = 'assets/images/skills/';

$new_file = $new_id . '.' . $ext;
$fs_target = $upload_fs_dir . $new_file;
$public_target = $public_path . $new_file;

//move uploaded file
if (!is_uploaded_file($_FILES['image_path']['tmp_name']) || !move_uploaded_file($_FILES['image_path']['tmp_name'], $fs_target)) {
back_with('danger', 'Error saving uploaded file.');
}

//update image_path
$up = mysqli_prepare($conn, "UPDATE skills SET image_path = ? WHERE skill_id = ?");
if (!$up) back_with('danger', 'Database error');
mysqli_stmt_bind_param($up, 'si', $public_target, $new_id);
if (!mysqli_stmt_execute($up)) {
  mysqli_stmt_close($up);
  back_with('danger', 'Error updating image path.');
}
mysqli_stmt_close($up);

back_with('success', "$title successfully added to SkillSwap!");
?>
