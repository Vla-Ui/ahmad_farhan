<?php
include __DIR__ . '/config/db.php';
require __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

session_start();
$msg = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Cek apakah email ada di database
    $check = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");

    if (mysqli_num_rows($check) === 1) {
        // Generate token unik & masa berlaku 1 jam
        $token = bin2hex(random_bytes(16));
        $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

        // Update token ke database
        $update = mysqli_query($conn, "
            UPDATE users 
            SET reset_token='$token', reset_token_expires='$expires' 
            WHERE email='$email'
        ");

        if (!$update || mysqli_affected_rows($conn) === 0) {
            $msg = "<p class='error'>❌ Gagal menyimpan token ke database.</p>";
        } else {
            // Buat tautan reset password
            $reset_link = "http://localhost/uts/reset_password.php?token=$token";

            // Kirim email pakai PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'bagusdzakwan1021@gmail.com';
                $mail->Password   = 'fqmd aqjt euya tppn';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port       = 587;

                $mail->setFrom('bagusdzakwan1021@gmail.com', 'Admin Gudang');
                $mail->addAddress($email);

                $mail->isHTML(true);
                $mail->Subject = 'Reset Password - Admin Gudang';
                $mail->Body    = "
                    <h3>Permintaan Reset Password</h3>
                    <p>Kami menerima permintaan untuk mereset password akun Anda.</p>
                    <p>Klik tombol di bawah untuk membuat password baru:</p>
                    <p>
                      <a href='$reset_link' 
                         style='background:#4a90e2;color:white;padding:10px 20px;
                                border-radius:5px;text-decoration:none;'>
                         Reset Password
                      </a>
                    </p>
                    <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
                    <hr>
                    <small>Tautan ini hanya berlaku selama 1 jam.</small>
                ";

                $mail->send();
                $msg = "<p class='success'>✅ Tautan reset password telah dikirim ke email Anda!</p>";

            } catch (Exception $e) {
                $msg = "<p class='error'>❌ Gagal mengirim email. Error: {$mail->ErrorInfo}</p>";
            }
        }
    } else {
        $msg = "<p class='error'>⚠️ Email tidak ditemukan.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Lupa Password — Admin Gudang</title>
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

input[type="email"] {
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
    <h2>Lupa Password</h2>
    <?= $msg; ?>
    <form method="POST">
        <div class="input-group">
            <label for="email">Email</label>
            <input type="email" name="email" placeholder="Masukkan email Anda" required>
        </div>
        <button type="submit" class="btn">Kirim Tautan Reset</button>
    </form>
    <div class="links">
        <p><a href="index.php">← Kembali ke Login</a></p>
        <p><a href="register.php">Daftar Akun Baru</a></p>
    </div>
</div>
</body>
</html>
