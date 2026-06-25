<?php
require_once '../config/Database.php';
require_once '../classes/User.php';

use Database;
use User;

$database = new Database();
$db = $database->getConnection();
$user = new User($db);

if ($user->isLoggedIn()) {
    header("Location: ../index.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($user->login($_POST['username'], $_POST['password'])) {
        header("Location: ../index.php");
        exit;
    } else {
        $error = "Username atau password salah!";
    }
}

// Ekstraksi kode murni Session & Hashing untuk edukasi
$kode_sumber = <<<PHP
public function login(\$username, \$password) 
{
    // 1. Cari user di database berdasarkan username
    \$query = "SELECT id, username, password FROM users WHERE username = :user";
    \$stmt = \$this->conn->prepare(\$query);
    \$stmt->bindParam(":user", \$username);
    \$stmt->execute();

    if (\$stmt->rowCount() > 0) {
        \$row = \$stmt->fetch(PDO::FETCH_ASSOC);
        
        // 2. Verifikasi Password (Cocokkan input dengan hash di DB)
        if (password_verify(\$password, \$row['password'])) {
            
            // 3. Buat Sesi (Session) jika valid
            session_start();
            \$_SESSION['user_id'] = \$row['id'];
            \$_SESSION['username'] = \$row['username'];
            
            return true; // Login Sukses
        }
    }
    return false; // Login Gagal
}
PHP;
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Login Sistem</title>
    <link rel="stylesheet" href="../../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Menggunakan CSS Grid untuk layout berdampingan yang responsif */
        .split-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: start;
        }
        
        /* Layar besar: Kiri (Penjelasan 1.3 bagian) - Kanan (Formulir 1 bagian) */
        @media (min-width: 992px) {
            .split-layout {
                grid-template-columns: 1.3fr 1fr;
            }
        }

        .auth-container {
            width: 100%;
            margin: 0; /* Menghilangkan margin auto agar presisi di dalam grid */
        }
    </style>
</head>

<body class="iframe-body">
    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-lock" style="color: var(--text-muted); margin-right: 8px;"></i> Autentikasi Pengguna
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Sesi Log: Inactive
        </span>
    </header>

    <div class="split-layout">
        <section class="analysis-panel" style="margin-bottom: 0;">
            <div class="analysis-header">
                <i class="fas fa-shield-alt"></i> Authentication Overview
            </div>
            <div class="analysis-body" style="flex-direction: column;">
                <div class="code-container">
                    <?php 
                        $highlighted_code = highlight_string("<?php\n" . $kode_sumber, true);
                        echo str_replace('&lt;?php<br />', '', $highlighted_code);
                    ?>
                </div>
                
                <div class="explanation-container">
                    <h4>Memahami Sesi & Verifikasi Sandi</h4>
                    <p>Sistem <em>login</em> bertindak layaknya <strong>Resepsionis Gedung Keamanan</strong>. Ia mencocokkan identitas Anda dengan data yang ada di brankas (MySQL) sebelum memberikan kartu akses (Sesi).</p>
                    <br>
                    <h4>Bagaimana Alurnya Bekerja?</h4>
                    <ul class="explanation-list">
                        <li><strong>Cek Ketersediaan:</strong> Sistem mencari apakah <code>username</code> yang dimasukkan benar-benar ada di tabel <code>users</code>.</li>
                        <li><strong>Verifikasi Kriptografi:</strong> Karena <em>password</em> di <em>database</em> disimpan dalam bentuk acak (<em>hash</em>), sistem menggunakan fungsi bawaan <code>password_verify()</code> untuk mengecek apakah kata sandi yang diketik cocok dengan data acak tersebut.</li>
                        <li><strong>Inisiasi Sesi:</strong> Jika cocok, <code>session_start()</code> dijalankan. Sistem menempelkan tanda pengenal maya (<em>Session ID</em>) pada <em>browser</em>. Tanda pengenal inilah yang membuat Anda tidak perlu <em>login</em> berulang kali saat berpindah halaman.</li>
                    </ul>
                </div>
            </div>
        </section>

        <div class="auth-container action-panel">
            <h2 style="text-align: center; margin-bottom: 20px; color: var(--header-bg);">PBO Modul 8 (Login)</h2>
            
            <?php if ($error) echo "<div style='color: #ef4444; background: #fef2f2; padding: 10px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #fca5a5; text-align: center; font-size: 0.9rem;'>{$error}</div>"; ?>

            <?php if (isset($_GET['status']) && $_GET['status'] == 'registered'): ?>
                <div style='color: #10b981; background: #ecfdf5; padding: 10px; border-radius: 6px; margin-bottom: 15px; border: 1px solid #6ee7b7; text-align: center; font-size: 0.9rem;'>
                    <i class="fas fa-check-circle"></i> Registrasi berhasil! Silakan login.
                </div>
            <?php endif; ?>

            <form action="" method="POST">
                <div class="form-group" style="margin-bottom: 15px;">
                    <label>Username</label>
                    <input type="text" name="username" required autofocus>
                </div>
                <div class="form-group" style="margin-bottom: 20px;">
                    <label>Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit" class="btn-action btn-submit" style="margin-bottom: 10px;">
                    <i class="fas fa-sign-in-alt"></i> Masuk Sistem
                </button>
                <p style="text-align: center; font-size: 0.9rem; margin-top: 15px;">Belum punya akun? <a href="register.php" style="color: var(--accent-blue); font-weight: 600;">Daftar di sini</a></p>
            </form>
        </div>
    </div>
</body>

</html>