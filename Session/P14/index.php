<?php
// File: PBO/Session/P14/index.php

// 1. Inisialisasi Autoloader
spl_autoload_register(function ($class) {
    $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

// 2. Import Controller
use App\Controllers\ProdukController;

// 3. Eksekusi Controller
$controller = new ProdukController();
$daftarProduk = $controller->index();

// Utilitas format uang
function formatRupiah(float $angka): string {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Ekstraksi kode krusial untuk edukasi
$kode_sumber = <<<PHP
// ==========================================
// ALUR KERJA MVC (Model-View-Controller)
// ==========================================

// 1. CONTROLLER (Sang Manajer)
// Memanggil Model untuk meminta data
\$controller = new App\Controllers\ProdukController();
\$data = \$controller->index();

/* Di dalam ProdukController->index():
    \$model = new ProdukModel();
    return \$model->getAllProduk();
*/

// 2. MODEL (Sang Penjaga Data)
// Fokus query database / array, murni mengolah data
// Tidak boleh ada tag HTML di dalam Model!

// 3. VIEW (Sang Presenter)
// Menerima \$data dari Controller dan merendernya
foreach (\$data as \$item) {
    echo "Nama: " . \$item['nama'];
}
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P14 - Arsitektur MVC</title>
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
            <i class="fas fa-layer-group" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 14: Arsitektur MVC (Model-View-Controller)
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Architecture: MVC Pattern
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
                <h4>Memahami Arsitektur MVC </h4>
                <p>MVC adalah pola desain perangkat lunak yang memisahkan aplikasi menjadi tiga komponen logika yang saling terhubung. Pola ini adalah standar wajib dalam <em>framework</em> modern (seperti Laravel, CodeIgniter, dll).</p>
                <br>
                <ul class="explanation-list">
                    <li><strong>Model (Data & Logika Bisnis):</strong> Komponen ini merepresentasikan bentuk data. Di sini kita menulis kueri <em>database</em> (seperti modul CRUD sebelumnya). Model tidak peduli bagaimana data akan ditampilkan di layar, tugasnya hanya memastikan data valid dan tersedia.</li>
                    <li><strong>View (Antarmuka/UI):</strong> Komponen visual yang dilihat pengguna. Dalam proyek kita, <code>index.php</code> bertindak sebagai View. Ia murni berisi tag HTML, CSS, dan perintah <code>echo</code> atau <code>foreach</code> untuk merender data yang diberikan.</li>
                    <li><strong>Controller (Sang Manajer):</strong> Bertugas menerima permintaan dari pengguna (melalui rute/URL), memanggil Model yang tepat untuk mengambil data, lalu menyuntikkan data tersebut ke View yang sesuai.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output (Rendered by View)</div>

    <section class="card-grid">
        <?php foreach ($daftarProduk as $index => $item): ?>
            <?php 
                $warna_border = ($index % 2 == 0) ? '#3b82f6' : '#10b981'; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title" style="display: flex; justify-content: space-between;">
                    <span><i class="fas fa-box" style="color: #94a3b8; margin-right: 8px;"></i> <?= $item['id']; ?></span>
                    <span style="font-size: 0.75rem; background: #f1f5f9; padding: 2px 8px; border-radius: 4px; color: #64748b;">
                        <?= strtoupper($item['kategori']); ?>
                    </span>
                </div>
                <div class="data-card-content">
                    <div class='meta-item'>
                        <span class='meta-label'>Nama Produk:</span>
                        <span class='meta-value'><?= $item['nama']; ?></span>
                    </div>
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
                        <i class="fas fa-project-diagram"></i> MVC Flow Complete
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>