<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once("config/db.php");

// 1. จำนวนงานซ่อม (ยังไม่เข้าซ่อม)
$countRepair = $pdo->query("SELECT COUNT(*) FROM repairs WHERE status != 'รถเข้าซ่อมแล้ว'")->fetchColumn();

// 2. จำนวนรถเข้าซ่อมแล้ว
$countInService = $pdo->query("SELECT COUNT(*) FROM repairs WHERE status = 'รถเข้าซ่อมแล้ว'")->fetchColumn();

// 3. ยอดรวม
$totalRepair = $pdo->query("SELECT SUM(amount) FROM repairs WHERE status != 'รถเข้าซ่อมแล้ว'")->fetchColumn();
$totalInService = $pdo->query("SELECT SUM(amount) FROM repairs WHERE status = 'รถเข้าซ่อมแล้ว'")->fetchColumn();

// 4. งานต่อพนักงาน
$stmt = $pdo->query("SELECT staff, COUNT(*) as total FROM repairs GROUP BY staff");
$staffData = $stmt->fetchAll(PDO::FETCH_ASSOC);

// 5. Top 5 ยอดเงิน
$top5Repair = $pdo->query("SELECT license_plate, amount FROM repairs WHERE status != 'รถเข้าซ่อมแล้ว' ORDER BY amount DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
$top5InService = $pdo->query("SELECT license_plate, amount FROM repairs WHERE status = 'รถเข้าซ่อมแล้ว' ORDER BY amount DESC LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>Dashboard - Body Paint</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body {font-family:'Noto Sans Thai',sans-serif;background:#f4f6f9;}
.container {max-width:95%;margin:30px auto;}
.card {border-radius:16px;box-shadow:0 6px 18px rgba(0,0,0,.06);padding:20px;background:#fff;margin-bottom:20px;}
.page-title {font-size:1.9rem;font-weight:700;letter-spacing:.5px;display:flex;align-items:center;justify-content:center;margin-bottom:25px;color:#0F4267;}
.page-title i {font-size:2.2rem;margin-right:10px;color:#0F4267;}
</style>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="container">
  <h1 class="page-title"><i class="bi bi-bar-chart-fill"></i> Dashboard - Body Paint</h1>

  <div class="row mb-4">
    <div class="col-md-6">
      <div class="card text-center">
        <h5>งานซ่อม (ยังไม่เข้าซ่อม)</h5>
        <h2 class="text-warning"><?= $countRepair ?></h2>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card text-center">
        <h5>รถเข้าซ่อมแล้ว</h5>
        <h2 class="text-primary"><?= $countInService ?></h2>
      </div>
    </div>
  </div>

  <!-- กราฟเปรียบเทียบยอดรวม -->
  <div class="card">
    <h5 class="mb-3">ยอดรวม: งานซ่อม vs รถเข้าซ่อมแล้ว</h5>
    <canvas id="sumChart"></canvas>
  </div>

  <!-- งานต่อพนักงาน -->
  <div class="card">
    <h5 class="mb-3">จำนวนงานที่พนักงานบันทึก</h5>
    <canvas id="staffChart"></canvas>
  </div>

  <!-- Top 5 -->
  <div class="row">
    <div class="col-md-6">
      <div class="card">
        <h5 class="mb-3">Top 5 ยอดเงิน (งานซ่อม)</h5>
        <canvas id="topRepairChart"></canvas>
      </div>
    </div>
    <div class="col-md-6">
      <div class="card">
        <h5 class="mb-3">Top 5 ยอดเงิน (รถเข้าซ่อมแล้ว)</h5>
        <canvas id="topInServiceChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
// 3. กราฟยอดรวม
new Chart(document.getElementById('sumChart'), {
  type: 'bar',
  data: {
    labels: ['งานซ่อม (ยังไม่เข้าซ่อม)', 'รถเข้าซ่อมแล้ว'],
    datasets: [{
      label: 'ยอดรวม (บาท)',
      data: [<?= $totalRepair ?? 0 ?>, <?= $totalInService ?? 0 ?>],
      backgroundColor: ['#fbbf24','#3b82f6']
    }]
  }
});

// 4. กราฟงานต่อพนักงาน
new Chart(document.getElementById('staffChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($staffData,'staff')) ?>,
    datasets: [{
      label: 'จำนวนงาน',
      data: <?= json_encode(array_column($staffData,'total')) ?>,
      backgroundColor: '#10b981'
    }]
  }
});

// 5. Top 5 งานซ่อม
new Chart(document.getElementById('topRepairChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($top5Repair,'license_plate')) ?>,
    datasets: [{
      label: 'ยอดเงิน',
      data: <?= json_encode(array_column($top5Repair,'amount')) ?>,
      backgroundColor: '#f59e0b'
    }]
  },
  options: {indexAxis:'y'}
});

// 5. Top 5 รถเข้าซ่อมแล้ว
new Chart(document.getElementById('topInServiceChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($top5InService,'license_plate')) ?>,
    datasets: [{
      label: 'ยอดเงิน',
      data: <?= json_encode(array_column($top5InService,'amount')) ?>,
      backgroundColor: '#3b82f6'
    }]
  },
  options: {indexAxis:'y'}
});
</script>
</body>
</html>
