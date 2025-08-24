<?php
// Archivo: api/reportes.php (ACTUALIZADO)

include_once 'auth_check.php';
if (!check_auth()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado."]);
    exit();
}

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

$tipo = $data->tipo ?? '';

if (empty($tipo)) {
    http_response_code(400);
    echo json_encode(["message" => "Tipo de reporte es requerido."]);
    exit();
}

// Para reportes que usan fechas, las validamos.
if ($tipo !== 'inventario_actual') {
    if (empty($data->fecha_inicio) || empty($data->fecha_fin)) {
        http_response_code(400);
        echo json_encode(["message" => "Rango de fechas es requerido para este reporte."]);
        exit();
    }
    $fecha_inicio = $data->fecha_inicio;
    $fecha_fin = $data->fecha_fin;
}

$response = [];

try {
    switch ($tipo) {
        case 'ventas_rango':
            $query = "SELECT v.id, v.fecha, c.name as cliente_nombre, v.total 
                      FROM facturas v 
                      JOIN clientes c ON v.cliente_id = c.id 
                      WHERE v.fecha BETWEEN :fecha_inicio AND :fecha_fin 
                      ORDER BY v.fecha DESC";
            $stmt = $db->prepare($query);
            $stmt->execute([':fecha_inicio' => $fecha_inicio, ':fecha_fin' => $fecha_fin]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'productos_vendidos':
            $query = "SELECT p.name, SUM(fi.quantity) as cantidad_total, SUM(fi.total) as venta_total
                      FROM factura_items fi
                      JOIN productos p ON fi.producto_id = p.id
                      JOIN facturas f ON fi.factura_id = f.id
                      WHERE f.fecha BETWEEN :fecha_inicio AND :fecha_fin
                      GROUP BY p.name
                      ORDER BY cantidad_total DESC";
            $stmt = $db->prepare($query);
            $stmt->execute([':fecha_inicio' => $fecha_inicio, ':fecha_fin' => $fecha_fin]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;

        case 'ventas_cliente':
            $query = "SELECT c.name as cliente_nombre, COUNT(v.id) as numero_facturas, SUM(v.total) as total_comprado
                      FROM facturas v
                      JOIN clientes c ON v.cliente_id = c.id
                      WHERE v.fecha BETWEEN :fecha_inicio AND :fecha_fin
                      GROUP BY c.name
                      ORDER BY total_comprado DESC";
            $stmt = $db->prepare($query);
            $stmt->execute([':fecha_inicio' => $fecha_inicio, ':fecha_fin' => $fecha_fin]);
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
            
        case 'inventario_actual':
             $query = "SELECT p.id, p.name, c.nombre as categoria_nombre, p.stock, p.price, (p.stock * p.price) as valor_total
                      FROM productos p
                      LEFT JOIN categorias c ON p.categoria_id = c.id
                      ORDER BY p.name ASC";
            $stmt = $db->prepare($query);
            $stmt->execute();
            $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
            break;
        
        case 'ganancias_rango':
            $query = "SELECT 
                        (SELECT COALESCE(SUM(total), 0) FROM facturas WHERE fecha BETWEEN :fecha_inicio AND :fecha_fin) as total_ventas,
                        (SELECT COALESCE(SUM(total), 0) FROM compras WHERE fecha BETWEEN :fecha_inicio AND :fecha_fin) as total_compras";
            $stmt = $db->prepare($query);
            $stmt->execute([':fecha_inicio' => $fecha_inicio, ':fecha_fin' => $fecha_fin]);
            // Este reporte devuelve una sola fila
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            $result['ganancia_bruta'] = $result['total_ventas'] - $result['total_compras'];
            $response[] = $result; // Lo envolvemos en un array para consistencia
            break;

        default:
            http_response_code(400);
            echo json_encode(["message" => "Tipo de reporte no válido."]);
            exit();
    }

    http_response_code(200);
    echo json_encode($response);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error al generar el reporte.", "error" => $e->getMessage()]);
}
?>
