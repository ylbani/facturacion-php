<?php
// Archivo: api/public_productos.php (NUEVO ARCHIVO)
// Endpoint público y de solo lectura para obtener los productos.

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

// No incluimos auth_check.php para que sea público
include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Seleccionamos solo los datos públicos y unimos con categorías para obtener el nombre.
    // Mostramos solo productos con stock mayor a cero.
    $query = "SELECT p.id, p.name, p.price, p.stock, p.categoria_id, p.imagen_url, c.nombre as categoria_nombre 
              FROM productos p 
              LEFT JOIN categorias c ON p.categoria_id = c.id 
              WHERE p.stock > 0
              ORDER BY p.name ASC";
              
    $stmt = $db->prepare($query);
    $stmt->execute();
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    http_response_code(200);
    echo json_encode($results);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error al obtener los productos."]);
}
?>