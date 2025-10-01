<?php
require_once __DIR__ . "/../config/db.php";
require_once __DIR__ . "/../src/auth/Auth.php";
require_once __DIR__ . "/../src/controllers/FeedbackController.php";

$auth = new Auth($mysqli);
if (!$auth->check()) {
    header("Location: admin_login.php");
    exit;
}

$controller = new FeedbackController($mysqli);

if (isset($_GET['action'], $_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] === 'approve') $controller->changeStatus($id, 'approved');
    if ($_GET['action'] === 'delete') $controller->deleteFeedback($id);
}

$feedbacks = $controller->listAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <h2>Admin Dashboard</h2>
    <a href="logout.php" class="btn btn-warning mb-3">Logout</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Status</th><th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($feedbacks as $f): ?>
            <tr>
                <td><?= $f['id'] ?></td>
                <td><?= $f['name'] ?></td>
                <td><?= $f['email'] ?></td>
                <td><?= $f['subject'] ?></td>
                <td><?= $f['message'] ?></td>
                <td><?= $f['status'] ?></td>
                <td>
                    <?php if($f['status'] === 'pending'): ?>
                        <a href="?action=approve&id=<?= $f['id'] ?>" class="btn btn-success btn-sm">Approve</a>
                    <?php endif; ?>
                    <a href="?action=delete&id=<?= $f['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>
