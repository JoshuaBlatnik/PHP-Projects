<?php
// Start a session if one is not already active.
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}
?>

<!-- Top navigation bar container -->
<div class="topbar">

  <!-- Application brand and title -->
  <div class="brand">
    GARCIA UNDERGROUND <span class="brandRed">CAD</span>
  </div>

  <!-- Right side controls inside the top bar -->
  <div class="topControls">

    <!-- Displays the currently selected character -->
    <div id="selectedCharacterTab" class="characterHeader">
      <span id="selectedCharacterName">Selected Character</span>
    </div>

    <!-- Button to open the saved characters menu -->
    <button id="btnCharacters" type="button" class="btn teal">
      SAVED CHARACTERS
    </button>

    <!-- Button to open the create new character modal -->
    <button id="btnCreate" type="button" class="btn orange">
      NEW CHARACTER
    </button>

    <!-- Placeholder button for records functionality -->
    <button type="button" class="btn blue">
      RECORDS
    </button>

    <!-- Placeholder button for DMV functionality -->
    <button type="button" class="btn orange">
      DMV
    </button>

    <!-- Flexible spacer to push user info to the right -->
    <div class="topSpacer"></div>

    <!-- User information and logout section -->
    <div class="userBlock">

      <!-- Displays the logged in username -->
      <div class="userTag">
        <?php
          // Safely output the username from the session.
          echo htmlspecialchars($_SESSION["username"] ?? "", ENT_QUOTES, "UTF-8");
        ?>
      </div>

      <!-- Logout button that ends the user session -->
      <a href="logout.php" class="btn redBtn">
        LOGOUT
      </a>

    </div>
  </div>
</div>