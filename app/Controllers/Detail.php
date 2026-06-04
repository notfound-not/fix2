<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ReviewModel;

class Detail extends BaseController
{
    public function index($id = null)
    {
        if (!$id) {
            return redirect()->to('/katalog');
        }

        $productModel = new ProductModel();
        $reviewModel = new ReviewModel();

        $product = $productModel->getProductById($id);
        if (!$product) {
            return redirect()->to('/katalog')->with('error', 'Produk tidak ditemukan');
        }

        // Log Aktivitas View
        $session = session();
        $userId = $session->has('user') ? $session->get('user')['id'] : null;
        
        $db = \Config\Database::connect();
        $db->table('produk_log')->insert([
            'produk_id' => $id,
            'aktivitas' => 'view',
            'user_id'   => $userId
        ]);

        $data['title'] = $product['name'] . ' | Bandung Computer';
        $data['active_menu'] = 'katalog';
        $data['product'] = $product;
        
        // Fetch product reviews
        $data['reviews'] = $reviewModel->getProductReviews($id);
        
        // Wishlist state check
        $data['isWishlisted'] = false;
        if ($session->has('user')) {
            $wishlistModel = new \App\Models\WishlistModel();
            $data['isWishlisted'] = $wishlistModel->isWishlisted($session->get('user')['id'], $id);
        }

        // Fetch related products (same category)
        $data['related_products'] = $productModel->select('produk.*, kategori.nama_kategori, merk.nama_merk')
                                                 ->join('kategori', 'kategori.id = produk.kategori_id')
                                                 ->join('merk', 'merk.id = produk.merk_id')
                                                 ->where('kategori_id', $product['kategori_id'])
                                                 ->where('produk.id !=', $id)
                                                 ->limit(4)
                                                 ->findAll();

        return view('layout/header', $data)
             . view('detail', $data)
             . view('layout/footer');
    }

    public function add_review($id)
    {
        $session = session();
        if (!$session->has('user')) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userId = $session->get('user')['id'];
        $ratingValue = $this->request->getPost('rating') ?? 5;
        $comment = $this->request->getPost('comment') ?? '';

        if (empty($comment)) {
            return redirect()->back()->with('error', 'Komentar ulasan wajib diisi.');
        }

        $reviewModel = new ReviewModel();
        $reviewModel->addReviewAndUpdateStats($id, $userId, $ratingValue, $comment);

        // Log Aktivitas Review
        $db = \Config\Database::connect();
        $db->table('produk_log')->insert([
            'produk_id' => $id,
            'aktivitas' => 'review_add',
            'user_id'   => $userId
        ]);

        return redirect()->to('/detail/' . $id)->with('success', 'Ulasan berhasil ditambahkan!');
    }
}
