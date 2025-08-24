<?php
include_once 'auth_check.php';
// Solo los administradores pueden gestionar usuarios
if (!check_auth() || !check_admin()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado."]);
    exit();
}

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method) {
    case 'GET':
        // Obtener todos los usuarios sin el hash de la contraseña
        $stmt = $db->prepare("SELECT id, username, full_name, role, is_active FROM usuarios ORDER BY username ASC");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;

    case 'POST':
        // Crear un nuevo usuario
        $data = json_decode(file_get_contents("php://input"));

        if (empty($data->username) || empty($data->password) || empty($data->full_name) || empty($data->role)) {
            http_response_code(400);
            echo json_encode(["message" => "Datos incompletos para crear usuario."]);
            exit();
        }

        $password_hash = password_hash($data->password, PASSWORD_DEFAULT);
        
        $query = "INSERT INTO usuarios (username, password_hash, full_name, role, is_active) VALUES (:username, :password_hash, :full_name, :role, :is_active)";
        $stmt = $db->prepare($query);

        $stmt->bindParam(':username', $data->username);
        $stmt->bindParam(':password_hash', $password_hash);
        $stmt->bindParam(':full_name', $data->full_name);
        $stmt->bindParam(':role', $data->role);
        $stmt->bindParam(':is_active', $data->is_active, PDO::PARAM_BOOL);

        if($stmt->execute()) { http_response_code(201); echo json_encode(["message" => "Usuario creado."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo crear el usuario. El username puede que ya exista."]); }
        break;

    case 'PUT':
        // Actualizar un usuario existente
        $data = json_decode(file_get_contents("php://input"));
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

        if (!$id) {
            http_response_code(400);
            echo json_encode(["message" => "ID de usuario no proporcionado."]);
            exit();
        }

        // Construir la consulta dinámicamente
        $query = "UPDATE usuarios SET username = :username, full_name = :full_name, role = :role, is_active = :is_active";
        // Solo actualizar la contraseña si se proporciona una nueva
        if (!empty($data->password)) {
            $query .= ", password_hash = :password_hash";
        }
        $query .= " WHERE id = :id";
        
        $stmt = $db->prepare($query);

        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':username', $data->username);
        $stmt->bindParam(':full_name', $data->full_name);
        $stmt->bindParam(':role', $data->role);
        $stmt->bindParam(':is_active', $data->is_active, PDO::PARAM_BOOL);

        if (!empty($data->password)) {
            $password_hash = password_hash($data->password, PASSWORD_DEFAULT);
            $stmt->bindParam(':password_hash', $password_hash);
        }

        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Usuario actualizado."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo actualizar el usuario."]); }
        break;

    case 'DELETE':
        // Eliminar un usuario (o desactivarlo)
        // Por seguridad, es mejor desactivar que eliminar permanentemente
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        $query = "UPDATE usuarios SET is_active = FALSE WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Usuario desactivado."]); } 
        else { http_response_code(503); echo json_encode(["message" => "No se pudo desactivar el usuario."]); }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>