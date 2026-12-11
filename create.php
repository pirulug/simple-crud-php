<?php
// ============================================================================
// CREATE OPERATION (create.php)
// ============================================================================
// This single file handles TWO phases of adding a new user:
// - Phase 1 (GET request):  Shows an empty HTML form when you first open the page.
// - Phase 2 (POST request): Validates the submitted data and saves it to MySQL.

// 1. Include the database connection file once so we can use $mysqli.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// 2. Initialize variables for the form fields.
// Doing this at the top prevents "Undefined variable" warnings when the page
// loads for the first time (before the form is submitted).
$name  = "";
$age   = "";
$email = "";

// Array to collect validation or database error messages, and a string for success.
$errors         = [];
$successMessage = "";

// 3. Check if the form was submitted via POST.
// $_POST["submit"] exists only when the user clicks the "Add" submit button.
// Official documentation: https://www.php.net/manual/en/function.isset.php
if (isset($_POST["submit"])) {
  // Read the raw form inputs and remove extra spaces from the start/end with trim().
  // The "?? ''" operator safely defaults to an empty string if a field is missing.
  $name  = trim($_POST["name"] ?? "");
  $age   = trim($_POST["age"] ?? "");
  $email = trim($_POST["email"] ?? "");

  // 4. Basic validation: make sure none of the required fields are empty.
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

  // 5. If there are no validation errors, sanitize and insert into the database.
  if (empty($errors)) {
    // mysqli_real_escape_string() escapes special characters (such as quotes)
    // so they are treated as plain text instead of SQL code (helps prevent SQL Injection).
    // Official documentation: https://www.php.net/manual/en/function.mysqli-real-escape-string.php
    $safeName  = mysqli_real_escape_string($mysqli, $name);
    $safeAge   = (int) $age; // Cast age to an integer so it is strictly a number.
    $safeEmail = mysqli_real_escape_string($mysqli, $email);

    // Execute the SQL INSERT statement to create a new row in the "users" table.
    // Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
    $result = mysqli_query(
      $mysqli,
      "INSERT INTO users (`name`, `age`, `email`) VALUES ('$safeName', $safeAge, '$safeEmail')"
    );

    if ($result) {
      $successMessage = "Data added successfully!";
      // Clear the form fields so the user can easily add another record.
      $name  = "";
      $age   = "";
      $email = "";
    } else {
      // If the SQL query fails, show the MySQL error message for debugging.
      // Official documentation: https://www.php.net/manual/en/function.mysqli-error.php
      $errors[] = "Failed to insert record: " . mysqli_error($mysqli);
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <title>Add Data</title>
  </head>

  <body>
    <h2>Add Data</h2>
    <p>
      <a href="read.php">Home</a>
    </p>

    <?php
    // Display validation or database error messages, if any occurred.
    if (!empty($errors)) {
      foreach ($errors as $error) {
        echo "<p style=\"color: red;\">" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
      }
    }

    // Display a confirmation message when the user is successfully created.
    if (!empty($successMessage)) {
      echo "<p style=\"color: green;\">" . htmlspecialchars($successMessage, ENT_QUOTES, "UTF-8") . "</p>";
      echo "<p><a href=\"read.php\">View Results</a></p>";
    }
    ?>

    <!--
    HTML form to create a new user.
    action="create.php" sends the POST request back to this same file.
    htmlspecialchars() keeps previously typed values safe inside the inputs.
    -->
    <form action="create.php" method="post" name="add">
      <table width="25%" border="0">
        <tr>
          <td>Name</td>
          <td>
            <input type="text" name="name" value="<?php echo htmlspecialchars($name, ENT_QUOTES, "UTF-8"); ?>"></td>
        </tr>
        <tr>
          <td>Age</td>
          <td>
            <input type="number" name="age" value="<?php echo htmlspecialchars($age, ENT_QUOTES, "UTF-8"); ?>"></td>
        </tr>
        <tr>
          <td>Email Address</td>
          <td>
            <input type="email" name="email" value="<?php echo htmlspecialchars($email, ENT_QUOTES, "UTF-8"); ?>"></td>
        </tr>
        <tr>
          <td></td>
          <td>
            <input type="submit" name="submit" value="Add">
          </td>
        </tr>
      </table>
    </form>
  </body>

</html>
