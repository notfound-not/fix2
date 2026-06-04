<?php

namespace App\Models;

use CodeIgniter\Model;

class WishlistModel extends Model
{
    protected $table            = 'wishlist';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['user_id', 'produk_id'];

    public function getUserWishlist($userId)
    {
        return $this->select('wishlist.*, p.name, p.price, p.image, p.badge, p.rating, p.reviewCount, m.nama_merk, k.nama_kategori')
                    ->join('produk p', 'p.id = wishlist.produk_id')
                    ->join('merk m', 'm.id = p.merk_id')
                    ->join('kategori k', 'k.id = p.kategori_id')
                    ->where('wishlist.user_id', $userId)
                    ->findAll();
    }

    public function isWishlisted($userId, $productId)
    {
        return $this->where('user_id', $userId)->where('produk_id', $productId)->countAllResults() > 0;
    }

    public function toggleWishlist($userId, $productId)
    {
        $existing = $this->where('user_id', $userId)->where('produk_id', $productId)->first();
        if ($existing) {
            $this->delete($existing['id']);
            return 'removed';
        } else {
            $this->insert([
                'user_id' => $userId,
                'produk_id' => $productId
            ]);
            return 'added';
        }
    }
}
