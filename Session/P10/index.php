<?php
// File: PBO/Session/P10/index.php

// 1. Implementasi Final Keyword: 
// Class ini dikunci (paten) dan tidak akan bisa di-extends (diturunkan) oleh class lain.
final class Laporan
{
    private string $judul;
    private string $tanggal;

    // 2. Implementasi Method Chaining:
    // Method mutator diwajibkan mengembalikan objek itu sendiri ($this) setelah memodifikasi state.
    public function setJudul(string $judul): self
    {
        $this->judul = $judul;
        return $this;
    }

    public function setTanggal(string $tanggal): self
    {
        $this->tanggal = $tanggal;
        return $this;
    }

    // Method terminal (ujung rantai) yang mengembalikan string HTML
    public function tampil(): string
    {
        return "<div class='meta-item'><span class='meta-label'>Judul Laporan:</span><span class='meta-value'>{$this->judul}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Tanggal Cetak:</span><span class='meta-value'>{$this->tanggal}</span></div>";
    }
}

// 3. Eksekusi Instansiasi & Pemanggilan Rantai Fungsi (Method Chaining)
$laporan1 = new Laporan();
$hasil1 = $laporan1->setJudul("Laporan Riset Ekosistem Bisnis PRIGEL")
                   ->setTanggal("15 Juni 2026")
                   ->tampil();

$laporan2 = new Laporan();
$hasil2 = $laporan2->setJudul("Audit Digital Marketing Kios Pak Pur 2")
                   ->setTanggal("24 Juni 2026")
                   ->tampil();

$laporan3 = new Laporan();
$hasil3 = $laporan3->setJudul("Progress Development LMS Laravel 13")
                   ->setTanggal("30 Juni 2026")
                   ->tampil();

$daftarLaporan = [$hasil1, $hasil2, $hasil3];

// Ekstraksi kode sumber untuk Syntax Highlighter
$kode_sumber = <<<PHP
// 1. Final Keyword
// Mencegah class diwariskan untuk menjaga integritas sistem
final class Laporan 
{
    private string \$judul;
    private string \$tanggal;

    // 2. Inti Method Chaining
    // Setiap aksi mutasi WAJIB mengembalikan nilai \$this
    public function setJudul(string \$judul): self 
    {
        \$this->judul = \$judul;
        return \$this; 
    }

    public function setTanggal(string \$tanggal): self 
    {
        \$this->tanggal = \$tanggal;
        return \$this; 
    }

    public function tampil(): string 
    {
        return "Judul: {\$this->judul} | Tgl: {\$this->tanggal}";
    }
}

// 3. Pemanggilan Berantai
\$dokumen = new Laporan();
echo \$dokumen->setJudul("Laba Rugi")
             ->setTanggal("Juli 2026")
             ->tampil();
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P10 - Final & Method Chaining</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* Mengamankan styling flex-row untuk tampilan bersebelahan di layar lebar */
        .analysis-body {
            display: flex;
            flex-direction: column;
        }
        @media (min-width: 1024px) {
            .analysis-body {
                flex-direction: row;
            }
        }
        .code-container {
            flex: 1.2; /* Memberikan proporsi sedikit lebih lebar untuk kode */
        }
        .explanation-container {
            flex: 1;
        }
    </style>
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-link" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 10: Final Keyword & Method Chaining
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Chain Execution: Active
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
                <h4>1. Method Chaining (Pemanggilan Berantai)</h4>
                <p>Dalam OOP, pemanggilan beberapa <em>method</em> sekaligus dalam satu baris bisa dilakukan untuk membuat sintaks program menjadi jauh lebih ringkas dan bersih.</p>
                <br>
                <ul class="explanation-list">
                    <li><strong>Syarat Utama:</strong> Setiap <em>method</em> pengisi data (<em>setter</em>) <strong>harus mengembalikan nilai <code>$this</code></strong> (merujuk pada objek yang sama) di akhir fungsinya.</li>
                    <li><strong>Analogi Pabrik:</strong> Bayangkan sebuah ban berjalan (<em>conveyor belt</em>). Setelah fungsi <code>setJudul()</code> selesai menempelkan stiker judul, ia harus mendorong produk tersebut ke pos selanjutnya, bukan membuangnya. Mendorong produk itulah yang direpresentasikan oleh <code>return $this</code>.</li>
                </ul>
                <br>
                <h4>2. Final Keyword (Kunci Paten)</h4>
                <p>Keyword <code>final</code> bertugas membatasi sistem pewarisan untuk menjaga struktur program agar selalu aman dan terkontrol.</p>
                <ul class="explanation-list" style="margin-top: 10px;">
                    <li>Jika disematkan pada <strong>Class</strong>: <em>Class</em> tersebut ibarat dokumen rahasia paten yang tidak boleh lagi diturunkan (di-<em>extends</em>) oleh <em>class</em> manapun.</li>
                    <li>Jika disematkan pada <strong>Method</strong>: Fungsi tersebut terkunci secara permanen dan perilakunya tidak akan pernah bisa diubah (di-<em>override</em>) oleh <em>class</em> anaknya.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid">
        <?php foreach ($daftarLaporan as $index => $laporanHtml): ?>
            <?php 
                // Skema warna kartu
                $warna_border = ['#3b82f6', '#10b981', '#f59e0b'][$index % 3]; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">
                    <i class="fas fa-file-invoice" style="color: #94a3b8; margin-right: 8px;"></i> Dokumen #<?= sprintf("%02d", $index + 1); ?>
                </div>
                <div class="data-card-content">
                    <?= $laporanHtml; ?>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f8fafc; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-check-double"></i> Chaining Successful
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>