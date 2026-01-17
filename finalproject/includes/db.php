<?php

// Define a function that creates and returns a database connection
function gucad_db()
{
  // Store the database host address
  $host = "localhost";

  // Store the database username
  $user = "root";

  // Store the database password
  $pass = "";

  // Store the database name
  $name = "gucad";

  // Create a new MySQLi database connection using the provided credentials
  $conn = new mysqli($host, $user, $pass, $name);

  // Check if the connection failed
  if ($conn->connect_error) {

    // Send an HTTP 500 Internal Server Error response
    http_response_code(500);

    // Set the response content type to JSON with UTF 8 encoding
    header("Content-Type: application/json; charset=utf-8");

    // Output a JSON error message indicating a database connection failure
    echo json_encode(["ok" => false, "error" => "Database connect error"]);

    // Stop script execution immediately
    exit;
  }

  // Set the database connection character set to support full Unicode
  $conn->set_charset("utf8mb4");

  // Return the active database connection
  return $conn;
}