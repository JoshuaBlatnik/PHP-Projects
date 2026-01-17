<?php

// Start or resume the current user session.
session_start();

// Include the database helper file for database access.
require_once __DIR__ . "/includes/db.php";

// Open a database connection.
$conn = gucad_db();

// Define a helper function to safely read and trim POST values.
function v($k)
{
  // Return the trimmed POST value if it exists, otherwise return an empty string.
  return isset($_POST[$k]) ? trim((string)$_POST[$k]) : "";
}

// Initialize a message variable for user feedback.
$msg = "";

// Handle form submission requests.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Read and trim the submitted username or email.
  $login = v("login");

  // Read the submitted password.
  $password = v("password");

  // Validate that both fields were provided.
  if ($login === "" || $password === "") {

    // Set an error message if any field is missing.
    $msg = "Fill in all fields.";

  } else {

    // Prepare a query to find a user by username or email.
    $stmt = $conn->prepare("SELECT id, username, pass_hash, user_key FROM users WHERE username = ? OR email = ? LIMIT 1");

    // Bind the login value to both username and email parameters.
    $stmt->bind_param("ss", $login, $login);

    // Execute the query.
    $stmt->execute();

    // Get the result set from the query.
    $res = $stmt->get_result();

    // Fetch the matching user row if it exists.
    $row = $res ? $res->fetch_assoc() : null;

    // Handle an invalid username or email.
    if (!$row) {

      // Set a generic error message.
      $msg = "Invalid login.";

    } else {

      // Verify the submitted password against the stored hash.
      $pass_ok = password_verify($password, $row["pass_hash"]);

      // Handle an incorrect password.
      if (!$pass_ok) {

        // Set a generic error message.
        $msg = "Invalid login.";

      } else {

        // Store the user ID in the session.
        $_SESSION["user_id"] = (int)$row["id"];

        // Store the username in the session.
        $_SESSION["username"] = (string)$row["username"];

        // Store the user key in the session.
        $_SESSION["user_key"] = (string)$row["user_key"];

        // Redirect the user to the civilian dashboard page.
        header("Location: civilian.php");

        // Stop script execution after redirect.
        exit;
      }
    }
  }
}
?>

<!doctype html>
<html lang="en">
<head>
  <!-- Define the document character encoding. -->
  <meta charset="utf-8">

  <!-- Configure responsive scaling for mobile devices. -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Set the page title shown in the browser tab. -->
  <title>GU CAD Login</title>

  <!-- Load the authentication page stylesheet. -->
  <link rel="stylesheet" href="styles/auth.css">
</head>
<body>

  <div class="auth_wrap">
    <div class="auth_card">

      <!-- Display the form title. -->
      <div class="auth_title">Login</div>

      <!-- Show an error message if one exists. -->
      <?php if ($msg !== ""): ?>
        <div class="auth_msg"><?php echo htmlspecialchars($msg, ENT_QUOTES, "UTF-8"); ?></div>
      <?php endif; ?>

      <!-- Login form that submits data using POST. -->
      <form method="post" autocomplete="off">

        <!-- Username or email input label. -->
        <div class="auth_label">Username or email</div>

        <!-- Username or email input field with preserved value on error. -->
        <input class="auth_input" name="login" type="text" value="<?php echo htmlspecialchars(v("login"), ENT_QUOTES, "UTF-8"); ?>">

        <!-- Password input label. -->
        <div class="auth_label">Password</div>

        <!-- Password input field. -->
        <input class="auth_input" name="password" type="password">

        <!-- Submit button for login. -->
        <button class="auth_btn" type="submit">Login</button>
      </form>

      <!-- Link to navigate to the signup page. -->
      <div class="auth_linkrow">
        <a href="signup.php">Create account</a>
      </div>

    </div>
  </div>

</body>
</html>