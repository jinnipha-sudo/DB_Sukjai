<?php
header('Content-Type: application/json; charset=utf-8');
include "conn.php";

// ตรวจสอบว่ามีการส่งค่า elderly_id มาหรือไม่
if (!isset($_GET['elderly_id'])) {
    echo json_encode(['error' => 'Missing elderly_id']);
    exit;
}

$elderly_id = intval($_GET['elderly_id']);
if ($elderly_id <= 0) {
    echo json_encode(['error' => 'Invalid elderly_id']);
    exit;
}

// ดึงข้อมูลการแจ้งเตือนการใช้ยา
$sql = "SELECT reminder_id, medicine_name, reminder_time, status FROM medication_reminders WHERE elderly_id = ? ORDER BY reminder_time DESC";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    exit;
}
$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

$reminders = [];
while ($row = $result->fetch_assoc()) {
    $reminders[] = [
        'reminder_id' => $row['reminder_id'],
        'medicine_name' => $row['medicine_name'],
        'reminder_time' => $row['reminder_time'],
        'status' => $row['status']
    ];
}

$response = [
    'medication_reminders' => $reminders
];

echo json_encode($response, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
