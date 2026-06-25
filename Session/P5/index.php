<?php
// File: PBO/Session/P5/index.php

// 1. Deklarasi Interface sebagai kontrak arsitektural (Strict Abstraction)
interface AktivitasHarian
{
    public function mulaiAktivitas(): string;
    public function selesaiAktivitas(): string;
}

// 2. Implementasi konkrit untuk berbagai entitas
class Pelajar implements AktivitasHarian
{
    public function mulaiAktivitas(): string
    {
        return "Pelajar mulai belajar di sekolah.";
    }

    public function selesaiAktivitas(): string
    {
        return "Pelajar pulang dan mengerjakan PR.";
    }
}

class Pegawai implements AktivitasHarian
{
    public function mulaiAktivitas(): string
    {
        return "Pegawai mulai bekerja di kantor.";
    }

    public function selesaiAktivitas(): string
    {
        return "Pegawai pulang setelah menyelesaikan tugas kantor.";
    }
}

class Petani implements AktivitasHarian
{
    public function mulaiAktivitas(): string
    {
        return "Petani mulai mencangkul di sawah.";
    }

    public function selesaiAktivitas(): string
    {
        return "Petani pulang membawa hasil panen.";
    }
}

// 3. Instansiasi objek dan agregasi ke dalam array (Polymorphic Data Structure)
$daftarAktivitas = [
    new Pelajar(),
    new Pegawai(),
    new Petani()
];

// Ekstraksi string kode untuk komponen I/O syntax highlighter
$kode_sumber = <<<PHP
// 1. Kontrak (Interface)
interface AktivitasHarian 
{
    public function mulaiAktivitas(): string;
}

// 2. Wujud Objek yang Berbeda-beda
class Pelajar implements AktivitasHarian 
{
    public function mulaiAktivitas(): string { return "Belajar"; }
}
class Petani implements AktivitasHarian 
{
    public function mulaiAktivitas(): string { return "Mencangkul"; }
}

// 3. Polimorfisme dalam Aksi (Runtime Resolving)
\$semuaEntitas = [new Pelajar(), new Petani()];

foreach (\$semuaEntitas as \$objek) {
    // PHP otomatis mendeteksi wujud asli objek saat runtime
    // Satu perintah yang sama, menghasilkan perilaku yang berbeda
    echo \$objek->mulaiAktivitas(); 
}
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P5 - Polimorfisme</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-vial" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 5: Polimorfisme
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Dynamic Binding: Active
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
                <h4>Memahami Konsep Polimorfisme</h4>
                <p>Polimorfisme (dari bahasa Yunani: "Banyak Bentuk") konsepnya mirip seperti <strong>seorang Sutradara yang berteriak "Action!"</strong> kepada para aktornya.</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Perintah Seragam (Interface):</strong> Sutradara hanya memberikan satu perintah yang sama persis kepada semua orang, yaitu <code>mulaiAktivitas()</code>.</li>
                    <li><strong>Aksi Berbeda (Dynamic Binding):</strong> Meskipun perintahnya sama, setiap aktor akan melakukan adegan yang berbeda sesuai perannya. Si Pelajar akan belajar, si Pegawai akan ke kantor, dan si Petani akan mencangkul.</li>
                    <li><strong>Keuntungan Arsitektur:</strong> Sistem menjadi sangat fleksibel (*Scalable*). Jika besok ada peran baru bernama <code>Programmer</code>, Sutradara tidak perlu belajar perintah baru. Ia tetap cukup berteriak "Action!" (memanggil <code>mulaiAktivitas()</code>) di dalam perulangan <code>foreach</code>.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid">
        <?php foreach ($daftarAktivitas as $index => $entitas): ?>
            <?php 
                // Pewarnaan dinamis untuk visualisasi array objek
                $warna_border = ['#3b82f6', '#10b981', '#f59e0b'][$index % 3]; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">
                    <i class="fas fa-user-circle" style="color: #94a3b8; margin-right: 8px;"></i> Entitas: <?= get_class($entitas); ?>
                </div>
                <div class="data-card-content">
                    <div class='meta-item'>
                        <span class='meta-label'><i class="fas fa-play" style="font-size: 0.75rem; color: #10b981; margin-right: 4px;"></i> Mulai:</span>
                        <span class='meta-value'><?= $entitas->mulaiAktivitas(); ?></span>
                    </div>
                    <div class='meta-item'>
                        <span class='meta-label'><i class="fas fa-stop" style="font-size: 0.75rem; color: #ef4444; margin-right: 4px;"></i> Selesai:</span>
                        <span class='meta-value'><?= $entitas->selesaiAktivitas(); ?></span>
                    </div>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f1f5f9; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-random"></i> Polymorphic Output
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>