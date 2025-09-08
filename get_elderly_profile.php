<?php
header('Content-Type: application/json');
include 'conn';

// ตัวอย่างสมมุติว่ารับ user_id ผ่าน GET
if (!isset($_GET['elderly_id'])) {
    echo json_encode(['success' => false, 'message' => 'No elderly_id specified']);
    exit;
}

$elderly_id = intval($_GET['elderly_id']);

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'message' => 'Database connection failed']);
    exit;
}

// ดึงข้อมูลผู้สูงอายุจากฐานข้อมูล
$sql = "SELECT name, gender, birth_date, phone_number, profile_image, chronic_diseases 
        FROM elderly WHERE elderly_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['success' => false, 'message' => 'User not found']);
    exit;
}

$user = $result->fetch_assoc();

// คำนวณอายุจากวันเกิด
$birthDate = new DateTime($user['birth_date']);
$today = new DateTime();
$age = $birthDate->diff($today)->y;

// สร้าง response
$response = [
    'success' => true,
    'data' => [
        'name' => $user['name'],
        'gender' => $user['gender'],
        'age' => $age,
        'phone_number' => $user['phone_number'],
        'profile_image_url' => 'http://yourdomain.com/uploads/' . $user['profile_image'], // ปรับ URL ตามจริง
        'chronic_diseases' => $user['chronic_diseases']
    ]
];

echo json_encode($response);

$conn->close();
