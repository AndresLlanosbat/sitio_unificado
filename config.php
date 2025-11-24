<?php
// Definición de los parámetros de conexión a la base de datos
$host = "localhost";   // Nombre del servidor (en este caso, el servidor local)
$user = "root";        // Usuario de la base de datos (por defecto en XAMPP es "root")
$pass = "";            // Contraseña del usuario (vacía por defecto en XAMPP)
$dbname = "belleza";   // Nombre de la base de datos a la que nos vamos a conectar

// Crear conexión con la base de datos usando la extensión MySQLi
$conn = new mysqli($host, $user, $pass, $dbname);

// Verificar si la conexión tuvo un error
if ($conn->connect_error) {
    // Si ocurre un error, se muestra un mensaje y se detiene la ejecución
    die("Error de conexión: " . $conn->connect_error);
}

// Iniciar una sesión en PHP
// Esto permite manejar variables de sesión para guardar datos de usuario,
// como el login o preferencias mientras navega por el sistema
session_start();
?>
