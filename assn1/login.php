<?php
// Starts the session so we can remember a logged in user
session_start();

// Sets the company name used across this page
$company = 'Red Horizon Tours';

// Default message to show when login fails
$loginError = '';

// Handles the form submission when the user clicks Log In
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  // Loads the shared database connection
  require 'db.php';

  // Reads the userid and password from the submitted form
  $userid   = isset($_POST['userid']) ? trim((string)$_POST['userid']) : '';
  $password = isset($_POST['password']) ? (string)$_POST['password'] : '';

  // Makes sure both fields were filled in
  if ($userid !== '' && $password !== '') {

    // Looks up the matching employee row in the database
    // Change column names here if your employees table uses different names
    $stmt = $pdo->prepare('SELECT userid, password FROM employees WHERE userid = ? LIMIT 1');
    $stmt->execute([$userid]);
    $row = $stmt->fetch();

    // Verifies that a row exists and that the password matches
    // If you stored hashed passwords, replace this comparison with password_verify
    if ($row && $password === $row['password']) {

      // Marks the user as logged in for the current session
      $_SESSION['logged_in'] = true;
      $_SESSION['userid']    = $row['userid'];

      // Redirects the user to the employee intranet page
      header('Location: intranet.php');
      exit;
    } else {

      // Sets an error when the userid or password is incorrect
      $loginError = 'User id or password is not correct.';
    }
  } else {

    // Sets an error if either field was left empty
    $loginError = 'Please enter both a user id and a password.';
  }
}
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Sets character encoding so all text displays correctly -->
  <meta charset="utf-8">

  <!-- Ensures the layout scales correctly on different devices -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Sets the browser tab title -->
  <title><?php echo $company; ?> — Employee Login</title>

  <!-- Loads the shared stylesheet -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <!-- Includes the navigation menu -->
  <?php include 'menu.php'; ?>

  <!-- Main centered content area -->
  <main class="container">

    <!-- Card that wraps the login form -->
    <section class="card">

      <!-- Page title -->
      <h1>Employee Login</h1>

      <!-- Short instructions for the user -->
      <p class="lead">
        Sign in to reach the crew intranet for <?php echo $company; ?>.
      </p>

      <!-- Shows a message if the user was redirected here after trying to open the intranet page -->
      <?php if (isset($_GET['denied'])): ?>
        <div class="alert">
          Please log in before visiting the employee intranet.
        </div>
      <?php endif; ?>

      <!-- Shows any login error message set by the PHP code above -->
      <?php if ($loginError !== ''): ?>
        <div class="alert">
          <?php echo htmlspecialchars($loginError); ?>
        </div>
      <?php endif; ?>

      <!-- Login form that posts back to this same page -->
      <form id="loginForm" action="login.php" method="post" novalidate>

        <!-- Uses the same grid layout as other forms -->
        <div class="form-grid">

          <!-- User id field -->
          <div>
            <label for="userid">User Id</label>
            <input id="userid" name="userid" type="text"
                   required autocomplete="username" placeholder="crew123">
            <small class="error" id="err-userid"></small>
          </div>

          <!-- Password field -->
          <div>
            <label for="password">Password</label>
            <input id="password" name="password" type="password"
                   required autocomplete="current-password" placeholder="Mission passcode">
            <small class="error" id="err-password"></small>
          </div>

          <!-- Submit button -->
          <div>
            <button class="button" type="submit">Log In</button>
          </div>

        </div>
      </form>

      <!-- Small note with help text -->
      <p class="auth-note">
        Trouble signing in. Contact mission control to reset your access.
      </p>
    </section>
  </main>

  <!-- Footer that matches the rest of the site -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>

  <!-- Loads shared JavaScript which will also validate this form -->
  <script src="script.js" defer></script>
</body>
</html>