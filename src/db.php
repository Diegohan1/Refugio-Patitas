<?php
// Configuración de conexión
$host = getenv('DB_HOST') ?: 'db';         // Host del contenedor MySQL
$db   = getenv('DB_NAME') ?: 'refugio';    // Nombre de la base de datos
$user = getenv('DB_USER') ?: 'refugio_user'; // Usuario de la base de datos
$pass = getenv('DB_PASS') ?: 'refugio_pass'; // Contraseña

try {
    // Conexión PDO
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    // Modo de errores: excepciones
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // Mostrar error y detener ejecución si falla la conexión
    die("Error de conexión a la base de datos: " . $e->getMessage());
}
