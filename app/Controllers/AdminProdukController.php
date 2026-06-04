<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\MerkModel;
use App\Models\KategoriModel;

/**
 * AdminProdukController — CRUD Produk, Merk, Kategori
 * Diadaptasi dari AdminProductController Project 1 ke Project 2.
 *
 * Perubahan nama:
 *  - products   → produk
 *  - brands     → merk      (kolom: nama_merk)
 *  - categories → kategori  (kolom: nama_kategori)
 *  - brand_id   → merk_id
 *  - category_id→ kategori_id
 *  - brand/category slug dihapus (tidak ada di project 2)
 *  - stock      → tidak ada di project 2
 */
class AdminProdukController extends BaseController
{
    protected ProdukModel   $produkModel;
    protected MerkModel     $merkModel;
    protected KategoriModel $kategoriModel;

    public function __construct()
    {
        $this->produkModel   = new ProdukModel();
        $this->merkModel     = new MerkModel();
        $this->kategoriModel = new KategoriModel();
    }

    // ──────────────────────────────────────────────
    // PRODUK — INDEX
    // ──────────────────────────────────────────────
    public function index()
    {
        $merkId     = $this->request->getGet('merk');
        $kategoriId = $this->request->getGet('kategori');
        $search     = $this->request->getGet('search');

        $products = $this->produkModel->getAllWithRelations($merkId, $kategoriId, $search);
        $merks     = $this->merkModel->orderBy('nama_merk')->findAll();
        $kategoris = $this->kategoriModel->orderBy('nama_kategori')->findAll();

        // Hitung jumlah produk per merk (untuk sidebar)
        $merkCountMap = [];
        foreach ($products as $p) {
            $merkCountMap[$p['merk_id']] = ($merkCountMap[$p['merk_id']] ?? 0) + 1;
        }

        return view('admin/products/index', compact(
            'products', 'merks', 'kategoris', 'merkCountMap',
            'merkId', 'kategoriId', 'search'
        ));
    }

    // ──────────────────────────────────────────────
    // PRODUK — FORM TAMBAH
    // ──────────────────────────────────────────────
    public function create()
    {
        $merks     = $this->merkModel->orderBy('nama_merk')->findAll();
        $kategoris = $this->kategoriModel->orderBy('nama_kategori')->findAll();

        return view('admin/products/form', compact('merks', 'kategoris'));
    }

    // ──────────────────────────────────────────────
    // PRODUK — SIMPAN BARU
    // ──────────────────────────────────────────────
    public function store()
    {
        $specsOthers = [];
        $display = $this->request->getPost('display');
        $os      = $this->request->getPost('os');
        $weight  = $this->request->getPost('weight');
        if ($display) $specsOthers['display'] = $display;
        if ($os)      $specsOthers['os']      = $os;
        if ($weight)  $specsOthers['weight']  = $weight;

        $data = [
            'name'            => $this->request->getPost('name'),
            'merk_id'         => (int)$this->request->getPost('merk_id'),
            'kategori_id'     => (int)$this->request->getPost('kategori_id'),
            'price'           => (float)$this->request->getPost('price'),
            'badge'           => $this->request->getPost('badge') ?: null,
            'isFeatured'      => $this->request->getPost('isFeatured') ? 1 : 0,
            'image'           => $this->request->getPost('image_url') ?: 'https://via.placeholder.com/600x400',
            'description'     => $this->request->getPost('description'),
            'specs_processor' => $this->request->getPost('processor') ?: null,
            'specs_ram'       => $this->request->getPost('ram') ?: null,
            'specs_storage'   => $this->request->getPost('storage') ?: null,
            'specs_vga'       => $this->request->getPost('vga') ?: null,
            'specs_others'    => !empty($specsOthers) ? json_encode($specsOthers) : null,
        ];

        $this->produkModel->insert($data);
        return redirect()->to(base_url('admin/produk'))->with('success', 'Produk berhasil ditambahkan.');
    }

    // ──────────────────────────────────────────────
    // PRODUK — FORM EDIT
    // ──────────────────────────────────────────────
    public function edit($id)
    {
        $product   = $this->produkModel->getWithRelations($id);
        $merks     = $this->merkModel->orderBy('nama_merk')->findAll();
        $kategoris = $this->kategoriModel->orderBy('nama_kategori')->findAll();

        if (!$product) {
            return redirect()->to(base_url('admin/produk'))->with('error', 'Produk tidak ditemukan.');
        }

        // Parse specs_others untuk form
        $specsOthers = json_decode($product['specs_others'] ?? '{}', true) ?? [];

        return view('admin/products/form', compact('product', 'merks', 'kategoris', 'specsOthers'));
    }

