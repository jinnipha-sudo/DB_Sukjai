<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

include "conn.php";
$conn = mysqli_connect($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit();
}

// เบส URL ของภาพ
$baseImageUrl = "http://10.0.2.2/db_sukchaiwaikao/uploads/herbs/";

// ดึงข้อมูล
$sql = "SELECT herb_id, name, usage_method, precautions, image FROM herb ORDER BY name";
$result = $conn->query($sql);

$herbs = [];
while ($row = $result->fetch_assoc()) {
    $row['image'] = !empty($row['image']) ? $baseImageUrl . ltrim($row['image'], "/") : null;
    $herbs[] = $row;
}

echo json_encode($herbs, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
