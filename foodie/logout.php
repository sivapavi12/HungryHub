<?php
session_start();

// Unset session variables
$_SESSION = [];

// Destroy session
session_destroy();

// Delete remember me cookie
setcookie(
    "remember_user",
    "",
    time() - 3600,
    "/"
);

// Remove session cookie
if (ini_get('session.use_cookies')) {

    $params = session_get_cookie_params();

    setcookie(
        session_name(),
        '',
        time() - 42000,
        $params['path'],
        $params['domain'],
        $params['secure'],
        $params['httponly']
    );
}

// Prevent caching
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Pragma: no-cache");

// Redirect
header("Location: login.php");
exit;
?>
