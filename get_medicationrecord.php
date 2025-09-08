<?php
header('Content-Type: application/json; charset=utf-8');
header("Access-Control-Allow-Origin: *");

include "conn.php"; // มี $servername, $username, $password, $dbname

$conn = mysqli_connect($host, $user, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    echo json_encode(["error" => "Connection failed: " . $conn->connect_error]);
    exit();
}

$sql = "SELECT record_id, elderly_id, date, time_of_day, drug_id, taken_status, meal_time, note, created_at, updated_at FROM medicationrecord ORDER BY created_at DESC";
$result = $conn->query($sql);

if (!$result) {
    http_response_code(500);
    echo json_encode(["error" => "Query failed: " . $conn->error]);
    exit();
}

$records = [];
while ($row = $result->fetch_assoc()) {
    $records[] = $row;
}

echo json_encode($records, JSON_UNESCAPED_UNICODE);
$conn->close();
?>
