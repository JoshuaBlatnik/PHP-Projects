<?php
  // Starts a shared database connection file for the web application

  // Database server host name
  $dbHost = 'localhost';

  // Name of the database that stores application tables
  $dbName = 'red_horizon';

  // Database user name
  $dbUser = 'root';

  // Database user password
  $dbPass = '';

  // Builds the Data Source Name string for a MySQL connection with UTF 8 encoding
  $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";

  try {

    // Creates a PDO connection object that other pages can reuse
    $pdo = new PDO(
      $dsn,
      $dbUser,
      $dbPass,
      [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
      ]
    );
  } catch (PDOException $e) {

    // Stops execution with a friendly message if the database connection fails
    die('Database connection failed. Please contact mission control.');
  }
?>