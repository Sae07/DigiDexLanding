<?php
$host = 'localhost';       // Ganti dengan host database kamu jika menggunakan server selain localhost
$username = 'root';        // Ganti dengan username database kamu
$password = '';            // Ganti dengan password database kamu
$dbname = 'rbd';           // Nama database yang sesuai, yaitu 'rbd'

$conn = new mysqli($host, $username, $password, $dbname);

// Mengecek koneksi database
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
