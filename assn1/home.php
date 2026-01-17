<?php 
  // Creates a PHP variable named $company and sets the value to the company name
  $company = 'Red Horizon Tours';
?>
<!-- Declares the document as an HTML5 document -->
<!doctype html>

<!-- Opens the HTML element and sets the language to English -->
<html lang="en">

<head>
  <!-- Sets the default character encoding to UTF 8 -->
  <meta charset="utf-8">

  <!-- Ensures the layout scales correctly on all screen sizes -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Sets the browser tab title and displays the company name dynamically -->
  <title><?php echo $company; ?> — Home</title>

  <!-- Links the external stylesheet for global site styling -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>
  <!-- Includes the navigation menu from an external PHP file -->
  <?php include 'menu.php'; ?>

  <!-- Wraps the main hero image at the top of the page -->
  <figure class="hero">
    <!-- Displays the Mars image and assigns a CSS class for styling -->
    <img src="mars.png" alt="Mars" class="hero-img">
  </figure>

  <!-- Opens the main layout container that centers the page content -->
  <main class="container">

    <!-- Creates a card element for the welcome message -->
    <section class="card welcome">

      <!-- Displays the main welcome heading using the company name dynamically -->
      <h1>Welcome To <?php echo $company; ?></h1>

      <!-- Introduces the company mission in a styled lead paragraph -->
      <p class="lead">
        We plan safe and inspiring trips to Mars. Our team trains pilots, supports crews, and designs smooth travel from lift off to landing. 
        If you love space and you have skill in the cockpit, we would like to hear from you.
      </p>

      <!-- Brief text prompting users to submit an application -->
      <p>Ready to help fly the next mission. Start your pilot application now.</p>

      <!-- Button styled link that takes the user to the pilot application page -->
      <p><a class="button" href="apply.php">Apply</a></p>
    </section>

  </main>

  <!-- Displays the footer with the current year and company name -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>
</body>

</html>