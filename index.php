<?php
// Redirect the user automatically to read.php (the main dashboard of our CRUD).
// We use the "header()" function to send a redirect response, and "exit" to stop further execution.
// Official documentation: https://www.php.net/manual/en/function.header.php
header("Location: read.php");
exit;
?>
