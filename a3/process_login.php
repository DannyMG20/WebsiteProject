<?php
//process_login.php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_with('danger', 'Invalid request.', 'login.php');
}

$identifier = trim($_POST['usernameEmail'] ?? '');
$password   = ($_POST['loginPassword'] ?? '');

// Validate required fields
if ($identifier === '' || $password === '') {
    back_with('danger', 'Please fill in all required fields.', 'login.php');
}

// Prepare query to check if email or username matches
$sql = "SELECT user_id, username, email, password FROM users WHERE email = ? OR username = ? LIMIT 1";
if (! $stmt = mysqli_prepare($conn, $sql)) {
    back_with('danger', 'Database error: prepare', 'login.php');
}
mysqli_stmt_bind_param($stmt, 'ss', $identifier, $identifier);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user   = $result ? mysqli_fetch_assoc($result) : null;
mysqli_stmt_close($stmt);

// Error, one of the fields is incorrect (avoids user knowing which field was correct)
if (! $user || ! password_verify($password, $user['password'])) {
    back_with('danger', 'Invalid username/email or password.', 'login.php');
}

// Successful login, change session ID
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


session_regenerate_id(true);
$_SESSION['user_id']  = (int) $user['user_id'];
$_SESSION['username'] = $user['username'];
$_SESSION['email']    = $user['email'];
// Redirect either from where user came from or to index.php
$dest = $_SESSION['return_to'] ?? 'index.php';
unset($_SESSION['return_to']);

back_with('success', 'Welcome back, ' . htmlspecialchars($user['username']) . '!', $dest);
