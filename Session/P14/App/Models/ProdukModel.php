<?php
namespace App\Models;

class ProdukModel 
{
    // Simulasi database produk
    private array $dataProduk = [
        ["id" => "PRD-001", "nama" => "Aplikasi Kasir Berbasis Web", "kategori" => "Software", "harga" => 2500000],
        ["id" => "PRD-002", "nama" => "Template UI/UX Toko Online", "kategori" => "Design Asset", "harga" => 450000],
        ["id" => "PRD-003", "nama" => "Modul API Payment Gateway", "kategori" => "Plugin", "harga" => 850000]
    ];

    public function getAllProduk(): array 
    {
        return $this->dataProduk;
    }
}