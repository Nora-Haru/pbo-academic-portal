<?php
// File: PBO/Session/P7/index.php

// 1. Deklarasi Class Induk (Parent Class)
class Produk
{
    // Properti dilindungi agar bisa diturunkan, namun tetap aman dari global scope
    protected string $nama;
    protected float $harga;

    public function __construct(string $nama, float $harga)
    {
        // Penggunaan $this-> untuk menunjuk ke properti milik instance objek itu sendiri
        $this->nama = $nama;
        $this->harga = $harga;
    }

    public function getInfoProduk(): string
    {
        // Format mata uang untuk representasi visual
        $hargaFormatted = "Rp " . number_format($this->harga, 0, ',', '.');
        
        // Menggunakan $this-> di dalam method
        return "<div class='meta-item'><span class='meta-label'>Nama Produk:</span><span class='meta-value'>{$this->nama}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Harga:</span><span class='meta-value'>{$hargaFormatted}</span></div>";
    }
}

// 2. Deklarasi Class Anak (Child Class)
class ProdukDigital extends Produk
{
    // Properti khusus untuk class turunan
    private float $ukuranFile;

    public function __construct(string $nama, float $harga, float $ukuranFile)
    {
        // Penggunaan parent:: untuk memanggil constructor milik class induk (Produk)
        // Menghindari penulisan ulang $this->nama = $nama dan $this->harga = $harga
        parent::__construct($nama, $harga);
        $this->ukuranFile = $ukuranFile;
    }

    // Override Method: Menimpa method getInfoProduk() milik induk
    public function getInfoProduk(): string
    {
        // Penggunaan parent:: untuk mengambil output dasar dari class induk
        $infoDasar = parent::getInfoProduk();
        
        // Menambahkan informasi spesifik milik class anak
        $infoTambahan = "<div class='meta-item'><span class='meta-label'>Ukuran File:</span><span class='meta-value'>{$this->ukuranFile} MB</span></div>";
        
        return $infoDasar . $infoTambahan;
    }
}

// 3. Alokasi Memori dan Injeksi State
$katalog_digital = [
    new ProdukDigital("Source Code LMS Laravel 11", 350000, 45.5),
    new ProdukDigital("Template UI/UX Flutter E-Commerce", 125000, 12.8),
    new ProdukDigital("Aset Desain PRIGEL (.fig)", 85000, 105.2)
];

// Ekstraksi string skrip untuk syntax highlighter antarmuka
$kode_sumber = <<<PHP
// 1. Blueprint Induk (Parent)
class Produk 
{
    protected string \$nama;
    protected float \$harga;

    public function __construct(string \$nama, float \$harga) 
    {
        // \$this menunjuk pada 'milik saya' (objek ini)
        \$this->nama = \$nama;
        \$this->harga = \$harga;
    }

    public function getInfoProduk(): string 
    {
        return "Produk: {\$this->nama} | Harga: {\$this->harga}";
    }
}

// 2. Blueprint Turunan (Child)
class ProdukDigital extends Produk 
{
    private float \$ukuranFile;

    public function __construct(string \$nama, float \$harga, float \$ukuranFile) 
    {
        // parent:: meminjam fungsi bawaan milik induk
        parent::__construct(\$nama, \$harga);
        \$this->ukuranFile = \$ukuranFile;
    }

    // Overriding: Modifikasi fungsi bawaan
    public function getInfoProduk(): string 
    {
        // parent::getInfoProduk() mengambil teks asli dari induk, lalu kita sambung dengan teks baru
        return parent::getInfoProduk() . " | Ukuran: {\$this->ukuranFile} MB";
    }
}

// 3. Eksekusi
\$app = new ProdukDigital("Source Code PHP", 50000, 5.5);
echo \$app->getInfoProduk();
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P7 - Keyword This & Parent</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-code-branch" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 7: Keyword <code>$this</code> & <code>parent</code>
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Scope Resolution: Active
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
                <h4>Navigasi Ruang Lingkup (Scope Resolution)</h4>
                <p>Dalam membangun hierarki class yang kompleks, interpreter PHP membutuhkan kompas yang jelas untuk mengetahui variabel atau metode milik siapa yang sedang dipanggil. Disinilah <code>$this</code> dan <code>parent</code> berperan.</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Keyword <code>$this-></code> (Cermin Diri):</strong><br>Bayangkan Anda sedang berbicara, lalu menunjuk diri sendiri sambil berkata "Nama saya". Itulah fungsi <code>$this-></code>. Ia menginstruksikan program untuk mencari properti/metode di dalam kelas itu sendiri, menghindari bentrok nama dengan variabel dari luar (seperti argumen pada <em>constructor</em>).</li>
                    <li><strong>Keyword <code>parent::</code> (Mesin Waktu):</strong><br>Saat class anak menimpa (<em>override</em>) metode milik induknya, metode asli induk tersebut secara normal akan tertutup sepenuhnya. <code>parent::</code> berfungsi sebagai mesin waktu yang memungkinkan anak memanggil metode atau <em>constructor</em> versi orisinal milik sang induk, lalu menambahkan modifikasinya sendiri tanpa harus mengetik ulang logika aslinya.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid">
        <?php foreach ($katalog_digital as $index => $produk): ?>
            <?php 
                // Skema warna slate-blue bergantian
                $warna_border = ($index % 2 == 0) ? '#64748b' : '#475569'; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">
                    <i class="fas fa-file-code" style="color: #94a3b8; margin-right: 8px;"></i> Katalog #<?= sprintf("%02d", $index + 1); ?>
                </div>
                <div class="data-card-content">
                    <?= $produk->getInfoProduk(); ?>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f8fafc; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-layer-group"></i> Extended via Parent
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>