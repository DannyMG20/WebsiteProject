<?php
    //check if local or production server for error reporting
    $server = $_SERVER['SERVER_NAME'] ?? 'localhost';
    if ($server === 'localhost') {
        ini_set('display_errors', 1);
        error_reporting(E_ALL);
    } else {
        ini_set('display_errors', 0);
    }
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $page_title ?></title>
    <meta name="author" content="Danial Gibson">
    <link rel="icon" href="images/favicon.ico" type="image/x-icon">
    <!-- Latest compiled and minified CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Latest compiled JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Libre+Baskerville:wght@700&family=Ysabeau+SC:wght@1..1000&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="assets/css/styles.css">
</head>

<body>
  <?php if (! empty($_SESSION['flash']) && ($show_flash_in_header ?? false)): ?>
  <?php $f = $_SESSION['flash'];unset($_SESSION['flash']); ?>
  <div class="container mt-3">
    <div class="alert alert-<?php echo htmlspecialchars($f['type'] ?? 'info') ?>  alert-dismissible fade show" role="alert">
      <?php echo htmlspecialchars($f['message'] ?? '') ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
  </div>
  <?php endif; ?>
