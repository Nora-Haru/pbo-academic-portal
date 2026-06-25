<?php
// File: PBO/Session/P6/index.php

abstract class Karyawan
{
    protected string $nama;
    protected string $jabatan;

    public function __construct(string $nama, string $jabatan)
    {
        $this->nama = $nama;
        $this->jabatan = $jabatan;
    }

    // Concrete method: Logika dasar dibagikan ke seluruh class anak
    public function getIdentitas(): string
    {
        return "<div class='meta-item'><span class='meta-label'>Nama Karyawan:</span><span class='meta-value'>{$this->nama}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Jabatan:</span><span class='meta-value'>{$this->jabatan}</span></div>";
    }

    // Abstract method: Kontrak arsitektural yang memaksa class anak untuk membuat implementasi spesifik
    abstract public function hitungGaji(): float;
}

class KaryawanTetap extends Karyawan
{
    private float $gajiPokok;

    public function __construct(string $nama, string $jabatan, float $gajiPokok)
    {
        parent::__construct($nama, $jabatan);
        $this->gajiPokok = $gajiPokok;
    }

    public function hitungGaji(): float
    {
        return $this->gajiPokok;
    }
}

class KaryawanHonorer extends Karyawan
{
    private float $jumlahJam;
    private float $honorPerJam;

    public function __construct(string $nama, string $jabatan, float $jumlahJam, float $honorPerJam)
    {
        parent::__construct($nama, $jabatan);
        $this->jumlahJam = $jumlahJam;
        $this->honorPerJam = $honorPerJam;
    }

    public function hitungGaji(): float
    {
        return $this->jumlahJam * $this->honorPerJam;
    }
}

// Utility: Pemformatan string mata uang
function formatRupiah(float $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Alokasi memori objek ke dalam array untuk dirender
$daftarKaryawan = [
    new KaryawanTetap("Budi Santoso", "Software Architect", 12500000),
    new KaryawanHonorer("Siti Aminah", "Freelance UI/UX", 115, 65000)
];

// Ekstraksi string skrip untuk komponen syntax highlighter antarmuka
$kode_sumber = <<<PHP
// 1. Template Dasar (Abstract Class)
abstract class Karyawan 
{
    protected string \$nama;

    // Method Konkrit: Sudah ada isinya, tinggal pakai
    public function getIdentitas(): string {
        return \$this->nama;
    }

    // Method Abstrak: Hanya "judul", isinya WAJIB dibuat oleh anak
    abstract public function hitungGaji(): float;
}

// 2. Class Turunan (Anak)
class KaryawanTetap extends Karyawan 
{
    private float \$gajiPokok = 5000000;

    // 3. Memenuhi Kontrak Induk
    public function hitungGaji(): float {
        return \$this->gajiPokok; // Logika spesifik karyawan tetap
    }
}

// \$obj = new Karyawan(); // -> ERROR! Abstract class tidak bisa di-instansiasi
\$pegawai = new KaryawanTetap();
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P6 - Abstraksi (Abstraction)</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-project-diagram" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 6: Abstraksi
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Strict Contract: Active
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
                <h4>Memahami Konsep Abstraksi</h4>
                <p>Abstraksi bertindak seperti sebuah <strong>Standar Operasional Prosedur (SOP) Perusahaan</strong>. Perusahaan pusat membuat aturan mutlak, namun memberikan kebebasan pada setiap divisi untuk mengeksekusi aturan tersebut sesuai porsinya.</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Class Abstrak (Tidak Berwujud):</strong> <code>abstract class Karyawan</code> adalah entitas konseptual. Anda tidak bisa mendaftarkan orang dengan jabatan sekadar "Karyawan" (tidak bisa di-<code>new</code>). Mereka harus spesifik: "Karyawan Tetap" atau "Karyawan Honorer".</li>
                    <li><strong>Method Abstrak (Aturan Paksa):</strong> Instruksi <code>abstract function hitungGaji()</code> adalah aturan dari pusat. Induk perusahaan mewajibkan semua jenis karyawan memiliki cara perhitungan gaji, tetapi induk tidak mendikte rumusnya.</li>
                    <li><strong>Kombinasi Method Biasa:</strong> Berbeda dengan <em>Interface</em> yang semuanya harus kosong, <em>Abstract Class</em> memperbolehkan adanya fungsi yang sudah matang (seperti <code>getIdentitas()</code>). Fungsi ini otomatis bisa langsung dipakai oleh seluruh class turunannya.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid">
        <?php foreach ($daftarKaryawan as $index => $karyawan): ?>
            <?php 
                $warna_border = ($index % 2 == 0) ? '#0284c7' : '#059669'; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">
                    <i class="fas fa-id-badge" style="color: #94a3b8; margin-right: 8px;"></i> Entitas: <?= get_class($karyawan); ?>
                </div>
                <div class="data-card-content">
                    <?= $karyawan->getIdentitas(); ?>
                    <div class="meta-item" style="margin-top: 12px; padding-top: 12px; border-top: 1px dashed var(--border-color);">
                        <span class="meta-label">Kalkulasi Gaji:</span>
                        <span class="meta-value" style="color: var(--accent-blue); font-weight: 700;">
                            <?= formatRupiah($karyawan->hitungGaji()); ?>
                        </span>
                    </div>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f1f5f9; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-file-contract"></i> Contract Fulfilled
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>