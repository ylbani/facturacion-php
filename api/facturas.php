<?php

include_once 'auth_check.php';
if (!check_auth()) { // Chequea si el usuario está logueado
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado. Se requiere autenticación."]);
    exit();
}

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();
$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method) {
    case 'GET':
        $query = "SELECT f.id, f.fecha, c.name as cliente_nombre, f.total 
                  FROM facturas f 
                  JOIN clientes c ON f.cliente_id = c.id 
                  ORDER BY f.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;
    
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if (empty($data->customer) || empty($data->items) || !isset($data->total)) {
            http_response_code(400);
            echo json_encode(["message" => "Datos de factura incompletos."]);
            exit;
        }

        $db->beginTransaction();
        try {
            $query_factura = "INSERT INTO facturas (cliente_id, fecha, subtotal, tax, total) VALUES (:cliente_id, :fecha, :subtotal, :tax, :total)";
            $stmt_factura = $db->prepare($query_factura);
            $stmt_factura->execute([
                ':cliente_id' => $data->customer->id,
                ':fecha' => $data->date,
                ':subtotal' => $data->subtotal,
                ':tax' => $data->tax,
                ':total' => $data->total
            ]);
            $factura_id = $db->lastInsertId();

            $query_item = "INSERT INTO factura_items (factura_id, producto_id, quantity, price, total) VALUES (:factura_id, :producto_id, :quantity, :price, :total)";
            $stmt_item = $db->prepare($query_item);

            $query_stock = "UPDATE productos SET stock = stock - :quantity WHERE id = :producto_id";
            $stmt_stock = $db->prepare($query_stock);

            $query_imei = "UPDATE producto_imeis SET status = 'vendido', factura_id = :factura_id WHERE imei = :imei";
            $stmt_imei = $db->prepare($query_imei);

            foreach ($data->items as $item) {
                $stmt_item->execute([
                    ':factura_id' => $factura_id,
                    ':producto_id' => $item->id,
                    ':quantity' => $item->quantity,
                    ':price' => $item->price,
                    ':total' => $item->total
                ]);

                $stmt_stock->execute([
                    ':quantity' => $item->quantity,
                    ':producto_id' => $item->id
                ]);

                if (isset($item->imeis) && is_array($item->imeis)) {
                    foreach ($item->imeis as $imei) {
                        $stmt_imei->execute([
                            ':factura_id' => $factura_id,
                            ':imei' => $imei
                        ]);
                    }
                }
            }

            $db->commit();
            http_response_code(201);
            
            // CORRECCIÓN: Devolver el ID de la factura en la respuesta.
            echo json_encode([
                "message" => "Factura creada con éxito.",
                "factura_id" => $factura_id 
            ]);

        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(["message" => "No se pudo crear la factura.", "error" => $e->getMessage()]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>