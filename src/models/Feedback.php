<?php
class Feedback {
    private $conn;

    public function __construct($conn) {
        $this->conn = $conn;
    }

    // Create new feedback entry
    public function create(array $data): bool {
        $stmt = $this->conn->prepare("INSERT INTO feedback (name,email,subject,message,status) VALUES (?,?,?,?, 'pending')");
        if (!$stmt) return false;

        // htmlspecialchars for XSS prevention
        $stmt->bind_param(
            "ssss",
            htmlspecialchars($data['name']),
            htmlspecialchars($data['email']),
            htmlspecialchars($data['subject']),
            htmlspecialchars($data['message'])
        );

        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Fetch all feedbacks
    public function getAll(): array {
        $result = $this->conn->query("SELECT * FROM feedback ORDER BY created_at DESC");
        return $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    }

    // Update feedback status
    public function updateStatus(int $id, string $status): bool {
        $stmt = $this->conn->prepare("UPDATE feedback SET status=? WHERE id=?");
        if (!$stmt) return false;
        $stmt->bind_param("si", $status, $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }

    // Delete feedback
    public function delete(int $id): bool {
        $stmt = $this->conn->prepare("DELETE FROM feedback WHERE id=?");
        if (!$stmt) return false;
        $stmt->bind_param("i", $id);
        $result = $stmt->execute();
        $stmt->close();
        return $result;
    }
}
?>
