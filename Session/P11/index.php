<?php
// File: PBO/Session/P11/index.php

// 1. SISTEM AUTOLOADING (Pengganti require_once)
// Fungsi ini otomatis berjalan saat ada instruksi 'new ClassName()'
spl_autoload_register(function ($class) {
    // Mengubah namespace 'App\Controllers\ProdukController'
    // Menjadi path file aktual: 'App/Controllers/ProdukController.php'
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    
    if (file_exists($file)) {
        require_once $file;
    }
});

// 2. PEMANGGILAN NAMESPACE
use App\Controllers\ProdukController;

// 3. EKSEKUSI MVC (Tanpa perlu require_once sama sekali!)
$controller = new ProdukController();
$daftarProduk = $controller->tampilkanProduk();

// Utilitas format uang
function formatRupiah(float $angka): string {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Ekstraksi string skrip untuk syntax highlighter
$kode_sumber = <<<PHP
// 1. AUTOLOADING (Sistem Kurir Otomatis)
spl_autoload_register(function (\$class) {
    \$path = __DIR__ . '/' . str_replace('\\\\', '/', \$class) . '.php';
    if (file_exists(\$path)) {
        require_once \$path;
    }
});

// 2. IMPORT CLASS DENGAN NAMESPACE
use App\Controllers\ProdukController;
// use App\Models\ProdukModel; // (Tidak perlu dipanggil jika tidak dipakai di sini)

// 3. INSTANSIASI (Robot Autoloader otomatis mencari file ProdukController.php)
\$app = new ProdukController();
\$data = \$app->tampilkanProduk();
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P11 - Namespace & Autoloading</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .split-layout {
            display: grid;
            grid-template-columns: 1fr;
            gap: 24px;
            align-items: start;
        }
        @media (min-width: 1024px) {
            .split-layout {
                grid-template-columns: 1.1fr 1fr;
            }
        }
        .analysis-body {
            display: flex;
            flex-direction: column;
        }
        @media (min-width: 1024px) {
            .analysis-body {
                flex-direction: row;
            }
        }
        .code-container { flex: 1.2; }
        .explanation-container { flex: 1; }
    </style>
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-boxes" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 11: Namespace & Autoloading
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Autoloader: Active
        </span>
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
                <h4>1. Konsep Namespace (Alamat KTP)</h4>
                <p>Saat aplikasi mulai membesar, sangat mungkin kita punya dua <em>class</em> yang namanya sama (contoh: <code>class Laporan</code> untuk Keuangan dan <code>class Laporan</code> untuk HRD). Jika tidak ada <em>Namespace</em>, PHP akan <em>error</em> karena kebingungan.</p>
                <ul class="explanation-list">
                    <li><strong>Namespace:</strong> Bertindak seperti nama Kecamatan di alamat KTP. Dengan <code>namespace App\Models</code>, kita memberi tahu PHP identitas lokasi pasti dari <em>class</em> tersebut.</li>
                    <li><strong>Use:</strong> Saat kita ingin mengimpor <em>class</em> tersebut dari file lain, kita memanggil <em>namespace</em>-nya menggunakan keyword <code>use</code>.</li>
                </ul>
                <br>
                <h4>2. Konsep Autoloading (Robot Kurir)</h4>
                <p>Dalam proyek skala besar (Ratusan File), menulis <code>require_once</code> di bagian atas file sangatlah melelahkan dan kotor.</p>
                <ul class="explanation-list">
                    <li><strong>spl_autoload_register():</strong> Fungsi bawaan PHP yang bekerja seperti robot kurir. Setiap kali kita mengetik <code>New ClassName()</code>, robot ini akan mencari jalur foldernya (berdasarkan <em>namespace</em>) lalu melakukan <code>require_once</code> di belakang layar secara otomatis.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output (MVC Flow)</div>

    <section class="card-grid">
        <?php foreach ($daftarProduk as $index => $item): ?>
            <?php 
                // Skema warna matriks
                $warna_border = ($index % 2 == 0) ? '#3b82f6' : '#10b981'; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">
                    <i class="fas fa-box" style="color: #94a3b8; margin-right: 8px;"></i> Kode Item #<?= sprintf("%03d", $index + 1); ?>
                </div>
                <div class="data-card-content">
                    <div class='meta-item'><span class='meta-label'>Nama Item:</span><span class='meta-value'><?= $item['nama']; ?></span></div>
                    <div class='meta-item'><span class='meta-label'>Kategori:</span><span class='meta-value'><?= $item['kategori']; ?></span></div>
                    <div class="header-separator"></div>
                    <div class='meta-item'>
                        <span class='meta-label'>Harga:</span>
                        <span class='meta-value' style="color: var(--accent-blue); font-weight: 700;">
                            <?= formatRupiah($item['harga']); ?>
                        </span>
                    </div>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f8fafc; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-check-circle"></i> Loaded via Controller
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>