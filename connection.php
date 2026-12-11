<?php
// ============================================================================
// DATABASE CONNECTION (Procedural MySQLi - Without PDO)
// ============================================================================
// This file creates the connection between PHP and our MySQL database.
// Other files include this file using require_once("connection.php") so we
// do not have to repeat these credentials everywhere.

// 1. Database credentials for a typical local server (Laragon, XAMPP, WAMP).
// Learn more about variables in PHP: https://www.php.net/manual/en/language.variables.basics.php
$databaseHost     = "127.0.0.1";     // Server address (almost always "localhost" locally)
$databaseName     = "test";          // Name of the database created in database.sql
$databaseUsername = "root";      // Default MySQL username in local environments
$databasePassword = "";          // Default MySQL password (usually empty locally)

// 2. Open the connection to MySQL using procedural MySQLi (no PDO or OOP needed).
// Official documentation: https://www.php.net/manual/en/function.mysqli-connect.php
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

// 3. Verify that the connection succeeded.
// If MySQL is stopped or the credentials are wrong, $mysqli will be false.
// die() stops the script immediately and shows a clear error message.
// Official documentation: https://www.php.net/manual/en/function.mysqli-connect-error.php
if (!$mysqli) {
  die("Database connection failed: " . mysqli_connect_error());
}

// 4. Set the character encoding to UTF-8 (utf8mb4).
// This ensures accents, special characters (like ñ, é), and symbols are saved properly.
// Official documentation: https://www.php.net/manual/en/mysqli.set-charset.php
mysqli_set_charset($mysqli, "utf8mb4");
?>
