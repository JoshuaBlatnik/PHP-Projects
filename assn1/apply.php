<?php 
  // Creates a PHP variable named $company and assigns the company name
  $company = 'Red Horizon Tours';
?>
<!-- Declares this document as HTML5 -->
<!doctype html>

<!-- Opens the HTML document and sets the language to English -->
<html lang="en">

<head>
  <!-- Sets the character encoding to UTF 8 for proper text rendering -->
  <meta charset="utf-8">

  <!-- Ensures the website scales properly across different devices -->
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Sets the browser tab title and includes the company name dynamically -->
  <title><?php echo $company; ?> — Pilot Application</title>

  <!-- Links the CSS file that styles the entire website -->
  <link rel="stylesheet" href="styles.css">
</head>

<body>

  <!-- Loads the navigation menu from an external PHP file -->
  <?php include 'menu.php'; ?>

  <!-- Wraps the main centered content of the page -->
  <main class="container">

    <!-- Creates a card section containing the application form -->
    <section class="card">

      <!-- Displays the section heading -->
      <h1>Pilot Application</h1>

      <!-- Short lead paragraph explaining instructions -->
      <p class="lead">Please complete every required field.</p>

      <!-- Starts the application form that submits data to confirm.php using POST -->
      <form id="pilotForm" action="confirm.php" method="post" novalidate>

        <!-- Defines a grid layout for the form fields -->
        <div class="form-grid">

          <!-- Full name input field -->
          <div>
            <!-- Label for the full name input -->
            <label for="fullName">Full Name</label>

            <!-- Text input for user's full name with validation rules -->
            <input id="fullName" name="fullName" type="text" required minlength="2" placeholder="John Doe" autocomplete="name">

            <!-- Placeholder for error message -->
            <small class="error" id="err-fullName"></small>
          </div>

          <!-- Email input field -->
          <div>
            <!-- Label for the email input -->
            <label for="email">Email</label>

            <!-- Email input with built in browser validation -->
            <input id="email" name="email" type="email" required placeholder="john@example.com" autocomplete="email">

            <!-- Placeholder for email errors -->
            <small class="error" id="err-email"></small>
          </div>

          <!-- Age input field -->
          <div>
            <!-- Label for user age -->
            <label for="age">Age</label>

            <!-- Number input with required age limits -->
            <input id="age" name="age" type="number" required min="21" max="65" placeholder="25" inputmode="numeric">

            <!-- Placeholder for age errors -->
            <small class="error" id="err-age"></small>
          </div>

          <!-- Flight hours input field -->
          <div>
            <!-- Label for total flight hours -->
            <label for="hours">Total Flight Hours</label>

            <!-- Number input requiring 500 or more flight hours -->
            <input id="hours" name="hours" type="number" required min="500" max="20000" step="1" placeholder="1200" inputmode="numeric">

            <!-- Placeholder for hours errors -->
            <small class="error" id="err-hours"></small>
          </div>

          <!-- Pilot license ID input field -->
          <div>
            <!-- Label for license ID -->
            <label for="licenseId">Pilot License ID</label>

            <!-- Text input requiring pattern MP###### -->
            <input id="licenseId" name="licenseId" type="text" required pattern="^MP\d{6}$" placeholder="MP123456">

            <!-- Placeholder for license ID errors -->
            <small class="error" id="err-licenseId"></small>
          </div>

          <!-- Start date input field -->
          <div>
            <!-- Label for earliest available start date -->
            <label for="startDate">Earliest Start Date</label>

            <!-- Calendar date picker input -->
            <input id="startDate" name="startDate" type="date" required>

            <!-- Placeholder for date errors -->
            <small class="error" id="err-startDate"></small>
          </div>

          <!-- Favorite planet dropdown -->
          <div>
            <!-- Label for favorite planet -->
            <label for="planet">Favorite Planet</label>

            <!-- Dropdown list with multiple options -->
            <select id="planet" name="planet" required>
              <option value="">Select One</option>
              <option>Mars</option>
              <option>Earth</option>
              <option>Jupiter</option>
              <option>Saturn</option>
              <option>Venus</option>
              <option>Neptune</option>
            </select>

            <!-- Placeholder for dropdown validation errors -->
            <small class="error" id="err-planet"></small>
          </div>

          <!-- Mission role selection using radio buttons -->
          <fieldset class="card radio-group">
            <!-- Title for the radio group -->
            <legend>Preferred Mission Role</legend>

            <!-- Radio option: Commander -->
            <label class="radio-item"><input type="radio" name="role" value="Commander" required> <span>Commander</span></label>

            <!-- Radio option: Pilot -->
            <label class="radio-item"><input type="radio" name="role" value="Pilot"> <span>Pilot</span></label>

            <!-- Radio option: Flight Engineer -->
            <label class="radio-item"><input type="radio" name="role" value="Flight Engineer"> <span>Flight Engineer</span></label>

            <!-- Placeholder for role selection errors -->
            <small class="error" id="err-role"></small>
          </fieldset>

          <!-- Textarea for applicant written response -->
          <div>
            <!-- Label for the writing prompt -->
            <label for="trivia">Tell Us Why You Like Mars</label>

            <!-- Text area requiring at least fifty words -->
            <textarea id="trivia" name="trivia" rows="4" required placeholder="Share at least fifty words about why Mars inspires you."></textarea>

            <!-- Placeholder for trivia errors -->
            <small class="error" id="err-trivia"></small>
          </div>

          <!-- Consent checkbox -->
          <div class="consent">
            <!-- Checkbox to confirm the accuracy of provided answers -->
            <label><input id="agree" name="agree" type="checkbox" required> I Confirm That All Answers Are True</label>

            <!-- Placeholder for checkbox errors -->
            <small class="error" id="err-agree"></small>
          </div>

          <!-- Submit button wrapper -->
          <div>
            <!-- Button that submits the entire form -->
            <button class="button" type="submit">Apply</button>
          </div>

        </div>
      </form>
    </section>
  </main>

  <!-- Loads the form validation and countdown logic -->
  <script src="script.js" defer></script>

  <!-- Displays the footer with dynamic year and company name -->
  <footer>&copy; <?php echo date('Y'); ?> <?php echo $company; ?>.</footer>

</body>
</html>