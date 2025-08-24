<?php
// Archivo: api/dashboard.php

include_once 'auth_check.php';
if (!check_auth()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado. Se requiere autenticación."]);
    exit();
}

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // 1. Ventas totales del mes actual
    $query_ventas = "SELECT COALESCE(SUM(total), 0) as total_ventas FROM facturas WHERE EXTRACT(MONTH FROM fecha) = EXTRACT(MONTH FROM NOW()) AND EXTRACT(YEAR FROM fecha) = EXTRACT(YEAR FROM NOW())";
    $stmt_ventas = $db->prepare($query_ventas);
    $stmt_ventas->execute();
    $ventas_mes = $stmt_ventas->fetch(PDO::FETCH_ASSOC)['total_ventas'];

    // 2. Total de facturas del mes actual
    $query_facturas_count = "SELECT COUNT(id) as total_facturas FROM facturas WHERE EXTRACT(MONTH FROM fecha) = EXTRACT(MONTH FROM NOW()) AND EXTRACT(YEAR FROM fecha) = EXTRACT(YEAR FROM NOW())";
    $stmt_facturas_count = $db->prepare($query_facturas_count);
    $stmt_facturas_count->execute();
    $facturas_mes = $stmt_facturas_count->fetch(PDO::FETCH_ASSOC)['total_facturas'];

    // 3. Compras totales del mes actual
    $query_compras = "SELECT COALESCE(SUM(total), 0) as total_compras FROM compras WHERE EXTRACT(MONTH FROM fecha) = EXTRACT(MONTH FROM NOW()) AND EXTRACT(YEAR FROM fecha) = EXTRACT(YEAR FROM NOW())";
    $stmt_compras = $db->prepare($query_compras);
    $stmt_compras->execute();
    $compras_mes = $stmt_compras->fetch(PDO::FETCH_ASSOC)['total_compras'];

    // 4. Total de clientes
    $query_clientes = "SELECT COUNT(id) as total_clientes FROM clientes";
    $stmt_clientes = $db->prepare($query_clientes);
    $stmt_clientes->execute();
    $total_clientes = $stmt_clientes->fetch(PDO::FETCH_ASSOC)['total_clientes'];

    // 5. Productos más vendidos (Top 5 por cantidad)
    $query_top_productos = "SELECT p.name, SUM(fi.quantity) as cantidad_vendida 
                            FROM factura_items fi 
                            JOIN productos p ON fi.producto_id = p.id 
                            GROUP BY p.name 
                            ORDER BY cantidad_vendida DESC 
                            LIMIT 5";
    $stmt_top_productos = $db->prepare($query_top_productos);
    $stmt_top_productos->execute();
    $top_productos = $stmt_top_productos->fetchAll(PDO::FETCH_ASSOC);

    // 6. Productos con bajo stock (Menos de 5 unidades)
    $query_low_stock = "SELECT name, stock FROM productos WHERE stock < 5 ORDER BY stock ASC LIMIT 5";
    $stmt_low_stock = $db->prepare($query_low_stock);
    $stmt_low_stock->execute();
    $low_stock_productos = $stmt_low_stock->fetchAll(PDO::FETCH_ASSOC);

    // Ensamblar la respuesta
    $dashboard_data = [
        "ventas_mes" => $ventas_mes,
        "facturas_mes" => $facturas_mes,
        "compras_mes" => $compras_mes,
        "total_clientes" => $total_clientes,
        "top_productos" => $top_productos,
        "low_stock_productos" => $low_stock_productos
    ];

    http_response_code(200);
    echo json_encode($dashboard_data);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["message" => "Error al obtener los datos del dashboard.", "error" => $e->getMessage()]);
}
?>
