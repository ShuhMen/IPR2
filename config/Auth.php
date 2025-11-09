<?php
require_once 'Database.php';

class Auth {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function validateApiKey($providedKey) {
        if (!$providedKey) return false;

        $query = "SELECT api_key_hash, is_active FROM api_keys WHERE api_key_hash = :key";
        $stmt = $this->db->prepare($query);
        $stmt->bindParam(':key', $providedKey);
        $stmt->execute();

        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            if ($row['is_active']) {
                return true;
            }
        }
        return false;
    }
}
?>


