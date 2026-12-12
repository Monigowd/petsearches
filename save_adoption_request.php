<?php
session_start();
include "../config/db.php";

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'adopter') {
    header("Location: views/auth/login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pet_id'])) {
    $pet_id = (int)$_POST['pet_id'];
    $adopter_id = $_SESSION['user_id'];

    // Check if already requested
    $check = $conn->prepare("SELECT 1 FROM adoption_requests WHERE pet_id = ? AND requester_id = ? LIMIT 1");
    $check->execute([$pet_id, $adopter_id]);

    if ($check->rowCount() > 0) {
        $_SESSION['message'] = "⚠️ You have already requested this pet";
        $_SESSION['message_type'] = 'warning';
        header('Location: views/adopter/my_requests.php'); exit;
    }

    // Check if pet exists and is available
    $pet_check = $conn->prepare("SELECT id FROM pets WHERE id = ?");
    $pet_check->execute([$pet_id]);
    if ($pet_check->rowCount() == 0) {
        $_SESSION['message'] = "❌ Pet not found";
        $_SESSION['message_type'] = 'danger';
        header('Location: views/adopter/pets.php'); exit;
    }

    // Insert request
    $stmt = $conn->prepare("INSERT INTO adoption_requests (pet_id, requester_id, status) VALUES (?, ?, 'pending')");
    if ($stmt->execute([$pet_id, $adopter_id])) {
        $_SESSION['message'] = "✅ Adoption request sent successfully";
        $_SESSION['message_type'] = 'success';
    } else {
        $_SESSION['message'] = "❌ Failed to send request";
        $_SESSION['message_type'] = 'danger';
    }

    header('Location: views/adopter/my_requests.php'); exit;
} else {
    header('Location: views/adopter/pets.php'); exit;
}
?>