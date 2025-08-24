<?php
include_once 'auth_check.php';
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
        $stmt = $db->prepare("SELECT * FROM categorias ORDER BY nombre ASC");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $query = "INSERT INTO categorias (nombre, descripcion) VALUES (:nombre, :descripcion)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':nombre', $data->nombre);
        $stmt->bindParam(':descripcion', $data->descripcion);
        if($stmt->execute()) { http_response_code(201); echo json_encode(["message" => "Categoría creada."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo crear la categoría."]); }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        $query = "UPDATE categorias SET nombre = :nombre, descripcion = :descripcion WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':nombre', $data->nombre);
        $stmt->bindParam(':descripcion', $data->descripcion);
        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Categoría actualizada."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo actualizar la categoría."]); }
        break;

    case 'DELETE':
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        $query = "DELETE FROM categorias WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Categoría eliminada."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo eliminar. Puede que esté en uso."]); }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>