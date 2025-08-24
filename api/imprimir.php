<?php
// Archivo: api/imprimir.php (ACTUALIZADO)

// Este endpoint centralizará la obtención de datos para cualquier impresión
include_once 'auth_check.php';
if (!check_auth()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado."]);
    exit();
}

include_once '../config/database.php';
$database = new Database();
$db = $database->getConnection();

$tipo = filter_input(INPUT_GET, 'tipo', FILTER_SANITIZE_STRING);
$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

if (!$tipo || !$id) {
    http_response_code(400);
    echo json_encode(["message" => "Tipo y ID son requeridos."]);
    exit();
}

$response = [];

// 1. Obtener datos de la empresa
$stmt_empresa = $db->prepare("SELECT * FROM empresa_config WHERE id = 1");
$stmt_empresa->execute();
$response['empresa'] = $stmt_empresa->fetch(PDO::FETCH_ASSOC);

// 2. Obtener datos del documento principal (venta o compra)
if ($tipo === 'venta') {
    $stmt_doc = $db->prepare("SELECT v.*, c.name as cliente_nombre, c.phone as cliente_telefono, c.email as cliente_email FROM facturas v JOIN clientes c ON v.cliente_id = c.id WHERE v.id = :id");
    $stmt_doc->bindParam(':id', $id);
    $stmt_doc->execute();
    $response['documento'] = $stmt_doc->fetch(PDO::FETCH_ASSOC);

    // Obtener los items de la factura
    $stmt_items = $db->prepare("SELECT fi.*, p.name as producto_nombre, cat.nombre as categoria_nombre 
                                FROM factura_items fi 
                                JOIN productos p ON fi.producto_id = p.id 
                                LEFT JOIN categorias cat ON p.categoria_id = cat.id
                                WHERE fi.factura_id = :id");
    $stmt_items->bindParam(':id', $id);
    $stmt_items->execute();
    $items = $stmt_items->fetchAll(PDO::FETCH_ASSOC);

    // NUEVO: Obtener los IMEIs para cada item que sea un teléfono
    $stmt_imeis = $db->prepare("SELECT imei FROM producto_imeis WHERE factura_id = :factura_id AND producto_id = :producto_id");

    foreach ($items as $key => $item) {
        // Asumiendo que la categoría 'Telefono' existe y es consistente
        if (isset($item['categoria_nombre']) && strtolower($item['categoria_nombre']) === 'telefono') {
            $stmt_imeis->execute([
                ':factura_id' => $id,
                ':producto_id' => $item['producto_id']
            ]);
            $imeis_result = $stmt_imeis->fetchAll(PDO::FETCH_COLUMN);
            $items[$key]['imeis'] = $imeis_result;
        }
    }
    
    $response['items'] = $items;

} elseif ($tipo === 'compra') {
    $stmt_doc = $db->prepare("SELECT c.*, s.company as suplidor_nombre, s.contact as suplidor_contacto, s.phone as suplidor_telefono FROM compras c JOIN suplidores s ON c.suplidor_id = s.id WHERE c.id = :id");
    $stmt_doc->bindParam(':id', $id);
    $stmt_doc->execute();
    $response['documento'] = $stmt_doc->fetch(PDO::FETCH_ASSOC);

    $stmt_items = $db->prepare("SELECT ci.*, p.name as producto_nombre FROM compra_items ci JOIN productos p ON ci.producto_id = p.id WHERE ci.compra_id = :id");
    $stmt_items->bindParam(':id', $id);
    $stmt_items->execute();
    $response['items'] = $stmt_items->fetchAll(PDO::FETCH_ASSOC);
}

http_response_code(200);
echo json_encode($response);
?>
