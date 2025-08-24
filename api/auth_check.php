<?php
// Archivo: api/auth_check.php (ACTUALIZADO Y CORREGIDO)

// Esta variable global almacenará los datos del usuario autenticado
$GLOBALS['auth_user'] = null;

function check_auth() {
    include_once '../config/database.php';
    $database = new Database();
    $db = $database->getConnection();

    $auth_header = $_SERVER['HTTP_AUTHORIZATION'] ?? null;

    if (!$auth_header) {
        return false;
    }

    @list($type, $token) = explode(' ', $auth_header, 2);

    if (strcasecmp($type, 'Bearer') != 0 || empty($token)) {
        return false;
    }
    
    // Buscar el token en la base de datos y verificar que no haya expirado
    $query = "SELECT u.id, u.role 
              FROM api_tokens t 
              JOIN usuarios u ON t.user_id = u.id 
              WHERE t.token = :token AND t.expires_at > NOW()";
              
    $stmt = $db->prepare($query);
    $stmt->bindParam(':token', $token);
    $stmt->execute();

    if ($stmt->rowCount() > 0) {
        $user_data = $stmt->fetch(PDO::FETCH_ASSOC);
        // Guardar los datos del usuario en una variable global para usarlos después
        $GLOBALS['auth_user'] = $user_data;
        return true;
    }
    
    return false;
}

function check_admin() {
    // Usar la variable global en lugar de la sesión
    return isset($GLOBALS['auth_user']) && $GLOBALS['auth_user']['role'] === 'admin';
}
?>