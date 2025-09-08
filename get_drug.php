<?php 
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

// เชื่อมต่อฐานข้อมูล
include "conn.php";
$conn = mysqli_connect($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "การเชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error], JSON_UNESCAPED_UNICODE);
    exit;
}

// ✅ แก้ตรงนี้ให้ตรงชื่อโฟลเดอร์
$baseImageUrl = "http://10.0.2.2/db_sukchaiwaikao/uploads/drug/";

// ดึงข้อมูลยา
$sql = "SELECT drug_id, name, description, usage_instruction, image FROM drug ORDER BY name ASC";
$result = $conn->query($sql);

$drugs = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $row['image'] = !empty($row['image']) ? $baseImageUrl . $row['image'] : null;
        $drugs[] = $row;
    }
}

echo json_encode($drugs, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
