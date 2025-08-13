<?php
session_start();

// Cek apakah pengguna sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php"); // Redirect ke login jika pengguna belum login
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DashBoard</title>
    <link rel="stylesheet" href="style1.css"> <!-- Koneksi ke file CSS -->
</head>
<body>
    <header class="header">
        <div class="container navbar">
            <div class="logo">
                DIGITAL DETOX
            </div>
            <ul class="nav-links">
                <li><a href="dashboard.php">Home</a></li>
                <li><a href="profile.php">Profile</a></li>
                <li><a href="logout.php" class="btn">Logout</a></li>
            </ul>
        </div>
    </header>

    <main>
        <section class="hero">
            <div class="hero-layout">
                <div class="hero-content">
                    <h1 class="hero-title">Selamat datang, <?php echo $_SESSION['username']; ?>!</h1>
                    <p class="hero-subtitle">Ini adalah halaman utama setelah login. Jelajahi berbagai fitur yang kami tawarkan.</p>
                </div>
            </div>
        </section>
    </main>

        <section class="time-dashboard">
    <div class="dashboard-header">
        <h2>Dashboard Penggunaan Waktu</h2>
        <p>Monitor waktu yang Anda habiskan di perangkat digital dan waktu detox Anda.</p>
    </div>
    <div class="dashboard-content">
        <div class="chart-container">
            <h3>Waktu Penggunaan Perangkat Digital (mingguan)</h3>
            <!-- Grafik penggunaan perangkat -->
            <canvas id="usageChart"></canvas>
        </div>
        <div class="detox-time">
            <h3>Waktu Detox</h3>
            <p>Anda telah detox selama: <strong>12 jam minggu ini</strong></p>
        </div>
        <div class="recommendations">
            <h3>Rekomendasi Detox</h3>
            <ul>
                <li>Kurangi penggunaan perangkat 30 menit setiap hari.</li>
                <li>Cobalah untuk tidak menggunakan perangkat sebelum tidur.</li>
            </ul>
        </div>
    </div>
</section>

<section class="forum">
    <div class="forum-header">
        <h2>Forum Digital Detox</h2>
        <p>Bergabung dengan komunitas dan berbagi pengalaman Anda dalam perjalanan detox.</p>
    </div>
    <div class="forum-topics">
        <div class="topic-card">
            <h3>Pengalaman Detox Minggu Ini</h3>
            <a href="#">Bergabung</a>
        </div>
        <div class="topic-card">
            <h3>Tips Mengurangi Penggunaan Ponsel</h3>
            <a href="#">Bergabung</a>
        </div>
        <div class="topic-card">
            <h3>Tantangan Detox: Berapa Lama Anda Bisa Bertahan?</h3>
            <a href="#">Bergabung</a>
        </div>
    </div>
</section>

<section class="offline-activities">
    <div class="activity-header">
        <h2>Aktivitas Offline yang Disarankan</h2>
        <p>Cobalah aktivitas offline untuk mengisi waktu Anda selama detox digital.</p>
    </div>
    <div class="activities-list">
        <div class="activity-card">Olahraga pagi selama 30 menit</div>
        <div class="activity-card">Membaca buku selama 1 jam</div>
        <div class="activity-card">Berkumpul dengan keluarga untuk makan malam</div>
        <div class="activity-card">Berkarya seni (melukis, menulis, dll.)</div>
    </div>
</section>

<section class="daily-challenges">
    <div class="challenge-header">
        <h2>Tantangan Detox Harian</h2>
        <p>Setiap hari, cobalah tantangan untuk mengurangi penggunaan perangkat Anda!</p>
    </div>
    <div class="challenges">
        <div class="challenge-card">
            <h3>Tantangan Hari Ini</h3>
            <p>1 jam tanpa smartphone</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Lainnya</h3>
            <p>Berjalan kaki tanpa ponsel selama 30 menit</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Baru</h3>
            <p>Hapus 10 aplikasi yang tidak digunakan</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Kreatif</h3>
            <p>Tulis jurnal harian selama 20 menit</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Sosial</h3>
            <p>Habiskan waktu berkualitas dengan keluarga tanpa perangkat</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Konsumsi Digital</h3>
            <p>Kurangi menonton video selama 1 jam</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Offline</h3>
            <p>Lakukan aktivitas fisik seperti yoga selama 30 menit</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Lingkungan</h3>
            <p>Bersihkan lingkungan sekitar selama 1 jam</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Teknologi</h3>
            <p>Gunakan perangkat hanya untuk keperluan kerja selama 2 jam</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
        <div class="challenge-card">
            <h3>Tantangan Relaksasi</h3>
            <p>Meditasi selama 15 menit tanpa gangguan</p>
            <button class="btn">Mulai Tantangan</button>
        </div>
    </div>
