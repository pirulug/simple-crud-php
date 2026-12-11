<?php
// ============================================================================
// ENTRY POINT (index.php)
// ============================================================================
// When you open a folder URL like http://localhost/simple-crud-php/ in your
// browser, the web server automatically looks for a file named "index.php".
//
// Here we redirect visitors directly to read.php (our main list of users):
// - header("Location: ...") tells the browser to open another page.
// - exit stops the script immediately so no extra code runs after redirecting.
// Official documentation: https://www.php.net/manual/en/function.header.php
header("Location: read.php");
exit;
?>
