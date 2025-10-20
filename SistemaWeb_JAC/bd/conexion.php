<?php
// Configuración de conexión (en producción, usa variables de entorno para $pass)
$host = "localhost";
$user = "root";
$pass = "";
$db = "sistema_web";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION); // Errores automáticos
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage()); // En producción: solo "Error de conexión"
}
?>