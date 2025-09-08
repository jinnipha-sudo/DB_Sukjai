<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// เชื่อมต่อฐานข้อมูล
include "conn.php";
$conn = mysqli_connect($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit();
}

// ✅ ใช้ / ไม่ใช่ \ และตามด้วย / ปิดท้าย
$baseImageUrl = "http://10.0.2.2/db_sukchaiwaikao/uploads/acupressure/";

// ดึงข้อมูลจุดกดจุด
$sql = "SELECT acupressure_id, point_name, image, usage_instruction, precautions FROM acupressure ORDER BY point_name";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Query ล้มเหลว: " . $conn->error], JSON_UNESCAPED_UNICODE);
    exit();
}

$data = [];
while ($row = $result->fetch_assoc()) {
    // เพิ่ม URL ให้รูปภาพ
    $row['image'] = !empty($row['image']) ? $baseImageUrl . ltrim($row['image'], "/") : null;
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
