<?php
//search.php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';

if (session_status() === PHP_SESSION_NONE) session_start();

//save where user came from for redirect
$q = trim($_GET['q'] ?? '');
$back = $_SERVER['HTTP_REFERER'] ?? 'index.php';

//validation
if ($q === '') {
    back_with('info', 'Please enter something to search.', $back);
}

//find matches (title or description)
$sql = "SELECT skill_id FROM skills WHERE title LIKE CONCAT('%', ?, '%') OR description LIKE CONCAT('%', ?, '%') ORDER BY created_at DESC LIMIT 2"; //check if there are multiple matches

$ids = [];
if ($stmt = mysqli_prepare($conn, $sql)) {
    mysqli_stmt_bind_param($stmt, 'ss', $q, $q);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $ids[] = (int)$row['skill_id'];
        }
        mysqli_free_result($result);
    }
    mysqli_stmt_close($stmt);
}

//
$count = count($ids);
if ($count === 0) {
    back_with('info', 'No matching skills found.', $back);
}
elseif ($count === 1) {
    header('Location: details.php?id=' . $ids[0]);
    exit;
}
else {
    header('Location: skills.php?q=' . urlencode($q));
    exit;
}
