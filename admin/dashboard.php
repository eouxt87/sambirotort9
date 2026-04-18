<?php
session_start();
require_once '../config/config.php';
require_once '../config/database.php';

// Check if admin is logged in
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$admin_username = $_SESSION['admin_username'];

// Get statistics
$news_count = $conn->query("SELECT COUNT(*) as count FROM news")->fetch_assoc()['count'];
$gallery_count = $conn->query("SELECT COUNT(*) as count FROM gallery")->fetch_assoc()['count'];
$contacts_count = $conn->query("SELECT COUNT(*) as count FROM contacts WHERE status='unread'")->fetch_assoc()['count'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - <?php echo SITE_NAME; ?></title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        .admin-container {
            display: flex;
            min-height: 100vh;
            background: var(--bg-light);
        }
        .sidebar {
            width: 250px;
            background: var(--primary-color);
            color: white;
            padding: 2rem 0;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
        }
        .sidebar h2 {
            padding: 0 1.5rem;
            margin-bottom: 2rem;
            font-size: 1.3rem;
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
        }
        .sidebar ul li {
            margin: 0;
        }
        .sidebar ul li a {
            display: block;
            padding: 1rem 1.5rem;
            color: white;
            text-decoration: none;
            transition: background 0.3s;
            border-left: 4px solid transparent;
        }
        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.1);
            border-left-color: white;
        }
        .sidebar ul li a.active {
            background: rgba(255, 255, 255, 0.2);
            border-left-color: white;
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 2rem;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            box-shadow: var(--shadow);
        }
        .header h1 {
            margin: 0;
            color: var(--text-dark);
        }
        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.3s;
        }
        .logout-btn:hover {
            background: #c0392b;
        }
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }
        .stat-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            border-left: 4px solid var(--primary-color);
        }
        .stat-card h3 {
            color: #666;
            font-size: 0.9rem;
            margin-bottom: 0.5rem;
            text-transform: uppercase;
        }
        .stat-card .number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary-color);
        }
        .dashboard-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        .dashboard-card {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            text-align: center;
            transition: transform 0.3s;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }
        .dashboard-card h3 {
            color: var(--primary-color);
            margin-bottom: 1rem;
        }
        .dashboard-card p {
            color: #666;
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: var(--secondary-color);
        }
        .btn-secondary {
            background: var(--secondary-color);
        }
        @media (max-width: 768px) {
            .admin-container {
                flex-direction: column;
            }
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h2>🔐 Admin</h2>
            <ul>
                <li><a href="dashboard.php" class="active">📊 Dashboard</a></li>
                <li><a href="news/manage_news.php">📰 Kelola Berita</a></li>
                <li><a href="gallery/manage_gallery.php">🖼️ Kelola Galeri</a></li>
                <li><a href="contacts/manage_contacts.php">📧 Pesan Kontak</a></li>
                <li><a href="logout.php">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="header">
                <h1>Selamat Datang, <?php echo ucfirst($admin_username); ?>!</h1>
                <a href="logout.php" class="logout-btn">Logout</a>
            </div>

            <h2 style="margin-bottom: 1.5rem;">Statistik Desa</h2>
            <div class="stats-grid">
                <div class="stat-card">
                    <h3>Total Berita</h3>
                    <div class="number"><?php echo $news_count; ?></div>
                </div>
                <div class="stat-card" style="border-left-color: var(--secondary-color);">
                    <h3>Total Galeri</h3>
                    <div class="number" style="color: var(--secondary-color);"><?php echo $gallery_count; ?></div>
                </div>
                <div class="stat-card" style="border-left-color: #e74c3c;">
                    <h3>Pesan Baru</h3>
                    <div class="number" style="color: #e74c3c;"><?php echo $contacts_count; ?></div>
                </div>
            </div>

            <h2 style="margin: 2rem 0 1.5rem;">Menu Manajemen</h2>
            <div class="dashboard-grid">
                <div class="dashboard-card">
                    <h3>📰 Kelola Berita</h3>
                    <p>Tambah, edit, atau hapus berita dan pengumuman desa</p>
                    <a href="news/manage_news.php" class="btn">Kelola Berita</a>
                </div>

                <div class="dashboard-card">
                    <h3>🖼️ Kelola Galeri</h3>
                    <p>Kelola foto dan gambar dalam galeri desa</p>
                    <a href="gallery/manage_gallery.php" class="btn btn-secondary">Kelola Galeri</a>
                </div>

                <div class="dashboard-card">
                    <h3>📧 Pesan Kontak</h3>
                    <p>Lihat dan balas pesan dari pengunjung website</p>
                    <a href="contacts/manage_contacts.php" class="btn">Lihat Pesan</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
