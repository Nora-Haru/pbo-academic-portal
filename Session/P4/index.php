<?php
// File: PBO/Session/P4/index.php

class Hewan
{
    // Visibilitas protected: Data aman dari akses luar (global scope), 
    // tapi memberikan hak akses penuh kepada class anak (subclass).
    protected string $nama;
    protected string $jenis;
    protected string $suara;

    public function __construct(string $nama, string $jenis, string $suara)
    {
        $this->nama = $nama;
        $this->jenis = $jenis;
        $this->suara = $suara;
    }

    // Method ini otomatis diwariskan ke semua class anak
    public function getInfo(): string
    {
        // Memanfaatkan arsitektur .meta-item dari global stylesheet untuk rendering
        return "<div class='meta-item'><span class='meta-label'>Nama:</span><span class='meta-value'>{$this->nama}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Kategori:</span><span class='meta-value'>{$this->jenis}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Aksi Output:</span><span class='meta-value' style='color: var(--accent-blue); font-style: italic;'>\"{$this->bersuara()}\"</span></div>";
    }

    // Base method yang dirancang sebagai fallback behavior jika tidak ditimpa oleh class anak
    public function bersuara(): string
    {
        return "Hewan ini bersuara...";
    }
}

class Kucing extends Hewan
{
    // Override: Menimpa method bersuara() milik parent class
    public function bersuara(): string
    {
        return $this->suara;
    }
}

class Anjing extends Hewan
{
    public function bersuara(): string
    {
        return $this->suara;
    }
}

class Burung extends Hewan
{
    public function bersuara(): string
    {
        return $this->suara;
    }
}

// Alokasi memori ke array untuk efisiensi iterasi DOM
$daftar_hewan = [
    new Kucing("Milo", "Mamalia", "Meong!"),
    new Anjing("Spike", "Mamalia", "Guk! Guk!"),
    new Burung("Rio", "Aves", "Cuit! Cuit!")
];

// Ekstraksi string kode untuk representasi UI
$kode_sumber = <<<PHP
// 1. Class Induk (Parent) -> Blueprint Dasar
class Hewan 
{
    protected string \$nama; // Bisa diakses class turunan
    protected string \$suara;

    public function bersuara(): string 
    {
        return "Suara hewan umum...";
    }
}

// 2. Class Anak (Child) -> Mewarisi Blueprint Induk
class Kucing extends Hewan 
{
    // 3. Method Overriding (Penimpaan)
    public function bersuara(): string 
    {
        // Mengakses variabel \$suara milik class Hewan
        return \$this->suara; 
    }
}

// 4. Penggunaan (Otomatis menggunakan Constructor dari class Hewan)
\$kucing = new Kucing("Milo", "Mamalia", "Meong!");
echo \$kucing->bersuara(); // Output: Meong!
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P4 - Pewarisan (Inheritance)</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-sitemap" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 4: Pewarisan (Inheritance)
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Inheritance Tree: Active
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
                <h4>Memahami Konsep Pewarisan (Inheritance)</h4>
                <p>Pewarisan konsepnya mirip seperti <strong>resep dasar adonan kue</strong>. Daripada membuat resep baru dari nol untuk setiap jenis kue, kita membuat satu resep induk (misal: adonan bolu), lalu menurunkannya menjadi kue yang lebih spesifik (bolu coklat, bolu pandan).</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Penurunan Sifat (<code>extends</code>):</strong> Saat <code>class Kucing extends Hewan</code> ditulis, Kucing secara otomatis meng-<em>copy-paste</em> semua kemampuan (method) dan memori (properti) milik class Hewan ke dalam dirinya tanpa perlu kita ketik ulang.</li>
                    <li><strong>Hak Akses Keluarga (<code>protected</code>):</strong> Properti induk diberi label <code>protected</code>. Ini berarti data tersebut aman dari luar (seperti <code>private</code>), namun kunci brankasnya dibagikan kepada anak-anaknya agar bisa dipakai di dalam class turunan.</li>
                    <li><strong>Modifikasi Kemampuan (<code>Overriding</code>):</strong> Induk memiliki cara standar untuk <code>bersuara()</code>. Namun, anak bisa menimpa fungsi tersebut dengan kode barunya sendiri agar lebih spesifik dengan cara mendeklarasikan ulang fungsi dengan nama yang sama persis.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid">
        <?php foreach ($daftar_hewan as $index => $hewan): ?>
            <div class="data-card" style="border-left-color: var(--accent-blue);">
                <div class="data-card-title">
                    <i class="fas fa-paw" style="color: #94a3b8; margin-right: 8px;"></i> Objek Turunan #<?= sprintf("%02d", $index + 1); ?>
                </div>
                <div class="data-card-content">
                    <?= $hewan->getInfo(); ?>
                </div>
                <div class="data-card-actions">
                    <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f1f5f9; color: #64748b; border-color: #e2e8f0;">
                        <i class="fas fa-link"></i> Inherited from Hewan
                    </span>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>