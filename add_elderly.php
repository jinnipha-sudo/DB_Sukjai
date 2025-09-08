<?php
header('Content-Type: application/json');
include 'db_connect.php';

// รับค่าจาก POST (เช็คค่าคร่าวๆ)
$name = $_POST['name'] ?? '';
$gender = $_POST['gender'] ?? '';
$birth_date = $_POST['birth_date'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';

if (empty($name) || empty($gender) || empty($birth_date) || empty($phone_number)) {
    echo json_encode(['status' => false, 'message' => 'ข้อมูลไม่ครบ']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO elderly (name, gender, birth_date, phone_number) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $name, $gender, $birth_date, $phone_number);

if ($stmt->execute()) {
    echo json_encode(['status' => true, 'message' => 'เพิ่มข้อมูลสำเร็จ']);
} else {
    echo json_encode(['status' => false, 'message' => 'เพิ่มข้อมูลล้มเหลว']);
}

$stmt->close();
$conn->close();
?>
