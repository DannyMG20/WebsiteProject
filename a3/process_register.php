<?php
//process_register.php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_with('danger', 'Invalid request.', 'register.php');
}

$username = trim($_POST['username'] ?? '');
$email    = trim($_POST['email'] ?? '');
$password = ($_POST['password'] ?? '');
$match    = ($_POST['match'] ?? '');
$bio      = trim($_POST['bio'] ?? '');

// Validate required fields
if ($username === '' || $email === '' || $password === '' || $match === '' || $bio === '') {
    back_with('danger', 'Please fill in all required fields.', 'register.php');
}

//valid email
if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
    back_with('danger', 'Please enter a valid email', 'register.php');
}

//passwords match
if ($match !== $password) {
    back_with('danger', 'Please make sure passwords match', 'register.php');
}

//check unique email/username
$sql = "SELECT 1 FROM users WHERE email = ? OR username = ? LIMIT 1";
if (! $stmt = mysqli_prepare($conn, $sql)) {
    back_with('danger', 'Database error: prepare', 'register.php');
}
mysqli_stmt_bind_param($stmt, 'ss', $email, $username);
mysqli_stmt_execute($stmt);
mysqli_stmt_store_result($stmt);
if (mysqli_stmt_num_rows($stmt) > 0) {
    back_with('danger', 'That email or username is already in use.', 'register.php');
}
mysqli_stmt_close($stmt);

//php encrypt password
$hashed = password_hash($password, PASSWORD_DEFAULT);
if ($hashed === false) {
    back_with('danger', 'Error hashing password', 'register.php');
}

//insert user into database
$sql = "INSERT INTO users (username, email, password, bio) VALUES (?, ?, ?, ?)";
if (! $stmt = mysqli_prepare($conn, $sql)) {
    back_with('danger', 'Database error: prepare insert', 'register.php');
}
mysqli_stmt_bind_param($stmt, 'ssss', $username, $email, $hashed, $bio);
if (! mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    back_with('danger', 'Error registering user.', 'register.php');
}
mysqli_stmt_close($stmt);
back_with('success', 'Successfully registered! You may now log in.', 'login.php');
