<?php
// Basic configuration for the MySQL database connection.
// Learn more about variables in PHP: https://www.php.net/manual/en/language.variables.basics.php
$databaseHost     = "127.0.0.1";
$databaseName     = "test";
$databaseUsername = "root";
$databasePassword = "";

// Establish a connection to the MySQL database server.
// We use the "mysqli_connect()" function to connect PHP to the MySQL database.
// Official documentation: https://www.php.net/manual/en/function.mysqli-connect.php
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);
?>
