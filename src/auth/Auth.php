<?php
session_start();

class Auth {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Admin login
    public function login(string $email, string $password): bool {
        $stmt = $this->conn->prepare("SELECT * FROM admins WHERE email=?");
        if (!$stmt) return false;

        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin'] = $user['email'];
            return true;
        }
        return false;
    }

    // Logout admin
    public function logout(): void {
        session_destroy();
    }

    // Check login
    public function check(): bool {
        return isset($_SESSION['admin']);
    }
}
?>
