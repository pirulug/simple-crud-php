<?php
// Include the database connection file once to establish the connection.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// Initialize empty variables for the form inputs so we don't get "undefined variable" notices.
// Official documentation: https://www.php.net/manual/en/language.variables.basics.php
$name  = "";
$age   = "";
$email = "";

// Arrays and variables to hold errors and success messages.
$errors         = [];
$successMessage = "";

// Check if the form has been submitted using the POST method.
// We use the "isset()" function to verify if $_POST["submit"] is set.
// Official documentation: https://www.php.net/manual/en/function.isset.php
if (isset($_POST["submit"])) {
  // Sanitize user inputs to prevent SQL Injection security issues.
  // We use "mysqli_real_escape_string()" to escape special characters.
  // Official documentation: https://www.php.net/manual/en/function.mysqli-real-escape-string.php
  $name  = mysqli_real_escape_string($mysqli, $_POST["name"]);
  $age   = mysqli_real_escape_string($mysqli, $_POST["age"]);
  $email = mysqli_real_escape_string($mysqli, $_POST["email"]);

  // Basic validation: ensure none of the fields are empty.
  // We use the "empty()" function to check if a variable has an empty value.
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

  // If there are no errors, insert the data into the database table.
  if (empty($errors)) {
    // We execute an INSERT SQL statement using the "mysqli_query()" function.
    // Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
    $result = mysqli_query($mysqli, "INSERT INTO users (`name`, `age`, `email`) VALUES ('$name', '$age', '$email')");

    if ($result) {
      $successMessage = "Data added successfully!";
      // Clear input fields after successful insertion.
      $name  = "";
      $age   = "";
      $email = "";
    } else {
      // If query fails, retrieve database error using "mysqli_error()".
      // Official documentation: https://www.php.net/manual/en/function.mysqli-error.php
      $errors[] = "Failed to insert record: " . mysqli_error($mysqli);
    }
  }
}
?>
<html lang="en">

  <head>
    <title>Add Data</title>
  </head>

  <body>
    <h2>Add Data</h2>
    <p>
      <a href="read.php">Home</a>
    </p>

    <?php
    // Loop through and display error messages if there are any.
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
    HTML form to Create a new user record.
    Submitting this form sends a POST request to itself (create.php).
    -->
    <form action="create.php" method="post" name="add">
      <table width="25%" border="0">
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
          <td></td>
          <td>
            <input type="submit" name="submit" value="Add">
          </td>
        </tr>
      </table>
    </form>
  </body>

</html>