<?php
// ตั้งหัวข้อ response เป็น JSON และเปิด CORS ให้ทุกที่เข้าถึงได้
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// โหลด config การเชื่อมต่อฐานข้อมูล
include "conn.php";

// สร้างการเชื่อมต่อ
$conn = mysqli_connect($host, $user, $password, $database);
mysqli_set_charset($conn, "utf8");

// ตรวจสอบการเชื่อมต่อ
if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . $conn->connect_error]);
    exit();
}

// SQL ดึงข้อมูลโรคที่เปิดใช้งาน status = 1 เรียงชื่อ ascending
$sql = "SELECT disease_id, name, symptoms, treatment FROM disease WHERE status = 1 ORDER BY name ASC";
$result = $conn->query($sql);

// ตรวจสอบผลลัพธ์ query
if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Query ล้มเหลว: " . $conn->error]);
    exit();
}

// เตรียม array เก็บข้อมูล
$diseases = [];

while ($row = $result->fetch_assoc()) {
    $diseases[] = $row;
}

// ส่ง JSON ออกไป (แสดงภาษาไทยถูกต้อง)
echo json_encode($diseases, JSON_UNESCAPED_UNICODE);

// ปิดการเชื่อมต่อ
$conn->close();
