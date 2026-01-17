<?php

// Start or resume the current user session.
session_start();

// Clear all session variables.
$_SESSION = [];

// Destroy the session data on the server.
session_destroy();

// Redirect the user back to the login page.
header("Location: login.php");

// Stop script execution after redirect.
exit;