<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $feedback_id = (int)$_POST['feedback_id'];
    $reply_message = trim($_POST['reply_message']);
    $admin_id = $_SESSION['user_id'];

    if (empty($reply_message)) {
        echo json_encode(['success' => false, 'message' => 'Reply message cannot be empty']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO feedback_replies (feedback_id, admin_id, reply_message) VALUES (?, ?, ?)");
        $stmt->execute([$feedback_id, $admin_id, $reply_message]);

        echo json_encode(['success' => true, 'message' => 'Reply sent successfully']);
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error saving reply: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>