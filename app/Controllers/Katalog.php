<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Katalog extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        
        $selectedCategory = $this->request->getVar('kategori') ?? 'Semua';
        $selectedBrand = $this->request->getVar('merk') ?? 'Semua';
        $searchQuery = $this->request->getVar('search') ?? '';
        $minPrice = $this->request->getVar('min_price') ?? 0;
        $maxPrice = $this->request->getVar('max_price') ?? 35000000;
        $sortBy = $this->request->getVar('sort') ?? 'rating';

        $data['title'] = 'Katalog Produk | Bandung Computer Banjarmasin';
        $data['active_menu'] = 'katalog';
        
        // Pass selections to view
        $data['selectedCategory'] = $selectedCategory;
        $data['selectedBrand'] = $selectedBrand;
        $data['searchQuery'] = $searchQuery;
        $data['minPrice'] = $minPrice;
        $data['maxPrice'] = $maxPrice;
        $data['sortBy'] = $sortBy;
        
        // Filter products with parameters
        $data['products'] = $productModel->getProductsWithDetails(
            $selectedCategory, 
            $selectedBrand, 
            $searchQuery,
            $minPrice,
            $maxPrice,
            $sortBy
        );
        
        // Load filter metadata
        $data['categories'] = ['Semua', 'Laptop', 'Printer', 'Aksesoris'];
        $data['brands'] = ['Semua', 'ASUS', 'Lenovo', 'HP', 'Acer', 'Dell', 'MSI', 'Epson', 'Canon', 'Logitech', 'Rexus'];

        return view('layout/header', $data)
             . view('katalog', $data)
             . view('layout/footer');
    }
}
