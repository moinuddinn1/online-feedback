<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../src/controllers/FeedbackController.php";

$controller = new FeedbackController($mysqli);
$result = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $result = $controller->submit($_POST);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Contact Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Contact Us</h2>
    <?php if ($result): ?>
        <div class="alert <?= $result['status'] ? 'alert-success' : 'alert-danger' ?>">
            <?= $result['msg'] ?>
        </div>
    <?php endif; ?>
    <form method="POST" class="p-4 border rounded">
        <div class="mb-3">
            <label class="form-label">Name</label>
            <input type="text" class="form-control" name="name" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" class="form-control" name="subject" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea class="form-control" name="message" rows="4" required></textarea>
        </div>
        <button type="submit" class="btn btn-primary">Send Feedback</button>
    </form>
</div>
</body>
</html>
