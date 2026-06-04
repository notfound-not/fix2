<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        
        $data['title'] = 'Home | Bandung Computer Banjarmasin';
        $data['active_menu'] = 'home';
        
        // Fetch featured products
        $data['featured_products'] = $productModel->getFeaturedProducts();
        
        // Fetch all products to display on slider or lists
        $data['products'] = $productModel->select('produk.*, kategori.nama_kategori, merk.nama_merk')
                                         ->join('kategori', 'kategori.id = produk.kategori_id')
                                         ->join('merk', 'merk.id = produk.merk_id')
                                         ->findAll();
                                         
        // Load static brands
        $data['brands'] = ['ASUS', 'Lenovo', 'HP', 'Acer', 'Dell', 'MSI', 'Epson', 'Canon', 'Logitech', 'Rexus'];

        return view('layout/header', $data)
             . view('welcome', $data)
             . view('layout/footer');
    }
}
