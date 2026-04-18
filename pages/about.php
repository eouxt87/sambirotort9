<?php
require_once '../config/config.php';
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Tentang Kami</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <!-- HEADER -->
    <header>
        <div class="header-container">
            <a href="/" class="logo">🏘️ <?php echo SITE_NAME; ?></a>
            <nav>
                <ul>
                    <li><a href="/">Beranda</a></li>
                    <li><a href="about.php">Tentang</a></li>
                    <li><a href="news.php">Berita</a></li>
                    <li><a href="gallery.php">Galeri</a></li>
                    <li><a href="events.php">Acara</a></li>
                    <li><a href="contact.php">Hubungi</a></li>
                    <li><a href="../admin/login.php">Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content">
            <h1>Tentang <?php echo SITE_NAME; ?></h1>
            <p>Mengenal lebih jauh tentang desa kami, sejarah, dan visi masa depan</p>
        </div>
    </section>

    <!-- MAIN CONTENT -->
    <section>
        <div class="container">
            <div class="grid">
                <div>
                    <h2 style="color: var(--primary-color); margin-bottom: 1rem;">Sejarah Desa</h2>
                    <p style="margin-bottom: 1rem; color: var(--text-light); line-height: 1.8;">
                        <?php echo SITE_NAME; ?> adalah sebuah desa yang kaya akan sejarah dan budaya. Desa kami telah ada selama berabad-abad dengan komunitas yang kuat dan saling mendukung. Hingga kini, kami terus menjaga warisan budaya sambil beradaptasi dengan perkembangan zaman.
                    </p>
                    <p style="margin-bottom: 1rem; color: var(--text-light); line-height: 1.8;">
                        Nilai-nilai tradisional seperti gotong royong dan tolong-menolong masih menjadi fondasi kehidupan masyarakat kami. Setiap warganya berkontribusi dalam membangun desa yang lebih baik untuk generasi mendatang.
                    </p>
                </div>
                <div>
                    <img src="../assets/images/village.jpg" alt="Desa" style="width: 100%; border-radius: 10px; box-shadow: var(--shadow-lg);" onerror="this.src='https://via.placeholder.com/400x300?text=Desa'">
                </div>
            </div>
        </div>
    </section>

    <!-- VISI & MISI -->
    <section style="background-color: var(--bg-light);">
        <div class="container">
            <h2 class="section-title">Visi & Misi</h2>
            <div class="grid">
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">🎯 Visi Kami</h3>
                        <p class="card-text">
                            Menjadi desa yang maju, sejahtera, dan berkelanjutan dengan tetap menjaga nilai-nilai budaya lokal dan lingkungan yang sehat.
                        </p>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <h3 class="card-title">📋 Misi Kami</h3>
                        <p class="card-text">
                            1. Meningkatkan kualitas hidup masyarakat<br>
                            2. Melestarikan budaya dan tradisi lokal<br>
                            3. Mengembangkan ekonomi berkelanjutan<br>
                            4. Menjaga kelestarian lingkungan
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- STATISTICS -->
    <section>
        <div class="container">
            <h2 class="section-title">Statistik Desa</h2>
            <div class="grid">
                <div class="card" style="text-align: center; padding: 2rem;">
                    <h3 style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 0.5rem;">5,000+</h3>
                    <p>Jumlah Penduduk</p>
                </div>
                <div class="card" style="text-align: center; padding: 2rem;">
                    <h3 style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 0.5rem;">1,200+</h3>
                    <p>Kepala Keluarga</p>
                </div>
                <div class="card" style="text-align: center; padding: 2rem;">
                    <h3 style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 0.5rem;">98%</h3>
                    <p>Tingkat Literasi</p>
                </div>
                <div class="card" style="text-align: center; padding: 2rem;">
                    <h3 style="font-size: 2.5rem; color: var(--secondary-color); margin-bottom: 0.5rem;">50+</h3>
                    <p>Kelompok Usaha</p>
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Tentang Kami</h3>
                    <p><?php echo SITE_NAME; ?> adalah portal informasi resmi desa kami.</p>
                </div>
                <div class="footer-section">
                    <h3>Menu</h3>
                    <ul>
                        <li><a href="/">Beranda</a></li>
                        <li><a href="about.php">Tentang</a></li>
                        <li><a href="news.php">Berita</a></li>
                        <li><a href="contact.php">Hubungi</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h3>Hubungi Kami</h3>
                    <p>📧 Email: <?php echo ADMIN_EMAIL; ?></p>
                    <p>📱 Telepon: +62-XXX-XXXX-XXXX</p>
                    <p>📍 Alamat: Desa, Indonesia</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 <?php echo SITE_NAME; ?>. Semua hak cipta dilindungi.</p>
            </div>
        </div>
    </footer>

    <script src="../assets/js/main.js"></script>
</body>
</html>