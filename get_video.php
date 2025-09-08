<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

include "conn.php";

if (!$conn) {
    echo json_encode([
        "status" => false,
        "message" => "เชื่อมต่อฐานข้อมูลไม่สำเร็จ",
        "data" => []
    ]);
    exit;
}

// ตั้งค่า base URL สำหรับสร้าง URL รูปและวิดีโอ
$baseUrl = "http://10.0.2.2/db_sukchaiwaikao/uploads/video/";

$sql = "SELECT video_id, title, thumbnail, video_url, category, description FROM video ORDER BY video_id DESC";
$result = $conn->query($sql);

$videos = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // สร้าง URL ที่สามารถเข้าถึงได้
        $row['thumbnail'] = $baseUrl . $row['thumbnail'];
        $row['video_url'] = (strpos($row['video_url'], 'http') === 0)
            ? $row['video_url']
            : $baseUrl . $row['video_url'];

        $videos[] = $row;
    }

    echo json_encode([
        "status" => true,
        "message" => "แสดงข้อมูลวิดีโอสำเร็จ",
        "data" => $videos
    ]);
} else {
    echo json_encode([
        "status" => false,
        "message" => "ไม่พบข้อมูลวิดีโอ",
        "data" => []
    ]);
}

$conn->close();
?>
