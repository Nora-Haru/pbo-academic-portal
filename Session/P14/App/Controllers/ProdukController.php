<?php
namespace App\Controllers;

use App\Models\ProdukModel;

class ProdukController 
{
    public function index(): array 
    {
        // Controller memanggil Model
        $model = new ProdukModel();
        
        // Controller mengambil data dari Model dan mengembalikannya ke pemanggil (View)
        return $model->getAllProduk();
    }
}