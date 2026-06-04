<?php

namespace App\Controllers;

use App\Models\ProdukModel;
use App\Models\MerkModel;
use App\Models\KategoriModel;
use App\Models\RatingModel;
use App\Models\UserModel;
use App\Models\WishlistModel;

/**
 * AdminController — Dashboard & Laporan
 * Diadaptasi dari Project 1 (bandung_computer) ke Project 2 (bandung_computer2).
 *
 * Perbedaan utama yang sudah disesuaikan:
 *  - products       → produk
 *  - brands         → merk  (kolom: nama_merk)
 *  - categories     → kategori (kolom: nama_kategori)
 *  - reviews        → rating
 *  - wishlists      → wishlist  (FK: produk_id)
 *  - full_name      → fullName
 *  - brand/category → FK integer (merk_id, kategori_id)
 *  - Tidak ada kolom stock di project 2
 *  - Tabel tambahan: produk_log
 */
class AdminController extends BaseController
{
    // ──────────────────────────────────────────────
    // DASHBOARD UTAMA
    // ──────────────────────────────────────────────
    public function index()
    {
        $db = \Config\Database::connect();

        // ── KPI Cards ──
        $totalProducts  = $db->table('produk')->countAllResults();
        $totalUsers     = $db->table('users')->countAllResults();
        $totalReviews   = $db->table('rating')->countAllResults();
        $totalWishlists = $db->table('wishlist')->countAllResults();
        $avgRating      = round(
            $db->table('rating')->selectAvg('rating')->get()->getRow()->rating ?? 0, 1
        );
        // Project 2 tidak punya stok — tampilkan 0 atau sembunyikan
        $lowStock = 0;

        // ── Chart 1: Produk per Kategori ──
        $productsByCategory = $db->query("
            SELECT k.nama_kategori AS category, COUNT(p.id) AS total
            FROM produk p
            LEFT JOIN kategori k ON k.id = p.kategori_id
            GROUP BY k.id, k.nama_kategori
            ORDER BY total DESC
        ")->getResultArray();

        // ── Chart 2: Produk per Merk ──
        $productsByBrand = $db->query("
            SELECT m.nama_merk AS brand, COUNT(p.id) AS total
            FROM produk p
            LEFT JOIN merk m ON m.id = p.merk_id
            GROUP BY m.id, m.nama_merk
            ORDER BY total DESC
        ")->getResultArray();

        // ── Chart 3: Distribusi Harga ──
        $priceDistribution = $db->query("
            SELECT
                CASE
                    WHEN price < 1000000  THEN 'Di bawah 1 Juta'
                    WHEN price < 5000000  THEN '1 – 5 Juta'
                    WHEN price < 10000000 THEN '5 – 10 Juta'
                    WHEN price < 20000000 THEN '10 – 20 Juta'
                    ELSE 'Di atas 20 Juta'
                END AS range_harga,
                COUNT(*) AS total
            FROM produk
            GROUP BY range_harga
            ORDER BY MIN(price)
        ")->getResultArray();

        // ── Chart 4: Distribusi Rating ──
        $ratingDistribution = $db->query("
            SELECT rating, COUNT(*) AS total
            FROM rating
            GROUP BY rating
            ORDER BY rating
        ")->getResultArray();

        // ── Chart 5: Top 10 Wishlist ──
        $topWishlist = $db->query("
            SELECT p.name, COUNT(w.id) AS total
            FROM wishlist w
            LEFT JOIN produk p ON p.id = w.produk_id
            GROUP BY w.produk_id, p.name
            ORDER BY total DESC
            LIMIT 10
        ")->getResultArray();

        // ── Chart 6: Top 10 Rating Tertinggi ──
        $topRatedProducts = $db->query("
            SELECT p.name, AVG(r.rating) AS avg_rating, COUNT(r.id) AS review_count
            FROM rating r
            LEFT JOIN produk p ON p.id = r.produk_id
            GROUP BY r.produk_id, p.name
            HAVING review_count > 0
            ORDER BY avg_rating DESC, review_count DESC
            LIMIT 10
        ")->getResultArray();

        // ── Chart 7: Ulasan per Bulan (12 bulan terakhir) ──
        $reviewsPerMonth = $db->query("
            SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS total
            FROM rating
            WHERE created_at >= DATE_SUB(NOW(), INTERVAL 12 MONTH)
            GROUP BY bulan
            ORDER BY bulan
        ")->getResultArray();

        // ── Chart 8: Rata-rata Harga per Kategori ──
        $avgPriceByCategory = $db->query("
            SELECT k.nama_kategori AS category,
                   AVG(p.price)   AS avg_price,
                   MIN(p.price)   AS min_price,
                   MAX(p.price)   AS max_price
            FROM produk p
            LEFT JOIN kategori k ON k.id = p.kategori_id
            GROUP BY k.id, k.nama_kategori
        ")->getResultArray();

        // ── Stok Kritis (tidak ada stok → ambil produk isFeatured=0 sebagai pengganti) ──
        // Project 2 tidak punya kolom stock, jadi tabel ini kosong
        $criticalStock = [];

        // ── Ulasan Terbaru ──
        $recentReviews = $db->query("
            SELECT r.*, p.name AS product_name, u.fullName AS user_name
            FROM rating r
            LEFT JOIN produk p ON p.id = r.produk_id
            LEFT JOIN users u  ON u.id = r.user_id
            ORDER BY r.created_at DESC
            LIMIT 5
        ")->getResultArray();

        return view('admin/dashboard', compact(
            'totalProducts', 'totalUsers', 'totalReviews', 'totalWishlists',
            'avgRating', 'lowStock',
            'productsByCategory', 'productsByBrand', 'priceDistribution',
            'ratingDistribution', 'topWishlist', 'topRatedProducts',
            'reviewsPerMonth', 'avgPriceByCategory',
            'criticalStock', 'recentReviews'
        ));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 1: STOK PRODUK
    // (Project 2 tidak punya stock → tampilkan semua produk tanpa status stok)
    // ──────────────────────────────────────────────
    public function reportStock()
    {
        $db = \Config\Database::connect();

        $products = $db->query("
            SELECT p.*, m.nama_merk, k.nama_kategori
            FROM produk p
            LEFT JOIN merk m     ON m.id = p.merk_id
            LEFT JOIN kategori k ON k.id = p.kategori_id
            ORDER BY m.nama_merk, p.name
        ")->getResultArray();

        // Tambahkan nilai stock = null karena tidak ada kolom stok
        foreach ($products as &$p) {
            $p['stock']    = null;
            $p['brand']    = $p['nama_merk'];
            $p['category'] = $p['nama_kategori'];
        }

        return view('admin/reports/stock', compact('products'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 2: PRODUK PER KATEGORI
    // ──────────────────────────────────────────────
    public function reportCategory()
    {
        $db = \Config\Database::connect();

        $data = $db->query("
            SELECT
                k.nama_kategori   AS category,
                COUNT(p.id)       AS total_produk,
                AVG(p.price)      AS rata_harga,
                MIN(p.price)      AS harga_min,
                MAX(p.price)      AS harga_max,
                SUM(0)            AS total_stok,
                ROUND(AVG(r.rating), 1) AS rata_rating
            FROM kategori k
            LEFT JOIN produk p  ON p.kategori_id = k.id
            LEFT JOIN rating r  ON r.produk_id   = p.id
            GROUP BY k.id, k.nama_kategori
            ORDER BY total_produk DESC
        ")->getResultArray();

        return view('admin/reports/category', compact('data'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 3: ULASAN / RATING
    // ──────────────────────────────────────────────
    public function reportReviews()
    {
        $db = \Config\Database::connect();

        $reviews = $db->query("
            SELECT r.*, p.name AS product_name, u.fullName AS user_name
            FROM rating r
            LEFT JOIN produk p ON p.id = r.produk_id
            LEFT JOIN users u  ON u.id = r.user_id
            ORDER BY r.created_at DESC
        ")->getResultArray();

        $summary = $db->query("
            SELECT
                COUNT(*)       AS total,
                AVG(rating)    AS avg_rating,
                SUM(rating=5)  AS bintang5,
                SUM(rating=4)  AS bintang4,
                SUM(rating=3)  AS bintang3,
                SUM(rating=2)  AS bintang2,
                SUM(rating=1)  AS bintang1
            FROM rating
        ")->getRowArray();

        return view('admin/reports/reviews', compact('reviews', 'summary'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 4: WISHLIST
    // ──────────────────────────────────────────────
    public function reportWishlist()
    {
        $db = \Config\Database::connect();

        $topProducts = $db->query("
            SELECT p.name, k.nama_kategori AS category, m.nama_merk AS brand,
                   COUNT(w.id) AS total_wishlist
            FROM wishlist w
            LEFT JOIN produk p   ON p.id = w.produk_id
            LEFT JOIN merk m     ON m.id = p.merk_id
            LEFT JOIN kategori k ON k.id = p.kategori_id
            GROUP BY w.produk_id, p.name, k.nama_kategori, m.nama_merk
            ORDER BY total_wishlist DESC
            LIMIT 20
        ")->getResultArray();

        $totalWishlists = $db->table('wishlist')->countAllResults();
        $activeUsers    = $db->query("SELECT COUNT(DISTINCT user_id) AS cnt FROM wishlist")->getRow()->cnt;

        return view('admin/reports/wishlist', compact('topProducts', 'totalWishlists', 'activeUsers'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 5: BRAND / MERK
    // ──────────────────────────────────────────────
    public function reportBrand()
    {
        $db = \Config\Database::connect();

        $data = $db->query("
            SELECT
                m.nama_merk       AS brand,
                COUNT(p.id)       AS total_produk,
                AVG(p.price)      AS rata_harga,
                MIN(p.price)      AS harga_min,
                MAX(p.price)      AS harga_max,
                ROUND(AVG(r.rating), 1) AS rata_rating,
                COUNT(DISTINCT r.id)    AS total_ulasan
            FROM merk m
            LEFT JOIN produk p  ON p.merk_id   = m.id
            LEFT JOIN rating r  ON r.produk_id = p.id
            GROUP BY m.id, m.nama_merk
            ORDER BY total_produk DESC
        ")->getResultArray();

        return view('admin/reports/brand', compact('data'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 6: HARGA
    // ──────────────────────────────────────────────
    public function reportPrice()
    {
        $db = \Config\Database::connect();

        $products = $db->query("
            SELECT p.name, p.price, m.nama_merk AS brand, k.nama_kategori AS category
            FROM produk p
            LEFT JOIN merk m     ON m.id = p.merk_id
            LEFT JOIN kategori k ON k.id = p.kategori_id
            ORDER BY p.price DESC
        ")->getResultArray();

        $priceRanges = $db->query("
            SELECT
                CASE
                    WHEN price < 1000000  THEN 'Di bawah 1 Juta'
                    WHEN price < 5000000  THEN '1 – 5 Juta'
                    WHEN price < 10000000 THEN '5 – 10 Juta'
                    WHEN price < 20000000 THEN '10 – 20 Juta'
                    ELSE 'Di atas 20 Juta'
                END AS range_harga,
                COUNT(*) AS total,
                AVG(price) AS avg_price
            FROM produk
            GROUP BY range_harga
            ORDER BY MIN(price)
        ")->getResultArray();

        return view('admin/reports/price', compact('products', 'priceRanges'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 7: PENGGUNA
    // ──────────────────────────────────────────────
    public function reportUsers()
    {
        $db = \Config\Database::connect();

        // Gunakan fullName (bukan full_name) sesuai schema project 2
        $users = $db->query("
            SELECT u.*,
                   COUNT(DISTINCT w.id) AS total_wishlist,
                   COUNT(DISTINCT r.id) AS total_rating
            FROM users u
            LEFT JOIN wishlist w ON w.user_id = u.id
            LEFT JOIN rating r   ON r.user_id  = u.id
            GROUP BY u.id
            ORDER BY u.created_at DESC
        ")->getResultArray();

        $totalUsers  = count($users);
        $totalAdmins = count(array_filter($users, fn($u) => $u['role'] === 'admin'));

        return view('admin/reports/users', compact('users', 'totalUsers', 'totalAdmins'));
    }

    // ──────────────────────────────────────────────
    // LAPORAN 8: PRODUK UNGGULAN (isFeatured)
    // ──────────────────────────────────────────────
    public function reportFeatured()
    {
        $db = \Config\Database::connect();

        $featured = $db->query("
            SELECT p.*, m.nama_merk AS brand, k.nama_kategori AS category,
                   COUNT(DISTINCT r.id) AS total_ulasan,
                   COUNT(DISTINCT w.id) AS total_wishlist,
                   AVG(r.rating) AS avg_rating
            FROM produk p
            LEFT JOIN merk m     ON m.id = p.merk_id
            LEFT JOIN kategori k ON k.id = p.kategori_id
            LEFT JOIN rating r   ON r.produk_id = p.id
            LEFT JOIN wishlist w ON w.produk_id = p.id
            WHERE p.isFeatured = 1
            GROUP BY p.id
            ORDER BY p.name
        ")->getResultArray();

        return view('admin/reports/featured', compact('featured'));
    }
}
