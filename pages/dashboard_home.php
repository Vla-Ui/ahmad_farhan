    <?php
include_once '../config/db.php';

// Ambil jumlah data produk dan supplier
$jumlah_produk = $conn->query("SELECT COUNT(*) AS total FROM produk")->fetch_assoc()['total'];
$jumlah_supplier = $conn->query("SELECT COUNT(*) AS total FROM supplier")->fetch_assoc()['total'];
?>

<h2 style="text-align:center; margin-bottom:30px;">📊 Dashboard Sistem Pergudangan</h2>

<div style="display:flex; justify-content:center; gap:40px; flex-wrap:wrap;">

  <!-- Kartu Produk -->
  <div style="
      background:#1e88e5;
      color:white;
      padding:30px;
      width:240px;
      text-align:center;
      border-radius:12px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      transition:0.3s;
  " onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
      <h3 style="margin:0; font-size:18px;">📦 Total Produk</h3>
      <p style="font-size:42px; margin:10px 0;"><?php echo $jumlah_produk; ?></p>
      <a href="produk.php" target="_parent" 
         style="background:white;color:#1e88e5;text-decoration:none;padding:6px 14px;
                border-radius:8px;font-weight:bold;">Lihat Detail</a>
  </div>

  <!-- Kartu Supplier -->
  <div style="
      background:#43a047;
      color:white;
      padding:30px;
      width:240px;
      text-align:center;
      border-radius:12px;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      transition:0.3s;
  " onmouseover="this.style.transform='scale(1.05)';" onmouseout="this.style.transform='scale(1)';">
      <h3 style="margin:0; font-size:18px;">🚚 Total Supplier</h3>
      <p style="font-size:42px; margin:10px 0;"><?php echo $jumlah_supplier; ?></p>
      <a href="supplier.php" target="_parent" 
         style="background:white;color:#43a047;text-decoration:none;padding:6px 14px;
                border-radius:8px;font-weight:bold;">Lihat Detail</a>
  </div>

</div>

<!-- Tambahan styling kecil -->
<div style="margin-top:40px;text-align:center;color:#777;">
  <p>Selamat datang di Sistem Pergudangan 📦 — pantau data produk dan supplier dengan mudah.</p>
</div>
