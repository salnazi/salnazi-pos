<?php
/**
 * logout.php
 * Path: /11Project/JA_Projects/newpos/logout.php
 * Logic: Clears all session data and redirects to login.
 */

// Initialize the session
session_start();

// Unset all of the session variables
$_SESSION = array();

// If it's desired to kill the session, also delete the session cookie.
// This is a standard security practice to ensure the session is completely dead.
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Finally, destroy the session.
session_destroy();

// Redirect to login page or home page
// Since you may have a login.php, we'll try to go there, or fallback to index.php
header("Location: login.php");
exit();
?>