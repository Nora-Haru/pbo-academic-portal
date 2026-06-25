<?php
require_once 'config/Database.php';
require_once 'classes/User.php';
require_once 'classes/Buku.php';

use Database;
use User;
use Buku;

$database = new Database();
$db = $database->getConnection();

// Proteksi Rute (Harus Login)
$user = new User($db);
if (!$user->isLoggedIn()) {
    header("Location: auth/login.php");
    exit;
}

$buku = new Buku($db);

// Menangani operasi Create, Update, Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['tambah'])) {
        $buku->create($_POST['judul'], $_POST['penulis'], $_POST['tahun']);
    } elseif (isset($_POST['update'])) {
        $buku->update($_POST['id'], $_POST['judul'], $_POST['penulis'], $_POST['tahun']);
    }
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $buku->delete($_GET['hapus']);
    header("Location: index.php");
    exit;
}

// Mengecek apakah mode Edit sedang aktif
$editMode = false;
$dataEdit = null;
if (isset($_GET['edit'])) {
    $editMode = true;
    $dataEdit = $buku->getById($_GET['edit']);
}

$listBuku = $buku->readAll();

// Ekstraksi kode CRUD murni untuk edukasi (Syntax Highlighter)
$kode_sumber = <<<PHP
class Buku 
{
    // C - CREATE (Menambahkan Data Baru)
    public function create(\$judul, \$penulis, \$tahun) {
        \$query = "INSERT INTO buku SET judul=:j, penulis=:p, tahun=:t";
        // Eksekusi penyimpanan ke database...
    }

    // R - READ (Membaca/Menampilkan Data)
    public function readAll() {
        \$query = "SELECT * FROM buku ORDER BY id DESC";
        // Eksekusi pengambilan dari database...
    }

    // U - UPDATE (Mengubah Data)
    public function update(\$id, \$judul, \$penulis, \$tahun) {
        \$query = "UPDATE buku SET judul=:j, penulis=:p, tahun=:t WHERE id=:id";
        // Eksekusi pembaruan data di database...
    }

    // D - DELETE (Menghapus Data)
    public function delete(\$id) {
        \$query = "DELETE FROM buku WHERE id = :id";
        // Eksekusi penghapusan dari database...
    }
}
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>P8 - CRUD Database</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-database" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 8: CRUD (Create, Read, Update, Delete)
        </h2>
        <div>
            <span class="badge" style="background-color: var(--accent-blue); border: none; color: white; margin-right: 10px;">
                User: <?= htmlspecialchars($_SESSION['username']); ?>
            </span>
            <a href="auth/logout.php" class="btn-delete-sm" style="background-color: #fef2f2; border: 1px solid #fca5a5;"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
    </header>

    <section class="analysis-panel">
        <div class="analysis-header">
            <i class="fas fa-microchip"></i> Architectural Overview
        </div>
        <div class="analysis-body">
            <div class="code-container">
                <?php 
                    $highlighted_code = highlight_string("<?php\n" . $kode_sumber, true);
                    echo str_replace('&lt;?php<br />', '', $highlighted_code);
                ?>
            </div>
            
            <div class="explanation-container">
                <h4>Memahami Konsep CRUD</h4>
                <p>CRUD adalah singkatan dari <strong>Create, Read, Update, dan Delete</strong>. Ini adalah empat operasi pondasi yang wajib ada dalam setiap aplikasi sistem informasi. Bayangkan konsep ini seperti kita mengelola <strong>Buku Induk Perpustakaan</strong>.</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Create (Membuat/Menambah):</strong> Saat ada donasi buku baru yang masuk ke perpustakaan, pustakawan akan mencatatnya ke dalam buku induk. Dalam basis data, ini menggunakan perintah SQL <code>INSERT INTO</code>.</li>
                    <li><strong>Read (Membaca/Menampilkan):</strong> Saat pengunjung ingin melihat daftar buku apa saja yang tersedia di rak perpustakaan. Dalam basis data, ini menggunakan perintah SQL <code>SELECT * FROM</code>.</li>
                    <li><strong>Update (Memperbarui):</strong> Saat pustakawan menyadari ada salah ketik pada tahun terbit suatu buku, ia akan mencari catatan tersebut dan mengoreksinya. Dalam basis data, ini menggunakan perintah SQL <code>UPDATE ... SET</code>.</li>
                    <li><strong>Delete (Menghapus):</strong> Saat ada buku yang rusak parah atau hilang, pustakawan akan mencoretnya secara permanen dari daftar induk. Dalam basis data, ini menggunakan perintah SQL <code>DELETE FROM</code>.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Database Execution Console</div>

    <section class="action-panel">
        <form action="index.php" method="POST" class="form-grid">
            <?php if ($editMode): ?>
                <input type="hidden" name="id" value="<?= $dataEdit['id']; ?>">
            <?php endif; ?>
            
            <div class="form-group">
                <label>Judul Buku</label>
                <input type="text" name="judul" required value="<?= $editMode ? htmlspecialchars($dataEdit['judul']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Penulis</label>
                <input type="text" name="penulis" required value="<?= $editMode ? htmlspecialchars($dataEdit['penulis']) : ''; ?>">
            </div>
            <div class="form-group">
                <label>Tahun Terbit</label>
                <input type="number" name="tahun" required value="<?= $editMode ? htmlspecialchars($dataEdit['tahun']) : ''; ?>">
            </div>
            <div class="btn-group">
                <?php if ($editMode): ?>
                    <button type="submit" name="update" class="btn-action btn-submit" style="background-color: #10b981;"><i class="fas fa-save"></i> Update Database</button>
                    <a href="index.php" class="btn-action btn-reset"><i class="fas fa-times"></i> Batalkan</a>
                <?php else: ?>
                    <button type="submit" name="tambah" class="btn-action btn-submit"><i class="fas fa-plus"></i> Simpan ke Database</button>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="card-grid">
        <?php if (empty($listBuku)): ?>
            <div style="grid-column: 1 / -1; text-align: center; padding: 40px; color: var(--disabled-color); border: 1px dashed var(--border-color); border-radius: 10px;">
                <i class="fas fa-database fa-3x" style="margin-bottom: 15px; opacity: 0.5;"></i><br>
                Belum ada data buku di dalam MySQL Database.
            </div>
        <?php else: ?>
            <?php foreach ($listBuku as $index => $item): ?>
                <?php $warna_border = ($index % 2 == 0) ? '#3b82f6' : '#10b981'; ?>
                <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                    <div class="data-card-title"><i class="fas fa-book-open" style="color: #94a3b8; margin-right: 8px;"></i> SQL Row ID: #<?= sprintf("%03d", $item['id']); ?></div>
                    <div class="data-card-content">
                        <div class='meta-item'><span class='meta-label'>Judul:</span><span class='meta-value'><?= htmlspecialchars($item['judul']); ?></span></div>
                        <div class='meta-item'><span class='meta-label'>Penulis:</span><span class='meta-value'><?= htmlspecialchars($item['penulis']); ?></span></div>
                        <div class='meta-item'><span class='meta-label'>Tahun:</span><span class='meta-value'><?= htmlspecialchars($item['tahun']); ?></span></div>
                    </div>
                    <div class="data-card-actions">
                        <a href="index.php?edit=<?= $item['id']; ?>" class="btn-delete-sm" style="background-color: #f0fdf4; color: #15803d; border-color: #bbf7d0;">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="index.php?hapus=<?= $item['id']; ?>" class="btn-delete-sm" onclick="return confirm('Hapus buku <?= htmlspecialchars($item['judul']); ?> permanen dari MySQL database?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </section>

</body>
</html>