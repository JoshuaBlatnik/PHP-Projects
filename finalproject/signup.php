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

// Define a function that generates a secure random user key.
function make_user_key()
{
  // Generate a 32 character hexadecimal string using cryptographically secure bytes.
  return bin2hex(random_bytes(16));
}

// Initialize a message variable for user feedback.
$msg = "";

// Handle form submission requests.
if ($_SERVER["REQUEST_METHOD"] === "POST") {

  // Read and trim the submitted username.
  $username = v("username");

  // Read and trim the submitted email address.
  $email = v("email");

  // Read the submitted password.
  $password = v("password");

  // Read and trim the submitted access key.
  $access_key = v("access_key");

  // Validate that all required fields are filled in.
  if ($username === "" || $email === "" || $password === "" || $access_key === "") {

    // Set an error message if any field is missing.
    $msg = "Fill in all fields.";

  } else {

    // Prepare a query to validate the access key.
    $stmt = $conn->prepare("SELECT id FROM access_keys WHERE key_value = ? AND is_active = 1 LIMIT 1");

    // Bind the access key parameter to the prepared statement.
    $stmt->bind_param("s", $access_key);

    // Execute the query.
    $stmt->execute();

    // Get the result set from the query.
    $res = $stmt->get_result();

    // Fetch the matching row if it exists.
    $row = $res ? $res->fetch_assoc() : null;

    // Handle an invalid or inactive access key.
    if (!$row) {

      // Set an error message for an invalid access key.
      $msg = "Invalid access key.";

    } else {

      // Hash the password using the default secure algorithm.
      $pass_hash = password_hash($password, PASSWORD_DEFAULT);

      // Generate a unique user key for the new account.
      $user_key = make_user_key();

      // Prepare an insert query for the new user record.
      $stmt2 = $conn->prepare("INSERT INTO users (username, email, pass_hash, user_key) VALUES (?,?,?,?)");

      // Bind user data to the insert statement.
      $stmt2->bind_param("ssss", $username, $email, $pass_hash, $user_key);

      // Attempt to execute the insert statement.
      if (!$stmt2->execute()) {

        // Set an error message if the username or email already exists.
        $msg = "That username or email already exists.";

      } else {

        // Store the new user ID in the session.
        $_SESSION["user_id"] = $stmt2->insert_id;

        // Store the username in the session.
        $_SESSION["username"] = $username;

        // Store the user key in the session.
        $_SESSION["user_key"] = $user_key;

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
  <title>GU CAD Signup</title>

  <!-- Load the authentication page stylesheet. -->
  <link rel="stylesheet" href="styles/auth.css">
</head>
<body>

  <div class="auth_wrap">
    <div class="auth_card">

      <!-- Display the form title. -->
      <div class="auth_title">Create account</div>

      <!-- Show an error message if one exists. -->
      <?php if ($msg !== ""): ?>
        <div class="auth_msg"><?php echo htmlspecialchars($msg, ENT_QUOTES, "UTF-8"); ?></div>
      <?php endif; ?>

      <!-- Signup form that submits data using POST. -->
      <form method="post" autocomplete="off">

        <!-- Username input label. -->
        <div class="auth_label">Username</div>

        <!-- Username input field with preserved value on error. -->
        <input class="auth_input" name="username" type="text" value="<?php echo htmlspecialchars(v("username"), ENT_QUOTES, "UTF-8"); ?>">

        <!-- Email input label. -->
        <div class="auth_label">Email</div>

        <!-- Email input field with preserved value on error. -->
        <input class="auth_input" name="email" type="email" value="<?php echo htmlspecialchars(v("email"), ENT_QUOTES, "UTF-8"); ?>">

        <!-- Password input label. -->
        <div class="auth_label">Password</div>

        <!-- Password input field. -->
        <input class="auth_input" name="password" type="password">

        <!-- Access key input label. -->
        <div class="auth_label">Access key</div>

        <!-- Access key input field with placeholder text. -->
        <input class="auth_input" name="access_key" type="text" placeholder="gucadcivilian">

        <!-- Submit button for account creation. -->
        <button class="auth_btn" type="submit">Create</button>
      </form>

      <!-- Link to navigate to the login page. -->
      <div class="auth_linkrow">
        <a href="login.php">Go to login</a>
      </div>

    </div>
  </div>

</body>
</html>