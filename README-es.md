# Guía para Principiantes: Aplicación CRUD Simple en PHP (MySQLi, sin PDO)

*Leer esta guía en Inglés:* [README.md](README.md)

¡Bienvenido a este proyecto de ejemplo educativo paso a paso para novatos en PHP!
Este repositorio está diseñado específicamente para principiantes que están aprendiendo PHP y conectividad a bases de datos por primera vez. Te enseña a realizar un sistema **CRUD** simple **sin PDO**, utilizando **MySQLi** (MySQL Improved) de forma procedural, sin patrones complejos de programación orientada a objetos ni frameworks.

## Tabla de Contenidos
1. ¿Qué es CRUD?
2. Requisitos
3. Explicación de la Base de Datos (Con Código)
4. Estableciendo la Conexión (Con Código)
5. Flujo de Trabajo del CRUD Detallado Paso a Paso (Con Código)
   - CREATE (create.php)
   - READ (read.php)
   - UPDATE (update.php)
   - DELETE (delete.php)
6. Conceptos de Seguridad para Principiantes
7. Cómo Probar el Proyecto

## 1. ¿Qué es CRUD?

**CRUD** es un acrónimo que representa las cuatro operaciones básicas que puedes realizar en una base de datos:
- **C**reate (Crear): Agregar nuevos registros (por ejemplo, registrar un nuevo usuario).
- **R**ead (Leer): Visualizar registros existentes (por ejemplo, listar todos los usuarios registrados).
- **U**pdate (Actualizar): Editar registros existentes (por ejemplo, cambiar el correo de un usuario).
- **D**elete (Eliminar): Borrar registros existentes (por ejemplo, eliminar un usuario).

## 2. Requisitos

