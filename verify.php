<?php
session_start();
include('db.php');

// Ambil token dari URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Cari user berdasarkan token verifikasi
    $sql = "SELECT * FROM users WHERE email_verification_token = '$token'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Token ditemukan, verifikasi email
        $user = $result->fetch_assoc();

        // Update status email_verified menjadi TRUE
        $sql_update = "UPDATE users SET email_verified = TRUE WHERE email_verification_token = '$token'";

        if ($conn->query($sql_update) === TRUE) {
            echo "Email Anda telah berhasil diverifikasi. Anda dapat login sekarang.";
            header("Location: login.php"); // Redirect ke halaman login
            exit();
        } else {
            echo "Terjadi kesalahan saat memverifikasi email. Silakan coba lagi.";
        }
    } else {
        echo "Token tidak valid atau sudah kedaluwarsa.";
    }
} else {
    echo "Token tidak ditemukan.";
}
?>
