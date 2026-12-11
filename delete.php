<?php
// ============================================================================
// DELETE OPERATION (delete.php)
// ============================================================================
// This file has no HTML interface. When you click "Delete" in read.php,
// it removes the selected user from MySQL and redirects you right back to read.php.

// 1. Include the database connection file once so we can use $mysqli.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// 2. Get the user's ID from the URL query string (for example: delete.php?id=3).
// We check isset() first to avoid warnings if someone opens delete.php without ?id=,
// and cast it to (int) so it is guaranteed to be a safe integer.
// Learn more about superglobals: https://www.php.net/manual/en/language.variables.superglobals.php
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// 3. Only run the DELETE query if the ID is a valid positive number.
if ($id > 0) {
  // IMPORTANT: Always include a WHERE clause in DELETE queries!
  // Running "DELETE FROM users" without WHERE would delete EVERY row in the table.
  // Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
  mysqli_query($mysqli, "DELETE FROM users WHERE id = $id");
}

// 4. Redirect the browser back to the main list (read.php) and stop execution.
// Official documentation: https://www.php.net/manual/en/function.header.php
header("Location: read.php");
exit;
?>
