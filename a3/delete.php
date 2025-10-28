<?php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_with('danger', 'Invalid request.', 'index.php');
}
//logged in check
if (empty($_SESSION['user_id'])) {
    $_SESSION['return_to'] = $_SERVER['HTTP_REFERER'] ?? 'index.php';
    back_with('danger', 'Please log in to delete a skill.', 'login.php');
}
//valid skill id check
$skill_id = (int) ($_POST['skill_id'] ?? 0);
if ($skill_id <= 0) {
    back_with('danger', 'Invalid skill.', 'index.php');
}

//get owner, image and title
$sql = "SELECT user_id, image_path, title FROM skills WHERE skill_id = ? LIMIT 1";
if (! $stmt = mysqli_prepare($conn, $sql)) {
    back_with('danger', 'Database error:' . $conn->error, 'index.php');
}
mysqli_stmt_bind_param($stmt, 'i', $skill_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$skill  = $result ? mysqli_fetch_assoc($result) : null;
if ($result) {
    mysqli_free_result($result);
}
mysqli_stmt_close($stmt);
//check if skill exists
if (! $skill) {
    back_with('danger', 'Skill not found.', 'index.php');
}

//owner check
$owner_id = (int) $skill['user_id'];
if ((int) $_SESSION['user_id'] !== $owner_id) {
    back_with('danger', 'You are not allowed to delete this skill.', 'index.php');
}

// Delete DB row (owner-enforced)
$del = mysqli_prepare($conn, "DELETE FROM skills WHERE skill_id = ? AND user_id = ? LIMIT 1");
if (! $del) {
    back_with('danger', 'Database error:' . $conn->error, 'index.php');
}
mysqli_stmt_bind_param($del, 'ii', $skill_id, $owner_id);
mysqli_stmt_execute($del);
//check if deletion happened
if (mysqli_stmt_affected_rows($del) < 1) {
    mysqli_stmt_close($del);
    back_with('danger', 'Delete failed or not permitted.', 'index.php');
}
mysqli_stmt_close($del);

// Clean up image (if any)
$img_public = $skill['image_path'] ?? '';
if ($img_public) {
    //derive a safe FS path
    $filename = basename($img_public); //example "12.jpg"
    $fs_path  = __DIR__ . '/assets/images/skills/' . $filename;
    if (is_file($fs_path)) {
        unlink($fs_path);
    }
}
$title = $skill['title'] ?? 'Skill';
back_with('success', htmlspecialchars($title) . ' was deleted.', 'index.php');
