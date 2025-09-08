<?php
header("Content-Type: application/json; charset=UTF-8");
require_once("conn.php");

// แก้ไขให้ตรงกับชื่อ key ที่ส่งมาจาก Flutter
$phone = $_POST['phone_number'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($phone) || empty($password)) {
    echo json_encode([
        'status' => false,
        'message' => 'กรุณากรอกเบอร์โทรศัพท์และรหัสผ่าน'
    ]);
    exit;
}

$sql = "SELECT * FROM elderly WHERE phone_number = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $phone);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();

    // เปลี่ยนจาก password_verify เป็นการเทียบตรงๆ (เพราะรหัสผ่านเก็บ plaintext)
    if ($password === $row['password']) {
        unset($row['password']); // ไม่ส่งรหัสผ่านกลับ

        echo json_encode([
            'status' => true,
            'message' => 'เข้าสู่ระบบสำเร็จ',
            'elderly' => $row
        ]);
    } else {
        echo json_encode([
            'status' => false,
            'message' => 'รหัสผ่านไม่ถูกต้อง'
        ]);
    }
} else {
    echo json_encode([
        'status' => false,
        'message' => 'ไม่พบบัญชีผู้ใช้นี้'
    ]);
}

$stmt->close();
$conn->close();
?>