<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'facturacion_db'; // Cambia esto
    private $username = 'root'; // ej. 'root'
    private $password = '';
    public $conn;

    public function getConnection() {
        $this->conn = null;
        $dsn = "mysql:host=" . $this->host . ";dbname=" . $this->db_name . ";charset=utf8";

        try {
            $this->conn = new PDO($dsn, $this->username, $this->password);
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            http_response_code(503);
            die(json_encode([
                "status" => "error",
                "message" => "Error de conexión a la base de datos.",
                "details" => $exception->getMessage()
            ]));
        }
        return $this->conn;
    }
}
?>