// Run this code once the entire document has finished loading
$(document).ready(function () {

  // Track whether the saved characters menu is currently open
  let savedCharactersOpen = false;
  // Store the character ID that is pending deletion confirmation
  let pendingDeleteId = null;

  // Get the current user key or fall back to guest if none exists
  const userKey = String(window.GU_USER_KEY || "guest");
  // Build a unique local storage key for the active character per user
  const storageKey = "GU_ACTIVE_CHARACTER_ID_" + userKey;

  // Escape text to prevent HTML injection and rendering issues
  function esc(text) {
    // Convert the value to a string and replace unsafe characters
    return String(text)
      // Replace ampersands with their HTML entity
      .replaceAll("&", "&amp;")
      // Replace less than symbols with their HTML entity
      .replaceAll("<", "&lt;")
      // Replace greater than symbols with their HTML entity
      .replaceAll(">", "&gt;")
      // Replace double quotes with their HTML entity
      .replaceAll('"', "&quot;")
      // Replace single quotes with their HTML entity
      .replaceAll("'", "&#039;");
  }

  // Request the full character list from the API
  function apiGetCharacters(done) {
    // Send a JSON request with a timestamp to prevent caching
    $.getJSON("api/character.php", { ts: Date.now() }, function (res) {
      // Check if the response exists and is successful
      if (res && res.ok) {
        // Store the character list globally for reuse
        window.GU_CHARACTERS = res.characters || [];
        // Report success to the callback
        done(true);
        // Exit early after success
        return;
      }
      // Report failure to the callback
      done(false);
    // Handle request failure
    }).fail(function () {
      // Report failure to the callback
      done(false);
    });
  }

  // Request a single character by ID from the API
  function apiGetCharacter(id, done) {
    // Send a JSON request for a specific character
    $.getJSON("api/character.php", { id: id, ts: Date.now() }, function (res) {
      // Check if the response exists and is successful
      if (res && res.ok) {
        // Report success and return the character data
        done(true, res.character);
        // Exit early after success
        return;
      }
      // Report failure and return no character data
      done(false, null);
    // Handle request failure
    }).fail(function () {
      // Report failure and return no character data
      done(false, null);
    });
  }

  // Send a create request for a character
  function apiCreateCharacter(data, done) {
    // Add the action flag for the API
    data.action = "create";
    // Post the form data to the API
    $.post("api/character.php", data, function (res) {
      // Report success status and response data
      done(!!(res && res.ok), res);
    // Expect a JSON response
    }, "json").fail(function () {
      // Report failure and return no response
      done(false, null);
    });
  }

  // Collect character form values into a single object
  function collectFormData() {
    // Return a payload that matches the API field names
    return {
      // Read and trim the first name field
      first: $("#cc_first").val().trim(),
      // Read and trim the last name field
      last: $("#cc_last").val().trim(),
      // Read and trim the middle initial field
      mi: $("#cc_mi").val().trim(),
      // Read the date of birth field
      dob: $("#cc_dob").val(),
      // Read the sex selection field
      sex: $("#cc_sex").val(),
      // Read and trim the alias field
      aka: $("#cc_aka").val().trim(),
      // Read and trim the residence field
      residence: $("#cc_residence").val().trim(),
      // Read and trim the zip field
      zip: $("#cc_zip").val().trim(),
      // Read and trim the occupation field
      occupation: $("#cc_job").val().trim(),
      // Read and trim the height field
      height: $("#cc_height").val().trim(),
      // Read and trim the weight field
      weight: $("#cc_weight").val().trim(),
      // Read the skin tone selection
      skin_tone: $("#cc_skin").val(),
      // Read the hair color selection
      hair_color: $("#cc_hair").val(),
      // Read the eye color selection
      eye_color: $("#cc_eye").val(),
      // Read and trim the emergency contact name
      em_contact: $("#cc_em_name").val().trim(),
      // Read and trim the emergency contact relationship
      em_relationship: $("#cc_em_rel").val().trim(),
      // Read and trim the emergency contact phone
      em_phone: $("#cc_em_phone").val().trim()
    };
  }

  // Fill the form fields using a character object
  function fillFormFromCharacter(c) {
    // Set the first name input value
    $("#cc_first").val(c.first || "");
    // Set the last name input value
    $("#cc_last").val(c.last || "");
    // Set the middle initial input value
    $("#cc_mi").val(c.mi || "");
    // Set the date of birth input value
    $("#cc_dob").val(c.dob || "");
    // Set the sex dropdown value
    $("#cc_sex").val(c.sex || "");
    // Set the alias input value
    $("#cc_aka").val(c.aka || "");
    // Set the residence input value
    $("#cc_residence").val(c.residence || "");
    // Set the zip input value
    $("#cc_zip").val(c.zip || "");
    // Set the occupation input value
    $("#cc_job").val(c.occupation || "");
    // Set the height input value
    $("#cc_height").val(c.height || "");
    // Set the weight input value
    $("#cc_weight").val(c.weight || "");
    // Set the skin tone dropdown value
    $("#cc_skin").val(c.skin_tone || "");
    // Set the hair color dropdown value
    $("#cc_hair").val(c.hair_color || "");
    // Set the eye color dropdown value
    $("#cc_eye").val(c.eye_color || "");
    // Set the emergency contact name input value
    $("#cc_em_name").val(c.em_contact || "");
    // Set the emergency contact relationship input value
    $("#cc_em_rel").val(c.em_relationship || "");
    // Set the emergency contact phone input value
    $("#cc_em_phone").val(c.em_phone || "");
    // Set the computed age field based on DOB
    $("#cc_age").val(calcAgeFromDate(c.dob || ""));
  }

  // Wire close and common handlers for the modal
  function wireModalCommonClose() {
    // Bind the close button to hide the overlay and clear the menu area
    $("#createClose").off("click").on("click", function () {
      // Hide the create overlay
      $("#createOverlay").addClass("hidden");
      // Clear the menu area HTML
      $("#menuArea").html("");
    });

    // Bind overlay click to close when the user clicks the background
    $("#createOverlay").off("click").on("click", function (e) {
      // Close only if the click target is the overlay itself
      if (e.target.id === "createOverlay") $("#createClose").trigger("click");
    });

    // Bind DOB input changes to update the age field live
    $("#cc_dob").off("input").on("input", function () {
      // Calculate and display the age from the selected DOB
      $("#cc_age").val(calcAgeFromDate($(this).val()));
    });
  }

  // Open the edit character modal and load data into it
  function openEditCharacterModal(id) {
    // Close the saved characters menu before opening the editor
    closeSavedCharactersMenu();

    // Load the create edit modal HTML into the menu area
    $("#menuArea").load("includes/character_create.php", function () {
      // Show the overlay after the HTML is loaded
      $("#createOverlay").removeClass("hidden");
      // Set the modal title to edit mode
      $(".modalTitle").text("Edit Character");
      // Change the button text to indicate saving changes
      $("#cc_add_btn").text("SAVE CHANGES");

      // Wire up common modal close and DOB handlers
      wireModalCommonClose();

      // Fetch the character data from the server by id
      apiGetCharacter(id, function (ok, character) {
        // Stop and warn if the character could not be loaded
        if (!ok || !character) {
          // Show a simple error alert
          alert("Could not load character");
          // Exit early
          return;
        }
        // Populate the form using the fetched character object
        fillFormFromCharacter(character);
      });

      // Bind the save button to submit an update request
      $("#cc_add_btn").off("click").on("click", function () {
        // Collect form fields into a payload object
        const data = collectFormData();
        // Include the id so the API knows which character to update
        data.id = String(id || "");

        // Validate required fields before sending
        if (!data.first || !data.last) {
          // Warn the user about missing required fields
          alert("First and last are required");
          // Stop the save action
          return;
        }

        // Send the update request to the API
        apiUpdateCharacter(data, function (ok, res) {
          // Show an error if the update failed
          if (!ok) {
            // Display the server message if available
            alert(res && res.error ? res.error : "Update failed");
            // Stop further processing
            return;
          }

          // Close the modal using the close handler
          $("#createClose").trigger("click");

          // Refresh the character list after updating
          apiGetCharacters(function (ok2) {
            // Stop if list refresh fails
            if (!ok2) return;

            // Update the selected character header if the edited one is active
            if (String(getActiveCharacterId()) === String(id)) {
              // Read the refreshed character list
              const list = window.GU_CHARACTERS || [];
              // Find the updated record in the list
              const match = list.find(function (c) {
                // Match by id using string comparison
                return String(c.id) === String(id);
              });
              // Update the selected tab name if a match was found
              if (match) setSelectedCharacterTab(String(match.first) + " " + String(match.last));
            }

            // Re open the saved characters menu after edit
            openSavedCharactersMenu();

            // Read the current search query if the search box exists
            const q = $("#characterSearch").length ? $("#characterSearch").val() : "";
            // Re render the list using the current query
            renderCharacterList(q);
          });
        });
      });
    });
  }

  // Send an update request for a character
  function apiUpdateCharacter(data, done) {
    // Add the action flag for the API
    data.action = "update";
    // Post the form data to the API
    $.post("api/character.php", data, function (res) {
      // Report success status and response data
      done(!!(res && res.ok), res);
    // Expect a JSON response
    }, "json").fail(function () {
      // Report failure and return no response
      done(false, null);
    });
  }

  // Send a delete request for a character
  function apiDeleteCharacter(id, done) {
    // Post a delete action to the API
    $.post("api/character.php", { action: "delete", id: id }, function (res) {
      // Report success status and response data
      done(!!(res && res.ok), res);
    // Expect a JSON response
    }, "json").fail(function () {
      // Report failure and return no response
      done(false, null);
    });
  }

  // Update the selected character tab label and style
  function setSelectedCharacterTab(name) {
    // Use the provided name or a default label
    const label = name ? name : "Selected Character";
    // Update the displayed character name
    $("#selectedCharacterName").text(label);
    // Add or remove the active class based on selection
    if (name) $("#selectedCharacterTab").addClass("characterHeaderActive");
    // Remove the active class when there is no selection
    else $("#selectedCharacterTab").removeClass("characterHeaderActive");
  }

  // Retrieve the active character ID from local storage
  function getActiveCharacterId() {
    // Return the stored value or an empty string
    return String(localStorage.getItem(storageKey) || "");
  }

  // Store or clear the active character ID
  function setActiveCharacterId(id) {
    // Normalize the value to a string
    const v = String(id || "");
    // Save the value if it exists
    if (v) localStorage.setItem(storageKey, v);
    // Otherwise remove the stored value
    else localStorage.removeItem(storageKey);
    // Store the value globally for immediate access
    window.GU_ACTIVE_CHARACTER_ID = v;
  }

  // Apply the active character based on the loaded character list
  function applyActiveFromList() {
    // Get the currently active character ID
    const id = getActiveCharacterId();

    // Clear the selection if no active ID exists
    if (!id) {
      // Clear the selected character header state
      setSelectedCharacterTab("");
      // Exit early
      return;
    }

    // Get the cached character list
    const list = window.GU_CHARACTERS || [];
    // Find the character that matches the active id
    const match = list.find(function (c) {
      // Match by id using string comparison
      return String(c.id) === String(id);
    });

    // Apply the name if a match was found
    if (match) {
      // Update the selected header with the full name
      setSelectedCharacterTab(String(match.first) + " " + String(match.last));
      // Exit early
      return;
    }

    // Fall back to fetching the character directly if not in the list
    apiGetCharacter(id, function (ok, c) {
      // Clear invalid selections
      if (!ok || !c) {
        // Remove the active id from storage
        setActiveCharacterId("");
        // Clear the selected header
        setSelectedCharacterTab("");
        // Exit early
        return;
      }
      // Apply the fetched character name
      setSelectedCharacterTab(String(c.first) + " " + String(c.last));
    });
  }

  // Render the character list with optional filtering
  function renderCharacterList(filterText) {
    // Read the cached character list
    const list = window.GU_CHARACTERS || [];
    // Normalize the search query
    const q = String(filterText || "").trim().toLowerCase();
    // Read the current active id
    const activeId = getActiveCharacterId();
    // Start with an empty HTML buffer
    let html = "";

    // Filter characters using the query against first and last name
    const filtered = list.filter(function (c) {
      // Build a searchable full name string
      const full = (String(c.first) + " " + String(c.last)).toLowerCase();
      // Return true when query is empty or when full name contains it
      return q.length === 0 || full.includes(q);
    });

    // Display a message when there are no matches
    if (filtered.length === 0) {
      // Render a simple hint
      html = "<div class='hint'>No characters found.</div>";
    } else {
      // Render each character row
      filtered.forEach(function (c) {
        // Build the display full name
        const fullName = String(c.first) + " " + String(c.last);
        // Format dob text if available
        const dobText = c.dob ? String(c.dob) : "";
        // Determine if this character is currently active
        const isActive = String(c.id) === String(activeId);

        // Append the row HTML for the character
        html +=
          // Open the row wrapper with the character id
          "<div class='listItemRow' data-id='" + esc(c.id) + "'>" +
            // Open the info section
            "<div class='rowInfo'>" +
              // Render the character name
              "<div class='rowName'><strong>" + esc(fullName) + "</strong></div>" +
              // Render the dob line
              "<div class='rowSub'>DOB: " + esc(dobText) + "</div>" +
            // Close the info section
            "</div>" +
            // Open the action buttons section
            "<div class='rowActions'>" +
              // Render the select button with selected state
              "<button type='button' class='miniBtn teal actSelect' data-id='" + esc(c.id) + "' data-name=\"" + esc(fullName) + "\">" + (isActive ? "SELECTED" : "SELECT") + "</button>" +
              // Render the edit button
              "<button type='button' class='miniBtn orange actEdit' data-id='" + esc(c.id) + "'>EDIT</button>" +
              // Render the delete button
              "<button type='button' class='miniBtn red actDelete' data-id='" + esc(c.id) + "' data-name=\"" + esc(fullName) + "\">DELETE</button>" +
            // Close the action buttons section
            "</div>" +
          // Close the row wrapper
          "</div>";
      });
    }

    // Inject the generated HTML into the list container
    $("#characterList").html(html);
  }

  // Hide the delete confirmation overlay and reset state
  function closeDeleteOverlay() {
    // Clear the pending delete id
    pendingDeleteId = null;
    // Hide the overlay element
    $("#deleteOverlay").addClass("hidden");
  }

  // Open the saved characters menu and load its content
  function openSavedCharactersMenu() {
    // Prevent opening the menu more than once
    if (savedCharactersOpen) return;

    // Load the character list HTML into the menu area
    $("#menuArea").load("includes/character_list.php", function () {
      // Mark the menu as open
      savedCharactersOpen = true;

      // Ensure the delete overlay is hidden
      $("#deleteOverlay").addClass("hidden");
      // Reset the pending delete id
      pendingDeleteId = null;

      // Load the character list from the API
      apiGetCharacters(function (ok) {
        // Show an error if loading fails
        if (!ok) {
          // Render an error hint into the list container
          $("#characterList").html("<div class='hint'>Could not load characters.</div>");
          // Stop further processing
          return;
        }
        // Render the full list and apply the active character selection
        renderCharacterList("");
        // Update the selected character header using the active id
        applyActiveFromList();
      });

      // Filter the list when the search input changes
      $("#characterSearch").off("input").on("input", function () {
        // Re render the list using the current search string
        renderCharacterList($(this).val());
      });

      // Close the delete overlay when the close icon is clicked
      $("#deleteCloseX").off("click").on("click", function () {
        // Hide the delete overlay
        closeDeleteOverlay();
      });

      // Close the delete overlay when cancel is clicked
      $("#deleteCancel").off("click").on("click", function () {
        // Hide the delete overlay
        closeDeleteOverlay();
      });

      // Close the delete overlay when clicking outside the modal
      $("#deleteOverlay").off("click").on("click", function (e) {
        // Only close when clicking the overlay background
        if (e.target.id === "deleteOverlay") closeDeleteOverlay();
      });

      // Confirm and execute character deletion
      $("#deleteConfirm").off("click").on("click", function () {
        // Do nothing if no character is selected for deletion
        if (!pendingDeleteId) return;

        // Send the delete request
        apiDeleteCharacter(pendingDeleteId, function (ok, res) {
          // Show an error if deletion fails
          if (!ok) {
            // Prefer the server error message if provided
            alert(res && res.error ? res.error : "Delete failed");
            // Stop further processing
            return;
          }

          // Clear the active character if it was deleted
          if (String(pendingDeleteId) === String(getActiveCharacterId())) {
            // Remove the active id from storage
            setActiveCharacterId("");
            // Clear the selected character header
            setSelectedCharacterTab("");
          }

          // Close the delete overlay after deletion
          closeDeleteOverlay();

          // Reload the character list after deletion
          apiGetCharacters(function (ok2) {
            // Show an error if refresh fails
            if (!ok2) {
              // Render an error hint into the list container
              $("#characterList").html("<div class='hint'>Could not refresh list.</div>");
              // Stop further processing
              return;
            }
            // Re render the list using the current search value
            renderCharacterList($("#characterSearch").val());
          });
        });
      });
    });
  }

  // Close the saved characters menu and clear its content
  function closeSavedCharactersMenu() {
    // Remove menu HTML
    $("#menuArea").html("");
    // Mark the menu as closed
    savedCharactersOpen = false;
  }

  // Calculate an age string from a date input value
  function calcAgeFromDate(value) {
    // Return blank if the value is empty
    if (!value) return "";
    // Create a date object from the provided value
    const d = new Date(value);
    // Return blank if the date is invalid
    if (Number.isNaN(d.getTime())) return "";
    // Get the current date
    const now = new Date();
    // Start with a rough year difference
    let age = now.getFullYear() - d.getFullYear();
    // Get the month difference for birthday comparison
    const m = now.getMonth() - d.getMonth();
    // Subtract one year if the birthday has not happened yet this year
    if (m < 0 || (m === 0 && now.getDate() < d.getDate())) age--;
    // Clamp negative ages to zero
    if (age < 0) age = 0;
    // Return the age as a string
    return String(age);
  }

  // Collect character form values into a single object
  function collectFormData() {
    // Return a payload that matches the API field names
    return {
      // Read and trim the first name field
      first: $("#cc_first").val().trim(),
      // Read and trim the last name field
      last: $("#cc_last").val().trim(),
      // Read and trim the middle initial field
      mi: $("#cc_mi").val().trim(),
      // Read the date of birth field
      dob: $("#cc_dob").val(),
      // Read the sex selection field
      sex: $("#cc_sex").val(),
      // Read and trim the alias field
      aka: $("#cc_aka").val().trim(),
      // Read and trim the residence field
      residence: $("#cc_residence").val().trim(),
      // Read and trim the zip field
      zip: $("#cc_zip").val().trim(),
      // Read and trim the occupation field
      occupation: $("#cc_job").val().trim(),
      // Read and trim the height field
      height: $("#cc_height").val().trim(),
      // Read and trim the weight field
      weight: $("#cc_weight").val().trim(),
      // Read the skin tone selection
      skin_tone: $("#cc_skin").val(),
      // Read the hair color selection
      hair_color: $("#cc_hair").val(),
      // Read the eye color selection
      eye_color: $("#cc_eye").val(),
      // Read and trim the emergency contact name
      em_contact: $("#cc_em_name").val().trim(),
      // Read and trim the emergency contact relationship
      em_relationship: $("#cc_em_rel").val().trim(),
      // Read and trim the emergency contact phone
      em_phone: $("#cc_em_phone").val().trim()
    };
  }

  // Wire handlers for create modal interactions
  function wireCreateModalHandlers() {
    // Bind the close button to hide the overlay and clear the menu area
    $("#createClose").off("click").on("click", function () {
      // Hide the overlay
      $("#createOverlay").addClass("hidden");
      // Clear the menu area HTML
      $("#menuArea").html("");
    });

    // Bind overlay click to close when the user clicks the background
    $("#createOverlay").off("click").on("click", function (e) {
      // Close only if the click target is the overlay itself
      if (e.target.id === "createOverlay") $("#createClose").trigger("click");
    });

    // Bind DOB input changes to update the age field live
    $("#cc_dob").off("input").on("input", function () {
      // Calculate and display the age from the selected DOB
      $("#cc_age").val(calcAgeFromDate($(this).val()));
    });

    // Bind the add button to create a new character
    $("#cc_add_btn").off("click").on("click", function () {
      // Collect form fields into a payload object
      const data = collectFormData();

      // Validate required fields before sending
      if (!data.first || !data.last) {
        // Warn the user about missing required fields
        alert("First and last are required");
        // Stop the create action
        return;
      }

      // Send the create request to the API
      apiCreateCharacter(data, function (ok, res) {
        // Show an error if saving fails
        if (!ok) {
          // Prefer the server error message if provided
          alert(res && res.error ? res.error : "Save failed");
          // Stop further processing
          return;
        }

        // Close the modal after successful create
        $("#createClose").trigger("click");

        // Refresh the list after creating a character
        apiGetCharacters(function (ok2) {
          // Stop if the list refresh fails
          if (!ok2) return;
          // Re render the list if the menu is open
          if (savedCharactersOpen) renderCharacterList($("#characterSearch").val());
        });
      });
    });
  }

  // Open the create character modal and reset the form fields
  function openCreateCharacterModal() {
    // Close the saved characters menu before opening the create modal
    closeSavedCharactersMenu();

    // Load the modal HTML into the menu area
    $("#menuArea").load("includes/character_create.php", function () {
      // Show the overlay after load
      $("#createOverlay").removeClass("hidden");
      // Set the modal title to create mode
      $(".modalTitle").text("Create New Character");
      // Set the button text to add mode
      $("#cc_add_btn").text("ADD CHARACTER");

      // Clear each field to prepare a blank form
      $("#cc_first").val("");
      // Clear each field to prepare a blank form
      $("#cc_last").val("");
      // Clear each field to prepare a blank form
      $("#cc_mi").val("");
      // Clear each field to prepare a blank form
      $("#cc_dob").val("");
      // Clear each field to prepare a blank form
      $("#cc_age").val("");
      // Clear each field to prepare a blank form
      $("#cc_sex").val("");
      // Clear each field to prepare a blank form
      $("#cc_aka").val("");
      // Clear each field to prepare a blank form
      $("#cc_residence").val("");
      // Clear each field to prepare a blank form
      $("#cc_zip").val("");
      // Clear each field to prepare a blank form
      $("#cc_job").val("");
      // Clear each field to prepare a blank form
      $("#cc_height").val("");
      // Clear each field to prepare a blank form
      $("#cc_weight").val("");
      // Clear each field to prepare a blank form
      $("#cc_skin").val("");
      // Clear each field to prepare a blank form
      $("#cc_hair").val("");
      // Clear each field to prepare a blank form
      $("#cc_eye").val("");
      // Clear each field to prepare a blank form
      $("#cc_em_name").val("");
      // Clear each field to prepare a blank form
      $("#cc_em_rel").val("");
      // Clear each field to prepare a blank form
      $("#cc_em_phone").val("");

      // Wire up create modal handlers
      wireCreateModalHandlers();
    });
  }

  // Toggle the saved characters menu when the characters button is clicked
  $("#btnCharacters").off("click").on("click", function () {
    // Close or open the menu based on current state
    if (savedCharactersOpen) closeSavedCharactersMenu();
    // Open the menu when it is currently closed
    else openSavedCharactersMenu();
  });

  // Open the create character modal when the create button is clicked
  $("#btnCreate").off("click").on("click", function () {
    // Open the create modal
    openCreateCharacterModal();
  });

  // Handle selecting a character from the list
  $(document).off("click", ".actSelect").on("click", ".actSelect", function () {
    // Read the character id from the clicked button
    const id = $(this).attr("data-id") || "";
    // Read the character name from the clicked button
    const name = $(this).attr("data-name") || "";

    // Save the active character id
    setActiveCharacterId(id);
    // Update the selected header text
    setSelectedCharacterTab(name);

    // Re render the list using the current search text if it exists
    if ($("#characterSearch").length) renderCharacterList($("#characterSearch").val());
  });

  // Handle editing a character from the list
  $(document).off("click", ".actEdit").on("click", ".actEdit", function () {
    // Read the character id from the clicked button
    const id = $(this).attr("data-id") || "";
    // Stop if the id is missing
    if (!id) return;
    // Open the edit modal for the selected character
    openEditCharacterModal(id);
  });

  // Handle deleting a character from the list
  $(document).off("click", ".actDelete").on("click", ".actDelete", function () {
    // Read the character id from the clicked button
    const id = $(this).attr("data-id") || "";
    // Read the character name from the clicked button
    const name = $(this).attr("data-name") || "";
    // Store the id for the delete confirmation
    pendingDeleteId = id;
    // Display the name in the delete confirmation dialog
    $("#deleteName").text(name);
    // Show the delete overlay
    $("#deleteOverlay").removeClass("hidden");
  });

  // Load characters on page load to restore active selection
  apiGetCharacters(function (ok) {
    // Stop if loading fails
    if (!ok) return;
    // Apply the active character if available
    applyActiveFromList();
  });
});