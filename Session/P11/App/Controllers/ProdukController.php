<?php
// Mendefinisikan identitas alamat class ini berada
namespace App\Controllers;

// Memanggil class dari "alamat" lain agar bisa digunakan di sini
use App\Models\ProdukModel;

class ProdukController
{
    public function tampilkanProduk(): array
    {
        // Instansiasi object Model
        $model = new ProdukModel();
        
        // Meminta data dari Model dan mengembalikannya ke index.php
        return $model->getDaftarProduk();
    }
}