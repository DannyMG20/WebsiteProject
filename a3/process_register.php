<?php
//process_register.php
if (session_status() === PHP_SESSION_NONE) session_start();
include("includes/db_connect.inc");

// function to call when redirecting back to register.php with message
function back_with(string $type, string $msg): void {
  $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
  header('Location: register.php');
  exit;
}

if (!isset($_POST['submit'])) {
  back_with('danger', 'Invalid form submission.');
}

$username = trim($_POST['username'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');
$match = trim($_POST['match'] ?? '');
$bio = trim($_POST['bio'] ?? '');

// Validate required fields
if ($username === '' || $email === '' || $password === '' || $match === '' || $bio === '') {
  back_with('danger', 'Please fill in all required fields.');
}

//valid email
$validEmail = '^[\w._%+-]+@[\w.-]+\.[A-Za-z]{2,6}$';
if (!preg_match($validEmail, $email)) {
    back_with('danger', 'Please enter a valid email');
}

//passwords match
if ($match === $password) {
    back_with('danger', 'Please make sure passwords match');
}

$sql = "INSERT INTO users (username, email, password, bio) VALUES (?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if(!$stmt) {
    back_with('danger', 'Database error');
}

mysqli_stmt_bind_param($stmt, 'ssss', $username, $email, $password, $bio);
if (!mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    back_with('danger', 'Error registering user.');
}

$new_id = mysqli_insert_id($conn);
mysqli_stmt_close($stmt);

