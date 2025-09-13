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
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<style>
body {font-family:'Noto Sans Thai',sans-serif;background:#f4f6f9;}
.container {max-width:700px;margin:40px auto;}
.card {border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,.06);padding:20px;}
.page-title {font-size:1.9rem;font-weight:700;letter-spacing:.5px;display:flex;align-items:center;justify-content:center;margin-bottom:25px;color:#0F4267;}
.page-title i {font-size:2.2rem;margin-right:10px;color:#0F4267;}
label {font-weight:600;}
</style>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="container">
  <div class="card p-4">
    <h1 class="page-title"><i class="bi bi-pencil-square"></i> แก้ไขงานซ่อม</h1>

    <form action="controllers/update.php" method="post">
      <input type="hidden" name="id" value="<?= htmlspecialchars($repair['id']) ?>">

      <!-- พนักงาน -->
      <div class="mb-3">
        <label class="form-label">พนักงาน</label>
        <select name="staff" class="form-select" required>
          <option value="มนทิรา อภิวาท" <?= $repair['staff']=="มนทิรา อภิวาท"?"selected":"" ?>>มนทิรา อภิวาท</option>
          <option value="จักรกฤษณ์ พลที" <?= $repair['staff']=="จักรกฤษณ์ พลที"?"selected":"" ?>>จักรกฤษณ์ พลที</option>
          <option value="ปฐม ญาณกิตติวุฒิ" <?= $repair['staff']=="ปฐม ญาณกิตติวุฒิ"?"selected":"" ?>>ปฐม ญาณกิตติวุฒิ</option>
        </select>
      </div>

      <!-- วันที่ -->
      <div class="mb-3">
        <label class="form-label">วันที่</label>
        <input type="date" name="date" value="<?= htmlspecialchars($repair['date']) ?>" class="form-control" required>
      </div>

      <!-- ทะเบียน -->
      <div class="mb-3">
        <label class="form-label">ทะเบียนรถ</label>
        <input type="text" name="license_plate" value="<?= htmlspecialchars($repair['license_plate']) ?>" class="form-control" required>
      </div>

      <!-- WIP -->
      <div class="mb-3">
        <label class="form-label">WIP No.</label>
        <input type="text" name="wip_no" value="<?= htmlspecialchars($repair['wip_no']) ?>" class="form-control" required>
      </div>

      <!-- บริษัทประกัน -->
      <div class="mb-3">
        <label class="form-label">บริษัทประกัน</label>
        <select id="insurance" name="insurance" class="form-select" required>
          <option value="">-- เลือกบริษัทประกัน --</option>
          <option value="บริษัท เอไอจี ประกันภัย (ประเทศไทย) จำกัด" data-logo="assets/logos/insurance/aig.png" <?= $repair['insurance']=="บริษัท เอไอจี ประกันภัย (ประเทศไทย) จำกัด"?"selected":"" ?>>บริษัท เอไอจี ประกันภัย (ประเทศไทย) จำกัด</option>
          <option value="บริษัท อลิอันซ์ อยุธยา ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/allianz.png" <?= $repair['insurance']=="บริษัท อลิอันซ์ อยุธยา ประกันภัย จำกัด (มหาชน)"?"selected":"" ?>>บริษัท อลิอันซ์ อยุธยา ประกันภัย จำกัด (มหาชน)</option>
          <!-- ✅ เพิ่มรายชื่ออีก 29 บริษัทเหมือนใน form.php -->
        </select>
      </div>

      <!-- วันหมดอายุกรมธรรม์ -->
      <div class="mb-3">
        <label class="form-label">วันหมดอายุกรมธรรม์</label>
        <input type="date" name="policy_expiry_date" value="<?= htmlspecialchars($repair['policy_expiry_date']) ?>" class="form-control">
      </div>

      <!-- สถานะ -->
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

      <!-- วันที่นัด -->
      <div class="mb-3">
        <label class="form-label">วันที่นัดเข้าซ่อม</label>
        <input type="date" name="appointment_date" value="<?= htmlspecialchars($repair['appointment_date']) ?>" class="form-control">
      </div>

      <!-- ยอดเงิน -->
      <div class="mb-3">
        <label class="form-label">ยอดเงิน</label>
        <input type="number" step="0.01" name="amount" value="<?= htmlspecialchars($repair['amount']) ?>" class="form-control">
      </div>

      <!-- ปุ่ม -->
      <div class="d-flex justify-content-between">
        <a href="result.php" class="btn btn-secondary">← กลับ</a>
        <button type="submit" class="btn btn-success">บันทึกการแก้ไข</button>
      </div>
    </form>
  </div>
</div>

<script>
function formatInsurance (state) {
  if (!state.id) return state.text;
  var logo = $(state.element).data('logo');
  if (logo) {
    return $('<span><img src="' + logo + '" style="height:20px; margin-right:8px; vertical-align:middle;"> ' + state.text + '</span>');
  }
  return state.text;
}
$(document).ready(function() {
  $('#insurance').select2({
    templateResult: formatInsurance,
    templateSelection: formatInsurance,
    placeholder: "-- เลือกบริษัทประกัน --"
  });
});
</script>
</body>
</html>
