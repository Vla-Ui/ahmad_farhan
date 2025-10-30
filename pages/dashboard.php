<?php
session_start();
include '../config/db.php';

// Cegah akses tanpa login
if (!isset($_SESSION['user'])) {
    header("Location: ../index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Sistem Pergudangan</title>
<style>
  body {
    margin: 0;
    font-family: 'Segoe UI', sans-serif;
    display: flex;
    height: 100vh;
    background: #f4f6fb;
    overflow: hidden;
  }

  /* Sidebar */
  .sidebar {
    width: 240px;
    background: linear-gradient(180deg, #42a5f5, #1e88e5);
    color: white;
    padding: 20px;
    display: flex;
    flex-direction: column;
    transition: all 0.3s ease;
  }

  .sidebar h2 {
    text-align: center;
    margin-bottom: 25px;
  }

  .sidebar a {
    color: white;
    text-decoration: none;
    padding: 12px;
    border-radius: 6px;
    transition: 0.2s;
    margin-bottom: 8px;
    display: block;
  }

  .sidebar a:hover, .sidebar a.active {
    background: rgba(255,255,255,0.25);
  }

  .logout {
    margin-top: auto;
    background: #e53935;
    text-align: center;
    padding: 10px;
    border-radius: 8px;
  }

  .logout:hover {
    background: #c62828;
  }

  /* Konten utama */
  .content {
    flex: 1;
    background: white;
    margin: 15px;
    border-radius: 10px;
    padding: 0;
    overflow: hidden;
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }

  iframe {
    width: 100%;
    height: 100%;
    border: none;
    border-radius: 10px;
  }
</style>
</head>
<body>

<div class="sidebar">
  <h2>📦 Pergudangan</h2>
  <a href="#" class="active" onclick="loadPage('dashboard_home.php', this)">🏠 Dashboard</a>
  <a href="#" onclick="loadPage('produk.php', this)">📦 Produk</a>
  <a href="#" onclick="loadPage('supplier.php', this)">🚚 Supplier</a>
  <!-- ❌ Barang Masuk dan Barang Keluar dihapus -->
  <a href="../logout.php" class="logout">Logout</a>
</div>

<div class="content">
  <iframe id="frame-content" src="dashboard_home.php"></iframe>
</div>

<script>
function loadPage(page, el) {
  // ubah tombol aktif
  document.querySelectorAll('.sidebar a').forEach(a => a.classList.remove('active'));
  if (el) el.classList.add('active');

  // ganti halaman di iframe
  document.getElementById('frame-content').src = page;
}
</script>

</body>
</html>
