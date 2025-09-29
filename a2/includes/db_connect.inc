<?php
if ($_SERVER['SERVER_NAME'] == 'localhost') {
    $mysqli = @new mysqli("localhost", "root", "", "a2_local");
    if ($mysqli->connect_errno) {
    echo "Failed to connect: " . $mysqli->connect_error;
    exit;
}
$mysqli->set_charset("utf8mb4");
} else {
$mysqli = @new mysqli("talsprddb02.int.its.rmit.edu.au", "s3785382", "Saltlamp20?!", "s3785382");
if ($mysqli->connect_errno) {
    echo "Failed to connect: " . $mysqli->connect_error;
    exit;
}
$mysqli->set_charset("utf8mb4");
}
?>
