<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// --- BERANDA / WELCOME PAGE ---
$routes->get('/', 'Home::index');

// --- KATALOG PRODUK ---
$routes->get('katalog', 'Katalog::index');

// --- DETAIL PRODUK & ULASAN ---
$routes->get('detail/(:num)', 'Detail::index/$1');
$routes->post('detail/add_review/(:num)', 'Detail::add_review/$1');

// --- WISHLIST / PRODUK FAVORIT ---
$routes->get('wishlist', 'Wishlist::index');
$routes->get('wishlist/toggle/(:num)', 'Wishlist::toggle/$1');

// --- PROFIL MEMBER / DASHBOARD ---
$routes->get('profile', 'Profile::index');

// --- DASHBOARD ADMIN & PENYUSUNAN SKRIPSI ---
$routes->get('admin', 'Admin::index');
$routes->get('admin/error', 'Admin::error');

// --- AUTENTIKASI (LOGIN & DAFTAR MEMBER) ---
$routes->get('auth', 'Auth::index');
$routes->post('auth/login', 'Auth::login');
$routes->post('auth/register', 'Auth::register');
$routes->get('auth/logout', 'Auth::logout');
