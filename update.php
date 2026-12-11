<?php
// Include the database connection file once to establish the connection.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// Arrays and variables to hold errors and success messages.
$errors         = [];
$successMessage = "";

// Retrieve the ID of the record to update.
// The ID can come from GET (on first load when clicking Edit) or POST (on form submit).
// We use the "isset()" function to safely check arrays, then cast it to an integer (int).
// Official documentation: https://www.php.net/manual/en/function.isset.php
$id = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($_POST["id"]) ? (int) $_POST["id"] : 0);

// If the ID is invalid (0 or negative), redirect the user back to the list page.
// We use the "header()" function to send a redirect response and "exit" to stop script execution.
// Official documentation for header(): https://www.php.net/manual/en/function.header.php
// Official documentation for exit: https://www.php.net/manual/en/function.exit.php
if ($id <= 0) {
  header("Location: read.php");
  exit;
}

// If the form has been submitted via POST:
if (isset($_POST["update"])) {
  // Sanitize user inputs to prevent SQL Injection issues.
  // Official documentation: https://www.php.net/manual/en/function.mysqli-real-escape-string.php
  $name  = mysqli_real_escape_string($mysqli, $_POST["name"]);
  $age   = mysqli_real_escape_string($mysqli, $_POST["age"]);
  $email = mysqli_real_escape_string($mysqli, $_POST["email"]);

  // Validation: ensure none of the fields are empty.
  // Official documentation: https://www.php.net/manual/en/function.empty.php
  if (empty($name)) {
    $errors[] = "The Name field is empty.";
  }
  if (empty($age)) {
    $errors[] = "The Age field is empty.";
  }
  if (empty($email)) {
    $errors[] = "The Email field is empty.";
  }

  // If there are no validation errors, perform the UPDATE query.
  if (empty($errors)) {
    // Execute the UPDATE statement against the users table.
    // Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
    $result = mysqli_query($mysqli, "UPDATE users SET `name` = '$name', `age` = '$age', `email` = '$email' WHERE `id` = $id");

    if ($result) {
      $successMessage = "Data updated successfully!";
    } else {
      // If query fails, retrieve database error using "mysqli_error()".
      // Official documentation: https://www.php.net/manual/en/function.mysqli-error.php
      $errors[] = "Failed to update record: " . mysqli_error($mysqli);
    }
  }
} else {
  // Initial load (GET method): fetch the existing record from the database to populate form fields.
  // Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
  $result = mysqli_query($mysqli, "SELECT * FROM users WHERE id = $id");

  // Verify we actually found a matching user record.
  // We use the "mysqli_num_rows()" function to check the number of returned rows.
  // Official documentation: https://www.php.net/manual/en/function.mysqli-num-rows.php
  if ($result && mysqli_num_rows($result) > 0) {
    // Fetch row as an associative array.
    // Official documentation: https://www.php.net/manual/en/function.mysqli-fetch-assoc.php
    $resultData = mysqli_fetch_assoc($result);
    $name       = $resultData["name"];
    $age        = $resultData["age"];
    $email      = $resultData["email"];
  } else {
    // If user is not found, redirect to list.
    header("Location: read.php");
    exit;
  }
}
?>
<html lang="en">

  <head>
    <title>Edit Data</title>
  </head>

  <body>
    <h2>Edit Data</h2>
    <p>
      <a href="read.php">Home</a>
    </p>

    <?php
    // Display error messages if any.
    if (!empty($errors)) {
      foreach ($errors as $error) {
        echo "<font color=\"red\">" . $error . "</font><br/>";
      }
      echo "<br/>";
    }

    // Display success message if any.
    if (!empty($successMessage)) {
      echo "<p><font color=\"green\">" . $successMessage . "</font></p>";
      echo "<a href=\"read.php\">View Results</a><br/><br/>";
    }
    ?>

    <!--
    HTML form to Edit / Update user record.
    Submitting this form sends a POST request back to itself (update.php).
    -->
    <form name="edit" method="post" action="update.php">
      <table border="0">
        <tr>
          <td>Name</td>
          <td>
            <input type="text" name="name" value="<?php echo $name; ?>"></td>
        </tr>
        <tr>
          <td>Age</td>
          <td>
            <input type="number" name="age" value="<?php echo $age; ?>"></td>
        </tr>
        <tr>
          <td>Email Address</td>
          <td>
            <input type="email" name="email" value="<?php echo $email; ?>"></td>
        </tr>
        <tr>
          <td>
            <input type="hidden" name="id" value="<?php echo $id; ?>"></td>
          <td>
            <input type="submit" name="update" value="Update">
          </td>
        </tr>
      </table>
    </form>
  </body>

</html>