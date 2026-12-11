# Beginner's Guide: Simple PHP CRUD Application (MySQLi, Without PDO)

*Read this guide in Spanish:* [README-es.md](README-es.md)

Welcome to this beginner-friendly, step-by-step educational example!
This repository is designed specifically for PHP beginners who are learning database connectivity for the first time. It teaches how to build a simple **CRUD** system **without PDO**, using procedural **MySQLi** (MySQL Improved), without complex object-oriented patterns or frameworks.

## Table of Contents
1. What is CRUD?
2. Requirements
3. Database Setup Explained (With Code)
4. Establishing the Connection (With Code)
5. Detailed Step-by-Step CRUD Workflow (With Code)
   - CREATE (create.php)
   - READ (read.php)
   - UPDATE (update.php)
   - DELETE (delete.php)
6. Security Concepts for Beginners
7. How to Test the Project

## 1. What is CRUD?

**CRUD** is an acronym representing the four basic operations you can perform on a database:
- **C**reate: Adding new records (e.g., adding a new user).
- **R**ead: Viewing existing records (e.g., listing all registered users).
- **U**pdate: Editing existing records (e.g., changing a user's email address).
- **D**elete: Removing existing records (e.g., deleting a user).

## 2. Requirements

To run this project, you need three basic tools:
1. **PHP**: The scripting language that runs on your server to handle logic.
2. **MySQL**: The database system where user records are stored safely.
3. **Web Server**: A local server environment like Apache to run your PHP files in a web browser. We highly recommend downloading one of these local servers:
   - [Laragon](https://laragon.org/) (Highly recommended for Windows - fast, simple, and clean)
   - [XAMPP](https://www.apachefriends.org/) (Excellent cross-platform solution for Windows, macOS, and Linux)

## 3. Database Setup Explained (With Code)

Before PHP can save any information, we need to set up a "home" for our data in MySQL. We do this using **SQL** (Structured Query Language) in the `database.sql` file.

Here is the exact code and what it does:

```sql
-- Create a database named "test" if it does not already exist
CREATE DATABASE IF NOT EXISTS test;

-- Choose to use this database
USE test;

-- Create the "users" table
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT(3) NOT NULL,
  email VARCHAR(100) NOT NULL
);
```

- `CREATE DATABASE IF NOT EXISTS test;` -> This checks if a database named "test" exists. If not, it creates it.
- `USE test;` -> This tells MySQL that all subsequent actions should be done inside the "test" database.
- `CREATE TABLE IF NOT EXISTS users (...)` -> This creates a structured table named "users" with four columns:
  - `id`: A unique number for each user. It uses `AUTO_INCREMENT` so MySQL automatically numbers each new user (1, 2, 3, etc.), and `PRIMARY KEY` to make sure no two users ever share the same ID.
  - `name`: A text field up to 100 characters.
  - `age`: An integer field up to 3 digits.
  - `email`: A text field up to 100 characters.

## 4. Establishing the Connection (With Code)

To connect our PHP files with our MySQL database, we use the `connection.php` file.

Here is the code inside `connection.php`:

```php
<?php
$databaseHost = "localhost";
$databaseName = "test";
$databaseUsername = "root";
$databasePassword = "";

// Establish database bridge (procedural MySQLi, without PDO)
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

// Stop with a clear message if the connection fails
if (!$mysqli) {
  die("Database connection failed: " . mysqli_connect_error());
}

// Use UTF-8 encoding so accents and special characters are handled properly
mysqli_set_charset($mysqli, "utf8mb4");
?>
```

- **How it works:**
  PHP uses the built-in function `mysqli_connect()` to establish a bridge to MySQL. It needs four credentials:
  1. **Host**: The location of the server (usually "localhost" for local environments).
  2. **Username**: The database user account (default is "root" in local setups).
  3. **Password**: The password (default is empty "" for root in local setups).
  4. **Database Name**: The database we want to connect to ("test").

If `mysqli_connect()` succeeds, it returns a connection object (stored in the `$mysqli` variable) which we pass to all our database operations.

## 5. Detailed Step-by-Step CRUD Workflow (With Code)

This project is designed with a **single-file per operation** architecture. This means each file handles both showing the interface to the user and executing the database queries. Let's look at how each file works under the hood.

### C: CREATE (`create.php`)
This file handles adding a new user to the database. It works in two phases depending on how it is requested:

#### Phase 1: Showing the Form (GET Request)
When you first open `create.php` in your browser:
1. The script initializes three empty variables: `$name = ""; $age = ""; $email = "";`.
2. PHP renders a clean HTML form with three inputs (`text`, `number`, and `email`). Because we initialized the variables at the top, they are safely printed as empty values `value="<?php echo $name; ?>"`.

#### Phase 2: Processing the Submission (POST Request)
When the user fills out the form and clicks "Add":
1. The form sends a `POST` request back to `create.php` itself.
2. The script detects the submission via `isset($_POST["submit"])`.
3. **Sanitization:** We clean inputs to disable characters like quotes (`'`) that could alter our database queries (known as SQL Injection).
4. **Validation:** We check if any fields were left empty using `empty()`.
5. **Database Execution:** If there are no errors, we execute:
   ``INSERT INTO users (`name`, `age`, `email`) VALUES ('$name', '$age', '$email')``

Here is the key PHP processing code:

```php
// If the form has been submitted using the POST method
if (isset($_POST["submit"])) {
  // Sanitize user inputs
  $name = mysqli_real_escape_string($mysqli, $_POST["name"]);
  $age = mysqli_real_escape_string($mysqli, $_POST["age"]);
  $email = mysqli_real_escape_string($mysqli, $_POST["email"]);

  // Validate fields
  if (empty($name)) { $errors[] = "The Name field is empty."; }
  if (empty($age)) { $errors[] = "The Age field is empty."; }
  if (empty($email)) { $errors[] = "The Email field is empty."; }

  // Save to database if no errors
  if (empty($errors)) {
    $result = mysqli_query($mysqli, "INSERT INTO users (`name`, `age`, `email`) VALUES ('$name', '$age', '$email')");
    if ($result) {
      $successMessage = "Data added successfully!";
      // Clear fields
      $name = $age = $email = "";
    }
  }
}
```

### R: READ (`read.php`)
This file acts as our homepage and lists all current records from the database in an HTML table.

#### Step-by-Step Execution:
1. We include the database connection via `require_once("connection.php")`.
2. We run the query `SELECT * FROM users ORDER BY id DESC` to retrieve all columns for all users.
3. We loop through the database results using a `while` loop combined with `mysqli_fetch_assoc($result)`.

Here is the key PHP reading and loop code:

```php
// Execute the select query
$result = mysqli_query($mysqli, "SELECT * FROM users ORDER BY id DESC");

// Loop and fetch row as an associative array
while ($res = mysqli_fetch_assoc($result)) {
  echo "<tr>";
  echo "<td>" . $res["name"] . "</td>";
  echo "<td>" . $res["age"] . "</td>";
  echo "<td>" . $res["email"] . "</td>";
  // Link passing the unique ID in the query string
  echo "<td><a href=\"update.php?id={$res["id"]}\">Edit</a> | 
  <a href=\"delete.php?id={$res["id"]}\" onClick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a></td>";
  echo "</tr>";
}
```

### U: UPDATE (`update.php`)
This file allows you to edit an existing user's data.

#### Phase 1: Loading the Current Data (GET Request)
When you click "Edit" on the homepage:
1. The URL sends you to `update.php?id=3`.
2. The script extracts the ID using `$_GET["id"]` and casts it to an integer `(int)` for safety.
3. PHP connects to the database and fetches that specific user's record:
   `SELECT * FROM users WHERE id = $id`
4. The retrieved values are populated into variables `$name`, `$age`, and `$email` and pre-filled in the HTML inputs.

#### Phase 2: Processing the Update (POST Request)
When the user edits the values and clicks "Update":
1. The form submits a `POST` request back to `update.php`.
2. PHP runs the SQL update query:
   ``UPDATE users SET `name` = '$name', `age` = '$age', `email` = '$email' WHERE `id` = $id``

Here is the key processing code:

```php
// Retrieve the ID safely
$id = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($_POST["id"]) ? (int) $_POST["id"] : 0);

if (isset($_POST["update"])) {
  $name = mysqli_real_escape_string($mysqli, $_POST["name"]);
  $age = mysqli_real_escape_string($mysqli, $_POST["age"]);
  $email = mysqli_real_escape_string($mysqli, $_POST["email"]);

  if (empty($errors)) {
    // Perform update in database
    $result = mysqli_query($mysqli, "UPDATE users SET `name` = '$name', `age` = '$age', `email` = '$email' WHERE `id` = $id");
    if ($result) {
      $successMessage = "Data updated successfully!";
    }
  }
} else {
  // Load record from database
  $result = mysqli_query($mysqli, "SELECT * FROM users WHERE id = $id");
  if ($result && mysqli_num_rows($result) > 0) {
    $resultData = mysqli_fetch_assoc($result);
    $name = $resultData["name"];
    $age = $resultData["age"];
    $email = $resultData["email"];
  }
}
```

### D: DELETE (`delete.php`)
This file has no user interface (HTML). It performs a quick action behind the scenes and immediately redirects the user.

#### Step-by-Step Execution:
1. When you click "Delete" on the homepage, your browser requests `delete.php?id=ID`.
2. The script extracts the ID and casts it to an integer.
3. It executes the SQL delete statement.
4. Once complete, PHP uses the `header("Location: read.php")` function to instantly redirect back to `read.php`.

Here is the exact code inside `delete.php`:

```php
<?php
require_once("connection.php");

// Retrieve ID safely and cast to int
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Only execute deletion if the ID is valid
if ($id > 0) {
  mysqli_query($mysqli, "DELETE FROM users WHERE id = $id");
}

// Redirect back to main list and stop execution
header("Location: read.php");
exit;
?>
```

## 6. Security Concepts for Beginners

As a student, you should understand why certain functions were used in this project:

- **What is SQL Injection?**
  If a user types `"; DROP TABLE users; --` into a form, and we insert it directly into a query, the database might run the drop table command.
- **How we prevent it:**
  We use `mysqli_real_escape_string()`. This function automatically scans user input and adds backslashes before special characters (like quotes). This tells MySQL to treat the input as pure text, not executable code.
- **Why we cast IDs to `(int)`:**
  By writing `(int) $_GET["id"]`, we guarantee that the ID variable is strictly a number. If a user tries to inject malicious text into the URL (e.g. `delete.php?id=abc`), it gets converted to `0`, preventing any SQL injection through the URL.
- **Why we use `htmlspecialchars()` when displaying data:**
  When printing database values inside HTML, `htmlspecialchars()` converts characters like `<` and `>` into safe text so malicious HTML or JavaScript cannot run in the browser (preventing XSS).

## 7. How to Test the Project

1. Start your local web server (Laragon, XAMPP, etc.).
2. Import `database.sql` into your database administrator (such as phpMyAdmin or Database tool in Laragon).
3. Open `connection.php` and verify that the database host, user, password, and database name match your local environment.
4. Open your web browser and navigate directly to the project root directory:
   `http://localhost/simple-crud-php/`
   *(Note: `index.php` will automatically redirect your browser to `read.php`.)*
5. Test adding a new record, editing it, viewing the homepage table, and deleting a record to watch the entire CRUD cycle in action!
