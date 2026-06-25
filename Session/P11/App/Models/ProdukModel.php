<?php
// Mendefinisikan identitas alamat class ini berada
namespace App\Models;

class ProdukModel
{
    public function getDaftarProduk(): array
    {
        // Simulasi data yang ditarik dari Database
        return [
            ['nama' => 'Laptop ThinkPad T14', 'kategori' => 'Komputer', 'harga' => 18500000],
            ['nama' => 'Mechanical Keyboard', 'kategori' => 'Aksesoris', 'harga' => 1250000],
            ['nama' => 'Monitor 4K 27 Inch', 'kategori' => 'Periferal', 'harga' => 4500000]
        ];
    }
}