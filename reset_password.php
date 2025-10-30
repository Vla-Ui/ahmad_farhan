<?php
include __DIR__ . '/config/db.php';
session_start();

date_default_timezone_set('Asia/Jakarta'); // pastikan waktu sinkron

$token = $_GET['token'] ?? '';
$msg = '';
$user = null;

// Pastikan token ada
if (!empty($token)) {
    $token = mysqli_real_escape_string($conn, $token);

    // Cek token valid & belum expired
    $check = mysqli_query($conn, "
        SELECT * FROM users
        WHERE reset_token='$token'
        AND reset_token_expires > NOW()
        LIMIT 1
    ");

    if ($check && mysqli_num_rows($check) === 1) {
        $user = mysqli_fetch_assoc($check);
    } else {
        $msg = "<p class='error'>⚠️ Token tidak valid atau sudah kedaluwarsa.</p>";
    }
} else {
    $msg = "<p class='error'>⚠️ Token tidak ditemukan.</p>";
}

// Jika form disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST['token'])) {
    $token = mysqli_real_escape_string($conn, $_POST['token']);
    $new_pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $update = mysqli_query($conn, "
        UPDATE users 
        SET password='$new_pass', reset_token=NULL, reset_token_expires=NULL
        WHERE reset_token='$token'
    ");

    if ($update && mysqli_affected_rows($conn) > 0) {
        header("Location: index.php?success=Password berhasil diubah!");
        exit();
    } else {
        $msg = "<p class='error'>❌ Gagal mengubah password. Token tidak valid atau sudah digunakan.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background: #f5f7fa;
      display: flex;
      justify-content: center;
      align-items: center;
      height: 100vh;
    }
    .form-container {
      background: #fff;
      padding: 25px;
      border-radius: 10px;
      box-shadow: 0 0 8px rgba(0,0,0,0.1);
      width: 350px;
    }
    h2 {
      text-align: center;
      color: #333;
    }
    .input-group {
      margin-bottom: 15px;
    }
    label {
      display: block;
      color: #555;
      margin-bottom: 5px;
    }
    input[type="password"] {
      width: 100%;
      padding: 8px;
      border: 1px solid #ccc;
      border-radius: 5px;
    }
    .btn {
      width: 100%;
      background: #4a90e2;
      color: white;
      border: none;
      padding: 10px;
      border-radius: 5px;
      cursor: pointer;
    }
    .btn:hover {
      background: #3c7ad9;
    }
    .links {
      text-align: center;
      margin-top: 10px;
    }
    .success { color: green; text-align: center; }
    .error { color: red; text-align: center; }
  </style>
</head>
<body>
  <div class="form-container">
    <h2>Reset Password</h2>
    <?= $msg; ?>

    <?php if ($user): ?>
    <form method="POST">
      <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">
      <div class="input-group">
        <label>Password Baru</label>
        <input type="password" name="password" placeholder="Masukkan password baru" required>
      </div>
      <button type="submit" class="btn">Simpan Password</button>
    </form>
    <?php endif; ?>

    <div class="links">
      <p><a href="index.php">← Kembali ke Login</a></p>
    </div>
  </div>
</body>
</html>
