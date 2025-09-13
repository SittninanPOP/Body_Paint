<?php
require_once("config/db.php");

// ✅ รับ id
$id = $_GET['id'] ?? null;
if (!$id) { die("ไม่พบ ID ที่ต้องการแก้ไข"); }

$stmt = $pdo->prepare("SELECT * FROM repairs WHERE id = ?");
$stmt->execute([$id]);
$repair = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$repair) { die("ไม่พบข้อมูลงานนี้"); }
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขงานซ่อม - Body Paint</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {font-family:'Noto Sans Thai',sans-serif;background:#f4f6f9;}
.container {max-width:700px;margin:40px auto;}
.card {border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,.06);}
h1 {text-align:center;margin-bottom:20px;font-weight:700;color:#333;}
label {font-weight:600;}
</style>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="container">
  <div class="card p-4">
    <h1>✏️ แก้ไขงานซ่อม</h1>
    <form action="controllers/update.php" method="post">
      <input type="hidden" name="id" value="<?= htmlspecialchars($repair['id']) ?>">

      <div class="mb-3">
        <label class="form-label">พนักงาน</label>
        <input type="text" name="staff" value="<?= htmlspecialchars($repair['staff']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">วันที่</label>
        <input type="date" name="date" value="<?= htmlspecialchars($repair['date']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">ทะเบียนรถ</label>
        <input type="text" name="license_plate" value="<?= htmlspecialchars($repair['license_plate']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">WIP No.</label>
        <input type="text" name="wip_no" value="<?= htmlspecialchars($repair['wip_no']) ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">บริษัทประกัน</label>
        <input type="text" name="insurance" value="<?= htmlspecialchars($repair['insurance']) ?>" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">วันหมดอายุกรมธรรม์</label>
        <input type="date" name="policy_expiry_date" value="<?= htmlspecialchars($repair['policy_expiry_date']) ?>" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">สถานะ</label>
        <select name="status" class="form-select" required>
          <option value="รออะไหล่" <?= $repair['status']=="รออะไหล่"?"selected":"" ?>>รออะไหล่</option>
          <option value="รอลูกค้าเข้าซ่อม" <?= $repair['status']=="รอลูกค้าเข้าซ่อม"?"selected":"" ?>>รอลูกค้าเข้าซ่อม</option>
          <option value="ติดต่อไม่ได้" <?= $repair['status']=="ติดต่อไม่ได้"?"selected":"" ?>>ติดต่อไม่ได้</option>
          <option value="รถเข้าซ่อมแล้ว" <?= $repair['status']=="รถเข้าซ่อมแล้ว"?"selected":"" ?>>รถเข้าซ่อมแล้ว</option>
          <option value="กำลังซ่อม" <?= $repair['status']=="กำลังซ่อม"?"selected":"" ?>>กำลังซ่อม</option>
          <option value="ซ่อมเสร็จ" <?= $repair['status']=="ซ่อมเสร็จ"?"selected":"" ?>>ซ่อมเสร็จ</option>
        </select>
      </div>

      <div class="mb-3">
        <label class="form-label">วันที่นัดเข้าซ่อม</label>
        <input type="date" name="appointment_date" value="<?= htmlspecialchars($repair['appointment_date']) ?>" class="form-control">
      </div>

      <div class="mb-3">
        <label class="form-label">ยอดเงิน</label>
        <input type="number" step="0.01" name="amount" value="<?= htmlspecialchars($repair['amount']) ?>" class="form-control">
      </div>

      <div class="d-flex justify-content-between">
        <a href="result.php" class="btn btn-secondary">← กลับ</a>
        <button type="submit" class="btn btn-success">บันทึกการแก้ไข</button>
      </div>
    </form>
  </div>
</div>
</body>
</html>
