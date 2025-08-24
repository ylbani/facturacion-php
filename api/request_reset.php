<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (empty($data->username)) {
    http_response_code(400);
    echo json_encode(["message" => "El nombre de usuario es requerido."]);
    return;
}

// CORRECCIÓN: Se ha eliminado la columna "email" de la consulta, ya que no se utiliza.
$query = "SELECT id FROM usuarios WHERE username = :username AND is_active = TRUE";
$stmt = $db->prepare($query);
$stmt->bindParam(':username', $data->username);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // Generar un token seguro y único
    $token = bin2hex(random_bytes(50));
    
    // Establecer una fecha de expiración (ej. 1 hora)
    $expires = new DateTime('NOW');
    $expires->add(new DateInterval('PT1H'));
    $expires_str = $expires->format('Y-m-d H:i:s');

    // Guardar el token y la fecha de expiración en la base de datos
    $update_query = "UPDATE usuarios SET reset_token = :token, reset_token_expires = :expires WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':token', $token);
    $update_stmt->bindParam(':expires', $expires_str);
    $update_stmt->bindParam(':id', $row['id']);
    
    if ($update_stmt->execute()) {
        // --- SIMULACIÓN DE ENVÍO DE CORREO ---
        // En una aplicación real, aquí iría el código para enviar un email al usuario
        // con un enlace como: https://tusitio.com/reset_password.html?token=EL_TOKEN
        // Para esta simulación, devolvemos el token en la respuesta.
        http_response_code(200);
        echo json_encode([
            "message" => "Si existe una cuenta, se ha generado un token de recuperación.",
            "token_simulado" => $token // SOLO PARA SIMULACIÓN
        ]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "No se pudo generar el token de recuperación."]);
    }
} else {
    // Aún si no se encuentra el usuario, damos una respuesta genérica por seguridad
    http_response_code(200);
    echo json_encode(["message" => "Si existe una cuenta, se ha generado un token de recuperación."]);
}
?>