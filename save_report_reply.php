<?php
session_start();
include 'config/db.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $report_id = (int)$_POST['report_id'];
    $reply_message = trim($_POST['reply_message']);
    $admin_id = $_SESSION['user_id'];

    if (empty($reply_message)) {
        echo json_encode(['success' => false, 'message' => 'Reply message cannot be empty']);
        exit;
    }

    try {
        $stmt = $conn->prepare("INSERT INTO report_replies (report_id, admin_id, reply_message) VALUES (?, ?, ?)");
        $result = $stmt->execute([$report_id, $admin_id, $reply_message]);

        if ($result) {
            echo json_encode(['success' => true, 'message' => 'Reply sent successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Failed to save reply']);
        }
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error saving reply: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?>