<?php
session_start();

$host = "localhost";
$user = "root";
$pass = ""; // En XAMPP por defecto es vacío
$db   = "aula_virtual";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Error de conexión a la base de datos: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");
?>
