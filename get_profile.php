<?php
require_once("conn.php");
header('Content-Type: application/json');

// ตรวจสอบว่ามีการส่ง elderly_id มาหรือไม่
if (!isset($_GET['elderly_id'])) {
    echo json_encode([
        "status" => false,
        "message" => "Missing elderly_id"
    ]);
    exit;
}

$elderly_id = intval($_GET['elderly_id']); // แปลงเป็น int เพื่อความปลอดภัย

$sql = "SELECT 
            e.elderly_id, 
            e.name AS elderly_name, 
            e.gender, 
            e.birth_date, 
            e.phone_number AS elderly_phone, 
            e.profile_image,
            e.chronic_diseases,
            c.name AS caregiver_name, 
            c.phone_number AS caregiver_phone
        FROM elderly e
        LEFT JOIN caregiver c ON e.elderly_id = c.elderly_id
        WHERE e.elderly_id = ?";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode([
        "status" => false,
        "message" => "Prepare failed: " . $conn->error
    ]);
    exit;
}

$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo json_encode([
        "status" => true,
        "data" => $result->fetch_assoc()
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "No record found"
    ]);
}
?>