<?php
// ❌ เอา login ออก
require_once("../config/db.php");

// ✅ ดึงข้อมูลที่ไม่ใช่ "รถเข้าซ่อมแล้ว"
$stmt = $pdo->query("SELECT * FROM repairs WHERE status != 'รถเข้าซ่อมแล้ว' ORDER BY created_at DESC");
$repairs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>รายการงานซ่อม - Body Paint</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<style>
body {font-family:'Noto Sans Thai', sans-serif;background:#f6f7fb;margin:0;padding:20px;}
.container {max-width:1200px;margin:0 auto;background:#fff;padding:20px;border-radius:12px;box-shadow:0 6px 20px rgba(0,0,0,.1);}
h1 {text-align:center;margin-bottom:20px;}
table {width:100%;border-collapse:collapse;}
td,th {padding:10px;text-align:left;}
.badge {padding:4px 8px;border-radius:6px;color:#fff;font-size:13px;}
.badge.wait {background:#f59e0b;}       /* รอ */
.badge.repair {background:#3b82f6;}     /* รถเข้าซ่อมแล้ว */
.badge.done {background:#10b981;}       /* ซ่อมเสร็จ */
.badge.cancel {background:#ef4444;}     /* ติดต่อไม่ได้ */
.action-btn {padding:6px 10px;border:none;border-radius:6px;cursor:pointer;margin-right:5px;}
.edit-btn {background:#0ea5e9;color:#fff;}
.delete-btn {background:#ef4444;color:#fff;}
</style>
</head>
<body>
<div class="container">
  <h1>📋 รายการงานซ่อม (ยังไม่เข้าซ่อม)</h1>
  <table id="repairsTable" class="display">
    <thead>
      <tr>
        <th>ID</th>
        <th>พนักงาน</th>
        <th>วันที่</th>
        <th>ทะเบียน</th>
        <th>WIP No.</th>
        <th>บริษัทประกัน</th>
        <th>สถานะ</th>
        <th>ยอดเงิน</th>
        <th>วันที่บันทึก</th>
        <th>การจัดการ</th>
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
          <td>
            <?php
              $status = $r['status'];
              $class = "badge";
              if (strpos($status, 'รอ') !== false) $class .= " wait";
              elseif ($status === 'รถเข้าซ่อมแล้ว') $class .= " repair";
              elseif ($status === 'ซ่อมเสร็จ') $class .= " done";
              elseif ($status === 'ติดต่อไม่ได้') $class .= " cancel";
              echo "<span class='$class'>".htmlspecialchars($status)."</span>";
            ?>
          </td>
          <td><?= number_format($r['amount'], 2) ?></td>
          <td><?= htmlspecialchars($r['created_at']) ?></td>
          <td>
            <a href="edit.php?id=<?= $r['id'] ?>"><button class="action-btn edit-btn">แก้ไข</button></a>
            <a href="../controllers/delete.php?id=<?= $r['id'] ?>" onclick="return confirm('ยืนยันการลบงานนี้?')">
              <button class="action-btn delete-btn">ลบ</button>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<script>
$(document).ready( function () {
  $('#repairsTable').DataTable({
    "pageLength": 10,
    "order": [[ 0, "desc" ]],
    "language": {
      "url": "//cdn.datatables.net/plug-ins/1.13.4/i18n/th.json"
    }
  });
});
</script>
</body>
</html>
