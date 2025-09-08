<?php
header('Content-Type: application/json; charset=utf-8');
include "conn.php";

// ตรวจสอบการเชื่อมต่อฐานข้อมูล
if ($conn->connect_error) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

// ตรวจสอบว่ามีการส่ง elderly_id มาหรือไม่
if (!isset($_GET['elderly_id']) || !is_numeric($_GET['elderly_id'])) {
    echo json_encode(['error' => 'Missing or invalid elderly_id']);
    exit;
}

$elderly_id = intval($_GET['elderly_id']);

$sql = "SELECT notification_id, elderly_id, title, message, created_at 
        FROM notifications 
        WHERE elderly_id = ? 
        ORDER BY created_at DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Failed to prepare statement']);
    exit;
}

$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

echo json_encode($notifications, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
