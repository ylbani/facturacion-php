<?php
// Archivo: api/public_categorias.php (NUEVO ARCHIVO)
// Endpoint público y de solo lectura para obtener las categorías.

header("Access-Control-Allow-Origin: *"); // Permite el acceso desde cualquier dominio
header("Content-Type: application/json; charset=UTF-8");

// No incluimos auth_check.php para que sea público
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    $query = "SELECT id, nombre FROM categorias ORDER BY nombre ASC";
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode($results);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error al obtener las categorías."]);
}
?>