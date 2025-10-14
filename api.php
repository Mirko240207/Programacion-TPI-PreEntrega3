<?php
// api.php - API REST para el colegio_guevara

// Configuración de cabeceras para permitir CORS y devolver JSON
header('Content-Type: application/json');
// agrego header('Access-Control-Allow-Origin: *'); si mi frontend no está en el mismo dominio.

// Incluye el archivo de conexión a la base de datos
require 'db_connect.php'; 

// Obtiene la acción solicitada desde la URL (ej: api.php?action=login)
$action = $_GET['action'] ?? '';
$response = [];

try {
    switch ($action) {
        case 'login':
            // ------------------ LÓGICA DE LOGIN ------------------
            // Las credenciales se envían por método POST
            $correo = $_POST['correo'] ?? '';
            $contrasena = $_POST['contrasena'] ?? '';

            // Usamos una consulta preparada para mayor seguridad (anti inyección SQL)
            $stmt = $conn->prepare("SELECT id_usuario, nombre, correo, rol FROM usuarios WHERE correo = ? AND contrasena = ?");
            // En la tabla `usuarios` el usuario 'Mirko Rodríguez' usa la contraseña '1234'.
            $stmt->execute([$correo, $contrasena]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user) {
                // Login exitoso: devuelve el usuario sin la contraseña
                $response = ['success' => true, 'user' => $user];
            } else {
                // Login fallido
                $response = ['success' => false, 'message' => 'Credenciales incorrectas.'];
            }
            break;

        case 'get_notas_alumno':
            // ------------------ LÓGICA PARA OBTENER NOTAS ------------------
            // El ID de usuario se espera por GET (ej: ?action=get_notas_alumno&id_usuario=1)
            $id_usuario = $_GET['id_usuario'] ?? 0;
            
            // Consulta que une la tabla 'notas' con 'materias' para obtener el nombre de la materia.
            $stmt = $conn->prepare("
                SELECT 
                    m.nombre AS materia, 
                    n.nota_final 
                FROM notas n
                JOIN materias m ON n.id_materia = m.id_materia
                WHERE n.id_usuario = ?
            ");
            $stmt->execute([$id_usuario]);
            $notas = $stmt->fetchAll(PDO::FETCH_ASSOC); // Obtiene todas las filas como un array asociativo
            $response = ['success' => true, 'notas' => $notas];
            break;
            
        case 'get_materias':
            // ------------------ LÓGICA PARA OBTENER MATERIAS ------------------
            $stmt = $conn->prepare("SELECT id_materia AS id, nombre FROM materias");
            $stmt->execute();
            $materias = $stmt->fetchAll(PDO::FETCH_ASSOC);
            $response = ['success' => true, 'materias' => $materias];
            break;
            
        // Se pueden añadir más casos (registro, carga de notas, etc.) aquí

        default:
            http_response_code(400);
            $response = ['error' => 'Acción no válida'];
            break;
    }

} catch (PDOException $e) {
    http_response_code(500); // Error interno del servidor
    $response = ['error' => 'Error en el servidor: ' . $e->getMessage()];
}

// Devuelve la respuesta final en formato JSON
echo json_encode($response);
?>