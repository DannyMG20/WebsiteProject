<?php
//process_edit.php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['user_id'])) {
    back_with('danger', 'Please log in to edit a skill.', 'login.php');
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_with('danger', 'Invalid form submission.', 'index.php');
}

$skill_id = (int) ($_POST['skill_id'] ?? 0);
$title_in = trim($_POST['title'] ?? '');
$desc_in  = trim($_POST['description'] ?? '');
$cat_in   = trim($_POST['category'] ?? '');
$rate_in  = (float) ($_POST['rate_per_hr'] ?? 0);
$level_in = $_POST['level'] ?? '';

if ($skill_id <= 0) {
    back_with('danger', 'Invalid skill.', 'index.php');
}

//load existing skill and owner
$sql = "SELECT skill_id, user_id, title, description, category, rate_per_hr, level, image_path FROM skills WHERE skill_id = ? LIMIT 1";
if (! $stmt = mysqli_prepare($conn, $sql)) {
    back_with('danger', 'Database error: prepare', "details.php?id={$skill_id}");
}
mysqli_stmt_bind_param($stmt, 'i', $skill_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$skill  = $result ? mysqli_fetch_assoc($result) : null;
if ($result) {
    mysqli_free_result($result);
}

mysqli_stmt_close($stmt);

if (! $skill) {
    back_with('danger', 'Skill not found', 'index.php');
}

//owner-only protection
if ((int) $skill['user_id'] !== (int) $_SESSION['user_id']) {
    back_with('danger', 'You do not have permission to edit this skill.', "details.php?id={$skill_id}");
}

//merge inputs with existing values, keep old when blank
$title = ($title_in !== '') ? $title_in : $skill['title'];
$desc  = ($desc_in !== '') ? $desc_in : $skill['description'];
$cat   = ($cat_in !== '') ? $cat_in : $skill['category'];

//allow blank rate to keep old or else numeric >= 0
$rate_raw = $_POST['rate_per_hr'] ?? '';
if ($rate_raw === '' || ! is_numeric($rate_raw)) {
    $rate = (float) $skill['rate_per_hr'];
} else {
    $rate = max(0, (float) $rate_in);
}

//map level options
$level_map = [
    'beginner'     => 'Beginner',
    'intermediate' => 'Intermediate',
    'expert'       => 'Expert',
];
if ($level_in !== '') {
    $level_key = strtolower($level_in);
    $level     = $level_map[$level_key] ?? $skill['level'];
} else {
    $level = $skill['level'];
}

//handle image upload
$upload_new      = isset($_FILES['image_path']) && $_FILES['image_path']['error'] === UPLOAD_ERR_OK;
$new_public_path = $skill['image_path']; // default to old
$old_public_path = $skill['image_path'];

if ($upload_new) {
    $allowed = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
    $og      = basename($_FILES['image_path']['name']);
    $ext     = strtolower(pathinfo($og, PATHINFO_EXTENSION));

    if (! in_array($ext, $allowed, true)) {
        back_with('danger', 'Invalid file type. Allowed: JPG, PNG, GIF, WEBP.', "details.php?id={$skill_id}");
    }

    //build file paths
    $upload_fs_dir = __DIR__ . '/assets/images/skills/';
    $public_dir    = 'assets/images/skills/';
    //keep idd.ext format
    $new_file        = $skill_id . '.' . $ext;
    $fs_target       = $upload_fs_dir . $new_file;
    $new_public_path = $public_dir . $new_file;

    //move uploaded file
    if (! is_uploaded_file($_FILES['image_path']['tmp_name']) || ! move_uploaded_file($_FILES['image_path']['tmp_name'], $fs_target)) {
        back_with('danger', 'Error saving uploaded file.', "details.php?id={$skill_id}");
    }

    //if the old file had a different extension/name, remove it
    if (! empty($old_public_path) && $old_public_path !== $new_public_path) {
        $old_fs = __DIR__ . '/' . $old_public_path;
        if (is_file($old_fs)) {
            @unlink($old_fs);
        }
    }
}

//update db with or without new image
if ($upload_new) {
    $sql = "UPDATE skills SET title = ?, description = ?, category = ?, rate_per_hr = ?, level = ?, image_path = ? WHERE skill_id = ? AND user_id = ? LIMIT 1";
    if (! $up = mysqli_prepare($conn, $sql)) {
        back_with('danger', 'Database error: prepare update failed.', "details.php?id={$skill_id}");
    }
    mysqli_stmt_bind_param($up, 'sssdssii', $title, $desc, $cat, $rate, $level, $new_public_path, $skill_id, $_SESSION['user_id']);
} else {
    $sql = "UPDATE skills SET title = ?, description = ?, category = ?, rate_per_hr = ?, level = ? WHERE skill_id = ? AND user_id = ? LIMIT 1";
    if (! $up = mysqli_prepare($conn, $sql)) {
        back_with('danger', 'Database error: prepare update failed.', "details.php?id={$skill_id}");
    }
    mysqli_stmt_bind_param($up, 'sssdsii', $title, $desc, $cat, $rate, $level, $skill_id, $_SESSION['user_id']);
}

if (! mysqli_stmt_execute($up)) {
    mysqli_stmt_close($up);
    back_with('danger', 'Error updating skill.', "details.php?id={$skill_id}");
}
mysqli_stmt_close($up);

//success
back_with('success', 'Skill updated successfully.', "details.php?id={$skill_id}");
