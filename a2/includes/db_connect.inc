<?php
// Development error reporting
error_reporting(E_ALL);
ini_set('display_errors', '1');

$server = $_SERVER['SERVER_NAME'] ?? 'localhost';

// Local DB server
if ($server == 'localhost') {
    $db_host = 'localhost';
    $db_user = 'root';
    $db_pass = '';
    $db_name = 'skillswap';
} else {
    // RMIT DB server
    $db_host = 'talsprddb02.int.its.rmit.edu.au';
    $db_user = 's3785382';
    $db_pass = 'Saltlamp20?!';
    $db_name = 's3785382';
    ini_set('display_errors', '0'); // Turn off errors for production
}

// procedural mysqli_connect
$mysqli = mysqli_connect($db_host, $db_user, $db_pass, $db_name);

// Connection check
if (mysqli_connect_errno()) {
    // Helpful message in development — change for production
    echo 'Database connection failed: ' . mysqli_connect_error();
    exit;
}

// Ensure UTF8MB4
if (!mysqli_set_charset($mysqli, 'utf8mb4')) {
    echo 'Error loading character set utf8mb4: ' . mysqli_error($mysqli);
    exit;
}
?>
