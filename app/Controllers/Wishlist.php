<?php

namespace App\Controllers;

use App\Models\WishlistModel;

class Wishlist extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->has('user')) {
            return redirect()->to('/auth')->with('info', 'Silakan login terlebih dahulu untuk mengakses wishlist.');
        }

        $wishlistModel = new WishlistModel();
        
        $data['title'] = 'Wishlist Saya | Bandung Computer';
        $data['active_menu'] = 'wishlist';
        $data['wishlisted_products'] = $wishlistModel->getUserWishlist($session->get('user')['id']);

        return view('layout/header', $data)
             . view('wishlist', $data)
             . view('layout/footer');
    }

    public function toggle($productId)
    {
        $session = session();
        if (!$session->has('user')) {
            // Kita bisa redirect atau response JSON
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Silakan login terlebih dahulu.']);
            }
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userId = $session->get('user')['id'];
        $wishlistModel = new WishlistModel();
        
        $result = $wishlistModel->toggleWishlist($userId, $productId);

        // Log Aktivitas Wishlist
        $db = \Config\Database::connect();
        $db->table('produk_log')->insert([
            'produk_id' => $productId,
            'aktivitas' => $result === 'added' ? 'wishlist_add' : 'wishlist_remove',
            'user_id'   => $userId
        ]);

        if ($this->request->isAJAX()) {
            return $this->response->setJSON(['status' => 'success', 'action' => $result]);
        }

        $message = $result === 'added' ? 'Produk berhasil ditambahkan ke Favorit!' : 'Produk dihapus dari Favorit!';
        return redirect()->back()->with('success', $message);
    }
}
