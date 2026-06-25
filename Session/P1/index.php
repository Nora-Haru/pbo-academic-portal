<?php
// File: PBO/Session/P1/index.php

// Deklarasi Kelas (Dialokasikan sebelum session_start untuk kelancaran deserialisasi objek)
class Mahasiswa
{
    public string $nama;
    public string $nim;
    public string $prodi;

    public function __construct(string $nama, string $nim, string $prodi)
    {
        $this->nama = $nama;
        $this->nim = $nim;
        $this->prodi = $prodi;
    }

    public function getDataMahasiswa(): string
    {
        return "<div class='meta-item'><span class='meta-label'>Nama:</span><span class='meta-value'>{$this->nama}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>NIM:</span><span class='meta-value'>{$this->nim}</span></div>" .
               "<div class='meta-item'><span class='meta-label'>Prodi:</span><span class='meta-value'>{$this->prodi}</span></div>";
    }
}

// Inisialisasi Sesi dan Routing Backend
session_start();

if (!isset($_SESSION['data_mahasiswa'])) {
    $_SESSION['data_mahasiswa'] = [
        new Mahasiswa("Nur Falah Ramadan", "2483207058", "Pendidikan Informatika"),
        new Mahasiswa("Budi Santoso", "2483207099", "Pendidikan Bahasa Inggris"),
        new Mahasiswa("Siti Aminah", "2483207100", "Pendidikan Matematika"),
        new Mahasiswa("Agus Setiawan", "2483207101", "Pendidikan Jasmani"),
        new Mahasiswa("Rina Melati", "2483207102", "Pendidikan Guru Sekolah Dasar")
    ];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['tambah'])) {
    $_SESSION['data_mahasiswa'][] = new Mahasiswa($_POST['nama'], $_POST['nim'], $_POST['prodi']);
    header("Location: index.php");
    exit;
}

if (isset($_GET['reset'])) {
    session_destroy();
    header("Location: index.php");
    exit;
}

if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    if (isset($_SESSION['data_mahasiswa'][$id])) {
        unset($_SESSION['data_mahasiswa'][$id]);
        $_SESSION['data_mahasiswa'] = array_values($_SESSION['data_mahasiswa']);
    }
    header("Location: index.php");
    exit;
}

$list_mahasiswa = $_SESSION['data_mahasiswa'];

// Ekstraksi string skrip untuk komponen syntax highlighter antarmuka
$kode_sumber = <<<PHP
// 1. Deklarasi Class (Blueprint/Cetakan)
class Mahasiswa
{
    // 2. Properti (Variabel penyimpan karakteristik)
    public string \$nama;
    public string \$nim;
    public string \$prodi;

    // 3. Method (Fungsi yang mengatur perilaku objek)
    public function __construct(string \$nama, string \$nim, string \$prodi)
    {
        \$this->nama = \$nama;
        \$this->nim = \$nim;
        \$this->prodi = \$prodi;
    }
}

// 4. Instansiasi (Membuat Wujud Objek Nyata dari Cetakan)
\$mhs1 = new Mahasiswa("Nur Falah", "2483...", "Informatika");
\$mhs2 = new Mahasiswa("Budi", "2483...", "Bahasa Inggris");
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P1 - Class & Object</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-cube" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 1: Class & Object
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Runtime Data: <?= count($list_mahasiswa); ?> Objects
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
                <h4>Memahami Konsep Class & Object</h4>
                <p>Dalam Pemrograman Berorientasi Objek (OOP), hubungan antara <em>Class</em> dan <em>Object</em> mirip seperti <strong>Denah Rumah (Blueprint)</strong> dan <strong>Rumah Fisik</strong> yang dibangun dari denah tersebut.</p>
                <br>
                <h4>Bagaimana Alurnya Bekerja?</h4>
                <ul class="explanation-list">
                    <li><strong>Class (Denah):</strong> <code>class Mahasiswa</code> hanyalah sebuah rancangan. Ia mendefinisikan bahwa setiap mahasiswa harus memiliki nama, NIM, dan prodi. Namun, denah ini sendiri belum memiliki wujud nyata atau mengonsumsi memori yang signifikan.</li>
                    <li><strong>Object (Rumah Fisik):</strong> Sintaks <code>new Mahasiswa(...)</code> adalah proses pembangunan (instansiasi). Hasilnya adalah objek nyata (seperti <code>$mhs1</code>) yang menempati memori komputer dan memiliki data spesifik miliknya sendiri. Anda bisa membangun ribuan rumah (objek) yang berbeda-beda hanya dari satu denah (class) yang sama.</li>
                    <li><strong>Properti & Method:</strong> Properti (<code>$nama</code>) adalah letak dimana data disimpan, sedangkan Method (<code>__construct</code>) adalah fungsi aksi yang bisa dilakukan oleh objek tersebut saat beroperasi di dalam memori.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Environment</div>

    <section class="action-panel">
        <form action="index.php" method="POST" class="form-grid">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" required placeholder="Instansiasi nama...">
            </div>
            <div class="form-group">
                <label>NIM</label>
                <input type="number" name="nim" required placeholder="Instansiasi NIM...">
            </div>
            <div class="form-group">
                <label>Program Studi</label>
                <select name="prodi" required>
                    <option value="" disabled selected>-- Alokasi Prodi --</option>
                    <option value="Pendidikan Informatika">Pendidikan Informatika</option>
                    <option value="Pendidikan Bahasa Inggris">Pendidikan Bahasa Inggris</option>
                    <option value="Pendidikan Matematika">Pendidikan Matematika</option>
                    <option value="Pendidikan Guru Sekolah Dasar (PGSD)">Pendidikan Guru Sekolah Dasar (PGSD)</option>
                    <option value="Pendidikan Jasmani">Pendidikan Jasmani</option>
                </select>
            </div>
            <div class="btn-group">
                <button type="submit" name="tambah" class="btn-action btn-submit">
                    <i class="fas fa-plus"></i> Execute
                </button>
                <a href="index.php?reset=true" class="btn-action btn-reset" onclick="return confirm('Purge data session dari memori?');">
                    <i class="fas fa-sync"></i> Flush
                </a>
            </div>
        </form>
    </section>

    <section class="card-grid">
        <?php foreach ($list_mahasiswa as $index => $mhs): ?>
            <?php $warna_border = ($index % 2 == 0) ? '#306bca' : '#0fac78'; ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title">Instance #<?= sprintf("%02d", $index + 1); ?></div>
                <div class="data-card-content">
                    <?= $mhs->getDataMahasiswa(); ?>
                </div>
                <div class="data-card-actions">
                    <a href="index.php?hapus=<?= $index; ?>" class="btn-delete-sm" onclick="return confirm('Dealokasi pointer untuk objek <?= $mhs->nama; ?>?');">
                        <i class="fas fa-trash"></i> Destroy
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </section>
</body>
</html>