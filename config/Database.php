<?php
class Database {
    private $host = 'localhost';
    private $db_name = 'api_db';
    private $username = 'root';      // замените на ваши данные
    private $password = '123456';          // замените на ваши данные
    private $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host={$this->host};dbname={$this->db_name}",
                $this->username,
                $this->password
            );

            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $e) {
            http_response_code(500);
            echo json_encode(["error" => "Ошибка подключения к БД: " . $e->getMessage()]);
            exit;
        }
        return $this->conn;
    }
}
?>