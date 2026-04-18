<?php
require_once '../../includes/session.php';
require_once '../../config/config.php';
require_once '../../config/database.php';
requireAdminLogin();

action = $_GET['action'] ?? 'list';
$message = '';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['delete_id'])) {
    $delete_id = $_POST['delete_id'];
    $stmt = $conn->prepare("DELETE FROM news WHERE id = ?");
    $stmt->bind_param("i", $delete_id);
    if ($stmt->execute()) {
        $message = "Berita berhasil dihapus!";
    }
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['title'])) {
    $title = $_POST['title'];
    $content = $_POST['content'];
    $category = $_POST['category'];
    $author = $_POST['author'] ?? 'Admin';
    $news_id = $_POST['news_id'] ?? null;
    
    if ($news_id) {
        $stmt = $conn->prepare("UPDATE news SET title=?, content=?, category=?, author=? WHERE id=?");
        $stmt->bind_param("ssssi", $title, $content, $category, $author, $news_id);
        $message = "Berita berhasil diperbarui!";
    } else {
        $stmt = $conn->prepare("INSERT INTO news (title, content, category, author) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $title, $content, $category, $author);
        $message = "Berita berhasil ditambahkan!";
    }
    
    if ($stmt->execute()) {
        $action = 'list';
    }
}

$edit_news = null;
if ($action == 'edit' && isset($_GET['id'])) {
    $news_id = $_GET['id'];
    $stmt = $conn->prepare("SELECT * FROM news WHERE id = ?");
    $stmt->bind_param("i", $news_id);
    $stmt->execute();
    $edit_news = $stmt->get_result()->fetch_assoc();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Berita - Admin</title>
    <link rel="stylesheet" href="../../assets/css/style.css">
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
        }
        .sidebar ul {
            list-style: none;
            padding: 0;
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
        }
        .main-content {
            margin-left: 250px;
            flex: 1;
            padding: 2rem;
        }
        .header {
            background: white;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: var(--primary-color);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            border: none;
            cursor: pointer;
        }
        .btn:hover {
            background: var(--secondary-color);
        }
        .btn-danger {
            background: #e74c3c;
        }
        .form-group {
            margin-bottom: 1.5rem;
        }
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 200px;
        }
        .form-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: var(--shadow);
            margin-bottom: 2rem;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: var(--shadow);
        }
        .table th {
            background: var(--primary-color);
            color: white;
            padding: 1rem;
            text-align: left;
        }
        .table td {
            padding: 1rem;
            border-bottom: 1px solid #ddd;
        }
        .message {
            padding: 1rem;
            background: #d4edda;
            border: 1px solid #c3e6cb;
            border-radius: 5px;
            margin-bottom: 2rem;
            color: #155724;
        }
        .btn-small {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="admin-container">
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <h2>🔐 Admin</h2>
            <ul>
                <li><a href="../dashboard.php">📊 Dashboard</a></li>
                <li><a href="manage_news.php">📰 Kelola Berita</a></li>
                <li><a href="../gallery/manage_gallery.php">🖼️ Kelola Galeri</a></li>
                <li><a href="../logout.php">🚪 Logout</a></li>
            </ul>
        </aside>

        <!-- MAIN CONTENT -->
        <div class="main-content">
            <div class="header">
                <h1>📰 Kelola Berita</h1>
                <?php if ($action != 'add' && $action != 'edit'): ?>
                    <a href="?action=add" class="btn">+ Tambah Berita</a>
                <?php endif; ?>
            </div>

            <?php if ($message): ?>
                <div class="message"><?php echo $message; ?></div>
            <?php endif; ?>

            <?php if ($action == 'add' || $action == 'edit'): ?>
                <!-- FORM ADD/EDIT -->
                <div class="form-card">
                    <h2><?php echo $action == 'add' ? 'Tambah Berita Baru' : 'Edit Berita'; ?></h2>
                    <form method="POST">
                        <?php if ($edit_news): ?>
                            <input type="hidden" name="news_id" value="<?php echo $edit_news['id']; ?>"><?php endif; ?>

                        <div class="form-group">
                            <label for="title">Judul Berita</label>
                            <input type="text" id="title" name="title" required value="<?php echo $edit_news['title'] ?? ''; ?>">
                        </div>

                        <div class="form-group">
                            <label for="content">Isi Berita</label>
                            <textarea id="content" name="content" required><?php echo $edit_news['content'] ?? ''; ?></textarea>
                        </div>

                        <div class="form-group">
                            <label for="category">Kategori</label>
                            <select id="category" name="category">
                                <option value="Umum" <?php echo isset($edit_news) && $edit_news['category'] == 'Umum' ? 'selected' : ''; ?>>Umum</option>
                                <option value="Pengumuman" <?php echo isset($edit_news) && $edit_news['category'] == 'Pengumuman' ? 'selected' : ''; ?>>Pengumuman</option>
                                <option value="Berita" <?php echo isset($edit_news) && $edit_news['category'] == 'Berita' ? 'selected' : ''; ?>>Berita</option>
                                <option value="Acara" <?php echo isset($edit_news) && $edit_news['category'] == 'Acara' ? 'selected' : ''; ?>>Acara</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="author">Penulis</label>
                            <input type="text" id="author" name="author" value="<?php echo $edit_news['author'] ?? 'Admin'; ?>">
                        </div>

                        <button type="submit" class="btn">Simpan Berita</button>
                        <a href="?action=list" class="btn" style="background: #666; margin-left: 1rem;">Batal</a>
                    </form>
                </div>
            <?php else: ?>
                <!-- LIST BERITA -->
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Judul</th>
                            <th>Kategori</th>
                            <th>Penulis</th>
                            <th>Tanggal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM news ORDER BY created_at DESC");
                        while ($row = $result->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?php echo $row['id']; ?></td>
                                <td><?php echo substr($row['title'], 0, 40); ?>...</td>
                                <td><?php echo $row['category']; ?></td>
                                <td><?php echo $row['author']; ?></td>
                                <td><?php echo date('d M Y', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <a href="?action=edit&id=<?php echo $row['id']; ?>" class="btn btn-small">Edit</a>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="delete_id" value="<?php echo $row['id']; ?>">
                                        <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>