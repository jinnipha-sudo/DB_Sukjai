<?php
header('Content-Type: application/json');
include 'db_connect.php';

$name = $_POST['name'] ?? '';
$description = $_POST['description'] ?? '';

if (empty($name)) {
    echo json_encode(['status' => false, 'message' => 'กรุณาระบุชื่อยา']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO drugs (name, description) VALUES (?, ?)");
$stmt->bind_param("ss", $name, $description);

if ($stmt->execute()) {
    echo json_encode(['status' => true, 'message' => 'เพิ่มข้อมูลยาสำเร็จ']);
} else {
    echo json_encode(['status' => false, 'message' => 'เพิ่มข้อมูลยาล้มเหลว']);
}

$stmt->close();
$conn->close();
?>
