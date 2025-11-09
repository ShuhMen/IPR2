<?php
class SettingsModel {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    // Получить все настройки
    public function getAll() {
        $query = "SELECT id, setting_key, setting_value FROM settings";
        return $this->conn->query($query)->fetchAll(PDO::FETCH_ASSOC);
    }

    // Получить по ключу или ID
    public function getByIdOrKey($idOrKey) {
        $query = is_numeric($idOrKey)
            ? "SELECT id, setting_key, setting_value FROM settings WHERE id = :id"
            : "SELECT id, setting_key, setting_value FROM settings WHERE setting_key = :key";

        $stmt = $this->conn->prepare($query);
        $stmt->bindValue(is_numeric($idOrKey) ? ':id' : ':key', $idOrKey);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Создать
    public function create($key, $value) {
        $query = "INSERT INTO settings (setting_key, setting_value) VALUES (:key, :value)";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['key' => $key, 'value' => $value]);
    }

    // Обновить
    public function update($id, $value) {
        $query = "UPDATE settings SET setting_value = :value WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['value' => $value, 'id' => $id]);
    }

    // Удалить
    public function delete($id) {
        $query = "DELETE FROM settings WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        return $stmt->execute(['id' => $id]);
    }

    // Проверка существования ключа
    public function keyExists($key) {
        $stmt = $this->conn->prepare("SELECT COUNT(*) FROM settings WHERE setting_key = :key");
        $stmt->execute(['key' => $key]);
        return $stmt->fetchColumn() > 0;
    }
}
?>