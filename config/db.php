<?php
// CONFIGURACIÓN DE LA BASE DE DATOS
$host = "localhost";      // Servidor
$usuario = "root";        // Usuario de MySQL
$contrasena = "";         // Contraseña de MySQL
$baseDatos = "chatbot_ia";   // Nombre de la base de datos

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$baseDatos;charset=utf8mb4",
        $usuario,
        $contrasena,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