Para ejecutar este proyecto, necesitas tres herramientas básicas:
1. **PHP**: El lenguaje de programación del lado del servidor que maneja la lógica.
2. **MySQL**: El sistema de gestión de bases de datos donde se guardan los datos de forma segura.
3. **Servidor Web**: Un entorno de servidor local como Apache para ejecutar tus archivos PHP en un navegador web. Te recomendamos ampliamente descargar uno de los siguientes servidores locales todo en uno:
   - [Laragon](https://laragon.org/) (Muy recomendado para Windows - rápido, simple y limpio)
   - [XAMPP](https://www.apachefriends.org/) (Excelente solución multiplataforma para Windows, macOS y Linux)

## 3. Explicación de la Base de Datos (Con Código)

Antes de que PHP pueda guardar información, debemos configurar un "hogar" para nuestros datos en MySQL. Hacemos esto utilizando **SQL** (Structured Query Language) en el archivo `database.sql`.

Aquí está el código exacto y lo que realiza:

```sql
-- Crea la base de datos llamada "test" si no existe
CREATE DATABASE IF NOT EXISTS test;

-- Selecciona y usa esta base de datos
USE test;

-- Crea la tabla "users" (usuarios)
CREATE TABLE IF NOT EXISTS users (
  id INT(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  age INT(3) NOT NULL,
  email VARCHAR(100) NOT NULL
);
```

- `CREATE DATABASE IF NOT EXISTS test;` -> Esto verifica si existe una base de datos llamada "test". Si no, la crea.
- `USE test;` -> Esto le indica a MySQL que todas las acciones siguientes deben realizarse dentro de la base de datos "test".
- `CREATE TABLE IF NOT EXISTS users (...)` -> Crea una tabla estructurada llamada "users" con cuatro columnas:
  - `id`: Un número único para cada usuario. Usa `AUTO_INCREMENT` para que MySQL numere automáticamente a cada nuevo usuario (1, 2, 3, etc.), y `PRIMARY KEY` para asegurar que ningún usuario comparta el mismo ID.
  - `name`: Un campo de texto de hasta 100 caracteres.
  - `age`: Un campo de número entero de hasta 3 dígitos.
  - `email`: Un campo de texto de hasta 100 caracteres.

## 4. Estableciendo la Conexión (Con Código)

Para conectar nuestros archivos PHP con nuestra base de datos MySQL, utilizamos el archivo `connection.php`.

Aquí está el código dentro de `connection.php`:

```php
<?php
$databaseHost = "localhost";
$databaseName = "test";
$databaseUsername = "root";
$databasePassword = "";

// Establece el puente con la base de datos (MySQLi procedural, sin PDO)
$mysqli = mysqli_connect($databaseHost, $databaseUsername, $databasePassword, $databaseName);

// Detiene la ejecución con un mensaje claro si falla la conexión
if (!$mysqli) {
  die("Database connection failed: " . mysqli_connect_error());
}

// Configura UTF-8 para manejar correctamente acentos y caracteres especiales
mysqli_set_charset($mysqli, "utf8mb4");
?>
```

- **Cómo funciona:**
  PHP utiliza la función incorporada `mysqli_connect()` para establecer un puente con MySQL. Necesita cuatro credenciales:
  1. **Host**: La ubicación del servidor (normalmente "localhost" en entornos locales).
  2. **Username**: La cuenta de usuario de la base de datos (por defecto es "root" en instalaciones locales).
  3. **Password**: La contraseña (por defecto está vacía "" para root en entornos locales).
  4. **Database Name**: El nombre de la base de datos a la que nos queremos conectar ("test").

Si `mysqli_connect()` tiene éxito, devuelve un objeto de conexión (guardado en la variable `$mysqli`) que pasaremos a todas nuestras operaciones con la base de datos.

## 5. Flujo de Trabajo del CRUD Detallado Paso a Paso (Con Código)

Este proyecto está diseñado bajo una arquitectura de **un solo archivo por operación**. Esto significa que cada archivo se encarga tanto de mostrar la interfaz visual como de ejecutar las consultas en la base de datos. Veamos cómo funciona cada archivo por dentro.

### C: CREATE (`create.php`)
Este archivo se encarga de agregar un nuevo usuario a la base de datos. Funciona en dos fases dependiendo de cómo sea solicitado:

#### Fase 1: Mostrar el Formulario (Petición GET)
Cuando abres `create.php` en tu navegador por primera vez:
1. El script inicializa tres variables vacías: `$name = ""; $age = ""; $email = "";`.
2. PHP renderiza un formulario HTML limpio con tres campos (`text`, `number` y `email`). Debido a que inicializamos las variables al inicio del archivo, estas se imprimen de forma segura como valores vacíos: `value="<?php echo $name; ?>"`.

#### Fase 2: Procesar el Envío (Petición POST)
Cuando el usuario llena el formulario y hace clic en el botón "Add" (Agregar):
1. El formulario envía una petición `POST` de regreso al mismo archivo `create.php`.
2. El script detecta el envío usando `isset($_POST["submit"])`.
3. **Sanitización:** Limpiamos las entradas usando `mysqli_real_escape_string()`. Esto es crucial porque desactiva caracteres especiales como comillas (`'`) que podrían alterar nuestras consultas a la base de datos (técnica conocida como Inyección SQL).
4. **Validación:** Comprobamos si algún campo se dejó vacío usando `empty()`.
5. **Ejecución en la Base de Datos:** Si no hay errores, ejecutamos la consulta:
   ``INSERT INTO users (`name`, `age`, `email`) VALUES ('$name', '$age', '$email')``

Aquí está el código PHP clave para el procesamiento:

```php
// Si el formulario ha sido enviado utilizando el método POST
if (isset($_POST["submit"])) {
  // Sanitiza las entradas del usuario
  $name = mysqli_real_escape_string($mysqli, $_POST["name"]);
  $age = mysqli_real_escape_string($mysqli, $_POST["age"]);
  $email = mysqli_real_escape_string($mysqli, $_POST["email"]);

  // Valida los campos
  if (empty($name)) { $errors[] = "The Name field is empty."; }
  if (empty($age)) { $errors[] = "The Age field is empty."; }
  if (empty($email)) { $errors[] = "The Email field is empty."; }

  // Guarda en la base de datos si no hay errores
  if (empty($errors)) {
    $result = mysqli_query($mysqli, "INSERT INTO users (`name`, `age`, `email`) VALUES ('$name', '$age', '$email')");
    if ($result) {
      $successMessage = "Data added successfully!";
      // Limpia los campos
      $name = $age = $email = "";
    }
  }
}
```

### R: READ (`read.php`)
Este archivo actúa como nuestra página de inicio y lista todos los registros actuales de la base de datos en una tabla HTML.

#### Ejecución Paso a Paso:
1. Incluimos la conexión a la base de datos a través de `require_once("connection.php")`.
2. Ejecutamos la consulta `SELECT * FROM users ORDER BY id DESC` para recuperar todas las columnas de todos los usuarios.
3. Recorremos los resultados de la base de datos utilizando un ciclo `while` combinado con `mysqli_fetch_assoc($result)`.

Aquí está el código PHP clave para la lectura y el ciclo:

```php
// Ejecuta la consulta select
$result = mysqli_query($mysqli, "SELECT * FROM users ORDER BY id DESC");

// Recorre y recupera cada fila como un arreglo asociativo
while ($res = mysqli_fetch_assoc($result)) {
  echo "<tr>";
  echo "<td>" . $res["name"] . "</td>";
  echo "<td>" . $res["age"] . "</td>";
  echo "<td>" . $res["email"] . "</td>";
  // Enlace que pasa el ID único en la cadena de consulta (URL)
  echo "<td><a href=\"update.php?id={$res["id"]}\">Edit</a> | 
  <a href=\"delete.php?id={$res["id"]}\" onClick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a></td>";
  echo "</tr>";
}
```

### U: UPDATE (`update.php`)
Este archivo te permite editar la información de un usuario existente.

#### Fase 1: Cargar los Datos Actuales (Petición GET)
Cuando haces clic en "Edit" (Editar) en la página de inicio:
1. La URL te dirige a `update.php?id=3`.
2. El script extrae el ID usando `$_GET["id"]` y lo convierte a un entero `(int)` por seguridad.
3. PHP se conecta a la base de datos y recupera el registro de ese usuario en específico:
   `SELECT * FROM users WHERE id = $id`
4. Los valores recuperados se cargan en las variables `$name`, `$age` y `$email`, pre-llenando los campos de entrada HTML.

#### Fase 2: Procesar la Actualización (Petición POST)
Cuando el usuario modifica los valores y hace clic en "Update" (Actualizar):
1. El formulario envía una petición `POST` de regreso a `update.php`.
2. PHP ejecuta la consulta SQL de actualización:
   ``UPDATE users SET `name` = '$name', `age` = '$age', `email` = '$email' WHERE `id` = $id``

Aquí está el código clave del procesamiento:

```php
// Recupera el ID de forma segura
$id = isset($_GET["id"]) ? (int) $_GET["id"] : (isset($_POST["id"]) ? (int) $_POST["id"] : 0);

if (isset($_POST["update"])) {
  $name = mysqli_real_escape_string($mysqli, $_POST["name"]);
  $age = mysqli_real_escape_string($mysqli, $_POST["age"]);
  $email = mysqli_real_escape_string($mysqli, $_POST["email"]);

  if (empty($errors)) {
    // Realiza la actualización en la base de datos
    $result = mysqli_query($mysqli, "UPDATE users SET `name` = '$name', `age` = '$age', `email` = '$email' WHERE `id` = $id");
    if ($result) {
      $successMessage = "Data updated successfully!";
    }
  }
} else {
  // Carga el registro desde la base de datos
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
Este archivo no tiene interfaz de usuario (HTML). Realiza una acción rápida tras bambalinas y redirige inmediatamente al usuario.

#### Ejecución Paso a Paso:
1. Al hacer clic en "Delete" (Eliminar) en la página de inicio, tu navegador solicita `delete.php?id=ID`.
2. El script extrae el ID y lo convierte a un entero.
3. Ejecuta la sentencia SQL para eliminar el registro.
4. Una vez completado, PHP usa la función `header("Location: read.php")` para redirigir instantáneamente de regreso a `read.php`.

Aquí está el código exacto dentro de `delete.php`:

```php
<?php
require_once("connection.php");

// Recupera el ID de forma segura y lo convierte a entero
$id = isset($_GET["id"]) ? (int) $_GET["id"] : 0;

// Solo ejecuta la eliminación si el ID es válido
if ($id > 0) {
  mysqli_query($mysqli, "DELETE FROM users WHERE id = $id");
}

// Redirige de regreso al listado principal y detiene la ejecución
header("Location: read.php");
exit;
?>
```

## 6. Conceptos de Seguridad para Principiantes

Como estudiante, debes comprender por qué se usaron ciertas funciones en este proyecto:

- **¿Qué es la Inyección SQL?**
  Si un usuario escribe `"; DROP TABLE users; --` dentro de un formulario y lo insertamos directo a una consulta, la base de datos podría ejecutar la orden de borrar la tabla.
- **Cómo la prevenimos:**
  Utilizamos `mysqli_real_escape_string()`. Esta función analiza la entrada del usuario y agrega barras invertidas antes de caracteres especiales (como comillas). Esto le indica a MySQL que trate la entrada como texto puro, no como código ejecutable.
- **Por qué convertimos los IDs a `(int)`:**
  Al escribir `(int) $_GET["id"]`, garantizamos que la variable del ID sea estrictamente un número. Si un usuario intenta inyectar texto malicioso en la URL (por ejemplo, `delete.php?id=abc`), se convertirá automáticamente a `0`, bloqueando la inyección SQL a través del navegador.
- **Por qué usamos `htmlspecialchars()` al mostrar datos:**
  Al imprimir valores de la base de datos dentro de HTML, `htmlspecialchars()` convierte caracteres como `<` y `>` en texto seguro para que ningún código HTML o JavaScript malicioso se ejecute en el navegador (previniendo ataques XSS).

## 7. Cómo Probar el Proyecto

1. Inicia tu servidor web local (Laragon, XAMPP, etc.).
2. Importa `database.sql` en tu administrador de base de datos (como phpMyAdmin o la herramienta de base de datos en Laragon).
3. Abre `connection.php` y verifica que el host, usuario, contraseña y nombre de la base de datos coincidan con los de tu entorno local.
4. Abre tu navegador web y navega directamente al directorio raíz del proyecto:
   `http://localhost/simple-crud-php/`
   *(Nota: `index.php` redirigirá automáticamente tu navegador a `read.php`.)*
5. ¡Prueba agregando un nuevo registro, editándolo, visualizando la tabla de la página de inicio y eliminando un registro para ver el ciclo CRUD completo en acción!
