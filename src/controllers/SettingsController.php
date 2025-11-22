<?php
// src/controllers/SettingsController.php
require_once __DIR__ . '/../../config/database.php';

class SettingsController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // --- USERS ---
    public function getUsers() {
        return $this->pdo->query("SELECT id, username, email, full_name, role, is_active FROM users ORDER BY created_at DESC")->fetchAll();
    }

    public function saveUser($data) {
        if (empty($data['username']) || empty($data['email']) || empty($data['full_name'])) {
            throw new Exception("Required fields missing");
        }

        if (isset($data['id']) && $data['id']) {
            // Update
            $sql = "UPDATE users SET username=?, email=?, full_name=?, role=?, is_active=? WHERE id=?";
            $params = [$data['username'], $data['email'], $data['full_name'], $data['role'], $data['is_active'], $data['id']];
            
            if (!empty($data['password'])) {
                $sql = "UPDATE users SET username=?, email=?, full_name=?, role=?, is_active=?, password_hash=? WHERE id=?";
                $params = [$data['username'], $data['email'], $data['full_name'], $data['role'], $data['is_active'], password_hash($data['password'], PASSWORD_DEFAULT), $data['id']];
            }
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute($params);
        } else {
            // Create
            if (empty($data['password'])) throw new Exception("Password required for new user");
            $stmt = $this->pdo->prepare("INSERT INTO users (username, email, full_name, role, is_active, password_hash) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$data['username'], $data['email'], $data['full_name'], $data['role'], $data['is_active'], password_hash($data['password'], PASSWORD_DEFAULT)]);
        }
        return true;
    }

    public function deleteUser($id) {
        // Prevent deleting self? Frontend should handle, but backend check is good.
        // For now simple delete.
        $stmt = $this->pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        return true;
    }

    // --- COUNTERS ---
    public function getCounters() {
        return $this->pdo->query("SELECT * FROM counters ORDER BY id ASC")->fetchAll();
    }

    public function saveCounter($data) {
        if (empty($data['name']) || empty($data['prefix'])) throw new Exception("Name and Prefix required");

        if (isset($data['id']) && $data['id']) {
            $stmt = $this->pdo->prepare("UPDATE counters SET name=?, prefix=?, description=? WHERE id=?");
            $stmt->execute([$data['name'], $data['prefix'], $data['description'], $data['id']]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO counters (name, prefix, description) VALUES (?, ?, ?)");
            $stmt->execute([$data['name'], $data['prefix'], $data['description']]);
        }
        return true;
    }

    public function deleteCounter($id) {
        $stmt = $this->pdo->prepare("DELETE FROM counters WHERE id = ?");
        $stmt->execute([$id]);
        return true;
    }

    // --- PRIORITIES ---
    public function getPriorities() {
        return $this->pdo->query("SELECT * FROM priorities ORDER BY level ASC")->fetchAll();
    }

    public function savePriority($data) {
        if (empty($data['name']) || empty($data['level'])) throw new Exception("Name and Level required");

        if (isset($data['id']) && $data['id']) {
            $stmt = $this->pdo->prepare("UPDATE priorities SET name=?, level=?, color_code=? WHERE id=?");
            $stmt->execute([$data['name'], $data['level'], $data['color_code'], $data['id']]);
        } else {
            $stmt = $this->pdo->prepare("INSERT INTO priorities (name, level, color_code) VALUES (?, ?, ?)");
            $stmt->execute([$data['name'], $data['level'], $data['color_code']]);
        }
        return true;
    }

    public function deletePriority($id) {
        $stmt = $this->pdo->prepare("DELETE FROM priorities WHERE id = ?");
        $stmt->execute([$id]);
        return true;
    }
}
?>