</section>


<section class="pricing" id="pricing">
            <div class="container">
                <h2 class="section-title">Paket Harga</h2>
                <p class="pricing-description">
                    Pilih paket yang sempurna untuk perjalanan digital detox Anda. Setiap paket dirancang untuk membantu Anda terhubung kembali dengan kehidupan dan menemukan keseimbangan.
                </p>
                <div class="pricing-cards">
                    <div class="pricing-card">
                        <h3 class="pricing-title">Paket Dasar</h3>
                        <p class="pricing-price">Rp 299.000/bulan</p>
                        <ul class="pricing-features">
                            <li>Akses ke aktivitas offline harian</li>
                            <li>Sesi mentoring mingguan</li>
                            <li>Dukungan komunitas</li>
                            <li>Panduan digital detox dasar</li>
                            <li>Akses ke forum diskusi umum</li>
                        </ul>
                        <a href="#" class="btn btn-pricing">Mulai Sekarang</a>
                    </div>
        
                    <div class="pricing-card">
                        <h3 class="pricing-title">Paket Standar</h3>
                        <p class="pricing-price">Rp 799.000/bulan</p>
                        <ul class="pricing-features">
                            <li>Semua fitur di Paket Dasar</li>
                            <li>Sesi mentoring personal</li>
                            <li>Akses eksklusif ke acara</li>
                            <li>Latihan mindfulness terpandu</li>
                            <li>Alat pelacakan kemajuan</li>
                            <li>Dukungan komunitas prioritas</li>
                        </ul>
                        <a href="#" class="btn btn-pricing">Mulai Sekarang</a>
                    </div>
        
                    <div class="pricing-card">
                        <h3 class="pricing-title">Paket Premium</h3>
                        <p class="pricing-price">Rp 1.599.000/bulan</p>
                        <ul class="pricing-features">
                            <li>Semua fitur di Paket Standar</li>
                            <li>Mentoring one-on-one</li>
                            <li>Dukungan 24/7 dari ahli</li>
                            <li>Strategi digital detox yang disesuaikan</li>
                            <li>Akses ke workshop premium</li>
                            <li>Evaluasi kemajuan bulanan dengan mentor</li>
                            <li>Jaringan komunitas eksklusif</li>
                        </ul>
                        <a href="#" class="btn btn-pricing">Mulai Sekarang</a>
                    </div>
                </div>
            </div>
        </section>

    <footer class="footer">
        <div class="footer-layout">
            <div class="footer-about">
                <h3 class="footer-title">Tentang Kami</h3>
                <p class="footer-description">MyApp adalah aplikasi inovatif untuk mendukung kebutuhan Anda.</p>
            </div>
            <div class="footer-links">
                <h3 class="footer-title">Link Cepat</h3>
                <ul>
                    <li><a href="#">Tentang</a></li>
                    <li><a href="#">Bantuan</a></li>
                    <li><a href="#">Kontak</a></li>
                </ul>
            </div>
            <div class="footer-social">
                <h3 class="footer-title">Ikuti Kami</h3>
                <ul class="social-links">
                    <li><a href="https://www.facebook.com/share/13YWMUHdZY/">Facebook</a></li>
                    <li><a href="https://www.instagram.com/digital.detox.id?igsh=NHR0dXR6MnVtcDEw">Instagram</a></li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; 2025 MyApp. All rights reserved.
        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    var ctx = document.getElementById('usageChart').getContext('2d');
    var usageChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'],
            datasets: [{
                label: 'Waktu Penggunaan Digital (jam)',
                data: [2, 3, 4, 3, 5, 2, 1],
                backgroundColor: '#4b79a1',
                borderColor: '#4b79a1',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: {
                    beginAtZero: true
                }
            }
        }
    });
</script>
</body>
</html>
