<?php
// db_connect.php - Configuración de conexión a la BD
$servername = "localhost";
$username = "root"; // usuario
$password = "";     // contraseña
$dbname = "colegio_guevara";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    // Configura el modo de error de PDO a excepción
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    // Si la conexión falla, muestra un error y detiene la ejecución
    http_response_code(500);
    echo json_encode(["error" => "Error de conexión a la base de datos: " . $e->getMessage()]);
    exit();
}
?>