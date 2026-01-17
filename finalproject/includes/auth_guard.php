<?php

// Start or resume the current user session
session_start();

// Check if the user ID is not set in the session
if (!isset($_SESSION["user_id"])) {

  // Redirect the user to the login page
  header("Location: login.php");

  // Stop script execution to prevent further access
  exit;
}