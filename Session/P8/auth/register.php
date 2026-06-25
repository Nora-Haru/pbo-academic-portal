<?php
require_once '../config/Database.php';
require_once '../classes/User.php';

use Database;
use User;
use PDOException;

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

// Jika user sudah login, tendang kembali ke index
if ($user->isLoggedIn()) {
    header("Location: ../index.php");
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $konfirmasi_password = $_POST['konfirmasi_password'];

    // 1. Validasi kecocokan password
    if ($password !== $konfirmasi_password) {
        $error = "Konfirmasi password tidak cocok!";
    } else {
        try {
            // 2. Eksekusi query registrasi
            if ($user->register($username, $password)) {
                header("Location: login.php?status=registered");
                exit;
            } else {
                $error = "Gagal mendaftar. Silakan coba lagi.";
            }
        } catch (PDOException $e) {
            // 3. Tangkap error jika username sudah digunakan
            if ($e->getCode() == 23000) {
                $error = "Username '<strong>{$username}</strong>' sudah terdaftar. Silakan gunakan yang lain.";
            } else {
                $error = "Terjadi kesalahan sistem: " . $e->getMessage();
            }
        }
    }
}

// Ekstraksi kode murni Hashing & Exception untuk edukasi
$kode_sumber = <<<PHP
public function register(\$username, \$password) 
{
    \$query = "INSERT INTO users SET username=:u, password=:p";
    \$stmt = \$this->conn->prepare(\$query);

    // 1. Kriptografi Satu Arah (Hashing)
    // Mengubah "123456" menjadi teks acak tidak terbaca
    \$password_hash = password_hash(\$password, PASSWORD_BCRYPT);

    \$stmt->bindParam(":u", \$username);
    \$stmt->bindParam(":p", \$password_hash);

    // 2. PDOException (Penanganan Error via try-catch)
    // Jika \$username sudah ada di database (DUPLICATE KEY), 
    // eksekusi ini akan memicu error ber-kode 23000.
    return \$stmt->execute();
}
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Registrasi Sistem</title>
    <link rel="stylesheet" href="../../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .split-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (min-width: 992px) {
            .split-layout {
                grid-template-columns: 1.3fr 1fr;
            }
        }
        .auth-container {
            width: 100%;
            margin: 0;
        }
    </style>
</head>
<body class="iframe-body">
    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-user-plus" style="color: var(--text-muted); margin-right: 8px;"></i> Pendaftaran Anggota Baru
        </h2>
    </header>

    <div class="split-layout">
        <section class="analysis-panel" style="margin-bottom: 0;">
            <div class="analysis-header">
                <i class="fas fa-microchip"></i> Registration & Data Security
            </div>
            <div class="analysis-body" style="flex-direction: column;">
                <div class="code-container">
                    <?php 
                        $highlighted_code = highlight_string("<?php\n" . $kode_sumber, true);
                        echo str_replace('&lt;?php<br />', '', $highlighted_code);
                    ?>
                </div>
                
                <div class="explanation-container">
                    <h4>Keamanan Data & Penanganan Kesalahan</h4>
                    <p>Proses registrasi tidak sekadar memasukkan data ke tabel, melainkan memastikan bahwa identitas unik dan rahasia pengguna terproteksi secara mutlak.</p>
                    <br>
                    <h4>Bagaimana Alurnya Bekerja?</h4>
                    <ul class="explanation-list">
                        <li><strong>Password Hashing (Kriptografi Satu Arah):</strong> Sangat diharamkan menyimpan <em>password</em> murni (<em>plaintext</em>) di <em>database</em>. Kita menggunakan <code>password_hash()</code> untuk merombak sandi menjadi kumpulan karakter acak. Bahkan seorang Administrator <em>database</em> sekalipun tidak akan bisa membaca kata sandi asli pengguna.</li>
                        <li><strong>Exception Handling:</strong> Pada tabel MySQL, kolom <code>username</code> telah diatur sebagai <code>UNIQUE</code>. Jika ada yang mendaftar dengan nama yang sama, MySQL akan panik dan mengeluarkan kode <em>error</em> <code>23000</code>. Di sini kita menggunakan blok <code>try-catch</code> untuk menangkap kepanikan tersebut dan mengubahnya menjadi pesan peringatan yang elegan.</li>
                    </ul>
                </div>
            </div>
        </section>

        <div class="auth-container action-panel">
            <h2 style="text-align: center; margin-bottom: 20px; color: var(--header-bg);">
                <i class="fas fa-user-circle" style="color: var(--accent-blue);"></i> Buat Akun
            </h2>
            
            <?php if($error): ?>
                <div style='background-color: #fef2f2; border: 1px solid #fca5a5; color: #ef4444; padding: 10px; border-radius: 6px; margin-bottom: 15px; text-align: center; font-size: 0.9rem;'>
                    <?= $error ?>
                </div>
            <?php endif; ?>
            
            <form action="register.php" method="POST">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Pilih Username</label>
                    <input type="text" name="username" required autofocus placeholder="Masukkan username..." 
                           value="<?= isset($_POST['username']) ? htmlspecialchars($_POST['username']) : '' ?>">
                </div>
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Buat Password</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter...">
                </div>
                <div class="form-group" style="margin-bottom: 24px;">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="konfirmasi_password" required placeholder="Ketik ulang password...">
                </div>
                
                <button type="submit" class="btn-action btn-submit" style="margin-bottom: 15px; background-color: #10b981; border: 1px solid #059669;">
                    <i class="fas fa-check"></i> Daftar Sekarang
                </button>
                
                <p style="text-align: center; font-size: 0.9rem; margin-top: 10px;">
                    Sudah punya akun? <a href="login.php" style="color: var(--accent-blue); font-weight: 600; text-decoration: none;">Login di sini</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>