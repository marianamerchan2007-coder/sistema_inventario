<?php
date_default_timezone_set('America/Bogota');

$host = getenv("DB_HOST");
$port = getenv("DB_PORT");
$dbname = getenv("DB_NAME");
$user = getenv("DB_USER");
$password = getenv("DB_PASSWORD");

try {

    $conexion = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $user,
        $password,
        [
            PDO::MYSQL_ATTR_SSL_CA => __DIR__ . "/certificados/ca.pem",
            PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => false,
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]
    );

    $conexion->exec("SET time_zone = '-05:00'");

} catch (PDOException $e) {
    error_log("Error de conexión - Inventario: " . $e->getMessage());
    die("No fue posible conectar con el sistema. Por favor, comunícate con el administrador del sistema.");
}

?>