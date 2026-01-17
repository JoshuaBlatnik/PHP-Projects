<?php
// Starts the session so it can be cleared
session_start();

// Removes all session variables
$_SESSION = [];

// Destroys the session cookie on the browser
if (ini_get('session.use_cookies')) {
  $params = session_get_cookie_params();
  setcookie(session_name(), '', time() - 42000,
    $params['path'], $params['domain'], $params['secure'], $params['httponly']
  );
}

// Fully ends the session
session_destroy();

// Sends the user back to the home page
header('Location: home.php');
exit;