<?php
// src/controllers/AuthController.php
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../helpers.php';

class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    public function login($username, $password) {
        $stmt = $this->pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['full_name'] = $user['full_name'];
            return true;
        }
        return false;
    }

    public function logout() {
        session_destroy();
        redirect('/Q-Lite/login.php');
    }

    public function register($data) {
        // Basic validation
        if (empty($data['username']) || empty($data['password']) || empty($data['email'])) {
            throw new Exception("All fields are required");
        }

        $hash = password_hash($data['password'], PASSWORD_DEFAULT);
        
        try {
            $stmt = $this->pdo->prepare("INSERT INTO users (username, email, password_hash, full_name, role) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([
                $data['username'],
                $data['email'],
                $hash,
                $data['full_name'],
                $data['role'] ?? 'OPERATOR'
            ]);
            return true;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // Duplicate entry
                throw new Exception("Username or Email already exists");
            }
            throw $e;
        }
    }
}
?>
