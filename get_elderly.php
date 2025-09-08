<?php
header('Content-Type: application/json; charset=utf-8');
include "conn.php";

if (!isset($_GET['elderly_id'])) {
    echo json_encode(['error' => 'Missing elderly_id']);
    exit;
}

$elderly_id = intval($_GET['elderly_id']);
if ($elderly_id <= 0) {
    echo json_encode(['error' => 'Invalid elderly_id']);
    exit;
}

$sql = "SELECT name, birth_date, chronic_diseases, profile_image FROM elderly WHERE elderly_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['error' => 'Prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $elderly_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo json_encode(['error' => 'No elderly found']);
    exit;
}

$row = $result->fetch_assoc();

$birthDate = new DateTime($row['birth_date']);
$today = new DateTime();
$age = $today->diff($birthDate)->y;

// ✅ ใช้ URL ที่เข้าถึงได้จาก Flutter
$base_url = "http://10.0.2.2/db_sukchaiwaikao/uploads/elderly/";

$profileImage = $row['profile_image'];
if (!empty($profileImage)) {
    $profileImageUrl = $base_url . basename($profileImage);
} else {
    $profileImageUrl = "https://cdn-icons-png.flaticon.com/512/149/149071.png"; // หรือใส่ default image ของคุณเอง
}

$response = [
    'name' => $row['name'],
    'age' => $age,
    'chronic_diseases' => $row['chronic_diseases'],
    'profile_image' => $profileImageUrl
];

echo json_encode($response, JSON_UNESCAPED_UNICODE);

$stmt->close();
$conn->close();
?>
