<?php
// เปลี่ยน path ให้ตรงกับตำแหน่งในเครื่องคุณ
$baseDir = "C:/AppServ/www/db_sukchaiwaikao";

// รายชื่อไฟล์และโฟลเดอร์ที่ต้องมี (relative path)
$requiredItems = [
    "conn.php",
    "index.php",
    "login.php",
    "logout.php",
    "register.php",
    "get_elderly.php",
    "get_appointments.php",
    "get_notifications.php",
    "add_elderly.php",
    "add_appointment.php",
    "add_drug.php",
    "uploads",              // โฟลเดอร์หลักสำหรับไฟล์
    "uploads/profile",      // โฟลเดอร์ย่อยสำหรับรูปโปรไฟล์
    "uploads/acupressure",  // โฟลเดอร์ย่อยสำหรับรูปกดจุด
];

// เริ่มการแสดงผล
echo "<h2>🔍 ผลการตรวจสอบไฟล์และโฟลเดอร์ใน: <code>$baseDir</code></h2>";
echo "<ul style='font-size: 16px;'>";

$missingCount = 0;

foreach ($requiredItems as $item) {
    $fullPath = $baseDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $item);

    if (file_exists($fullPath)) {
        if (is_dir($fullPath)) {
            echo "<li style='color: green;'>📁 โฟลเดอร์ <strong>$item</strong> ✔ พบแล้ว</li>";
        } else {
            echo "<li style='color: green;'>📄 ไฟล์ <strong>$item</strong> ✔ พบแล้ว</li>";
        }
    } else {
        echo "<li style='color: red;'>❌ ไม่พบ: <strong>$item</strong></li>";
        $missingCount++;
    }
}

echo "</ul>";

if ($missingCount === 0) {
    echo "<p style='color: blue; font-weight: bold;'>✅ ไฟล์และโฟลเดอร์ทั้งหมดครบถ้วน</p>";
} else {
    echo "<p style='color: orange; font-weight: bold;'>⚠️ พบ $missingCount รายการที่ขาดหาย กรุณาตรวจสอบ</p>";
}
?>
