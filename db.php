<?php
$host = 'localhost'; // Sesuaikan dengan konfigurasi server Anda
$dbname = 'user_management'; // Nama database
$username = 'root'; // Username database Anda
$password = 'rbd'; // Password database Anda

$conn = new mysqli($host, $username, $password, $dbname);

// Mengecek koneksi database
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
