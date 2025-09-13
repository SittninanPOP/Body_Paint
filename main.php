<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>เมนูหลัก - Body Paint</title>
<link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body {
  font-family:'Noto Sans Thai',sans-serif;
  background:#f4f6f9;
}
.container {
  max-width: 900px;
  margin: 60px auto;
}
.card {
  border-radius: 16px;
  box-shadow: 0 6px 18px rgba(0,0,0,.08);
  transition: transform 0.2s;
  cursor: pointer;
  text-align: center;
}
.card:hover {
  transform: translateY(-5px);
}
.card h3 {
  margin-top: 15px;
  font-weight: 600;
  color: #333;
}
.icon {
  font-size: 40px;
  color: #0d6efd;
  margin-top: 20px;
}
</style>
</head>
<body>
<div class="container">
  <h1 class="text-center mb-5">📌 เมนูหลัก - ระบบ Body Paint</h1>
  <div class="row g-4">
    <div class="col-md-6">
      <a href="form.php" style="text-decoration:none;">
        <div class="card p-4">
          <div class="icon">➕</div>
          <h3>เพิ่มงานซ่อม</h3>
        </div>
      </a>
    </div>
    <div class="col-md-6">
      <a href="result.php" style="text-decoration:none;">
        <div class="card p-4">
          <div class="icon">📋</div>
          <h3>งานซ่อม (ยังไม่เข้าซ่อม)</h3>
        </div>
      </a>
    </div>
    <div class="col-md-6">
      <a href="in_service.php" style="text-decoration:none;">
        <div class="card p-4">
          <div class="icon">🚗</div>
          <h3>รถเข้าซ่อมแล้ว</h3>
        </div>
      </a>
    </div>
    <div class="col-md-6">
      <a href="dashboard.php" style="text-decoration:none;">
        <div class="card p-4">
          <div class="icon">📊</div>
          <h3>Dashboard (สรุปข้อมูล)</h3>
        </div>
      </a>
    </div>
  </div>
</div>
</body>
</html>
