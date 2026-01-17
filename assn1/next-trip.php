<?php 
  // Creates a variable that stores the company name
  $company = 'Red Horizon Tours';

  // Creates a DateTime object representing the next Mars trip departure time
  // In this case the launch is set to 10 days from now at 9 AM
  $nextTrip = new DateTime('+10 days 09:00');
?>
<!-- Declares this document as HTML5 -->
<!doctype html>

<!-- Opens the HTML element and sets the page language to English -->
<html lang="en">

<head>
  <!-- Sets the character encoding for proper text rendering -->
  <meta charset="utf-8">

  <!-- Ensures responsive scaling on all screen sizes -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Sets the browser tab title dynamically using the company name -->
  <title><?php echo $company; ?> — Next Mars Trip</title>

  <!-- Links the main stylesheet for consistent site styling -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <!-- Includes the shared navigation menu -->
  <?php include 'menu.php'; ?>

  <!-- Opens the main centered content container -->
  <main class="container">

    <!-- Card styled section containing the trip information -->
    <section class="card">

      <!-- Main heading for the page -->
      <h1>Next Mars Departure</h1>

      <!-- Lead paragraph introducing the purpose of the page -->
      <p class="lead">
        This page tracks the next passenger launch from Earth to Mars in real time.
      </p>

      <!-- Layout wrapper that divides the launch information and countdown -->
      <div class="trip-layout">

        <!-- Block showing scheduled launch details -->
        <div class="trip-block">
          <h2>Scheduled Launch</h2>

          <!-- Displays the formatted launch date -->
          <p class="trip-date">
            <?php echo $nextTrip->format('l, F j, Y'); ?>
          </p>

          <!-- Displays the launch time in a readable format -->
          <p class="trip-time">
            <?php echo $nextTrip->format('g:i A'); ?> launch facility time
          </p>

          <!-- Extra informational note for users -->
          <p class="trip-note">
            Boarding begins one hour before launch. Please arrive early for check in.
          </p>
        </div>

        <!-- Block containing the countdown and status updates -->
        <div class="trip-block">
          <h2>Countdown And Status</h2>

          <!-- Panel that stores the launch timestamp for JavaScript -->
          <div id="tripPanel" data-launch="<?php echo $nextTrip->format('c'); ?>">

            <!-- Element where the countdown timer will appear -->
            <p id="tripTime" class="countdown-main"></p>

            <!-- Element where the status message will appear -->
            <p id="tripMessage" class="countdown-note"></p>
          </div>

          <!-- List showing recommended preparation steps -->
          <ul class="trip-steps">
            <li>Confirm your seat and travel documents.</li>
            <li>Review safety and medical guidance from your crew lead.</li>
            <li>Pack your mission gear and personal items.</li>
            <li>Plan arrival at the launch facility well before boarding.</li>
          </ul>
        </div>

      </div>
    </section>
  </main>

  <!-- Footer that shows the current year and company name -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>

  <!-- Loads the global JavaScript file -->
  <script src="script.js" defer></script>

  <!-- Inline script to power the live countdown timer -->
  <script>
    // Waits until the document is fully loaded before running
    document.addEventListener('DOMContentLoaded', () => {

      // Gets the countdown panel from the page
      const tripPanel = document.getElementById('tripPanel');

      // Stops if the panel does not exist
      if (!tripPanel) return;

      // Reads the launch timestamp stored in the data attribute
      const launchStr = tripPanel.dataset.launch;

      // Converts the timestamp string into a Date object
      const launchTime = new Date(launchStr);

      // Gets the countdown and message elements from the page
      const timeEl = document.getElementById('tripTime');
      const msgEl = document.getElementById('tripMessage');

      // Function that updates the countdown every second
      const updateTripClock = () => {

        // Gets the current time
        const now = new Date();

        // Calculates the time difference in milliseconds
        const diff = launchTime.getTime() - now.getTime();

        // If the launch time has passed, show final boarding message
        if (diff <= 0) {
          if (timeEl) timeEl.textContent = 'The next mission is now boarding.';
          if (msgEl) msgEl.textContent = 'Report to the launch bay.';
          return;
        }

        // Converts the time remaining into total seconds
        const totalSeconds = Math.floor(diff / 1000);

        // Breaks the time into days, hours, minutes, seconds
        const days = Math.floor(totalSeconds / 86400);
        const hours = Math.floor((totalSeconds % 86400) / 3600);
        const minutes = Math.floor((totalSeconds % 3600) / 60);
        const seconds = totalSeconds % 60;

        // Updates the countdown text with padded formatting
        if (timeEl) {
          timeEl.textContent =
            'Next trip leaves in ' + days + 'd ' +
            String(hours).padStart(2, '0') + 'h ' +
            String(minutes).padStart(2, '0') + 'm ' +
            String(seconds).padStart(2, '0') + 's';
        }

        // Chooses the correct status message depending on days left
        let msg = '';
        if (days < 1) {
          msg = 'Final checks in progress. Stay suited up.';
        } else if (days < 7) {
          msg = 'Pack your bags and confirm your checklist.';
        } else {
          msg = 'You have time to review training and get ready.';
        }

        // Updates the status message on the page
        if (msgEl) msgEl.textContent = msg;
      };

      // Runs the countdown immediately once
      updateTripClock();

      // Updates the countdown every second
      setInterval(updateTripClock, 1000);
    });
  </script>
</body>
</html>