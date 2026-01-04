<?php
session_start();
require_once __DIR__ . '/../../config/db.php';

class AuthController {
    public function login($username, $password) {
        global $conn;

        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = $user['role']; // admin / member / guest
            header('Location: ../home/dashboard.php');
            exit;
        } else {
            return "Kullanıcı adı veya şifre hatalı";
        }
    }

    public function logout() {
        session_destroy();
        header('Location: ../auth/login.php');
        exit;
    }
}
?>
