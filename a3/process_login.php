<?php
//process_login.php
require_once 'includes/flash.inc';
require_once 'includes/db_connect.inc';


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    back_with('danger', 'Invalid request.', 'register.php');
}

$username = trim($_POST['usernameEmail'] ?? '');
$email = trim($_POST['usernameEmail'] ?? '');
$password = ($_POST['password'] ?? '');

// Validate required fields
if ($username === '' || $email === '' || $password === '') {
    back_with('danger', 'Please fill in all required fields.', 'register.php');
}












