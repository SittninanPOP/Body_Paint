<?php
require_once("config/db.php");
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เพิ่มงานซ่อม - Body Paint</title>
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
.form-title {
  font-size: 1.9rem;
  font-weight: 700;
  letter-spacing: 0.5px;
  display: flex;
  align-items: center;
  justify-content: center;
  margin-bottom: 25px;
  color: #0F4267;
}
.form-title i {font-size: 2.2rem;margin-right: 10px;color: #0F4267;}
label {font-weight:600;}
.select2-container--default .select2-selection--single {
  height: 48px;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #ced4da;
}
</style>
  <style>
 .btn-main {
  background-color: #0F4267;
  border-color: #0F4267;
  color: #fff;
}

.btn-main:hover {
  background-color: #0c3452;
  border-color: #0c3452;
  color: #fff;   /* ✅ บังคับตัวอักษรเป็นสีขาว */
}
  </style>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="container">
  <div class="card p-4">
    <h1 class="form-title">
      <i class="bi bi-journal-plus"></i> เพิ่มงานซ่อม
    </h1>

    <form action="controllers/insert.php" method="post">
      <!-- พนักงาน -->
      <div class="mb-3">
        <label class="form-label">พนักงาน</label>
        <select name="staff" class="form-select" required>
          <option value="">-- เลือกพนักงาน --</option>
          <option value="มนทิรา อภิวาท">มนทิรา อภิวาท</option>
          <option value="จักรกฤษณ์ พลที">จักรกฤษณ์ พลที</option>
          <option value="ปฐม ญาณกิตติวุฒิ">ปฐม ญาณกิตติวุฒิ</option>
        </select>
      </div>

      <!-- วันที่ -->
      <div class="mb-3">
        <label class="form-label">วันที่</label>
        <input type="date" name="date" class="form-control" required>
      </div>

      <!-- ทะเบียน -->
      <div class="mb-3">
        <label class="form-label">ทะเบียนรถ</label>
        <input type="text" name="license_plate" class="form-control" placeholder="เช่น กข-1234" required>
      </div>

      <!-- WIP -->
      <div class="mb-3">
        <label class="form-label">WIP No.</label>
        <input type="text" name="wip_no" class="form-control" required>
      </div>

      <!-- บริษัทประกัน -->
      <div class="mb-3">
        <label class="form-label">บริษัทประกัน</label>
        <select id="insurance" name="insurance" class="form-select" required>
          <option value="">-- เลือกบริษัทประกัน --</option>
          <option value="บริษัท เอไอจี ประกันภัย (ประเทศไทย) จำกัด" data-logo="assets/logos/insurance/aig.png">บริษัท เอไอจี ประกันภัย (ประเทศไทย) จำกัด</option>
          <option value="บริษัท อลิอันซ์ อยุธยา ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/allianz.png">บริษัท อลิอันซ์ อยุธยา ประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท แอกซ่าประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/axa.png">บริษัท แอกซ่าประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท กรุงเทพประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/bangkok.png">บริษัท กรุงเทพประกันภัย จำกัด (มหาชน)</option>
          <option value="ซ่อมด้วยเงินสด" data-logo="assets/logos/insurance/cash.png">ซ่อมด้วยเงินสด</option>
          <option value="บริษัท เทเวศประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/deves.png">บริษัท เทเวศประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท ฟอลคอนประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/falcon.png">บริษัท ฟอลคอนประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท เจนเนอราลี่ ประกันภัย (ไทยแลนด์) จำกัด (มหาชน)" data-logo="assets/logos/insurance/generali.png">บริษัท เจนเนอราลี่ ประกันภัย (ไทยแลนด์) จำกัด (มหาชน)</option>
          <option value="บริษัท เจนเนอราลี่ประกันชีวิต (ไทยแลนด์) จำกัด (มหาชน)" data-logo="assets/logos/insurance/generali_th.png">บริษัท เจนเนอราลี่ประกันชีวิต (ไทยแลนด์) จำกัด (มหาชน)</option>
          <option value="บริษัท แกรนด์แอสชัวรันส์ จำกัด" data-logo="assets/logos/insurance/grand.png">บริษัท แกรนด์แอสชัวรันส์ จำกัด</option>
          <option value="บริษัท อินทรประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/indra.png">บริษัท อินทรประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท ไอโออิ กรุงเทพ ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/ioi.png">บริษัท ไอโออิ กรุงเทพ ประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท เคเอสเค ประกันภัย (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/ksk.png">บริษัท เคเอสเค ประกันภัย (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="บริษัท กรุงไทยพานิชประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/ktinsurance.png">บริษัท กรุงไทยพานิชประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท แอลเอ็มจี ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/lmg.png">บริษัท แอลเอ็มจี ประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท มิตรแท้ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/mittare.png">บริษัท มิตรแท้ประกันภัย จำกัด (มหาชน)</option>
          <option value="เอ็ม เอส ไอ จี ประกันภัย (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/msig.png">เอ็ม เอส ไอ จี ประกันภัย (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="เอ็ม เอส ไอ จี อินชัวรันส์ (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/msig_th.png">เอ็ม เอส ไอ จี อินชัวรันส์ (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="บริษัท นวกิจประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/navakij.png">บริษัท นวกิจประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท นิวแฮมพ์เชอร์ อินชัวรันส์ และ เอไอจี ประกันภัย (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/newhampshire_aig.png">บริษัท นิวแฮมพ์เชอร์ อินชัวรันส์ และ เอไอจี ประกันภัย (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="บริษัท พรูเด็นเชียล ประกันชีวิต (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/prudential.png">บริษัท พรูเด็นเชียล ประกันชีวิต (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="บริษัท รู้ใจ จำกัด" data-logo="assets/logos/insurance/roojai.png">บริษัท รู้ใจ จำกัด</option>
          <option value="บริษัท สหมงคลประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/sahamongkol.png">บริษัท สหมงคลประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท อาคเนย์ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/southeast.png">บริษัท อาคเนย์ประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท ซมโปะ ประกันภัย (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/sompo.png">บริษัท ซมโปะ ประกันภัย (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="บริษัท ไทยเศรษฐกิจประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/thaisri.png">บริษัท ไทยเศรษฐกิจประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท ไทยวิวัฒน์ประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/thaivivat.png">บริษัท ไทยวิวัฒน์ประกันภัย จำกัด (มหาชน)</option>
          <option value="บริษัท โตเกียวมารีนประกันภัย (ประเทศไทย) จำกัด (มหาชน)" data-logo="assets/logos/insurance/tokio.png">บริษัท โตเกียวมารีนประกันภัย (ประเทศไทย) จำกัด (มหาชน)</option>
          <option value="บริษัท วิริยะประกันภัย จำกัด (มหาชน)" data-logo="assets/logos/insurance/viriya.png">บริษัท วิริยะประกันภัย จำกัด (มหาชน)</option>
        </select>
      </div>

      <!-- วันหมดอายุกรมธรรม์ -->
      <div class="mb-3">
        <label class="form-label">วันหมดอายุกรมธรรม์</label>
        <input type="date" name="policy_expiry_date" class="form-control">
      </div>

      <!-- สถานะ -->
      <div class="mb-3">
        <label class="form-label">สถานะ</label>
        <select name="status" class="form-select" required>
          <option value="รออะไหล่">รออะไหล่</option>
          <option value="รอลูกค้าเข้าซ่อม">รอลูกค้าเข้าซ่อม</option>
          <option value="ติดต่อไม่ได้">ติดต่อไม่ได้</option>
          <option value="รถเข้าซ่อมแล้ว">รถเข้าซ่อมแล้ว</option>
          <option value="กำลังซ่อม">กำลังซ่อม</option>
          <option value="ซ่อมเสร็จ">ซ่อมเสร็จ</option>
        </select>
      </div>

      <!-- วันที่นัด -->
      <div class="mb-3">
        <label class="form-label">วันที่นัดเข้าซ่อม</label>
        <input type="date" name="appointment_date" class="form-control">
      </div>

      <!-- ยอดเงิน -->
      <div class="mb-3">
        <label class="form-label">ยอดเงิน</label>
        <input type="number" step="0.01" name="amount" class="form-control" placeholder="0.00">
      </div>

      <!-- ปุ่ม -->
      <div class="d-flex justify-content-between">
        <a href="result.php" class="btn btn-secondary">← กลับ</a>
        <button type="submit" class="btn btn-main">บันทึกงาน</button>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
