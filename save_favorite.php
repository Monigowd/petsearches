<?php
session_start();
include __DIR__ . '/config/db.php';

header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'not_authenticated']);
    exit;
}
$user_id = $_SESSION['user_id'];
$pet_id = isset($_POST['pet_id']) ? (int)$_POST['pet_id'] : 0;
if ($pet_id <= 0) {
    echo json_encode(['error' => 'invalid_pet']);
    exit;
}

try {
    // Ensure favorites table exists (safe to run repeatedly)
    $conn->exec("CREATE TABLE IF NOT EXISTS favorites (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        pet_id INT NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_fav (user_id, pet_id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;");

    // Check if already favorited
    $chk = $conn->prepare("SELECT id FROM favorites WHERE user_id = ? AND pet_id = ? LIMIT 1");
    $chk->execute([$user_id, $pet_id]);
    $row = $chk->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        // remove
        $del = $conn->prepare("DELETE FROM favorites WHERE id = ?");
        $del->execute([$row['id']]);
        echo json_encode(['status' => 'removed']);
        exit;
    } else {
        // add
        $ins = $conn->prepare("INSERT INTO favorites (user_id, pet_id) VALUES (?, ?)");
        $ins->execute([$user_id, $pet_id]);
        echo json_encode(['status' => 'added']);
        exit;
    }
} catch (Exception $e) {
    echo json_encode(['error' => 'server_error', 'message' => $e->getMessage()]);
    exit;
}
