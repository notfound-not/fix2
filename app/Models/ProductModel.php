<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table            = 'produk';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = [
        'name', 'merk_id', 'kategori_id', 'price', 'badge', 
        'rating', 'reviewCount', 'image', 'description', 
        'isFeatured', 'specs_processor', 'specs_ram', 
        'specs_storage', 'specs_vga', 'specs_others'
    ];

    // Get all products with joined category and brand name, with price range and sorting
    public function getProductsWithDetails($kategori = null, $merk = null, $search = null, $minPrice = null, $maxPrice = null, $sortBy = null)
    {
        $builder = $this->db->table('produk p');
        $builder->select('p.*, k.nama_kategori, m.nama_merk');
        $builder->join('kategori k', 'k.id = p.kategori_id');
        $builder->join('merk m', 'm.id = p.merk_id');

        if ($kategori && $kategori !== 'Semua') {
            $builder->where('k.nama_kategori', $kategori);
        }

        if ($merk && $merk !== 'Semua') {
            $builder->where('m.nama_merk', $merk);
        }

        if ($search) {
            $builder->groupStart()
                    ->like('p.name', $search)
                    ->orLike('p.description', $search)
                    ->orLike('m.nama_merk', $search)
                    ->orLike('k.nama_kategori', $search)
                    ->groupEnd();
        }

        // Price range filtering
        if ($minPrice !== null && $minPrice !== '') {
            $builder->where('p.price >=', (float)$minPrice);
        }
        if ($maxPrice !== null && $maxPrice !== '') {
            $builder->where('p.price <=', (float)$maxPrice);
        }

        // Sorting options matching the screenshot exactly
        if ($sortBy === 'rating') {
            $builder->orderBy('p.rating', 'DESC');
            $builder->orderBy('p.reviewCount', 'DESC');
        } elseif ($sortBy === 'harga_asc') {
            $builder->orderBy('p.price', 'ASC');
        } elseif ($sortBy === 'harga_desc') {
            $builder->orderBy('p.price', 'DESC');
        } elseif ($sortBy === 'nama_asc') {
            $builder->orderBy('p.name', 'ASC');
        } else {
            // Default sort: highest rating
            $builder->orderBy('p.rating', 'DESC');
            $builder->orderBy('p.reviewCount', 'DESC');
        }

        return $builder->get()->getResultArray();
    }

    public function getFeaturedProducts()
    {
        return $this->select('produk.*, kategori.nama_kategori, merk.nama_merk')
                    ->join('kategori', 'kategori.id = produk.kategori_id')
                    ->join('merk', 'merk.id = produk.merk_id')
                    ->where('isFeatured', 1)
                    ->findAll();
    }

    public function getProductById($id)
    {
        return $this->select('produk.*, kategori.nama_kategori, merk.nama_merk')
                    ->join('kategori', 'kategori.id = produk.kategori_id')
                    ->join('merk', 'merk.id = produk.merk_id')
                    ->where('produk.id', $id)
                    ->first();
    }
}
