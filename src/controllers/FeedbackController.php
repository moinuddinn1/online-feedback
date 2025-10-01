<?php
require_once __DIR__ . "/../models/Feedback.php";

class FeedbackController {
    private Feedback $feedback;

    public function __construct($conn) {
        $this->feedback = new Feedback($conn);
    }

    // Validate and submit feedback
    public function submit(array $data): array {
        foreach (['name','email','subject','message'] as $field) {
            if (empty($data[$field])) return ['status'=>false,'msg'=>ucfirst($field).' is required'];
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) return ['status'=>false,'msg'=>'Invalid email'];

        $success = $this->feedback->create($data);
        return $success ? ['status'=>true,'msg'=>'Feedback submitted successfully'] 
                        : ['status'=>false,'msg'=>'Failed to submit feedback'];
    }

    // List all feedback
    public function listAll(): array {
        return $this->feedback->getAll();
    }

    // Change feedback status
    public function changeStatus(int $id, string $status): bool {
        return $this->feedback->updateStatus($id, $status);
    }

    // Delete feedback
    public function deleteFeedback(int $id): bool {
        return $this->feedback->delete($id);
    }
}
?>
