<?php
require_once("config/db.php");

// Default Filter
$start_date = $_GET['start_date'] ?? date('Y-m-01');
$end_date   = $_GET['end_date']   ?? date('Y-m-t');

$whereClause = "WHERE DATE(created_at) BETWEEN :start AND :end";
$params = [":start" => $start_date, ":end" => $end_date];

// Summary
$stmt = $pdo->prepare("SELECT 
  SUM(CASE WHEN status NOT IN ('รถเข้าซ่อมแล้ว','ซ่อมเสร็จ') THEN 1 ELSE 0 END) as repair_count,
  SUM(CASE WHEN status = 'รถเข้าซ่อมแล้ว' THEN 1 ELSE 0 END) as inservice_count,
  SUM(CASE WHEN status = 'ซ่อมเสร็จ' THEN 1 ELSE 0 END) as done_count,
  SUM(amount) as total_amount
  FROM repairs $whereClause");
$stmt->execute($params);
$summary = $stmt->fetch(PDO::FETCH_ASSOC);

// Charts Data
$statusStmt = $pdo->prepare("SELECT status, COUNT(*) as total FROM repairs $whereClause GROUP BY status");
$statusStmt->execute($params);
$statusData = $statusStmt->fetchAll(PDO::FETCH_ASSOC);

$jobsPerDayStmt = $pdo->prepare("SELECT DATE(created_at) as d, COUNT(*) as total 
                       FROM repairs $whereClause 
                       GROUP BY DATE(created_at) ORDER BY d ASC");
$jobsPerDayStmt->execute($params);
$jobsPerDay = $jobsPerDayStmt->fetchAll(PDO::FETCH_ASSOC);

$staffStmt = $pdo->prepare("SELECT staff, COUNT(*) as total FROM repairs $whereClause GROUP BY staff");
$staffStmt->execute($params);
$staffData = $staffStmt->fetchAll(PDO::FETCH_ASSOC);

$top5Stmt = $pdo->prepare("SELECT license_plate, amount FROM repairs $whereClause ORDER BY amount DESC LIMIT 5");
$top5Stmt->execute($params);
$top5All = $top5Stmt->fetchAll(PDO::FETCH_ASSOC);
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
<link rel="stylesheet" href="assets/css/premium.css">
<style>
/* Premium Pastel Style */
.summary-card {
  border-radius:16px;
  padding:25px;
  color:#0F4267;
  display:flex;
  align-items:center;
  justify-content:space-between;
  box-shadow:0 4px 12px rgba(0,0,0,0.06);
}
.summary-card h6 {margin-bottom:5px;font-weight:600;}
.summary-card h2 {font-weight:700;margin:0;font-size:2rem;}
.summary-icon {font-size:2.5rem;opacity:0.8;margin-right:10px;}
.bg-repair {background:#FFE9A9;}
.bg-inservice {background:#BFD7FF;}
.bg-done {background:#BFFFD4;}
.bg-total {background:#D3C0F9;}

.section-title {
  font-size:1.2rem;
  font-weight:600;
  color:#0F4267;
  padding-bottom:8px;
  border-bottom:2px solid #e5e7eb;
  margin-bottom:15px;
  display:flex;
  align-items:center;
}
.section-title i {margin-right:8px;}

.chart-box {
  padding:20px;
  border-radius:16px;
  background:#fff;
  box-shadow:0 4px 12px rgba(0,0,0,0.06);
  margin-bottom:20px;
  height:350px;
}
.chart-box canvas {max-height:260px;}
</style>
</head>
<body>
<?php include("navbar.php"); ?>

<div class="container">
  <h1 class="page-title"><i class="bi bi-speedometer2"></i> Dashboard - Body Paint</h1>

  <!-- Filter Section -->
  <div class="card mb-4">
    <form class="row g-3" method="get">
      <div class="col-md-3">
        <label class="form-label">วันที่เริ่มต้น</label>
        <input type="date" name="start_date" value="<?= $start_date ?>" class="form-control">
      </div>
      <div class="col-md-3">
        <label class="form-label">วันที่สิ้นสุด</label>
        <input type="date" name="end_date" value="<?= $end_date ?>" class="form-control">
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <button type="submit" class="btn btn-main w-100"><i class="bi bi-funnel"></i> กรอง</button>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <a href="?start_date=<?= date('Y-m-01') ?>&end_date=<?= date('Y-m-t') ?>" class="btn btn-secondary w-100">เดือนนี้</a>
      </div>
      <div class="col-md-2 d-flex align-items-end">
        <a href="?start_date=<?= date('Y-01-01') ?>&end_date=<?= date('Y-12-31') ?>" class="btn btn-secondary w-100">ปีนี้</a>
      </div>
    </form>
  </div>

  <!-- Summary Cards -->
  <div class="row mb-4 g-3">
    <div class="col-lg-3 col-md-6">
      <div class="summary-card bg-repair">
        <i class="bi bi-tools summary-icon"></i>
        <div>
          <h6>งานซ่อม (ยังไม่เข้าซ่อม)</h6>
          <h2><?= $summary['repair_count'] ?></h2>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="summary-card bg-inservice">
        <i class="bi bi-car-front summary-icon"></i>
        <div>
          <h6>รถเข้าซ่อมแล้ว</h6>
          <h2><?= $summary['inservice_count'] ?></h2>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="summary-card bg-done">
        <i class="bi bi-check-circle summary-icon"></i>
        <div>
          <h6>ซ่อมเสร็จ</h6>
          <h2><?= $summary['done_count'] ?></h2>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6">
      <div class="summary-card bg-total">
        <i class="bi bi-cash-coin summary-icon"></i>
        <div>
          <h6>ยอดรวมทั้งหมด (บาท)</h6>
          <h2><?= number_format($summary['total_amount'], 2) ?></h2>
        </div>
      </div>
    </div>
  </div>

  <!-- Charts Row 1 (3 Columns) -->
  <div class="row">
    <div class="col-lg-4">
      <div class="chart-box">
        <div class="section-title"><i class="bi bi-pie-chart"></i> สถานะงาน</div>
        <canvas id="statusChart"></canvas>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="chart-box">
        <div class="section-title"><i class="bi bi-graph-up"></i> งานรายวัน</div>
        <canvas id="jobsPerDayChart"></canvas>
      </div>
    </div>
    <div class="col-lg-4">
      <div class="chart-box">
        <div class="section-title"><i class="bi bi-people"></i> พนักงาน</div>
        <canvas id="staffChart"></canvas>
      </div>
    </div>
  </div>

  <!-- Charts Row 2 (2 Columns) -->
  <div class="row">
    <div class="col-lg-6">
      <div class="chart-box">
        <div class="section-title"><i class="bi bi-star"></i> Top 5 งานมูลค่าสูง</div>
        <canvas id="top5Chart"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="chart-box">
        <div class="section-title"><i class="bi bi-cash-coin"></i> สรุปยอดเงิน</div>
        <canvas id="sumChart"></canvas>
      </div>
    </div>
  </div>
</div>

<script>
// Pie Chart
new Chart(document.getElementById('statusChart'), {
  type: 'pie',
  data: {
    labels: <?= json_encode(array_column($statusData,'status')) ?>,
    datasets: [{
      data: <?= json_encode(array_column($statusData,'total')) ?>,
      backgroundColor: ['#FFE9A9','#BFD7FF','#BFFFD4','#FECACA','#D3C0F9','#FDE68A']
    }]
  }
});

// Line Chart
new Chart(document.getElementById('jobsPerDayChart'), {
  type: 'line',
  data: {
    labels: <?= json_encode(array_column($jobsPerDay,'d')) ?>,
    datasets: [{
      label: 'จำนวนงาน',
      data: <?= json_encode(array_column($jobsPerDay,'total')) ?>,
      borderColor: '#0F4267',
      backgroundColor: '#0F426733',
      fill: true,
      tension: 0.3
    }]
  }
});

// Staff Chart
new Chart(document.getElementById('staffChart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($staffData,'staff')) ?>,
    datasets: [{
      label: 'จำนวนงาน',
      data: <?= json_encode(array_column($staffData,'total')) ?>,
      backgroundColor: '#BFD7FF'
    }]
  }
});

// Top 5
new Chart(document.getElementById('top5Chart'), {
  type: 'bar',
  data: {
    labels: <?= json_encode(array_column($top5All,'license_plate')) ?>,
    datasets: [{
      label: 'ยอดเงิน',
      data: <?= json_encode(array_column($top5All,'amount')) ?>,
      backgroundColor: '#D3C0F9'
    }]
  },
  options: {indexAxis:'y'}
});

// Summary Bar Chart (ยอดเงินรวม)
new Chart(document.getElementById('sumChart'), {
  type: 'bar',
  data: {
    labels: ['งานซ่อม', 'รถเข้าซ่อมแล้ว', 'ซ่อมเสร็จ'],
    datasets: [{
      label: 'ยอดรวม (บาท)',
      data: [<?= $summary['repair_count'] ?>, <?= $summary['inservice_count'] ?>, <?= $summary['done_count'] ?>],
      backgroundColor: ['#FFE9A9','#BFD7FF','#BFFFD4']
    }]
  }
});
</script>
</body>
</html>
