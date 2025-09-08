<?php
include 'conn.php';

if ($conn->connect_error) {
  http_response_code(500);
  echo json_encode(['error' => 'Database connection failed']);
  exit();
}

$sql = "SELECT drug_id, drug_name, benefits, usages, image FROM drug";
$result = $conn->query($sql);

$medicines = [];

if ($result->num_rows > 0) {
  while ($row = $result->fetch_assoc()) {
    $medicines[] = [
      'id' => (int)$row['drug_id'],
      'name' => $row['drug_name'],
      'benefits' => $row['benefits'],
      'usages' => $row['usages'],
      'image' => $row['image'], // ควรเก็บ path รูปภาพ เช่น 'img/drug/Metformin.jpg'
    ];
  }
}

echo json_encode($medicines);
$conn->close();
