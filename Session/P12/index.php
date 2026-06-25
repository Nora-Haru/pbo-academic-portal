<?php
// File: PBO/Session/P12/index.php

class PembayaranOnline
{
    private float $saldo;

    public function __construct(float $saldoAwal)
    {
        $this->saldo = $saldoAwal;
    }

    public function getSaldo(): float
    {
        return $this->saldo;
    }

    // Method pemrosesan dengan potensi Exception
    public function prosesPembayaran(float $jumlahBayar, string $namaItem): array
    {
        // Kondisi pemicu error (Throw)
        if ($jumlahBayar > $this->saldo) {
            throw new Exception("Saldo tidak mencukupi untuk pembayaran <strong>{$namaItem}</strong>.");
        }

        // Jika lolos dari throw, eksekusi pemotongan saldo berjalan normal
        $this->saldo -= $jumlahBayar;
        
        return [
            'status' => 'success',
            'pesan' => "Pembayaran <strong>{$namaItem}</strong> berhasil diproses.",
            'potongan' => $jumlahBayar,
            'sisa_saldo' => $this->saldo
        ];
    }
}

// Utilitas format uang
function formatRupiah(float $angka): string {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// 1. Inisialisasi Objek Dompet Digital dengan Saldo Rp 500.000
$dompet = new PembayaranOnline(500000);
$logTransaksi = [];

// 2. Simulasi Transaksi 1: Berhasil (Tagihan Rp 150.000)
try {
    $hasil1 = $dompet->prosesPembayaran(150000, "Tagihan Internet Bulanan");
    $logTransaksi[] = $hasil1;
} catch (Exception $e) {
    $logTransaksi[] = [
        'status' => 'error',
        'pesan' => $e->getMessage()
    ];
}

// 3. Simulasi Transaksi 2: Gagal / Exception (Tagihan Rp 450.000, sisa saldo tinggal Rp 350.000)
try {
    $hasil2 = $dompet->prosesPembayaran(450000, "Cicilan Laptop");
    $logTransaksi[] = $hasil2;
} catch (Exception $e) {
    // Menangkap exception dan mengemasnya ke dalam array log tanpa menghentikan aplikasi
    $logTransaksi[] = [
        'status' => 'error',
        'pesan' => $e->getMessage()
    ];
}

// Ekstraksi kode krusial untuk Syntax Highlighter
$kode_sumber = <<<PHP
class PembayaranOnline 
{
    private float \$saldo = 500000;

    public function prosesPembayaran(float \$jumlah) 
    {
        // 1. Melempar (Throw) Error secara paksa jika syarat tidak terpenuhi
        if (\$jumlah > \$this->saldo) {
            throw new Exception("Saldo tidak mencukupi!");
        }
        
        \$this->saldo -= \$jumlah;
        return "Pembayaran berhasil.";
    }
}

\$dompet = new PembayaranOnline();

// 2. Menjaga area rawan error (Try)
try {
    echo \$dompet->prosesPembayaran(1000000); // <- Saldo kurang, memicu error!
    
// 3. Menangkap Error (Catch) agar program tidak crash
} catch (Exception \$e) {
    echo "Terjadi Kesalahan: " . \$e->getMessage(); 
}
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P12 - Exception Handling</title>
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
            <i class="fas fa-exclamation-triangle" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 12: Exception Handling
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Error Control: Active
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
                <h4>Memahami Alur Exception</h4>
                <p>Exception adalah mekanisme untuk menangani kesalahan secara terstruktur. Tujuannya agar aplikasi lebih stabil dan profesional, sehingga program tidak langsung berhenti atau *crash* dan menampilkan kode *error* merah di layar pengguna ketika ada masalah seperti input tidak valid atau koneksi database gagal.</p>
                <br>
                <h4>Tiga Aktor Utama (Try, Catch, Throw)</h4>
                <ul class="explanation-list">
                    <li><strong>Try (Area Uji Coba):</strong> Kode yang berpotensi menimbulkan kesalahan diletakkan di dalam blok <code>try</code>. Kita menyuruh PHP: *"Coba jalankan kode pembayaran ini, tapi waspada ya."*</li>
                    <li><strong>Throw (Pelempar Bom):</strong> Jika terjadi kondisi yang tidak sesuai, kita dapat menggunakan keyword <code>throw</code> untuk melempar objek <code>Exception</code>. Jika saldo kurang, sistem akan melempar pesan *error* dan langsung menghentikan baris kode di bawahnya.</li>
                    <li><strong>Catch (Penjinak Bom):</strong> Blok <code>catch</code> digunakan untuk menangkap dan menangani exception tersebut. Ia bertugas meredam *error* yang dilempar dari <code>try</code> dan menampilkan pesan yang lebih aman kepada pengguna.</li>
                </ul>
            </div>
        </div>
    </section>

    <div class="section-divider">Runtime Execution Output (Transaction Log)</div>

    <div style="background-color: #f8fafc; border: 1px dashed var(--border-color); padding: 15px; border-radius: 8px; text-align: center; margin-bottom: 24px; color: var(--text-main);">
        <i class="fas fa-wallet" style="color: var(--accent-blue); margin-right: 8px;"></i> Total Saldo Dompet Digital: <strong>Rp 500.000</strong>
    </div>

    <section class="card-grid">
        <?php foreach ($logTransaksi as $index => $log): ?>
            <?php 
                // Dinamika UI: Hijau untuk sukses, Merah untuk gagal (Exception)
                $isSuccess = $log['status'] === 'success';
                $warna_border = $isSuccess ? '#10b981' : '#ef4444'; 
                $icon = $isSuccess ? 'fa-check-circle' : 'fa-times-circle';
                $badge_bg = $isSuccess ? '#d1fae5' : '#fee2e2';
                $badge_color = $isSuccess ? '#059669' : '#b91c1c';
            ?>
            <div class="data-card" style="border-left-color: <?= $warna_border; ?>;">
                <div class="data-card-title" style="display: flex; justify-content: space-between; align-items: center;">
                    <span><i class="fas fa-receipt" style="color: #94a3b8; margin-right: 8px;"></i> Transaksi #0<?= $index + 1; ?></span>
                    <span style="font-size: 0.75rem; font-weight: 700; background-color: <?= $badge_bg; ?>; color: <?= $badge_color; ?>; padding: 4px 10px; border-radius: 9999px;">
                        <i class="fas <?= $icon; ?>"></i> <?= strtoupper($log['status']); ?>
                    </span>
                </div>
                
                <div class="data-card-content">
                    <p style="font-size: 0.95rem; line-height: 1.5; color: var(--text-main);">
                        <?= $log['pesan']; ?>
                    </p>
                    
                    <?php if ($isSuccess): ?>
                        <div class="header-separator"></div>
                        <div class='meta-item'>
                            <span class='meta-label'>Potongan:</span>
                            <span class='meta-value' style="color: #ef4444;">- <?= formatRupiah($log['potongan']); ?></span>
                        </div>
                        <div class='meta-item'>
                            <span class='meta-label'>Sisa Saldo:</span>
                            <span class='meta-value' style="color: var(--accent-blue); font-weight: 700;"><?= formatRupiah($log['sisa_saldo']); ?></span>
                        </div>
                    <?php endif; ?>
                </div>
                
                <div class="data-card-actions">
                    <?php if ($isSuccess): ?>
                        <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #f0fdf4; color: #15803d; border-color: #bbf7d0;">
                            Executed Normally
                        </span>
                    <?php else: ?>
                        <span class="btn-delete-sm" style="pointer-events: none; opacity: 0.8; cursor: default; background-color: #fef2f2; color: #b91c1c; border-color: #fca5a5;">
                            Caught by Exception
                        </span>
                    <?php endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </section>

</body>
</html>