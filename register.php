<?php
session_start();
include('config/db.php'); // ✅ path sudah benar untuk folder C:\xampp\htdocs\uts\config\db.php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/vendor/phpmailer/phpmailer/src/Exception.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require __DIR__ . '/vendor/phpmailer/phpmailer/src/SMTP.php';

$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Cek apakah email sudah digunakan
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        $msg = "<p class='error'>Email sudah digunakan. Gunakan email lain.</p>";
    } else {
        $token = bin2hex(random_bytes(16));
        $query = "INSERT INTO users (name,email,password,activation_token,status)
                  VALUES ('$name','$email','$password','$token','inactive')";
        if (mysqli_query($conn, $query)) {

            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com';
                $mail->SMTPAuth = true;
                $mail->Username = 'bagusdzakwan1021@gmail.com';
                $mail->Password = 'fqmd aqjt euya tppn'; 
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                $mail->setFrom('bagusdzakwan1021@gmail.com', 'Admin Gudang');
                $mail->addAddress($email, $name);

                $mail->isHTML(true);
                $mail->Subject = 'Aktivasi Akun Anda — Admin Gudang';
                $activation_link = "http://localhost/uts/activate.php?token=$token";
                $mail->Body = "
                    <h3>Halo, $name 👋</h3>
                    <p>Terima kasih telah mendaftar. Klik tautan di bawah ini untuk mengaktifkan akun Anda:</p>
                    <p><a href='$activation_link' style='display:inline-block;padding:10px 15px;background:#4a90e2;color:white;text-decoration:none;border-radius:5px;'>Aktifkan Akun</a></p>
                    <p>Jika tombol tidak berfungsi, salin dan buka tautan ini di browser:</p>
                    <p>$activation_link</p>
                    <br><small>Jangan balas email ini.</small>
                ";
                $mail->send();
                $msg = "<p class='success'>Registrasi berhasil! Silakan cek email Anda untuk aktivasi akun.</p>";
            } catch (Exception $e) {
                $msg = "<p class='error'>Gagal mengirim email aktivasi. Error: {$mail->ErrorInfo}</p>";
            }
        } else {
            $msg = "<p class='error'>Terjadi kesalahan saat registrasi.</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registrasi — Admin Gudang</title>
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
    margin-top: 18px;
    font-size: 14px;
}

.links a {
    color: #007acc;
    text-decoration: none;
}

.links a:hover {
    text-decoration: underline;
}
</style>
</head>
<body>
<div class="form-container">
    <h2>Registrasi Admin Gudang</h2>
    <?= $msg ?>

    <form method="POST">
        <div class="input-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" placeholder="Masukkan nama lengkap" required>
        </div>

        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Masukkan email" required>
        </div>

        <div class="input-group">
            <label for="password">Password</label>
            <input type="password" name="password" placeholder="Masukkan password" required>
        </div>

        <button type="submit" class="btn">Daftar</button>
    </form>

    <div class="links">
        <p>Sudah punya akun? <a href="index.php">Login</a></p>
    </div>
</div>
</body>
</html>
