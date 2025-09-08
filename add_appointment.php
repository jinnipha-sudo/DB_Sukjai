<?php
// ตั้งหัวข้อ response เป็น JSON และเปิด CORS ให้ทุกที่เข้าถึงได้
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// โหลด config การเชื่อมต่อฐานข้อมูล
include "conn.php";

// สร้างการเชื่อมต่อ
$conn = mysqli_connect($host, $user, $password, $database);
mysqli_set_charset($conn, "utf8");
if (!$conn) {
    echo json_encode(["success" => false, "error" => "Database connection failed"]);
    exit();
}

$elderly_id = $_POST['elderly_id'] ?? null;

if (!$elderly_id) {
    echo json_encode(["success" => false, "error" => "Missing required fields"]);
    exit();
}

$sql = "SELECT * FROM medicationrecord WHERE elderly_id = ? ORDER BY date DESC, time_of_day ASC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}

echo json_encode($data, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
