<?php
session_start();
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (empty($data->token) || empty($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "El token y la nueva contraseña son requeridos."]);
    return;
}

// Buscar el usuario por el token y verificar que no haya expirado
$query = "SELECT id FROM usuarios WHERE reset_token = :token AND reset_token_expires > NOW()";
$stmt = $db->prepare($query);
$stmt->bindParam(':token', $data->token);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    $user_id = $row['id'];
    
    // Hashear la nueva contraseña
    $new_password_hash = password_hash($data->password, PASSWORD_DEFAULT);
    
    // Actualizar la contraseña y anular el token
    $update_query = "UPDATE usuarios SET password_hash = :password, reset_token = NULL, reset_token_expires = NULL WHERE id = :id";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bindParam(':password', $new_password_hash);
    $update_stmt->bindParam(':id', $user_id);
    
    if ($update_stmt->execute()) {
        http_response_code(200);
        echo json_encode(["message" => "Contraseña actualizada con éxito."]);
    } else {
        http_response_code(503);
        echo json_encode(["message" => "No se pudo actualizar la contraseña."]);
    }
} else {
    http_response_code(400);
    echo json_encode(["message" => "Token inválido o expirado."]);
}
?>
