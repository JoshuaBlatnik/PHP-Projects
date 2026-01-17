<?php
  // Defines a helper function named val that safely returns a POST value
  function val($key) {

    // Checks if the POST key exists, trims whitespace, converts to string, escapes HTML, otherwise returns an empty string
    return isset($_POST[$key]) ? htmlspecialchars(trim((string)$_POST[$key])) : '';
  }

  // Creates a variable that stores the company name
  $company = 'Red Horizon Tours';
?>
<!-- Declares this page as an HTML5 document -->
<!doctype html>

<!-- Opens the HTML document and sets the language to English -->
<html lang="en">

<head>
  <!-- Sets character encoding so all text displays properly -->
  <meta charset="utf-8">

  <!-- Ensures the layout scales correctly on different devices -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Sets the browser tab title and includes the company name dynamically -->
  <title><?php echo $company; ?> — Application Received</title>

  <!-- Loads the site wide stylesheet -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <!-- Inserts the site navigation from the external menu file -->
  <?php include 'menu.php'; ?>

  <!-- Main content container that centers the application details -->
  <main class="container">

    <!-- Creates a card style section for the confirmation display -->
    <section class="card">

      <!-- Displays the success message with styled checkmark icon -->
      <h1 class="ok-title"><span class="ok-mark" aria-hidden="true">✔</span> Application received</h1>

      <!-- Confirmation message to inform the user their submission is stored -->
      <p class="lead">Thank you for applying. We have recorded your information below.</p>

      <!-- Table displaying all submitted form fields -->
      <table>

        <!-- Table row for the user’s full name -->
        <tr><th>Full name</th><td><?php echo val('fullName'); ?></td></tr>

        <!-- Table row for email -->
        <tr><th>Email</th><td><?php echo val('email'); ?></td></tr>

        <!-- Table row for age -->
        <tr><th>Age</th><td><?php echo val('age'); ?></td></tr>

        <!-- Table row for total flight hours -->
        <tr><th>Total flight hours</th><td><?php echo val('hours'); ?></td></tr>

        <!-- Table row for pilot license ID -->
        <tr><th>Pilot license ID</th><td><?php echo val('licenseId'); ?></td></tr>

        <!-- Table row for earliest start date -->
        <tr><th>Earliest start date</th><td><?php echo val('startDate'); ?></td></tr>

        <!-- Table row for favorite planet -->
        <tr><th>Favorite planet</th><td><?php echo val('planet'); ?></td></tr>

        <!-- Table row for mission role -->
        <tr><th>Preferred mission role</th><td><?php echo val('role'); ?></td></tr>

        <!-- Table row for the applicant’s written answer -->
        <tr><th>Your answer</th><td><?php echo val('trivia'); ?></td></tr>
      </table>

      <!-- Buttons for navigating back to the form or home page -->
      <p>
        <!-- Takes user back to the application form -->
        <a class="button" href="apply.php">Back</a>

        <!-- Returns user to homepage -->
        <a class="button button-secondary" href="home.php">Return Home</a>
      </p>
    </section>

  </main>

  <!-- Footer with the current year and dynamic company name -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>

</body>
</html>