<?php
// File: PBO/Session/P2/index.php

class Buku
{
    // Isolasi state internal menggunakan visibilitas private (Pilar Enkapsulasi)
    private string $judul;
    private string $penulis;
    private int $tahunTerbit;

    // Mutator (Setter): Memfasilitasi injeksi data terenkapsulasi secara aman dari luar class
    public function setData(string $judul, string $penulis, int $tahun): void
    {
        $this->judul = $judul;
        $this->penulis = $penulis;
        $this->tahunTerbit = $tahun;
    }

    // Accessor (Getter): Mengekstrak state dan merender struktur DOM yang kompatibel dengan global stylesheet
    public function getData(): string
    {
        return "<div class='meta-item'><span class='meta-label'>Judul:</span><span class='meta-value'>{$this->judul}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Penulis:</span><span class='meta-value'>{$this->penulis}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Tahun Terbit:</span><span class='meta-value'>{$this->tahunTerbit}</span></div>";
    }
}

// Alokasi memori dan injeksi state
$buku1 = new Buku();
$buku1->setData("Arsitektur Perangkat Lunak Modern", "Martin Fowler", 2002);

$buku2 = new Buku();
$buku2->setData("Clean Code: A Handbook of Agile Software Craftsmanship", "Robert C. Martin", 2008);

$inventaris = [$buku1, $buku2];

// Ekstraksi string kode untuk keperluan I/O representasi antarmuka
$kode_sumber = <<<PHP
class Buku
{
    // 1. Properti dikunci (Private)
    private string \$judul;
    private string \$penulis;
    private int \$tahunTerbit;

    // 2. Pintu Masuk Data Resmi (Setter)
    public function setData(string \$judul, string \$penulis, int \$tahun): void
    {
        \$this->judul = \$judul;
        \$this->penulis = \$penulis;
        \$this->tahunTerbit = \$tahun;
    }
}

// 3. Cara Penggunaan di Luar Class
\$buku1 = new Buku();
\$buku1->setData("Arsitektur Perangkat Lunak", "Martin Fowler", 2002);

// Jika memaksa tembus langsung:
// \$buku1->judul = "Mutasi Ilegal"; 
// -> Akan memicu PHP Fatal Error (Cannot access private property)
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P2 - Enkapsulasi</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-user-shield" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 2: Enkapsulasi
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Data Protection: Active
        </span>
    </header>

    <section class="analysis-panel">
        <div class="analysis-header">
            <i class="fas fa-microchip"></i> Architectural Overview
        </div>
        <div class="analysis-body">
            <div class="code-container">
                <?php 
                    // Konversi sintaks murni menjadi entitas HTML parser yang kompatibel
                    $highlighted_code = highlight_string("<?php\n" . $kode_sumber, true);
                    echo str_replace('&lt;?php<br />', '', $highlighted_code);
                ?>
            </div>
            
            <div class="explanation-container">
                <h4>Memahami Konsep Enkapsulasi</h4>
                <p>Enkapsulasi (*Pengkapsulan*) konsepnya mirip seperti <strong>brankas bank</strong>. Kita menyembunyikan data penting di dalam *class* agar tidak bisa diubah secara sembarangan dari luar program.</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Brankas Dikunci (Private):</strong> Properti seperti <code>$judul</code> diberi label <code>private</code>. Artinya, program luar tidak bisa menyentuh variabel ini secara langsung.</li>
                    <li><strong>Pintu Masuk (Setter Method):</strong> Fungsi <code>setData()</code> bertindak sebagai petugas bank. Jika ada yang ingin memasukkan data ke brankas, mereka harus menitipkannya lewat fungsi ini. Disinilah *programmer* biasanya menambahkan filter/validasi data.</li>
                    <li><strong>Pintu Keluar (Getter Method):</strong> Fungsi <code>getData()</code> bertugas mengambil data dari dalam brankas dan merangkainya menjadi format yang rapi (HTML) untuk ditampilkan ke layar pengguna.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid">
        <?php foreach ($inventaris as $index => $buku): ?>
            <div class="data-card" style="border-left-color: var(--accent-blue);">
                <div class="data-card-title">
                    <i class="fas fa-book" style="color: #94a3b8; margin-right: 8px;"></i> Entri Data #<?= sprintf("%02d", $index + 1); ?>
                </div>
                <div class="data-card-content">
                    <?= $buku->getData(); ?>
                </div>
                <div class="data-card-actions">
                    <a href="#" class="btn-delete-sm" style="pointer-events: none; opacity: 0.6; cursor: default;">
                        <i class="fas fa-lock"></i> Encapsulated
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>