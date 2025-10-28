<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

//set flash message and redirect
function back_with(string $type, string $msg, ?string $redirect = null): void
{
    $_SESSION['flash'] = ['type' => $type, 'message' => $msg];
    header('Location: ' . ($redirect ?? $_SERVER['HTTP_REFERER'] ?? 'index.php'));
    exit;
}
function flash_show(): void
{
    if (! empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        echo '<div class="alert alert-' . htmlspecialchars($f['type']) . ' fade show" role="alert">' . htmlspecialchars($f['message']) . '</div>';
    }
}
