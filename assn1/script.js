// Waits for the entire HTML document to finish loading before running the code
document.addEventListener('DOMContentLoaded', () => {

  // Gets the pilot application form by its ID
  const form = document.getElementById('pilotForm');

  // Gets the login form by its ID
  const loginForm = document.getElementById('loginForm');

  // Defines a function that shows or hides an error message for any field
  const show = (id, msg) => {

    // Gets the error element by its ID
    const el = document.getElementById(id);

    // If the element exists, update its text and visibility
    if (el) {
      el.textContent = msg;
      el.style.display = msg ? 'block' : 'none';
    }
  };

  // Defines a function that clears all error messages and resets invalid styling
  const clear = () => {

    // Selects all error message elements and hides them
    document.querySelectorAll('small.error').forEach(n => {
      n.textContent = '';
      n.style.display = 'none';
    });

    // Removes the "invalid" class from any inputs or fields previously marked invalid
    document.querySelectorAll('input.invalid, select.invalid, textarea.invalid').forEach(el => {
      el.classList.remove('invalid');
    });
  };

  // Converts a string into title case
  const toTitleCase = s => {
    return s
      .split(' ')
      .map(w => w.charAt(0).toUpperCase() + w.slice(1).toLowerCase())
      .join(' ');
  };

  // Counts the number of words in a string
  const countWords = s => s.trim().split(/\s+/).filter(Boolean).length;

  // Main validation function that checks every field in the form
  const validate = () => {

    // Clears previous validation errors
    clear();

    // Tracks whether the form is valid
    let ok = true;

    // Tracks the first invalid field so it can receive focus
    let firstInvalid = null;

    // Helper function that marks a field as invalid and shows its error message
    const flag = (field, errorId, message) => {
      show(errorId, message);

      if (field) {
        field.classList.add('invalid');
        if (!firstInvalid) firstInvalid = field;
      }
      ok = false;
    };

    // Gets the full name input field
    const fullName = document.getElementById('fullName');
    if (fullName) {
      if (!fullName.value.trim() || fullName.value.trim().length < 2) {
        flag(fullName, 'err-fullName', 'Please enter your full name.');
      }
    }

    // Gets the email input field
    const email = document.getElementById('email');
    if (email) {
      if (!email.value.trim() || !email.checkValidity()) {
        flag(email, 'err-email', 'Please enter a valid email address.');
      }
    }

    // Gets the age field
    const age = document.getElementById('age');
    if (age) {
      const ageNum = Number(age.value);
      if (!age.value || isNaN(ageNum) || ageNum < 21 || ageNum > 65) {
        flag(age, 'err-age', 'Age must be between 21 and 65.');
      }
    }

    // Gets the hours field
    const hours = document.getElementById('hours');
    if (hours) {
      const hoursNum = Number(hours.value);
      if (!hours.value || isNaN(hoursNum) || hoursNum < 500) {
        flag(hours, 'err-hours', 'You must have at least 500 flight hours.');
      }
    }

    // Gets the license ID field
    const license = document.getElementById('licenseId');
    if (license) {
      if (!/^MP\d{6}$/.test(license.value.trim())) {
        flag(license, 'err-licenseId', 'License format should be MP followed by six digits.');
      }
    }

    // Gets the start date field
    const start = document.getElementById('startDate');
    if (start) {
      if (!start.value) {
        flag(start, 'err-startDate', 'Please choose a start date.');
      } else {
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        const picked = new Date(start.value);
        if (picked < today) {
          flag(start, 'err-startDate', 'Start date cannot be in the past.');
        }
      }
    }

    // Gets the planet selection field
    const planet = document.getElementById('planet');
    if (planet) {
      if (!planet.value) {
        flag(planet, 'err-planet', 'Please select your favorite planet.');
      }
    }

    // Gets the selected mission role (radio buttons)
    const role = document.querySelector('input[name="role"]:checked');
    if (!role) {
      flag(null, 'err-role', 'Please choose a mission role.');
    }

    // Gets the trivia textarea element
    const trivia = document.getElementById('trivia');
    if (trivia) {
      if (countWords(trivia.value) < 50) {
        flag(trivia, 'err-trivia', 'Please write at least fifty words about why you like Mars.');
      }
    }

    // Gets the agreement checkbox
    const agree = document.getElementById('agree');
    if (agree) {
      if (!agree.checked) {
        flag(agree, 'err-agree', 'You must confirm your answers are true.');
      }
    }

    // Focuses the first invalid field to help the user
    if (!ok && firstInvalid) {
      firstInvalid.focus();
    }

    // Returns whether the form is fully valid
    return ok;
  };

  // Gets the name field and adds interactions
  const nameInput = document.getElementById('fullName');
  if (nameInput) {

    // Formats the name when the user leaves the field
    nameInput.addEventListener('blur', () => {
      nameInput.value = toTitleCase(nameInput.value);
    });

    // Clears error when user types
    nameInput.addEventListener('input', () => {
      show('err-fullName', '');
      nameInput.classList.remove('invalid');
    });
  }

  // Gets and updates the email field
  const emailInput = document.getElementById('email');
  if (emailInput) {
    emailInput.addEventListener('input', () => {
      show('err-email', '');
      emailInput.classList.remove('invalid');
    });
  }

  // Gets and updates the age field
  const ageInput = document.getElementById('age');
  if (ageInput) {
    ageInput.addEventListener('input', () => {
      show('err-age', '');
      ageInput.classList.remove('invalid');
    });
  }

  // Gets and updates the flight hours field
  const hoursInput = document.getElementById('hours');
  if (hoursInput) {
    hoursInput.addEventListener('input', () => {
      show('err-hours', '');
      hoursInput.classList.remove('invalid');
    });
  }

  // Gets and updates the license ID field
  const licenseInput = document.getElementById('licenseId');
  if (licenseInput) {
    licenseInput.addEventListener('input', () => {
      show('err-licenseId', '');
      licenseInput.classList.remove('invalid');
    });
  }

  // Gets and updates the start date field
  const startInput = document.getElementById('startDate');
  if (startInput) {

    // Ensures that the earliest selectable date is today
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const iso = today.toISOString().slice(0, 10);
    startInput.min = iso;

    // Removes error on change
    startInput.addEventListener('change', () => {
      show('err-startDate', '');
      startInput.classList.remove('invalid');
    });
  }

  // Gets and updates the planet dropdown
  const planetSelect = document.getElementById('planet');
  if (planetSelect) {
    planetSelect.addEventListener('change', () => {
      show('err-planet', '');
      planetSelect.classList.remove('invalid');
    });
  }

  // Handles mission role radio buttons
  const roleInputs = document.querySelectorAll('input[name="role"]');
  if (roleInputs.length) {
    roleInputs.forEach(r => {
      r.addEventListener('change', () => {
        show('err-role', '');
      });
    });
  }

  // Handles the trivia textarea while typing
  const triviaInput = document.getElementById('trivia');
  if (triviaInput) {
    triviaInput.addEventListener('input', () => {
      show('err-trivia', '');
      triviaInput.classList.remove('invalid');
    });
  }

  // Handles the agreement checkbox
  const agreeInput = document.getElementById('agree');
  if (agreeInput) {
    agreeInput.addEventListener('change', () => {
      show('err-agree', '');
      agreeInput.classList.remove('invalid');
    });
  }

  // Attaches validation to form submission
  if (form) {
    form.addEventListener('submit', e => {
      if (!validate()) {
        e.preventDefault();
      }
    });
  }

  // Validates the login form so userid and password are required
    if (loginForm) {
      loginForm.addEventListener('submit', e => {

        // Clears any previous error messages
        clear();

        let ok = true;

        const userField = document.getElementById('userid');
        const passField = document.getElementById('password');

        if (userField && !userField.value.trim()) {
          show('err-userid', 'Please enter your user id.');
          userField.classList.add('invalid');
          ok = false;
        }

        if (passField && !passField.value.trim()) {
          show('err-password', 'Please enter your password.');
          passField.classList.add('invalid');
          ok = false;
        }

        // Stops the form from submitting if there was a problem
        if (!ok) {
          e.preventDefault();
          if (userField && userField.classList.contains('invalid')) {
            userField.focus();
          }
        }
      });
    }

  // Gets the countdown container for the next trip page
  const tripPanel = document.getElementById('tripPanel');

  // Runs only if the countdown section exists on the page
  if (tripPanel) {

    // Reads the launch timestamp
    const launchStr = tripPanel.dataset.launch;

    // Converts the timestamp to a Date object
    const launchTime = new Date(launchStr);

    // Gets the countdown display element
    const timeEl = document.getElementById('tripTime');

    // Gets the message element under the countdown
    const msgEl = document.getElementById('tripMessage');

    // Function that updates the live countdown every second
    const updateTripClock = () => {

      // Gets the current time
      const now = new Date();

      // Calculates the difference between now and the launch time
      let diff = launchTime.getTime() - now.getTime();

      // If the scheduled time has passed, show final boarding message
      if (diff <= 0) {
        if (timeEl) {
          timeEl.textContent = 'The next mission is now boarding.';
        }
        if (msgEl) {
          msgEl.textContent = 'Report to the launch bay.';
        }
        return;
      }

      // Converts difference into seconds
      const totalSeconds = Math.floor(diff / 1000);

      // Breaks into days, hours, minutes, seconds
      const days = Math.floor(totalSeconds / 86400);
      const hours = Math.floor((totalSeconds % 86400) / 3600);
      const minutes = Math.floor((totalSeconds % 3600) / 60);
      const seconds = totalSeconds % 60;

      // Updates the countdown text
      if (timeEl) {
        timeEl.textContent =
          `Next trip leaves in ${days}d ` +
          String(hours).padStart(2, '0') + 'h ' +
          String(minutes).padStart(2, '0') + 'm ' +
          String(seconds).padStart(2, '0') + 's';
      }

      // Chooses the correct message based on time remaining
      let msg = '';
      if (days < 1) {
        msg = 'Final checks in progress. Stay suited up.';
      } else if (days < 7) {
        msg = 'Pack your bags and confirm your checklist.';
      } else {
        msg = 'You have time to review training and get ready.';
      }

      // Displays the message under the countdown
      if (msgEl) {
        msgEl.textContent = msg;
      }
    };

    // Runs countdown immediately once
    updateTripClock();

    // Updates countdown every second
    setInterval(updateTripClock, 1000);
  }
});