    // ──────────────────────────────────────────────
    // PRODUK — UPDATE
    // ──────────────────────────────────────────────
    public function update($id)
    {
        $specsOthers = [];
        $display = $this->request->getPost('display');
        $os      = $this->request->getPost('os');
        $weight  = $this->request->getPost('weight');
        if ($display) $specsOthers['display'] = $display;
        if ($os)      $specsOthers['os']      = $os;
        if ($weight)  $specsOthers['weight']  = $weight;

        $data = [
            'name'            => $this->request->getPost('name'),
            'merk_id'         => (int)$this->request->getPost('merk_id'),
            'kategori_id'     => (int)$this->request->getPost('kategori_id'),
            'price'           => (float)$this->request->getPost('price'),
            'badge'           => $this->request->getPost('badge') ?: null,
            'isFeatured'      => $this->request->getPost('isFeatured') ? 1 : 0,
            'image'           => $this->request->getPost('image_url') ?: 'https://via.placeholder.com/600x400',
            'description'     => $this->request->getPost('description'),
            'specs_processor' => $this->request->getPost('processor') ?: null,
            'specs_ram'       => $this->request->getPost('ram') ?: null,
            'specs_storage'   => $this->request->getPost('storage') ?: null,
            'specs_vga'       => $this->request->getPost('vga') ?: null,
            'specs_others'    => !empty($specsOthers) ? json_encode($specsOthers) : null,
        ];

        $this->produkModel->update($id, $data);
        return redirect()->to(base_url('admin/produk'))->with('success', 'Produk berhasil diperbarui.');
    }

    // ──────────────────────────────────────────────
    // PRODUK — HAPUS
    // ──────────────────────────────────────────────
    public function delete($id)
    {
        $this->produkModel->delete($id);
        return redirect()->to(base_url('admin/produk'))->with('success', 'Produk berhasil dihapus.');
    }

    // ══════════════════════════════════════════════
    // MERK (setara Brands di Project 1)
    // ══════════════════════════════════════════════

    public function merks()
    {
        $merks = $this->merkModel->orderBy('nama_merk')->findAll();

        // Hitung jumlah produk per merk
        $db = \Config\Database::connect();
        $counts = $db->query("
            SELECT merk_id, COUNT(*) AS total FROM produk GROUP BY merk_id
        ")->getResultArray();
        $countMap = array_column($counts, 'total', 'merk_id');

        return view('admin/brands/index', compact('merks', 'countMap'));
    }

    public function merkStore()
    {
        $this->merkModel->insert([
            'nama_merk' => $this->request->getPost('name'),
        ]);
        return redirect()->to(base_url('admin/merk'))->with('success', 'Merk berhasil ditambahkan.');
    }

    public function merkUpdate($id)
    {
        $this->merkModel->update($id, [
            'nama_merk' => $this->request->getPost('name'),
        ]);
        return redirect()->to(base_url('admin/merk'))->with('success', 'Merk berhasil diperbarui.');
    }

    public function merkDelete($id)
    {
        $this->merkModel->delete($id);
        return redirect()->to(base_url('admin/merk'))->with('success', 'Merk berhasil dihapus.');
    }

    // ══════════════════════════════════════════════
    // KATEGORI (setara Categories di Project 1)
    // ══════════════════════════════════════════════

    public function kategoris()
    {
        $kategoris = $this->kategoriModel->orderBy('nama_kategori')->findAll();

        $db = \Config\Database::connect();
        $counts = $db->query("
            SELECT kategori_id, COUNT(*) AS total FROM produk GROUP BY kategori_id
        ")->getResultArray();
        $countMap = array_column($counts, 'total', 'kategori_id');

        return view('admin/categories/index', compact('kategoris', 'countMap'));
    }

    public function kategoriStore()
    {
        $this->kategoriModel->insert([
            'nama_kategori' => $this->request->getPost('name'),
        ]);
        return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function kategoriUpdate($id)
    {
        $this->kategoriModel->update($id, [
            'nama_kategori' => $this->request->getPost('name'),
        ]);
        return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil diperbarui.');
    }

    public function kategoriDelete($id)
    {
        $this->kategoriModel->delete($id);
        return redirect()->to(base_url('admin/kategori'))->with('success', 'Kategori berhasil dihapus.');
    }
}
