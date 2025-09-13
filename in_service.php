<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("config/db.php");

// ✅ ดึงเฉพาะงานที่ status = รถเข้าซ่อมแล้ว
$stmt = $pdo->prepare("SELECT * FROM repairs WHERE status = 'รถเข้าซ่อมแล้ว' ORDER BY created_at DESC");
$stmt->execute();
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รถเข้าซ่อมแล้ว - Body Paint</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
<style>
body {font-family:'Noto Sans Thai',sans-serif;background:#f4f6f9;}
.container {max-width:95%;margin:30px auto;}
.card {border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,.06);padding:20px;background:#fff;}
.page-title {font-size:1.9rem;font-weight:700;letter-spacing:.5px;display:flex;align-items:center;justify-content:center;margin-bottom:25px;color:#0F4267;}
.page-title i {font-size:2.2rem;margin-right:10px;color:#0F4267;}
.table thead {background:#f1f3f5;}
.badge-status {padding:6px 12px;border-radius:8px;font-size:.85rem;font-weight:600;}
.badge-wait {background:#fbbf24;color:#fff;}
.badge-repair {background:#3b82f6;color:#fff;}
.badge-done {background:#10b981;color:#fff;}
.badge-cancel {background:#ef4444;color:#fff;}
.action-btn {border:none;background:transparent;cursor:pointer;}
.action-btn i {font-size:18px;color:#0d6efd;}
</style>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="container">
  <div class="card">
    <h1 class="page-title"><i class="bi bi-car-front-fill"></i> รายการรถเข้าซ่อมแล้ว</h1>
    <table id="repairsTable" class="table table-hover align-middle">
      <thead>
        <tr>
          <th>ID</th>
          <th>พนักงาน</th>
          <th>วันที่</th>
          <th>ทะเบียน</th>
          <th>WIP No.</th>
          <th>บริษัทประกัน</th>
          <th>วันหมดอายุกรมธรรม์</th> <!-- ✅ เพิ่ม -->
          <th>สถานะ</th>
          <th class="text-end">ยอดเงิน</th>
          <th>วันที่บันทึก</th>
          <th class="text-center">การจัดการ</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($repairs as $r): ?>
          <tr>
            <td><?= htmlspecialchars($r['id']) ?></td>
            <td><?= htmlspecialchars($r['staff']) ?></td>
            <td><?= htmlspecialchars($r['date']) ?></td>
            <td><?= htmlspecialchars($r['license_plate']) ?></td>
            <td><?= htmlspecialchars($r['wip_no']) ?></td>
            <td><?= htmlspecialchars($r['insurance']) ?></td>
            <td><?= htmlspecialchars($r['policy_expiry_date']) ?></td> <!-- ✅ เพิ่ม -->
            <td>
              <?php
                $status = $r['status'];
                $class = "badge-status ";
                if (strpos($status, 'รอ') !== false) $class .= "badge-wait";
                elseif ($status === 'รถเข้าซ่อมแล้ว') $class .= "badge-repair";
                elseif ($status === 'ซ่อมเสร็จ') $class .= "badge-done";
                elseif ($status === 'ติดต่อไม่ได้') $class .= "badge-cancel";
                echo "<span class='$class'>".htmlspecialchars($status)."</span>";
              ?>
            </td>
            <td class="text-end"><?= number_format($r['amount'], 2) ?></td>
            <td><?= htmlspecialchars($r['created_at']) ?></td>
            <td class="text-center">
              <a href="edit.php?id=<?= $r['id'] ?>" class="action-btn" title="แก้ไข">
                <i class="bi bi-pencil-square"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
      <tfoot>
        <tr>
          <th colspan="8" class="text-end">รวมทั้งหมด:</th>
          <th class="text-end"></th>
          <th colspan="2"></th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

<script>
$(document).ready(function () {
  $('#repairsTable').DataTable({
    "pageLength": 15,
    "order": [[0, "desc"]],
    "language": { "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/th.json" },
    dom: 'Bfrtip',
    buttons: [
      {
        extend: 'excelHtml5',
        text: '📥 ส่งออก Excel',
        className: 'btn btn-success mb-3',
        title: 'in_service_list',
        bom: true
      }
    ],
    "footerCallback": function (row, data, start, end, display) {
      var api = this.api();
      var intVal = function (i) {
        return typeof i === 'string' ? i.replace(/[\$,]/g, '')*1 : typeof i === 'number' ? i : 0;
      };
      var total = api.column(8, { search: 'applied' }).data().reduce(function (a, b) {
        return intVal(a) + intVal(b);
      }, 0);
      $(api.column(8).footer()).html(total.toLocaleString(undefined, {minimumFractionDigits:2}));
    }
  });
});
</script>
</body>
</html>
