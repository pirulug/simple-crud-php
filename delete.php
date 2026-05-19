<?php
// Include the database connection file once to establish the connection.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// Retrieve the ID of the record to delete from the URL query parameters ($_GET).
// We cast it to an integer (int) for safety.
// Learn more about superglobals in PHP: https://www.php.net/manual/en/language.variables.superglobals.php
$id = (int) $_GET["id"];

// Execute a SQL DELETE query to remove the user with the specified ID.
// We use the "mysqli_query()" function to run the query.
// Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
$result = mysqli_query($mysqli, "DELETE FROM users WHERE id = $id");

// Redirect the user back to the main homepage (read.php) after deletion.
// We use "header()" to issue the redirect status.
// Official documentation: https://www.php.net/manual/en/function.header.php
header("Location: read.php");
?>
