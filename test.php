<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขผู้สูงอายุ</title>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="p-3">
<h2>แก้ไขข้อมูลผู้สูงอายุ</h2>
<form method="post">
    <div class="mb-3">
        <label>ชื่อ</label>
        <input type="text" name="name" value="<?= htmlspecialchars($data['name']) ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>เพศ</label>
        <select name="gender" class="form-control" required>
            <option value="ชาย" <?= $data['gender']=="ชาย"?"selected":"" ?>>ชาย</option>
            <option value="หญิง" <?= $data['gender']=="หญิง"?"selected":"" ?>>หญิง</option>
            <option value="อื่นๆ" <?= $data['gender']=="อื่นๆ"?"selected":"" ?>>อื่นๆ</option>
        </select>
    </div>
    <div class="mb-3">
        <label>วันเกิด</label>
        <input type="date" name="birth_date" value="<?= $data['birth_date'] ?>" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>เบอร์โทร</label>
        <input type="text" name="phone_number" value="<?= $data['phone_number'] ?>" class="form-control">
    </div>
    <div class="mb-3">
        <label>โรคประจำตัว</label>
        <textarea name="chronic_diseases" class="form-control"><?= $data['chronic_diseases'] ?></textarea>
    </div>
    <button type="submit" class="btn btn-primary">บันทึก</button>
    <a href="elderly_list.php" class="btn btn-secondary">กลับ</a>
</form>
</body>
</html>