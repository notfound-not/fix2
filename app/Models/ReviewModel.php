<?php

namespace App\Models;

use CodeIgniter\Model;

class ReviewModel extends Model
{
    protected $table            = 'rating';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $allowedFields    = ['produk_id', 'user_id', 'rating', 'comment', 'date'];

    public function getProductReviews($productId)
    {
        return $this->select('rating.*, users.fullName, users.email')
                    ->join('users', 'users.id = rating.user_id')
                    ->where('produk_id', $productId)
                    ->orderBy('rating.id', 'DESC')
                    ->findAll();
    }

    public function addReviewAndUpdateStats($productId, $userId, $ratingValue, $comment)
    {
        $this->insert([
            'produk_id' => $productId,
            'user_id'   => $userId,
            'rating'    => $ratingValue,
            'comment'   => $comment,
            'date'      => date('Y-m-d')
        ]);

        // Recalculate rating stats
        $allReviews = $this->where('produk_id', $productId)->findAll();
        $count = count($allReviews);
        $totalRating = 0;
        foreach ($allReviews as $r) {
            $totalRating += $r['rating'];
        }
        $avgRating = $count > 0 ? round($totalRating / $count, 1) : 4.0;

        $db = \Config\Database::connect();
        $db->table('produk')
           ->where('id', $productId)
           ->update([
               'rating' => $avgRating,
               'reviewCount' => $count
           ]);
    }
}
