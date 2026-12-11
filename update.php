<?php
// ============================================================================
// UPDATE OPERATION (update.php)
// ============================================================================
// This single file handles TWO phases of editing an existing user:
// - Phase 1 (GET request):  Loads the user's current data from MySQL into the form.
// - Phase 2 (POST request): Validates the edited values and updates the row in MySQL.

// 1. Include the database connection file once so we can use $mysqli.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// Initialize variables for form inputs and feedback messages.
$name           = "";
$age            = "";
$email          = "";
$errors         = [];
$successMessage = "";

// 2. Get the ID of the user to edit.
// - On first load (clicking "Edit" in read.php), the ID comes from the URL: $_GET["id"].
// - When submitting the form, the ID comes from the hidden input field: $_POST["id"].
// Casting to (int) guarantees the ID is strictly a number (protects against SQL Injection).
$id = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($_POST["id"]) ? (int) $_POST["id"] : 0);

// 3. If the ID is missing or invalid (0 or negative), redirect back to read.php.
// Official documentation: https://www.php.net/manual/en/function.header.php
if ($id <= 0) {
  header("Location: read.php");
  exit;
}

// 4. Phase 2 (POST): Check if the user clicked the "Update" button.
if (isset($_POST["update"])) {
  // Read and trim the submitted form values.
  $name  = trim($_POST["name"] ?? "");
  $age   = trim($_POST["age"] ?? "");
  $email = trim($_POST["email"] ?? "");

  // Basic validation: ensure none of the required fields are empty.
  if (empty($name)) {
    $errors[] = "The Name field is empty.";
  }
  if (empty($age)) {
    $errors[] = "The Age field is empty.";
  }
  if (empty($email)) {
    $errors[] = "The Email field is empty.";
  }

  // If there are no validation errors, sanitize and run the UPDATE query.
  if (empty($errors)) {
    // Escape text values to prevent SQL Injection.
    $safeName  = mysqli_real_escape_string($mysqli, $name);
    $safeAge   = (int) $age;
    $safeEmail = mysqli_real_escape_string($mysqli, $email);

    // IMPORTANT: Always include a WHERE clause in UPDATE queries!
    // Without "WHERE id = $id", MySQL would overwrite EVERY user in the table.
    $result = mysqli_query(
      $mysqli,
      "UPDATE users SET `name` = '$safeName', `age` = $safeAge, `email` = '$safeEmail' WHERE `id` = $id"
    );

    if ($result) {
      $successMessage = "Data updated successfully!";
    } else {
      $errors[] = "Failed to update record: " . mysqli_error($mysqli);
    }
  }
} else {
  // 5. Phase 1 (GET): Fetch the existing user record from MySQL to pre-fill the form.
  $result = mysqli_query($mysqli, "SELECT * FROM users WHERE id = $id");

  // Verify that a user with this ID actually exists in the database.
  if ($result && mysqli_num_rows($result) > 0) {
    $resultData = mysqli_fetch_assoc($result);
    $name       = $resultData["name"];
    $age        = $resultData["age"];
    $email      = $resultData["email"];
  } else {
    // If no matching user is found, redirect back to the main list.
    header("Location: read.php");
    exit;
  }
}
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <title>Edit Data</title>
  </head>

  <body>
    <h2>Edit Data</h2>
    <p>
      <a href="read.php">Home</a>
    </p>

    <?php
    // Display validation or database error messages, if any.
    if (!empty($errors)) {
      foreach ($errors as $error) {
        echo "<p style=\"color: red;\">" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
      }
    }

    // Display a confirmation message when the update succeeds.
    if (!empty($successMessage)) {
      echo "<p style=\"color: green;\">" . htmlspecialchars($successMessage, ENT_QUOTES, "UTF-8") . "</p>";
      echo "<p><a href=\"read.php\">View Results</a></p>";
    }
    ?>

    <!--
    HTML form to edit an existing user.
    Notice the hidden input for "id": when the form is submitted via POST,
    the URL no longer contains ?id=..., so this hidden field sends the ID
    back to update.php so it knows which row to update.
    -->
    <form name="edit" method="post" action="update.php">
      <table border="0">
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
