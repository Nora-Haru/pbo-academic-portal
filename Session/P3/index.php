<?php
// File: PBO/Session/P3/index.php

class AnalyticsReport
{
    private string $campaignName;
    private string $dateRange;

    // Magic method __construct dieksekusi otomatis oleh Zend Engine saat instansiasi (new)
    // Digunakan untuk state initialization dan dependency injection
    public function __construct(string $campaignName, string $dateRange)
    {
        $this->campaignName = $campaignName;
        $this->dateRange = $dateRange;
    }

    // Method fungsional untuk merender output data
    public function generateReport(): void
    {
        echo "Report untuk <strong>{$this->campaignName}</strong> (Periode: {$this->dateRange})...<br>";
    }

    // Magic method __destruct dieksekusi otomatis oleh Garbage Collector (GC)
    // Memicu operasi pembersihan saat End of File (EOF) tercapai atau memori objek kehilangan referensi
    public function __destruct()
    {
        echo "<span style='color: #ef4444;'><i class='fas fa-archive'></i> Report diarsipkan.</span><br>";
    }
}

// Ekstraksi string kode untuk komponen I/O syntax highlighter
$kode_sumber = <<<PHP
class AnalyticsReport
{
    private string \$campaignName;
    private string \$dateRange;

    // 1. Constructor: Automasi Inisialisasi State
    public function __construct(string \$campaignName, string \$dateRange)
    {
        \$this->campaignName = \$campaignName;
        \$this->dateRange = \$dateRange;
    }

    public function generateReport(): void
    {
        echo "Report untuk {\$this->campaignName}...";
    }

    // 2. Destructor: Automasi Dealokasi Memori
    public function __destruct()
    {
        echo "Report diarsipkan.";
    }
}

// 3. Siklus Hidup Objek (Object Lifecycle)
\$report = new AnalyticsReport("Kios Pak Pur 2", "Mei 2026"); // __construct() terpanggil
\$report->generateReport();
echo "Memproses antrean lain di background...";

// __destruct() otomatis dieksekusi oleh PHP saat skrip mencapai EOF (End of File),
// atau saat referensi objek dihapus paksa dari memori menggunakan unset().
unset(\$report); 
PHP;

// Manajemen Output Buffer (Mencegah echo merusak hierarki DOM HTML)
ob_start();
$report = new AnalyticsReport("Kampanye Digital Marketing Kios Pak Pur 2", "01 Mei 2026 - 31 Mei 2026");
$report->generateReport();
echo "<em style='color: #64748b;'>Menjalankan komputasi proses lain di background...</em><br>";
// Dealokasi memori manual untuk memicu __destruct() agar outputnya tertangkap di dalam buffer
unset($report); 
$runtime_output = ob_get_clean();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P3 - Constructor & Destructor</title>
    <link rel="stylesheet" href="../../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-hourglass-start" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 3: Constructor & Destructor
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Object Lifecycle: Executed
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
                <h4>Memahami Siklus Hidup Objek (Magic Methods)</h4>
                <p>Dalam PHP, setiap objek memiliki siklus hidup: lahir, bekerja, lalu mati. Konsep ini dikelola menggunakan fungsi khusus (<em>Magic Methods</em>) yang otomatis tereksekusi tanpa perlu dipanggil secara manual.</p>
                <br>
                <h4>Alur Eksekusi Memori</h4>
                <ul class="explanation-list">
                    <li><strong>Melahirkan Objek (<code>__construct</code>):</strong><br>
                    Fungsi ini otomatis berjalan sesaat setelah perintah <code>ne.w Class()</code> diketik. Analogi: Seperti menyalakan mesin pabrik. Digunakan untuk memasukkan data awal yang dibutuhkan objek (misal: nama kampanye) sebelum ia mulai bekerja.</li>
                    
                    <li><strong>Mematikan Objek (<code>__destruct</code>):</strong><br>
                    Fungsi ini otomatis berjalan paling akhir saat aplikasi selesai dieksekusi (skrip <em>End of File</em>), atau saat objek dihapus dari memori. Analogi: Seperti mematikan mesin pabrik di akhir jam kerja. Sangat krusial digunakan untuk "bersih-bersih", seperti menutup koneksi <em>database</em> agar <em>server</em> tidak memakan banyak RAM.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output</div>

    <section class="card-grid" style="grid-template-columns: 1fr;">
        <div class="data-card" style="border-left-color: #8b5cf6; max-width: 800px; margin: 0 auto;">
            <div class="data-card-title">
                <i class="fas fa-terminal" style="color: #94a3b8; margin-right: 8px;"></i> Console Output Tracer
            </div>
            <div class="data-card-content" style="background-color: #f8fafc; padding: 16px; border-radius: 6px; border: 1px solid var(--border-color); font-family: 'Consolas', monospace; font-size: 0.95rem; line-height: 2;">
                <?= $runtime_output; ?>
            </div>
            <div class="data-card-actions">
                <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f1f5f9; color: #64748b; border-color: #e2e8f0;">
                    <i class="fas fa-check-circle"></i> Eksekusi Selesai
                </span>
            </div>
        </div>
    </section>

</body>
</html>