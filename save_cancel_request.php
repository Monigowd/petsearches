<?php
include __DIR__ . '/config/db.php';
header('Content-Type: application/json');
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error'=>'not_authenticated']);
    exit;
}
$user_id = $_SESSION['user_id'];
$req_id = isset($_POST['request_id']) ? (int)$_POST['request_id'] : 0;
if ($req_id <= 0) { echo json_encode(['error'=>'invalid']); exit; }
try{
    // ensure request belongs to user
    $chk = $conn->prepare("SELECT id, status FROM adoption_requests WHERE id = ? AND requester_id = ? LIMIT 1");
    $chk->execute([$req_id, $user_id]);
    $row = $chk->fetch(PDO::FETCH_ASSOC);
    if (!$row) { echo json_encode(['error'=>'not_found']); exit; }
    if (strtolower($row['status']) !== 'pending') { echo json_encode(['error'=>'cannot_cancel']); exit; }
    $del = $conn->prepare("DELETE FROM adoption_requests WHERE id = ?");
    $del->execute([$req_id]);
    echo json_encode(['status'=>'ok']);
} catch(Exception $e){
    echo json_encode(['error'=>'server','message'=>$e->getMessage()]);
}
