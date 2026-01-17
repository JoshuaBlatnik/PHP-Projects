<?php

// Set the response content type to JSON with UTF 8 encoding.
header("Content-Type: application/json; charset=utf-8");

// Include the database helper file so we can connect to MySQL.
require_once __DIR__ . "/../includes/db.php";

// Start a session if one is not already active.
if (session_status() !== PHP_SESSION_ACTIVE) {
  session_start();
}

// Block the request if the user key is missing or empty.
if (!isset($_SESSION["user_key"]) || trim((string)$_SESSION["user_key"]) === "") {

  // Return a 401 Unauthorized status code.
  http_response_code(401);

  // Return a JSON error response stating the user is not logged in.
  echo json_encode(["ok" => false, "error" => "Not logged in"]);

  // Stop execution immediately.
  exit;
}

// Read and normalize the user key from the session.
$user_key = trim((string)$_SESSION["user_key"]);

// Open a database connection using the shared helper function.
$conn = gucad_db();

// Define a helper function to safely read and trim POST values by key.
function postv($k)
{
  // Return the trimmed POST value if it exists, otherwise return an empty string.
  return isset($_POST[$k]) ? trim((string)$_POST[$k]) : "";
}

// Read the requested action from GET or POST, and normalize it.
$action = isset($_REQUEST["action"]) ? trim((string)$_REQUEST["action"]) : "";

// Handle read operations when no action was provided.
if ($action === "") {

  // Read the optional character ID from the query string.
  $id = isset($_GET["id"]) ? (int)$_GET["id"] : 0;

  // If an ID was provided, return a single character.
  if ($id > 0) {

    // Prepare a parameterized query to fetch one character for the current user.
    $stmt = $conn->prepare(
      "SELECT
        id, user_key, first, last, mi, dob, sex, aka, residence, zip, occupation, height, weight,
        skin_tone, hair_color, eye_color, em_contact, em_relationship, em_phone
      FROM characters
      WHERE id = ? AND user_key = ?"
    );

    // Return an error if the statement could not be prepared.
    if (!$stmt) {

      // Return a 500 Internal Server Error status code.
      http_response_code(500);

      // Return a JSON error response.
      echo json_encode(["ok" => false, "error" => "Prepare failed"]);

      // Stop execution immediately.
      exit;
    }

    // Bind the ID and user key parameters to the prepared statement.
    $stmt->bind_param("is", $id, $user_key);

    // Execute the query.
    $stmt->execute();

    // Get the result set from the executed statement.
    $res = $stmt->get_result();

    // Fetch the first row as an associative array, or null if none exists.
    $row = $res ? $res->fetch_assoc() : null;

    // Return a 404 if the character does not exist for this user.
    if (!$row) {

      // Return a 404 Not Found status code.
      http_response_code(404);

      // Return a JSON error response.
      echo json_encode(["ok" => false, "error" => "Not found"]);

      // Stop execution immediately.
      exit;
    }

    // Return the character data as JSON.
    echo json_encode(["ok" => true, "character" => $row]);

    // Stop execution after responding.
    exit;
  }

  // Prepare a query to fetch a list of characters for the current user.
  $stmt = $conn->prepare("SELECT id, first, last, dob FROM characters WHERE user_key = ? ORDER BY id DESC");

  // Return an error if the statement could not be prepared.
  if (!$stmt) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);

    // Stop execution immediately.
    exit;
  }

  // Bind the user key parameter to the prepared statement.
  $stmt->bind_param("s", $user_key);

  // Execute the query.
  $stmt->execute();

  // Get the result set from the executed statement.
  $res = $stmt->get_result();

  // Return an error if the query failed to produce a result.
  if (!$res) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Query failed"]);

    // Stop execution immediately.
    exit;
  }

  // Initialize the output array that will hold all character rows.
  $out = [];

  // Fetch each row and append it to the output list.
  while ($row = $res->fetch_assoc()) {
    $out[] = $row;
  }

  // Return the list of characters as JSON.
  echo json_encode(["ok" => true, "characters" => $out]);

  // Stop execution after responding.
  exit;
}

// Handle character creation requests.
if ($action === "create") {

  // Read and trim the required first name.
  $first = postv("first");

  // Read and trim the required last name.
  $last = postv("last");

  // Validate that first and last name were provided.
  if ($first === "" || $last === "") {

    // Return a 400 Bad Request status code.
    http_response_code(400);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "First and last are required"]);

    // Stop execution immediately.
    exit;
  }

  // Read and trim optional fields from POST.
  $mi = postv("mi");
  $dob = postv("dob");
  $sex = postv("sex");
  $aka = postv("aka");
  $residence = postv("residence");
  $zip = postv("zip");
  $occupation = postv("occupation");
  $height = postv("height");
  $weight = postv("weight");
  $skin_tone = postv("skin_tone");
  $hair_color = postv("hair_color");
  $eye_color = postv("eye_color");
  $em_contact = postv("em_contact");
  $em_relationship = postv("em_relationship");
  $em_phone = postv("em_phone");

  // Default the DOB value to null for the database.
  $dob_db = null;

  // Use the provided DOB if it is not an empty string.
  if ($dob !== "") $dob_db = $dob;

  // Prepare the insert statement for a new character row.
  $stmt = $conn->prepare(
    "INSERT INTO characters
    (user_key, first, last, mi, dob, sex, aka, residence, zip, occupation, height, weight, skin_tone, hair_color, eye_color, em_contact, em_relationship, em_phone)
    VALUES
    (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)"
  );

  // Return an error if the statement could not be prepared.
  if (!$stmt) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);

    // Stop execution immediately.
    exit;
  }

  // Bind all values to the insert statement in the correct order.
  $stmt->bind_param(
    "ssssssssssssssssss",
    $user_key,
    $first,
    $last,
    $mi,
    $dob_db,
    $sex,
    $aka,
    $residence,
    $zip,
    $occupation,
    $height,
    $weight,
    $skin_tone,
    $hair_color,
    $eye_color,
    $em_contact,
    $em_relationship,
    $em_phone
  );

  // Execute the insert and return an error if it fails.
  if (!$stmt->execute()) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Insert failed"]);

    // Stop execution immediately.
    exit;
  }

  // Return the new character ID as JSON.
  echo json_encode(["ok" => true, "id" => $stmt->insert_id]);

  // Stop execution after responding.
  exit;
}

