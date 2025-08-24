<?php

include_once 'auth_check.php';
if (!check_auth()) { // Chequea si el usuario está logueado
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado. Se requiere autenticación."]);
    exit();
}

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method) {
    case 'GET':
        $stmt = $db->prepare("SELECT * FROM clientes ORDER BY name ASC");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $query = "INSERT INTO clientes (name, phone, email) VALUES (:name, :phone, :email)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':name', $data->name);
        $stmt->bindParam(':phone', $data->phone);
        $stmt->bindParam(':email', $data->email);
        if($stmt->execute()) { http_response_code(201); echo json_encode(["message" => "Cliente creado."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo crear el cliente."]); }
        break;

    case 'PUT':
        $data = json_decode(file_get_contents("php://input"));
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        $query = "UPDATE clientes SET name = :name, phone = :phone, email = :email WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->bindParam(':name', $data->name);
        $stmt->bindParam(':phone', $data->phone);
        $stmt->bindParam(':email', $data->email);
        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Cliente actualizado."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo actualizar."]); }
        break;

    case 'DELETE':
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        $query = "DELETE FROM clientes WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Cliente eliminado."]); }
        else { http_response_code(503); echo json_encode(["message" => "No se pudo eliminar."]); }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>
