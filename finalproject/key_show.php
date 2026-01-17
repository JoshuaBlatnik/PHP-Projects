<?php

// Start or resume the current user session.
session_start();

// Check that both the user ID and user key exist in the session.
if (!isset($_SESSION["user_id"]) || !isset($_SESSION["user_key"])) {

  // Redirect unauthenticated users to the login page.
  header("Location: login.php");

  // Stop script execution to prevent unauthorized access.
  exit;
}

// Read and cast the user key from the session.
$user_key = (string)$_SESSION["user_key"];
?>

<!doctype html>
<html lang="en">
<head>
  <!-- Define the document character encoding. -->
  <meta charset="utf-8">

  <!-- Configure responsive scaling for mobile devices. -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Set the page title shown in the browser tab. -->
  <title>Your login key</title>

  <!-- Load the authentication stylesheet. -->
  <link rel="stylesheet" href="styles/auth.css">
</head>
<body>

  <div class="auth_wrap">
    <div class="auth_card">

      <!-- Display the page title. -->
      <div class="auth_title">Save your login key</div>

      <!-- Display an informational message for the user. -->
      <div class="auth_msg">
        You will need this key every time you log in.
      </div>

      <!-- Display the user key in a styled container, safely escaped. -->
      <div class="key_box"><?php echo htmlspecialchars($user_key, ENT_QUOTES, "UTF-8"); ?></div>

      <!-- Provide a link to continue to the civilian dashboard. -->
      <div class="auth_linkrow">
        <a href="civilian.php">Continue to civilian</a>
      </div>

    </div>
  </div>

</body>
</html>