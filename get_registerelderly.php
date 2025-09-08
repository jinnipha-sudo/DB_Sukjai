<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("conn.php");

// รับข้อมูลจาก POST
$name = $_POST['name'] ?? '';
$gender = $_POST['gender'] ?? '';
$birth_date = $_POST['birth_date'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$chronic_diseases = $_POST['chronic_diseases'] ?? '';
$password = $_POST['password'] ?? '';

// ตรวจสอบข้อมูลเบื้องต้น
if (empty($name) || empty($phone_number) || empty($password)) {
    echo json_encode([
        'success' => false,
        'message' => 'กรุณากรอกข้อมูลให้ครบถ้วน'
    ]);
    exit;
}

// กำหนด path โฟลเดอร์อัปโหลด (แก้ตรงนี้)
$uploadDir = "C:/AppServ/www/db_sukchaiwaikao/uploads/elderly/";

// สร้างโฟลเดอร์ถ้ายังไม่มี
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

$profileImagePath = null;

if (!empty($_FILES['profile_image']['name'])) {
    $fileExt = pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
    $fileName = "elderly_" . uniqid() . "." . $fileExt;

    $targetFilePath = $uploadDir . $fileName;

    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFilePath)) {
        // เก็บ path แบบ relative สำหรับเก็บในฐานข้อมูล (เพื่อใช้ใน URL)
        $profileImagePath = $fileName;
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'อัปโหลดรูปภาพไม่สำเร็จ'
        ]);
        exit;
    }
}

// SQL Insert
$sql = "INSERT INTO elderly (name, gender, birth_date, phone_number, chronic_diseases, password, profile_image) 
        VALUES (?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssss", $name, $gender, $birth_date, $phone_number, $chronic_diseases, $password, $profileImagePath);

if ($stmt->execute()) {
    echo json_encode([
        'success' => true,
        'message' => 'ลงทะเบียนสำเร็จ'
    ]);
} else {
    echo json_encode([
        'success' => false,
        'message' => 'เกิดข้อผิดพลาด: ' . $stmt->error
    ]);
}

$stmt->close();
$conn->close();
?>
