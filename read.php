<?php
// Include the database connection file once to establish the connection.
// Official documentation: https://www.php.net/manual/en/function.require-once.php
require_once("connection.php");

// Execute a SQL SELECT query to retrieve all rows from the "users" table.
// We use the "mysqli_query()" function to execute our SQL string on the database connection ($mysqli).
// Official documentation: https://www.php.net/manual/en/function.mysqli-query.php
$result = mysqli_query($mysqli, "SELECT * FROM users ORDER BY id DESC");
?>

<html lang="en">

  <head>
    <title>Homepage</title>
  </head>

  <body>
    <h2>Homepage</h2>
    <p>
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
      // We use a "while" loop to iterate through each record returned by our query.
      // The "mysqli_fetch_assoc()" function fetches a row of data as an associative array.
      // Loop stops when there are no more records (returns null).
      // Official documentation: https://www.php.net/manual/en/function.mysqli-fetch-assoc.php
      while ($res = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        echo "<td>" . $res["name"] . "</td>";
        echo "<td>" . $res["age"] . "</td>";
        echo "<td>" . $res["email"] . "</td>";
        // We pass the "id" of the record via the URL (query string parameter) to update.php and delete.php.
        // This allows the next script to know exactly which user to process.
        echo "<td><a href=\"update.php?id={$res["id"]}\">Edit</a> |
          <a href=\"delete.php?id={$res["id"]}\" onClick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a></td>";
        echo "</tr>";
      }
      ?>
    </table>
  </body>

</html>