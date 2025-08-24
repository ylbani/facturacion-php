<?php
include_once 'auth_check.php';
if (!check_auth()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado."]);
    exit();
}

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$producto_id = filter_input(INPUT_GET, 'producto_id', FILTER_SANITIZE_NUMBER_INT);

if (!$producto_id) {
    http_response_code(400);
    echo json_encode(["message" => "ID de producto no proporcionado."]);
    exit();
}

$query = "SELECT id, imei FROM producto_imeis WHERE producto_id = :producto_id AND status = 'disponible'";
$stmt = $db->prepare($query);
$stmt->bindParam(':producto_id', $producto_id);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
echo json_encode($results);
?>