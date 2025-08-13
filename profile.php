<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect ke halaman login jika belum login
    exit();
}

// Ambil data pengguna dari sesi
$username = $_SESSION['username'];
$email = $_SESSION['email'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pengguna</title>
    <link rel="stylesheet" href="style1.css">
</head>
<body>
    <header class="header">
        <div class="navbar">
            <div class="logo">MyWebsite</div>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php" class="btn">Logout</a></li>
            </ul>
        </div>
    </header>

    <div class="hero">
        <div class="hero-layout">
            <h1 class="hero-title">Profil Pengguna</h1>
            <p class="hero-subtitle">Selamat datang di halaman profil Anda!</p>
        </div>
    </div>

    <section class="profile-section">
        <div class="container">
            <h2>Informasi Profil</h2>
            <p><strong>Nama Pengguna:</strong> <?php echo htmlspecialchars($username); ?></p>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($email); ?></p>
        </div>
    </section>

    <footer class="footer">
        <div class="footer-layout">
            <div class="footer-about">
                <h3 class="footer-title">About Us</h3>
                <p class="footer-description">MyWebsite adalah platform untuk berbagi informasi dengan komunitas Anda.</p>
            </div>
            <div class="footer-links">
                <h3 class="footer-title">Quick Links</h3>
                <ul>
                    <li><a href="index.php">Home</a></li>
                    <li><a href="profile.php">Profile</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h3 class="footer-title">Follow Us</h3>
                <ul class="social-links">
                    <li><a href="#">Facebook</a></li>
                    <li><a href="#">Twitter</a></li>
                    <li><a href="#">Instagram</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 MyWebsite. All Rights Reserved.
        </div>
    </footer>
</body>
</html>
