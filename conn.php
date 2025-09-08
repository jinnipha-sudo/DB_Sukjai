<?php
$host = "localhost";
$user = "root";
$password = "09876543";
$database = "db_sukjai";

$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    http_response_code(500);
    die(json_encode([
        "success" => false,
        "message" => "เชื่อมต่อฐานข้อมูลไม่สำเร็จ: " . mysqli_connect_error()
    ]));
}

mysqli_set_charset($conn, "utf8mb4");
?>
