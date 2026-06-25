<?php
// File: PBO/Session/P13/index.php

// 1. Class Model Data (Tanggung Jawab: Hanya mengelola struktur dan state data)
class Buku 
{
    private string $judul;
    private string $penulis;
    private int $tahun;

    public function __construct(string $judul, string $penulis, int $tahun) 
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahun = $tahun;
    }

    // Mengemas data menjadi array untuk dikirim ke bagian UI
    public function getData(): array 
    {
        return [
            "judul" => $this->judul,
            "penulis" => $this->penulis,
            "tahun" => $this->tahun
        ];
    }
}

// 2. Class View / Antarmuka (Tanggung Jawab: Hanya merender data menjadi elemen HTML)
class BukuView 
{
    // Menerima data mentah dan mengubahnya menjadi format visual yang diinginkan
    public function tampil(array $data): string 
    {
        return "<div class='meta-item'><span class='meta-label'>Judul:</span><span class='meta-value'>{$data['judul']}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Penulis:</span><span class='meta-value'>{$data['penulis']}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Tahun Terbit:</span><span class='meta-value'>{$data['tahun']}</span></div>";
    }
}

// 3. Eksekusi Program Modular
// Mengisi data mentah
$buku1 = new Buku("Arsitektur Perangkat Lunak Modern", "Martin Fowler", 2002);
$buku2 = new Buku("Clean Code: Agile Software Craftsmanship", "Robert C. Martin", 2008);
$buku3 = new Buku("Design Patterns: Elements of Reusable Object-Oriented Software", "Erich Gamma, dkk.", 1994);

// Mengaktifkan mesin render UI
$view = new BukuView();

$daftarBuku = [$buku1, $buku2, $buku3];

// Ekstraksi kode sumber untuk Syntax Highlighter (Membandingkan Before vs After)
$kode_sumber = <<<PHP
// ❌ SEBELUM REFACTORING: Pelanggaran SRP
/*
class BukuKotor 
{
    public function proses(\$judul, \$penulis) 
    {
        // Menyimpan data SEKALIGUS mencetak elemen UI (Terlalu banyak tugas!)
        echo "<p>Judul: " . \$judul . "</p>"; 
    }
}
*/

// ✅ SETELAH REFACTORING: Penerapan SRP

// 1. Tanggung Jawab Pengelolaan Data (Model)
class Buku 
{
    private \$judul;
    
    public function __construct(\$judul) { \$this->judul = \$judul; }
    
    public function getData() {
        return ["judul" => \$this->judul];
    }
}

// 2. Tanggung Jawab Tampilan Visual (View)
class BukuView 
{
    public function tampil(\$data) {
        return "<h3>" . \$data['judul'] . "</h3>";
    }
}

// 3. Penggunaan
\$buku = new Buku("Belajar SRP");
\$view = new BukuView();
echo \$view->tampil(\$buku->getData());
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P13 - Refactoring & SRP</title>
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
            <i class="fas fa-tools" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 13: Refactoring (SRP)
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Code Architecture: Modular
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
                <h4>Apa itu Refactoring?</h4>
                <p>Refactoring adalah proses memperbaiki struktur internal kode tanpa mengubah hasil atau fungsi utama dari program tersebut di mata pengguna. Jika kode dibiarkan berantakan, maka akan semakin sulit dibaca, sulit dipelihara, dan berisiko menimbulkan <em>bug</em> ketika dilakukan perubahan. Oleh karena itu, struktur kode perlu diperbaiki agar lebih bersih dan terorganisir.</p>
                <br>
                <h4>Memahami Prinsip SRP</h4>
                <p>Salah satu pedoman utama dalam merapikan kode OOP adalah <strong>Single Responsibility Principle (SRP)</strong>, yaitu aturan bahwa setiap <em>class</em> sebaiknya hanya memiliki <strong>satu tanggung jawab utama</strong>.</p>
                <ul class="explanation-list">
                    <li><strong>Risiko Class Gemuk:</strong> Jika satu <em>class</em> bertugas menyimpan data, menghitung kalkulasi, sekaligus mengatur teks HTML (menampilkan <em>output</em>), maka <em>class</em> tersebut menjadi tidak fokus.</li>
                    <li><strong>Solusi Pemisahan:</strong> Dengan memisahkan tanggung jawab pengelolaan data (sebagai <code>class Buku</code>) dan tanggung jawab presentasi visual (sebagai <code>class BukuView</code>), sistem kita menjadi jauh lebih modular. Jika esok hari kita ingin mengganti tampilan tabel menjadi bentuk kartu, kita cukup memodifikasi <code>BukuView</code> tanpa perlu takut merusak data internal di dalam <code>Buku</code>.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output (Rendered by View Class)</div>

    <section class="card-grid">
        <?php foreach ($daftarBuku as $index => $bukuObj): ?>
            <?php 
                $warna_border = ($index % 2 == 0) ? '#3b82f6' : '#10b981'; 
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">
                    <i class="fas fa-book" style="color: #94a3b8; margin-right: 8px;"></i> Katalog #<?= sprintf("%02d", $index + 1); ?>
                </div>
                <div class="data-card-content">
                    <?= $view->tampil($bukuObj->getData()); ?>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f8fafc; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-paint-brush"></i> Rendered by BukuView
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>