<?php
// Archivo: api/test_headers.php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$headers = getallheaders();

$response = [
    'message' => 'Contenido de los encabezados recibidos por PHP.',
    'headers' => $headers,
    'authorization_via_server_var' => $_SERVER['HTTP_AUTHORIZATION'] ?? 'No encontrado'
];

echo json_encode($response);
?>