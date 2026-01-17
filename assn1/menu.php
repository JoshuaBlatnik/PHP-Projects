<?php
  // Checks if the $company variable has not been created yet
  if (!isset($company)) {

    // Sets a default company name to avoid undefined variable errors
    $company = 'Red Horizon Tours';
  }
?>
<!-- Begins the navigation bar element -->
<nav>

  <!-- Wraps the navigation content for layout and alignment -->
  <div class="inner">

    <!-- Contains all navigation links shown to the user -->
        <div class="links">

          <!-- Link to the home page -->
          <a href="home.php">Home</a>

          <!-- Link to the pilot application page -->
          <a href="apply.php">Pilot Application</a>

          <!-- Link to the countdown page for the next Mars trip -->
          <a href="next-trip.php">Next Mars Trip</a>

          <!-- Link to the employee login page -->
          <a href="login.php">Employee Login</a>
        </div>

  </div>

</nav>