<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

include "conn.php"; // ไฟล์นี้ต้องมี $host, $user, $password, $database

$conn = mysqli_connect($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

// ตรวจสอบการส่งค่า elderly_id มา
$elderly_id = isset($_GET['elderly_id']) ? intval($_GET['elderly_id']) : 0;

if ($elderly_id <= 0) {
    http_response_code(400);
    echo json_encode(["error" => "Missing or invalid elderly_id"]);
    exit();
}

// ดึงข้อมูลการกินยาของผู้สูงอายุคนนี้
$sql = "SELECT 
            r.record_id,
            r.elderly_id,
            r.date,
            r.time_of_day,
            r.drug_id,
            d.name AS drug_name,
            r.taken_status,
            r.meal_time,
            r.note,
            r.created_at,
            r.updated_at
        FROM 
            medicationrecord r
        JOIN 
            drug d ON r.drug_id = d.drug_id
        WHERE 
            r.elderly_id = ?
        ORDER BY 
            r.date DESC, r.time_of_day ASC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

$records = [];
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

echo json_encode($records, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
