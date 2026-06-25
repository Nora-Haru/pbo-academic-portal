<?php
// File: PBO/Session/P9/index.php

class Transaksi
{
    // 1. Static Property: Milik class, nilainya dibagi bersama ke seluruh objek
    public static int $totalTransaksi = 0;

    // 2. Constant: Nilai mutlak yang tidak bisa diubah setelah dideklarasikan
    public const PAJAK = 0.11; // Representasi PPN 11%

    // Properti biasa (Milik objek)
    private string $namaBarang;
    private float $nominal;

    public function __construct(string $namaBarang, float $nominal)
    {
        $this->namaBarang = $namaBarang;
        $this->nominal = $nominal;
        
        // Mengakses static property menggunakan self:: dari dalam class
        self::$totalTransaksi++;
    }

    // Method untuk menghitung pajak
    public function hitungPajak(): float
    {
        // Konstanta juga diakses menggunakan self::
        return $this->nominal * self::PAJAK;
    }

    // Method tambahan untuk total harga akhir
    public function getTotalHarga(): float
    {
        return $this->nominal + $this->hitungPajak();
    }

    // Accessor (Getter)
    public function getNamaBarang(): string { return $this->namaBarang; }
    public function getNominal(): float { return $this->nominal; }
}

// Utilitas Format Rupiah
function formatRupiah(float $angka): string {
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Instansiasi minimal 3 objek berbeda (Alokasi memori dinamis)
$transaksi1 = new Transaksi("Laptop Lenovo LOQ 15IAX9E", 12500000);
$transaksi2 = new Transaksi("SSD NVMe M.2 2242 1TB PCIe Gen 4", 1350000);
$transaksi3 = new Transaksi("RAM DDR5 4800Hz 32GB", 1700000);

// Agregasi objek ke dalam array untuk dirender
$daftarTransaksi = [$transaksi1, $transaksi2, $transaksi3];

// Ekstraksi kode krusial untuk edukasi
$kode_sumber = <<<PHP
class Transaksi 
{
    // Static & Constant (Milik Class)
    public static int \$totalTransaksi = 0;
    public const PAJAK = 0.11;

    private float \$nominal; // Milik Object

    public function __construct(float \$nominal) {
        \$this->nominal = \$nominal;
        
        // Memanggil Static Property dengan self::
        self::\$totalTransaksi++;
    }

    public function hitungPajak(): float {
        return \$this->nominal * self::PAJAK;
    }
}

// Memanggil Static Property TANPA membuat instansiasi objek
echo Transaksi::\$totalTransaksi; 
PHP;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>P9 - Static & Constants</title>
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
        .global-card {
            background: linear-gradient(135deg, var(--header-bg) 0%, #1e293b 100%);
            color: white;
            padding: 24px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(15, 23, 42, 0.2);
            margin-bottom: 24px;
        }
        .global-card h3 {
            color: #94a3b8;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 10px;
        }
        .global-card .big-number {
            font-size: 3rem;
            font-weight: 700;
            color: #38bdf8;
            line-height: 1;
            margin-bottom: 5px;
        }
    </style>
</head>
<body class="iframe-body">

    <header class="module-header">
        <h2 style="font-size: 1.25rem; color: var(--header-bg);">
            <i class="fas fa-bolt" style="color: var(--text-muted); margin-right: 8px;"></i> Modul 9: Static Properties & Constants
        </h2>
        <span class="badge" style="background-color: var(--accent-blue); border: none; color: white;">
            Global Scope: Active
        </span>
    </header>

    <div class="split-layout">
        <section class="analysis-panel" style="margin-bottom: 0;">
            <div class="analysis-header">
                <i class="fas fa-microchip"></i> Architectural Overview
            </div>
            <div class="analysis-body" style="flex-direction: column;">
                <div class="code-container">
                    <?php 
                        $highlighted_code = highlight_string("<?php\n" . $kode_sumber, true);
                        echo str_replace('&lt;?php<br />', '', $highlighted_code);
                    ?>
                </div>
                
                <div class="explanation-container">
                    <h4>Membedakan Properti Biasa dan Static</h4>
                    <p>Secara default, setiap objek di OOP memiliki "dompetnya" sendiri. Namun ada kondisi di mana data harus dibagi bersama, tidak bergantung pada objek tunggal.</p>
                    <br>
                    <h4>Bagaimana Alurnya Bekerja?</h4>
                    <ul class="explanation-list">
                        <li><strong>Properti Biasa (Dompet Pribadi):</strong> <code>$nominal</code> adalah milik objek. Nilai transaksi 1 tidak akan tercampur dengan nilai transaksi 2. Pemanggilannya wajib menggunakan <code>$this-></code>.</li>
                        <li><strong>Static Property (Papan Tulis Bersama):</strong> <code>static $totalTransaksi</code> adalah milik <em>Class</em>. Bayangkan ini sebagai papan tulis di ruang kerja. Jika Transaksi 1 mengubah angkanya menjadi '1', Transaksi 2 akan melihat angka '1' tersebut dan menambahkannya menjadi '2'. Dipanggil menggunakan <code>self::</code> dari dalam, atau <code>Transaksi::</code> dari luar.</li>
                        <li><strong>Constant (Peraturan Tetap):</strong> <code>const PAJAK</code> ibarat poster peraturan yang ditempel di dinding. Nilainya global untuk semua orang, namun <strong>tidak bisa diubah</strong> sampai aplikasi dimatikan.</li>
                    </ul>
                </div>
            </div>
        </section>

        <div>
            <div class="global-card">
                <h3><i class="fas fa-chart-line"></i> Total Transaksi Tercatat</h3>
                <div class="big-number"><?= Transaksi::$totalTransaksi; ?></div>
                <div style="font-size: 0.85rem; color: #cbd5e1;">Dipanggil via <code>Transaksi::$totalTransaksi</code></div>
            </div>

            <div class="card-grid" style="grid-template-columns: 1fr;">
                <?php foreach ($daftarTransaksi as $index => $trx): ?>
                    <div class="data-card" style="border-left-color: #10b981;">
                        <div class="data-card-title" style="font-size: 0.95rem; display: flex; justify-content: space-between;">
                            <span><i class="fas fa-shopping-cart" style="color: #94a3b8; margin-right: 8px;"></i> Invoice #00<?= $index + 1; ?></span>
                            <span style="font-size: 0.8rem; background: #f1f5f9; padding: 2px 8px; border-radius: 4px; color: #64748b;">
                                PAJAK: <?= (Transaksi::PAJAK * 100); ?>%
                            </span>
                        </div>
                        <div class="data-card-content">
                            <div class='meta-item'><span class='meta-label'>Item:</span><span class='meta-value'><?= $trx->getNamaBarang(); ?></span></div>
                            <div class='meta-item'><span class='meta-label'>Harga Dasar:</span><span class='meta-value'><?= formatRupiah($trx->getNominal()); ?></span></div>
                            <div class='meta-item'>
                                <span class='meta-label'>PPN (11%):</span>
                                <span class='meta-value' style="color: #ef4444;">+ <?= formatRupiah($trx->hitungPajak()); ?></span>
                            </div>
                            <div class="header-separator"></div>
                            <div class='meta-item'>
                                <span class='meta-label' style="color: var(--header-bg);">Total Bayar:</span>
                                <span class='meta-value' style="color: var(--accent-blue); font-size: 1.1rem;"><?= formatRupiah($trx->getTotalHarga()); ?></span>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

</body>
</html>