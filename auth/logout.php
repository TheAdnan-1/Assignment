<?php

session_start();

// Clear all session data
$_SESSION = array();

// If you want to kill the session cookie as well
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

session_destroy();

// Use './' to force it to look in the current folder (mywebsite/)
header("Location: index.php");
exit();
?>