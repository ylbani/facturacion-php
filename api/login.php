<?php
// Archivo: api/login.php (ACTUALIZADO Y CORREGIDO)

// Ya no usamos sesiones de PHP para el login de la API
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST");

include_once '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents("php://input"));

if (empty($data->username) || empty($data->password)) {
    http_response_code(400);
    echo json_encode(["message" => "Usuario y contraseña son requeridos."]);
    return;
}

$query = "SELECT id, username, password_hash, role, full_name FROM usuarios WHERE username = :username AND is_active = TRUE";
$stmt = $db->prepare($query);
$stmt->bindParam(':username', $data->username);
$stmt->execute();

if ($stmt->rowCount() > 0) {
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    if (password_verify($data->password, $row['password_hash'])) {
        
        // Generar un token de API seguro
        $token = bin2hex(random_bytes(32));
        $user_id = $row['id'];
        
        // Establecer una fecha de expiración (ej. 30 días)
        $expires = new DateTime('NOW');
        $expires->add(new DateInterval('P30D'));
        $expires_str = $expires->format('Y-m-d H:i:s');

        // Guardar el token en la base de datos
        $token_query = "INSERT INTO api_tokens (user_id, token, expires_at) VALUES (:user_id, :token, :expires_at)";
        $token_stmt = $db->prepare($token_query);
        $token_stmt->bindParam(':user_id', $user_id);
        $token_stmt->bindParam(':token', $token);
        $token_stmt->bindParam(':expires_at', $expires_str);

        if ($token_stmt->execute()) {
            http_response_code(200);
            echo json_encode([
                "message" => "Login exitoso.",
                "token" => $token, // Enviar token al cliente
                "user" => [
                    "username" => $row['username'],
                    "fullName" => $row['full_name'],
                    "role" => $row['role']
                ]
            ]);
        } else {
            http_response_code(500);
            echo json_encode(["message" => "No se pudo generar el token de sesión."]);
        }
    } else {
        http_response_code(401);
        echo json_encode(["message" => "Contraseña incorrecta."]);
    }
} else {
    http_response_code(404);
    echo json_encode(["message" => "Usuario no encontrado o inactivo."]);
}
?>