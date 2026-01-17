<?php
// Starts the session so we can read the login flag
session_start();

// Sets the company name used for titles and headings
$company = 'Red Horizon Tours';

// If the flag is missing or false the user is not logged in
if (empty($_SESSION['logged_in'])) {

  // Redirects to the login page with a query string that we use for a message
  header('Location: login.php?denied=1');
  exit;
}

// Reads the userid from the session for a simple greeting
$userid = isset($_SESSION['userid']) ? $_SESSION['userid'] : 'Crew member';
?>
<!doctype html>
<html lang="en">

<head>
  <!-- Standard meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Browser tab title -->
  <title><?php echo $company; ?> — Crew Intranet</title>

  <!-- Shared stylesheet -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <!-- Navigation menu -->
  <?php include 'menu.php'; ?>

  <!-- Main centered layout -->
  <main class="container">

    <!-- Card with intranet content -->
    <section class="card">

      <!-- Personalized greeting -->
      <h1>Welcome back, <?php echo htmlspecialchars($userid); ?></h1>

      <p class="lead">
        This secure crew intranet shows quick mission stats and internal forms
        for the <?php echo $company; ?> team.
      </p>

      <!-- Simple mission stats section (static text is fine for this assignment) -->
      <h2>Mission Snapshot</h2>
      <ul class="trip-steps">
        <li>Next Mars passenger flight: on schedule.</li>
        <li>All four spacecraft cleared by engineering.</li>
        <li>Launch window weather: stable.</li>
      </ul>

      <!-- HR and safety links for employees -->
      <h2>HR And Safety Forms</h2>
      <ul class="trip-steps">
        <li><a href="#">Crew Code Of Conduct</a></li>
        <li><a href="#">Zero Gravity Safety Refresher</a></li>
        <li><a href="#">Liability Waiver For Unauthorized Planet Hopping</a></li>
      </ul>

      <p style="margin-top:16px;">
        <a class="button button-secondary" href="logout.php">Log Out</a>
      </p>

    </section>
  </main>

  <!-- Shared footer -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>
</body>
</html>