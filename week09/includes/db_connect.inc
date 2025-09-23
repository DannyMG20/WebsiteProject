<?php
$mysqli = @new mysqli("talsprddb02.int.its.rmit.edu.au", "s3785382", "Saltlamp20?!", "destination");
if ($mysqli->connect_errno) {
    echo "Failed to connect: " . $mysqli->connect_error;
    exit;
}
$mysqli->set_charset("utf8mb4");
?>
