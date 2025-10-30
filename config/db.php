<?php
// =========================================
// File: config/db.php
// Deskripsi: Koneksi ke database MySQL + Timezone
// =========================================

// Konfigurasi koneksi
$host = "localhost";   // Server database (biasanya localhost)
$user = "root";        // Username MySQL (default XAMPP)
$pass = "";            // Password MySQL (kosong jika belum diubah)
$db   = "uts_db";      // Nama database

// Membuat koneksi ke MySQL
$conn = new mysqli($host, $user, $pass, $db);

// Cek apakah koneksi berhasil
if ($conn->connect_error) {
    die("❌ Koneksi ke database gagal: " . $conn->connect_error);
}

// Set karakter agar mendukung UTF-8 (huruf, simbol, dan emoji)
$conn->set_charset("utf8mb4");

// 🕒 Pastikan waktu MySQL sinkron dengan waktu PHP (Asia/Jakarta)
date_default_timezone_set('Asia/Jakarta');
$conn->query("SET time_zone = '+07:00'");

// Jika ingin tes koneksi, aktifkan baris ini sementara:
// echo "✅ Koneksi database berhasil! Waktu saat ini: " . date('Y-m-d H:i:s');
?>
