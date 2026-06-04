<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Bandung Computer Banjarmasin' ?></title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Alpine JS for Interactions -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    
    <!-- Tailwind CSS v4 CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        /* Modern Scrollbar */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans flex flex-col selection:bg-blue-600 selection:text-white">

    <!-- Header Navigation -->
    <header class="bg-white border-b border-slate-100 sticky top-0 z-50 shadow-sm" x-data="{ mobileMenuOpen: false }">
        <div class="max-w-7xl mx-auto px-4 md:px-8">
            <div class="flex items-center justify-between h-20">
                
                <!-- Logo & Brand Info -->
                <a href="<?= base_url('/') ?>" class="flex items-center gap-3 group">
                    <div class="w-11 h-11 bg-gradient-to-tr from-blue-600 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-100 group-hover:scale-105 transition-transform duration-300">
                        <!-- Laptop Icon SVG -->
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                            <line x1="2" y1="20" x2="22" y2="20"></line>
                            <line x1="12" y1="17" x2="12" y2="20"></line>
                        </svg>
                    </div>
                    <div>
                        <div class="font-bold text-slate-800 text-lg leading-tight tracking-tight">BANDUNG COMPUTER</div>
                        <div class="text-xs text-blue-600 font-semibold uppercase tracking-widest flex items-center gap-1">
                            Banjarmasin
                            <span class="w-1.5 h-1.5 bg-green-500 rounded-full animate-pulse"></span>
                        </div>
                    </div>
                </a>

                <!-- Search Bar (Redirects to /katalog) -->
                <div class="hidden lg:flex items-center flex-1 max-w-sm mx-8">
                    <form action="<?= base_url('/katalog') ?>" method="GET" class="w-full relative">
                        <input 
                            type="text" 
                            name="search" 
                            value="<?= $searchQuery ?? '' ?>"
                            placeholder="Cari laptop, printer, aksesoris..." 
                            class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10 transition-all duration-300 placeholder:text-slate-400"
                        />
                        <svg class="absolute left-4 top-3 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="M21 21l-4.35-4.35"></path>
                        </svg>
                    </form>
                </div>

                <!-- Navigation Links - Desktop -->
                <nav class="hidden md:flex items-center gap-8">
                    <a href="<?= base_url('/') ?>" class="text-sm font-semibold transition-all duration-200 <?= ($active_menu ?? '') === 'home' ? 'text-blue-600 font-extrabold' : 'text-slate-600 hover:text-slate-900' ?>">Beranda</a>
                    <a href="<?= base_url('/katalog') ?>" class="text-sm font-semibold transition-all duration-200 <?= ($active_menu ?? '') === 'katalog' ? 'text-blue-600 font-extrabold' : 'text-slate-600 hover:text-slate-900' ?>">Katalog</a>
                    
                    <?php if (session()->has('user')): ?>
                        <!-- Wishlist Menu with Red Badge Over Icon -->
                        <?php
                            $wishlistCount = 0;
                            if (session()->has('user')) {
                                $wishlistModel = new \App\Models\WishlistModel();
                                $wishlistCount = count($wishlistModel->getUserWishlist(session()->get('user')['id']));
                            }
                        ?>
                        <a href="<?= base_url('/wishlist') ?>" class="relative text-sm font-semibold transition-all duration-200 flex items-center gap-2 group <?= ($active_menu ?? '') === 'wishlist' ? 'text-blue-600 font-extrabold' : 'text-slate-600 hover:text-slate-900' ?>">
                            <div class="relative flex items-center">
                                <svg class="w-5 h-5 text-slate-600 group-hover:text-rose-500 transition-colors <?= ($active_menu ?? '') === 'wishlist' ? 'fill-rose-500 text-rose-500' : '' ?>" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path>
                                </svg>
                                <?php if ($wishlistCount > 0): ?>
                                    <span class="absolute -top-2.5 -right-2 bg-red-500 text-white font-extrabold text-[9px] rounded-full w-4.5 h-4.5 flex items-center justify-center shadow-xs">
                                        <?= $wishlistCount ?>
                                    </span>
                                <?php endif; ?>
                            </div>
                            <span>Wishlist</span>
                        </a>
                        
                        <!-- Profile Button styled exactly like mockup image -->
                        <div class="flex items-center gap-3 border-l pl-6 border-slate-100">
                            <a href="<?= base_url('/profile') ?>" class="flex items-center gap-3 hover:opacity-90 transition-opacity">
                                <div class="text-right">
                                    <div class="text-[10px] text-slate-400 font-extrabold tracking-widest uppercase leading-none">Selamat Datang,</div>
                                    <div class="text-sm font-extrabold text-slate-800 leading-tight mt-1"><?= session()->get('user')['fullName'] ?></div>
                                </div>
                                <div class="w-9 h-9 rounded-full bg-blue-100 hover:bg-blue-200 text-blue-600 border border-blue-200 flex items-center justify-center font-black text-xs transition-colors shadow-xs">
                                    <?php
                                        $words = explode(" ", session()->get('user')['fullName']);
                                        $initials = "";
                                        foreach ($words as $w) {
                                            $initials .= strtoupper(substr($w, 0, 1));
                                        }
                                        echo esc(substr($initials, 0, 2));
                                    ?>
                                </div>
                            </a>
                            <a href="<?= base_url('/auth/logout') ?>" class="w-9 h-9 rounded-xl border border-slate-200 text-slate-400 hover:text-red-500 hover:bg-rose-50 hover:border-rose-100 flex items-center justify-center transition-all shadow-xs" title="Keluar Akun">
                                <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                            </a>
                        </div>
                    <?php else: ?>
                        <!-- Login/Register Button -->->
                        <a href="<?= base_url('/auth') ?>" class="inline-flex items-center gap-2 bg-slate-900 hover:bg-blue-600 text-white font-semibold px-5 py-2.5 rounded-xl text-sm transition-all shadow-md shadow-slate-950/10">
                            Member Area
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"></path>
                                <polyline points="10 17 15 12 10 7"></polyline>
                                <line x1="15" y1="12" x2="3" y2="12"></line>
                            </svg>
                        </a>
                    <?php endif; ?>
                </nav>

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 rounded-xl border border-slate-200 text-slate-600 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-show="!mobileMenuOpen">
                        <line x1="3" y1="12" x2="21" y2="12"></line>
                        <line x1="3" y1="6" x2="21" y2="6"></line>
                        <line x1="3" y1="18" x2="21" y2="18"></line>
                    </svg>
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" x-show="mobileMenuOpen" style="display: none;">
                        <line x1="18" y1="6" x2="6" y2="18"></line>
                        <line x1="6" y1="6" x2="18" y2="18"></line>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Menu Drawer Link lists -->
        <div x-show="mobileMenuOpen" @click.away="mobileMenuOpen = false" class="md:hidden border-t border-slate-100 bg-white px-4 py-6 space-y-4" style="display: none;">
            <!-- Mobile Search -->
            <form action="<?= base_url('/katalog') ?>" method="GET" class="relative">
                <input 
                    type="text" 
                    name="search" 
                    value="<?= $searchQuery ?? '' ?>"
                    placeholder="Cari kebutuhan laptop..." 
                    class="w-full pl-11 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-sm"
                />
                <svg class="absolute left-4 top-3.5 w-4 h-4 text-slate-400" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="M21 21l-4.35-4.35"></path>
                </svg>
            </form>
            <div class="flex flex-col gap-3 font-semibold text-sm">
                <a href="<?= base_url('/') ?>" class="p-3 bg-slate-50 rounded-xl hover:bg-slate-100 text-slate-700">Beranda</a>
                <a href="<?= base_url('/katalog') ?>" class="p-3 bg-slate-50 rounded-xl hover:bg-slate-100 text-slate-700">Katalog Laptop</a>
                
                <?php if (session()->has('user')): ?>
                    <a href="<?= base_url('/wishlist') ?>" class="p-3 bg-slate-50 rounded-xl hover:bg-slate-100 text-slate-700 flex justify-between">
                        <span>Wishlist Saya</span>
                        <span class="text-blue-600 font-bold">❤</span>
                    </a>
                    <a href="<?= base_url('/profile') ?>" class="p-3 bg-slate-50 rounded-xl hover:bg-slate-100 text-slate-600">Profil (<?= session()->get('user')['fullName'] ?>)</a>
                    <a href="<?= base_url('/auth/logout') ?>" class="p-3 bg-red-50 text-red-600 rounded-xl font-medium">Keluar Session</a>
                <?php else: ?>
                    <a href="<?= base_url('/auth') ?>" class="p-3 bg-blue-600 text-white rounded-xl text-center shadow">Area Member / Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <!-- Flash message alerts -->
    <div class="max-w-7xl mx-auto w-full px-4 md:px-8 mt-4">
        <?php if (session()->getFlashdata('success')): ?>
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3.5 rounded-xl text-sm flex items-center gap-2 animate-fade-in">
                <svg class="w-5 h-5 text-emerald-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                <span><?= session()->getFlashdata('success') ?></span>
            </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-4 py-3.5 rounded-xl text-sm flex items-center gap-2 animate-fade-in">
                <svg class="w-5 h-5 text-rose-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="8" x2="12" y2="12"></line><line x1="12" y1="16" x2="12.01" y2="16"></line></svg>
                <span><?= session()->getFlashdata('error') ?></span>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main View Content Area -->
    <main class="flex-1 max-w-7xl w-full mx-auto p-4 md:p-8">
