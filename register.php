<?php
session_start();
include('db.php');

// Sertakan file PHPMailer
require 'phpmailer/src/PHPMailer.php';
require 'phpmailer/src/SMTP.php';
require 'phpmailer/src/Exception.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHMailer\Exception;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $token = bin2hex(random_bytes(50)); // Generate verification token

    // Query untuk memasukkan data user baru ke database
    $sql = "INSERT INTO users (username, email, password, email_verification_token) VALUES ('$username', '$email', '$password', '$token')";

    if ($conn->query($sql) === TRUE) {
        // Kirim email verifikasi
        sendVerificationEmail($email, $token);

        // Redirect ke halaman login setelah registrasi berhasil
        echo "Registrasi berhasil! Silakan cek email Anda untuk verifikasi.";
        header("Location: login.php");
        exit();
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}

// Fungsi untuk mengirim email verifikasi
function sendVerificationEmail($email, $token) {
    $mail = new PHPMailer(true);

    try {
        // Pengaturan server SMTP
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'frozterid@gmail.com'; // Ganti dengan email pengirim
        $mail->Password = 'clkj ngkr vbqd liap'; // Ganti dengan password email pengirim
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = 587;

        // Pengaturan email pengirim dan penerima
        $mail->setFrom('frozterid@gmail.com', 'Your Name');
        $mail->addAddress($email);

        // Konten email
        $mail->isHTML(true);
        $mail->Subject = 'Verifikasi Email Anda';
        $mail->Body    = "Klik link berikut untuk memverifikasi email Anda: <a href='http://localhost/RBD/verify.php?token=$token'>Verifikasi Email</a>";

        // Kirim email
        $mail->send();
    } catch (Exception $e) {
        echo "Pesan tidak dapat dikirim. Mailer Error: {$mail->ErrorInfo}";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register Form</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background-color: #f4f4f4;
        }

        .header {
            background-color: #4f81bd;
            padding: 15px 0;
            width: 100%;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            color: #fff;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-links {
            display: flex;
            gap: 20px;
            align-items: center;
        }

        .nav-links a {
            color: white;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-links .login-btn {
            background-color: #5bc0de;
            padding: 8px 16px;
            border-radius: 4px;
            transition: background-color 0.3s;
        }

        .nav-links .login-btn:hover {
            background-color: #46b8da;
        }

        .form-container {
            max-width: 400px;
            margin: 2rem auto;
            padding: 20px;
        }

        .register-form {
            background-color: white;
            padding: 2rem;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .register-form h2 {
            text-align: center;
            color: #333;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #555;
        }

        .form-group input {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 1rem;
        }

        .form-group input:focus {
            outline: none;
            border-color: #4f81bd;
        }

        button {
            width: 100%;
            padding: 0.8rem;
            background-color: #4f81bd;
            color: white;
            border: none;
            border-radius: 4px;
            font-size: 1rem;
            cursor: pointer;
            margin-top: 1rem;
        }

        button:hover {
            background-color: #3f71ad;
        }

        .login-link {
            text-align: center;
            margin-top: 1rem;
        }

        .login-link a {
            color: #4f81bd;
            text-decoration: none;
        }

        .login-link a:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="nav-container">
            <a href="#" class="logo">DIGITAL DETOX</a>
            <nav class="nav-links">
                <a href="index.html">Beranda</a>
                <a href="index.html#about">Tentang</a>
                <a href="index.html#services">Layanan</a>
                <a href="index.html#faq">FAQ</a>
                <a href="index.html#contact">Kontak</a>
            </nav>
        </div>
    </header>

    <div class="form-container">
        <form class="register-form" method="post">
            <h2>Register</h2>
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Register</button>
            <div class="login-link">
                <p>Sudah punya akun? <a href="login.php">Login di sini</a></p>
            </div>
        </form>
    </div>
</body>
</html>