<?php
// ============================================================================
// READ OPERATION (read.php)
// ============================================================================
// This is the main page of our CRUD application.
// Its job is to fetch all user records from the database and display them in
// an HTML table with links to Edit (update.php) and Delete (delete.php).

// 1. Include the database connection file once so we have access to $mysqli.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// 2. Run a SQL SELECT query to retrieve all rows from the "users" table.
// "ORDER BY id DESC" sorts the results so the newest users appear at the top.
// Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
$result = mysqli_query($mysqli, "SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="UTF-8">
    <title>Homepage</title>
  </head>

  <body>
    <h2>Homepage</h2>
    <p>
      <!-- Link to create.php where we can insert a new user -->
      <a href="create.php">Add New Data</a>
    </p>

    <table width="80%" border="0">
      <tr bgcolor="#DDDDDD">
        <td>
          <strong>Name</strong>
        </td>
        <td>
          <strong>Age</strong>
        </td>
        <td>
          <strong>Email Address</strong>
        </td>
        <td>
          <strong>Actions</strong>
        </td>
      </tr>
      <?php
      // 3. Check if the query succeeded and returned at least one row.
      // Official documentation: https://www.php.net/manual/en/function.mysqli-num-rows.php
      if ($result && mysqli_num_rows($result) > 0) {
        // 4. Loop through each row returned by the database.
        // mysqli_fetch_assoc() returns one row at a time as an associative array
        // (for example: $res["name"], $res["age"], $res["email"]).
        // When there are no more rows left, it returns null and the loop ends.
        // Official documentation: https://www.php.net/manual/en/function.mysqli-fetch-assoc.php
        while ($res = mysqli_fetch_assoc($result)) {
          // htmlspecialchars() converts special HTML characters (like < or >)
          // into safe text so user data cannot break our HTML layout (prevents XSS).
          $id    = (int) $res["id"];
          $name  = htmlspecialchars($res["name"], ENT_QUOTES, "UTF-8");
          $age   = htmlspecialchars($res["age"], ENT_QUOTES, "UTF-8");
          $email = htmlspecialchars($res["email"], ENT_QUOTES, "UTF-8");

          echo "<tr>";
          echo "<td>" . $name . "</td>";
          echo "<td>" . $age . "</td>";
          echo "<td>" . $email . "</td>";

          // We pass the user's unique "id" in the URL query string (?id=...).
          // This tells update.php and delete.php exactly which record to act on.
          echo "<td>";
          echo "<a href=\"update.php?id={$id}\">Edit</a> | ";
          echo "<a href=\"delete.php?id={$id}\" onClick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a>";
          echo "</td>";
          echo "</tr>";
        }
      } else {
        // Show a helpful message when the table is still empty.
        echo "<tr><td colspan=\"4\">No users found yet. Click \"Add New Data\" to create one.</td></tr>";
      }
      ?>
    </table>
  </body>

</html>
