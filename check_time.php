<?php
// Hubungkan ke database
include __DIR__ . '/config/db.php';

// Set zona waktu PHP ke waktu Indonesia
date_default_timezone_set('Asia/Jakarta');

// Ambil waktu dari PHP
$php_time = date('Y-m-d H:i:s');

// Ambil waktu dari MySQL
$result = mysqli_query($conn, "SELECT NOW() AS mysql_time");
$row = mysqli_fetch_assoc($result);
$mysql_time = $row['mysql_time'];

// Tampilkan hasilnya
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Cek Waktu Server</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .card {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      text-align: center;
    }
    h2 {
      color: #333;
      margin-bottom: 15px;
    }
    .time-box {
      margin: 10px 0;
      padding: 10px;
      background: #eef3fb;
      border-radius: 8px;
    }
  </style>
</head>
<body>
  <div class="card">
    <h2>🕒 Cek Waktu Server</h2>

    <div class="time-box">
      <strong>Waktu PHP:</strong><br>
      <?= $php_time; ?>
    </div>

    <div class="time-box">
      <strong>Waktu MySQL:</strong><br>
      <?= $mysql_time; ?>
    </div>

    <hr>
    <p>Pastikan kedua waktu ini sama (selisih maksimal ±1 menit)</p>
  </div>
</body>
</html>