// Handle character update requests.
if ($action === "update") {

  // Read the character ID from POST and cast it to an integer.
  $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

  // Validate that the ID is a positive integer.
  if ($id <= 0) {

    // Return a 400 Bad Request status code.
    http_response_code(400);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Invalid id"]);

    // Stop execution immediately.
    exit;
  }

  // Read and trim the required first name.
  $first = postv("first");

  // Read and trim the required last name.
  $last = postv("last");

  // Validate that first and last name were provided.
  if ($first === "" || $last === "") {

    // Return a 400 Bad Request status code.
    http_response_code(400);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "First and last are required"]);

    // Stop execution immediately.
    exit;
  }

  // Read and trim optional fields from POST.
  $mi = postv("mi");
  $dob = postv("dob");
  $sex = postv("sex");
  $aka = postv("aka");
  $residence = postv("residence");
  $zip = postv("zip");
  $occupation = postv("occupation");
  $height = postv("height");
  $weight = postv("weight");
  $skin_tone = postv("skin_tone");
  $hair_color = postv("hair_color");
  $eye_color = postv("eye_color");
  $em_contact = postv("em_contact");
  $em_relationship = postv("em_relationship");
  $em_phone = postv("em_phone");

  // Default the DOB value to null for the database.
  $dob_db = null;

  // Use the provided DOB if it is not an empty string.
  if ($dob !== "") $dob_db = $dob;

  // Prepare the update statement for the specified character and user.
  $stmt = $conn->prepare(
    "UPDATE characters SET
      first = ?,
      last = ?,
      mi = ?,
      dob = ?,
      sex = ?,
      aka = ?,
      residence = ?,
      zip = ?,
      occupation = ?,
      height = ?,
      weight = ?,
      skin_tone = ?,
      hair_color = ?,
      eye_color = ?,
      em_contact = ?,
      em_relationship = ?,
      em_phone = ?
    WHERE id = ? AND user_key = ?"
  );

  // Return an error if the statement could not be prepared.
  if (!$stmt) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);

    // Stop execution immediately.
    exit;
  }

  // Bind all values to the update statement in the correct order.
  $stmt->bind_param(
    "sssssssssssssssssis",
    $first,
    $last,
    $mi,
    $dob_db,
    $sex,
    $aka,
    $residence,
    $zip,
    $occupation,
    $height,
    $weight,
    $skin_tone,
    $hair_color,
    $eye_color,
    $em_contact,
    $em_relationship,
    $em_phone,
    $id,
    $user_key
  );

  // Execute the update and return an error if it fails.
  if (!$stmt->execute()) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Update failed"]);

    // Stop execution immediately.
    exit;
  }

  // Return a success response as JSON.
  echo json_encode(["ok" => true]);

  // Stop execution after responding.
  exit;
}

// Handle character deletion requests.
if ($action === "delete") {

  // Read the character ID from POST and cast it to an integer.
  $id = isset($_POST["id"]) ? (int)$_POST["id"] : 0;

  // Validate that the ID is a positive integer.
  if ($id <= 0) {

    // Return a 400 Bad Request status code.
    http_response_code(400);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Invalid id"]);

    // Stop execution immediately.
    exit;
  }

  // Prepare a delete statement that is scoped to the current user.
  $stmt = $conn->prepare("DELETE FROM characters WHERE id = ? AND user_key = ?");

  // Return an error if the statement could not be prepared.
  if (!$stmt) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Prepare failed"]);

    // Stop execution immediately.
    exit;
  }

  // Bind the ID and user key parameters to the prepared statement.
  $stmt->bind_param("is", $id, $user_key);

  // Execute the delete and return an error if it fails.
  if (!$stmt->execute()) {

    // Return a 500 Internal Server Error status code.
    http_response_code(500);

    // Return a JSON error response.
    echo json_encode(["ok" => false, "error" => "Delete failed"]);

    // Stop execution immediately.
    exit;
  }

  // Return a success response as JSON.
  echo json_encode(["ok" => true]);

  // Stop execution after responding.
  exit;
}

// Return a 400 Bad Request status code for unknown actions.
http_response_code(400);

// Return a JSON error response for an unsupported action.
echo json_encode(["ok" => false, "error" => "Unknown action"]);