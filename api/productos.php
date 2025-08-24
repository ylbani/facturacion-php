<?php
// Archivo: api/productos.php (ACTUALIZADO Y CORREGIDO)

include_once 'auth_check.php';
if (!check_auth()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado."]);
    exit();
}

include_once '../config/database.php';
include_once 'utils.php'; // Reutilizamos la función de subida de archivos

$database = new Database();
$db = $database->getConnection();
$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method) {
    case 'GET':
        $stmt = $db->prepare("SELECT p.id, p.name, p.price, p.stock, p.categoria_id, p.imagen_url, c.nombre as categoria_nombre FROM productos p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.name ASC");
        $stmt->execute();
        $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
        echo json_encode($results);
        break;

    case 'POST':
        // --- LÓGICA DE ACTUALIZACIÓN (PUT simulado desde formulario) ---
        if (isset($_POST['_method']) && $_POST['_method'] == 'PUT') {
            $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
            if (!$id) {
                http_response_code(400);
                echo json_encode(["message" => "ID de producto no proporcionado."]);
                exit();
            }

            $imagen_url = $_POST['imagen_url_actual'] ?? '';
            $upload_result = handle_file_upload('imagen');

            if ($upload_result) {
                if (isset($upload_result['error'])) {
                    http_response_code(400);
                    echo json_encode(["message" => $upload_result['error']]);
                    exit();
                }
                $imagen_url = $upload_result['url'];
            }
            
            $query = "UPDATE productos SET name = :name, categoria_id = :categoria_id, price = :price, imagen_url = :imagen_url WHERE id = :id";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':id', $id);
            $stmt->bindParam(':name', $_POST['name']);
            $stmt->bindParam(':categoria_id', $_POST['categoria_id'], PDO::PARAM_INT);
            $stmt->bindParam(':price', $_POST['price']);
            $stmt->bindParam(':imagen_url', $imagen_url);
            
            if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Producto actualizado."]); } 
            else { http_response_code(503); echo json_encode(["message" => "No se pudo actualizar."]); }

        } else {
            // --- LÓGICA DE CREACIÓN (Puede ser desde formulario o desde importación JSON) ---
            
            $data = null;
            // Verificar si los datos vienen como JSON (desde la importación)
            if (strpos($_SERVER['CONTENT_TYPE'], 'application/json') !== false) {
                $data = json_decode(file_get_contents("php://input"));
            } else {
                // Si no es JSON, asumir que es FormData (desde el modal)
                $data = (object)$_POST;
            }

            if (empty($data->name) || !isset($data->price)) {
                 http_response_code(400);
                 echo json_encode(["message" => "El nombre y el precio del producto son requeridos."]);
                 exit();
            }

            $imagen_url = '';
            // La subida de imagen solo ocurre si los datos vienen de un formulario
            if (isset($_FILES['imagen'])) {
                $upload_result = handle_file_upload('imagen');
                if ($upload_result) {
                    if (isset($upload_result['error'])) {
                        http_response_code(400);
                        echo json_encode(["message" => $upload_result['error']]);
                        exit();
                    }
                    $imagen_url = $upload_result['url'];
                }
            }

            // El stock es 0 para nuevos productos desde el modal, o el valor del Excel para importación
            $stock_valor = $data->stock ?? 0;

            $query = "INSERT INTO productos (name, categoria_id, price, stock, imagen_url) VALUES (:name, :categoria_id, :price, :stock, :imagen_url)";
            $stmt = $db->prepare($query);
            $stmt->bindParam(':name', $data->name);
            $stmt->bindParam(':categoria_id', $data->categoria_id, PDO::PARAM_INT);
            $stmt->bindParam(':price', $data->price);
            $stmt->bindParam(':stock', $stock_valor, PDO::PARAM_INT);
            $stmt->bindParam(':imagen_url', $imagen_url);
            
            if($stmt->execute()) { http_response_code(201); echo json_encode(["message" => "Producto creado."]); } 
            else { http_response_code(503); echo json_encode(["message" => "No se pudo crear el producto."]); }
        }
        break;

    case 'DELETE':
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);
        $query = "DELETE FROM productos WHERE id = :id";
        $stmt = $db->prepare($query);
        $stmt->bindParam(':id', $id);
        if($stmt->execute()) { http_response_code(200); echo json_encode(["message" => "Producto eliminado."]); } 
        else { http_response_code(503); echo json_encode(["message" => "No se pudo eliminar."]); }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>
