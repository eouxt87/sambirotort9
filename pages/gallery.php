<?php
require_once '../config/config.php';
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo SITE_NAME; ?> - Galeri</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: var(--transition);
        }

        .gallery-item:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
        }

        .gallery-item img {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
            transition: var(--transition);
        }

        .gallery-item:hover img {
            transform: scale(1.1);
        }

        .gallery-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 1rem;
            color: white;
            opacity: 0;
            transition: var(--transition);
        }

        .gallery-item:hover .gallery-overlay {
            opacity: 1;
        }

        .gallery-overlay h3 {
            font-size: 1.1rem;
            margin-bottom: 0.5rem;
        }

        .gallery-overlay p {
            font-size: 0.9rem;
            opacity: 0.9;
        }
    </style>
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
            <h1>Galeri Foto</h1>
            <p>Koleksi momen berharga dari kehidupan desa kami</p>
        </div>
    </section>

    <!-- GALLERY SECTION -->
    <section>
        <div class="container">
            <h2 class="section-title">Foto-Foto Desa</h2>
            <div class="gallery-grid">
                <?php
                $query = "SELECT * FROM gallery ORDER BY created_at DESC LIMIT 20";
                $result = $conn->query($query);
                
                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        ?>
                        <div class="gallery-item">
                            <img src="<?php echo $row['image_url']; ?>" alt="<?php echo $row['title']; ?>" onerror="this.src='https://via.placeholder.com/300x250?text=Foto'">
                            <div class="gallery-overlay">
                                <h3><?php echo $row['title']; ?></h3>
                                <p><?php echo $row['category']; ?></p>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo "<p style='text-align: center; grid-column: 1/-1; padding: 2rem;'>Belum ada foto dalam galeri.</p>";
                }
                ?>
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