<?php
header('Content-Type: application/json; charset=utf-8');
include "conn.php";

// ตรวจสอบว่าได้ส่งค่า elderly_id มาหรือไม่
if (!isset($_GET['elderly_id'])) {
    echo json_encode(['error' => 'Missing elderly_id']);
    exit;
}

$elderly_id = intval($_GET['elderly_id']);
if ($elderly_id <= 0) {
    echo json_encode(['error' => 'Invalid elderly_id']);
    exit;
}

// ดึงข้อมูลการนัดหมายแพทย์ตาม elderly_id
$sql = "SELECT appointment_id, doctor_name, appointment_date, location, reason, notes 
        FROM appointments 
        WHERE elderly_id = ? 
        ORDER BY appointment_date DESC";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

$appointments = [];
while ($row = $result->fetch_assoc()) {
    $appointments[] = [
        'appointment_id'   => $row['appointment_id'],
        'doctor_name'      => $row['doctor_name'],
        'appointment_date' => $row['appointment_date'],
        'location'         => $row['location'],
        'reason'           => $row['reason'],
        'notes'            => $row['notes']
    ];
}

// ส่งผลลัพธ์กลับเป็น JSON
echo json_encode(['appointments' => $appointments], JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
