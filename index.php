<?php
session_start();
include 'config/db.php'; // koneksi ke database

// Jika sudah login, arahkan ke dashboard
if (isset($_SESSION['user'])) {
    header("Location: pages/dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email dan Password harus diisi!";
        header("Location: index.php");
        exit;
    }

    $query = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($user = $result->fetch_assoc()) {
        // Cek status akun
        if ($user['status'] !== 'active') {
            $_SESSION['error'] = "Akun belum diaktivasi. Silakan cek email Anda!";
            header("Location: index.php");
            exit;
        }

        // Verifikasi password
        if (password_verify($password, $user['password'])) {
            $_SESSION['success'] = "Login berhasil. Selamat datang, " . $user['name'] . "!";
            $_SESSION['user'] = $user;

            // ✅ Arahkan ke folder yang benar
            header("Location: pages/dashboard.php");
            exit;
        } else {
            $_SESSION['error'] = "Password salah!";
        }
    } else {
        $_SESSION['error'] = "Email tidak ditemukan!";
    }

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login — Admin Gudang</title>
<style>
/* Reset */
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: Arial, sans-serif;
    background: #cce7ff; /* biru muda */
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.form-container {
    background: white;
    padding: 35px 40px;
    border-radius: 12px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    width: 360px;
    text-align: center;
    animation: fadeIn 0.7s ease-in-out;
}

@keyframes fadeIn {
    from { opacity:0; transform: translateY(-20px); }
    to { opacity:1; transform: translateY(0); }
}

h2 {
    color: #007acc;
    margin-bottom: 25px;
    font-size: 22px;
}

.input-group {
    margin-bottom: 18px;
    text-align: left;
}

label {
    display: block;
    margin-bottom: 6px;
    font-weight: bold;
    color: #333;
}

input {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ccc;
    transition: border 0.3s;
}

input:focus {
    border: 1px solid #007acc;
    outline: none;
}

.btn {
    width: 100%;
    padding: 12px;
    background-color: #007acc;
    color: white;
    font-weight: bold;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

.btn:hover {
    background-color: #005f99;
    transform: scale(1.02);
}

.error {
    color: red;
    font-size: 14px;
    margin-bottom: 10px;
}

.success {
    color: green;
    font-size: 14px;
    margin-bottom: 10px;
}

.links {
    margin-top: 25px;
    font-size: 14px;
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 8px;
    color: #333;
}

.links p {
    margin: 0;
}

.links a {
    color: #007acc;
    text-decoration: none;
    font-weight: bold;
    transition: 0.3s;
}

.links a:hover {
    text-decoration: underline;
    color: #005f99;
}
</style>
</head>
<body>
<div class="form-container">
    <h2>Login Admin Gudang</h2>

    <?php if(isset($_SESSION['error'])): ?>
        <p class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <?php if(isset($_SESSION['success'])): ?>
        <p class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <div class="links">
        <p>Lupa password? <a href="forgot_password.php">Reset di sini</a></p>
        <p>Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
    </div>
</div>
</body>
</html>
