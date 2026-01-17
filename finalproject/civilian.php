<?php

// Include the authentication guard to block access for users who are not logged in.
require_once __DIR__ . "/includes/auth_guard.php";

// Store the company name used in the page title and branding.
$company = "Garcia Underground CAD";

// Define a helper function that safely escapes output for HTML.
function esc($v)
{
  // Convert the value to a string and escape special characters to prevent XSS.
  return htmlspecialchars((string)$v, ENT_QUOTES, "UTF-8");
}
?>

<!doctype html>
<html lang="en">
<head>
  <!-- Define the document character encoding. -->
  <meta charset="utf-8">

  <!-- Make the page scale correctly on mobile devices. -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Set the browser tab title using the escaped company name. -->
  <title><?php echo esc($company); ?> Civilian</title>

  <!-- Load the civilian page stylesheet. -->
  <link rel="stylesheet" href="styles/civilian.css">

  <!-- Load jQuery from the CDN. -->
  <script src="https://code.jquery.com/jquery.min.js"></script>

  <script>
    // Initialize the global character list as an empty array.
    window.GU_CHARACTERS = [];
  </script>

  <script>
    // Store the current user's key in a global variable for JavaScript to use.
    window.GU_USER_KEY = "<?php echo htmlspecialchars($_SESSION["user_key"], ENT_QUOTES, "UTF-8"); ?>";
  </script>

  <!-- Load the civilian JavaScript file with a cache busting query string. -->
  <script src="js/civilian.js?v=<?php echo time(); ?>"></script>
</head>

<body>

  <?php include "includes/header.php"; ?>

  <main class="page">
    <!-- Provide a container where the character menu HTML can be injected. -->
    <div id="menuArea"></div>
  </main>

  <!-- Display the page footer text. -->
  <footer class="footer">Garcia Underground CAD © 2025</footer>

</body>
</html>