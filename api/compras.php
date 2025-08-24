<?php
// Archivo: api/compras.php (CORREGIDO)

include_once 'auth_check.php';
if (!check_auth()) {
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
        $query = "SELECT c.id, c.fecha, c.referencia_factura, c.total, s.company as suplidor_nombre 
                  FROM compras c 
                  LEFT JOIN suplidores s ON c.suplidor_id = s.id 
                  ORDER BY c.created_at DESC";
        $stmt = $db->prepare($query);
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;
    
    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        
        if (empty($data->suplidor_id) || empty($data->items) || !isset($data->total)) {
            http_response_code(400);
            echo json_encode(["message" => "Datos de compra incompletos."]);
            exit;
        }

        $db->beginTransaction();
        try {
            $query_check_imei = "SELECT id FROM producto_imeis WHERE imei = :imei";
            $stmt_check_imei = $db->prepare($query_check_imei);

            foreach ($data->items as $item) {
                if (isset($item->imeis) && is_array($item->imeis)) {
                    foreach ($item->imeis as $imei) {
                        if (!empty($imei)) {
                            $stmt_check_imei->execute([':imei' => $imei]);
                            if ($stmt_check_imei->rowCount() > 0) {
                                $db->rollBack();
                                http_response_code(409); // Conflict
                                echo json_encode(["message" => "Error: El IMEI '" . htmlspecialchars($imei) . "' ya existe en el sistema."]);
                                exit();
                            }
                        }
                    }
                }
            }

            $query_compra = "INSERT INTO compras (suplidor_id, fecha, referencia_factura, total) VALUES (:suplidor_id, :fecha, :referencia, :total)";
            $stmt_compra = $db->prepare($query_compra);
            $stmt_compra->execute([
                ':suplidor_id' => $data->suplidor_id,
                ':fecha' => $data->fecha,
                ':referencia' => $data->referencia,
                ':total' => $data->total
            ]);
            $compra_id = $db->lastInsertId();

            $query_item = "INSERT INTO compra_items (compra_id, producto_id, quantity, costo_unitario, subtotal) VALUES (:compra_id, :producto_id, :quantity, :costo_unitario, :subtotal)";
            $stmt_item = $db->prepare($query_item);

            $query_stock = "UPDATE productos SET stock = stock + :quantity WHERE id = :producto_id";
            $stmt_stock = $db->prepare($query_stock);

            $query_imei = "INSERT INTO producto_imeis (producto_id, compra_id, imei, status, created_at) VALUES (:producto_id, :compra_id, :imei, 'disponible', NOW())";
            $stmt_imei = $db->prepare($query_imei);

            foreach ($data->items as $item) {
                // CORRECCIÓN: Usar execute con un array para cada iteración
                $stmt_item->execute([
                    ':compra_id' => $compra_id,
                    ':producto_id' => $item->id,
                    ':quantity' => $item->quantity,
                    ':costo_unitario' => $item->costo,
                    ':subtotal' => $item->subtotal
                ]);

                $stmt_stock->execute([
                    ':quantity' => $item->quantity,
                    ':producto_id' => $item->id
                ]);
                
                if (isset($item->imeis) && is_array($item->imeis)) {
                    foreach ($item->imeis as $imei) {
                        if (!empty($imei)) {
                            $stmt_imei->execute([
                                ':producto_id' => $item->id,
                                ':compra_id' => $compra_id,
                                ':imei' => $imei
                            ]);
                        }
                    }
                }
            }

            $db->commit();
            http_response_code(201);
            echo json_encode(["message" => "Compra registrada y stock actualizado."]);
        } catch (Exception $e) {
            $db->rollBack();
            http_response_code(503);
            echo json_encode(["message" => "No se pudo registrar la compra.", "error" => $e->getMessage()]);
        }
        break;
        
    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>
