<?php
// Archivo: api/empresa.php (ACTUALIZADO)

include_once 'auth_check.php';
if (!check_auth() || !check_admin()) {
    http_response_code(403);
    echo json_encode(["message" => "Acceso denegado."]);
    exit();
}

include_once '../config/database.php';
include_once 'utils.php'; 

$database = new Database();
$db = $database->getConnection();
$request_method = $_SERVER["REQUEST_METHOD"];

switch($request_method) {
    case 'GET':
        $stmt = $db->prepare("SELECT * FROM empresa_config WHERE id = 1");
        $stmt->execute();
        $config = $stmt->fetch(PDO::FETCH_ASSOC);
        echo json_encode($config);
        break;

    case 'POST': 
        $logo_url = $_POST['logo_url_actual'] ?? '';
        $upload_result = handle_file_upload('logo');

        if ($upload_result) {
            if (isset($upload_result['error'])) {
                http_response_code(400);
                echo json_encode(["message" => $upload_result['error']]);
                exit();
            }
            $logo_url = $upload_result['url'];
        }

        // NUEVO: Se añade el campo comentario_factura
        $query = "UPDATE empresa_config SET 
                    nombre_empresa = :nombre_empresa,
                    rnc = :rnc,
                    direccion = :direccion,
                    telefono = :telefono,
                    email = :email,
                    logo_url = :logo_url,
                    comentario_factura = :comentario_factura
                  WHERE id = 1";
                  
        $stmt = $db->prepare($query);

        $stmt->bindParam(':nombre_empresa', $_POST['nombre_empresa']);
        $stmt->bindParam(':rnc', $_POST['rnc']);
        $stmt->bindParam(':direccion', $_POST['direccion']);
        $stmt->bindParam(':telefono', $_POST['telefono']);
        $stmt->bindParam(':email', $_POST['email']);
        $stmt->bindParam(':logo_url', $logo_url);
        $stmt->bindParam(':comentario_factura', $_POST['comentario_factura']); // Nuevo

        if($stmt->execute()) {
            http_response_code(200);
            echo json_encode(["message" => "Datos de la empresa actualizados."]);
        } else {
            http_response_code(503);
            echo json_encode(["message" => "No se pudo actualizar la información."]);
        }
        break;

    default:
        http_response_code(405);
        echo json_encode(["message" => "Método no permitido."]);
        break;
}
?>