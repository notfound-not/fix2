<?php

namespace App\Controllers;

use App\Models\WishlistModel;
use App\Models\ReviewModel;

class Profile extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->has('user')) {
            return redirect()->to('/auth')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userId = $session->get('user')['id'];
        
        $wishlistModel = new WishlistModel();
        $reviewModel = new ReviewModel();

        $data['title'] = 'Profil Saya | Bandung Computer';
        $data['active_menu'] = 'profil';
        $data['user'] = $session->get('user');

        // Wishlists
        $data['wishlisted_products'] = $wishlistModel->getUserWishlist($userId);
        
        // Dynamic activity stats
        $db = \Config\Database::connect();
        
        // Review list
        $data['my_reviews'] = $reviewModel->select('rating.*, p.name as product_name, p.image as product_image')
                                          ->join('produk p', 'p.id = rating.produk_id')
                                          ->where('user_id', $userId)
                                          ->orderBy('rating.id', 'DESC')
                                          ->findAll();

        return view('layout/header', $data)
             . view('profil', $data)
             . view('layout/footer');
    }
}
