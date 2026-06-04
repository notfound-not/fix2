<?php
/** 
 * @var \CodeIgniter\View\View $this 
 * @var array $user
 * @var array $wishlisted_products
 * @var array $my_reviews
 */
?>

<!-- MEMBERS DASHBOARD VIEW -->
<div class="space-y-8 animate-fade-in" id="profile-container">
    
    <!-- Profile Jumbotron bar -->
    <div class="bg-gradient-to-tr from-slate-900 to-indigo-950 rounded-3xl p-6 md:p-10 text-white shadow-2xl relative overflow-hidden flex flex-col md:flex-row items-center gap-6 justify-between">
        <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px)] bg-[size:16px_16px]"></div>
        <div class="absolute -top-16 -left-16 w-48 h-48 bg-blue-500/20 rounded-full blur-2xl"></div>

        <div class="flex items-center gap-5 relative z-10">
            <div class="w-16 h-16 md:w-20 md:h-20 bg-gradient-to-tr from-blue-500 to-indigo-600 rounded-2xl flex items-center justify-center font-black text-2xl md:text-3xl text-white shadow-lg">
                <?= substr(esc($user['fullName']), 0, 1) ?>
            </div>
            <div>
                <span class="px-2.5 py-1 bg-blue-500/10 border border-blue-500/20 text-blue-400 font-bold rounded-lg text-[9px] uppercase tracking-wider block w-max mb-1.5">
                    Verified Member Area
                </span>
                <h1 class="text-xl md:text-2xl font-black tracking-tight leading-tight"><?= esc($user['fullName']) ?></h1>
                <p class="text-xs text-slate-300 mt-0.5"><?= esc($user['email']) ?></p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3 relative z-10 w-full md:w-auto shrink-0 justify-center">
            <a href="<?= base_url('/wishlist') ?>" class="px-5 py-3 bg-white/10 hover:bg-white/15 text-white font-bold rounded-xl text-xs border border-white/10 transition-colors flex items-center gap-1.5">
                ❤ Wishlist Bag
            </a>
            <a href="<?= base_url('/auth/logout') ?>" class="px-5 py-3 bg-red-600/95 hover:bg-red-500 text-white font-bold rounded-xl text-xs transition-colors shadow">
                Keluar Akun
            </a>
        </div>
    </div>

    <!-- Stats summary grid cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-5">
        <div class="bg-white p-5 border rounded-2xl shadow-sm text-center">
            <div class="text-3xl font-black text-blue-600"><?= count($wishlisted_products) ?></div>
            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1">Item Wishlist</div>
        </div>
        <div class="bg-white p-5 border rounded-2xl shadow-sm text-center">
            <div class="text-3xl font-black text-indigo-600"><?= count($my_reviews) ?></div>
            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1">Total Review</div>
        </div>
        <div class="bg-white p-5 border rounded-2xl shadow-sm text-center">
            <div class="text-sm font-bold text-slate-800 mt-1.5 truncate">Platinum Client</div>
            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1">Tingkat Akun</div>
        </div>
        <div class="bg-white p-5 border rounded-2xl shadow-sm text-center">
            <div class="text-xs font-bold text-slate-850 mt-1.5">Banjarmasin, ID</div>
            <div class="text-[10px] text-slate-400 font-bold uppercase tracking-wider mt-1">Kota Berdaftar</div>
        </div>
    </div>

    <!-- Left/Right layout logs review history -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        
        <!-- Histori Ulasan column (8 cols) -->
        <div class="lg:col-span-8 bg-white border border-slate-100 rounded-2xl p-6 shadow-sm space-y-6">
            <div>
                <h3 class="font-extrabold text-slate-800 tracking-tight text-base flex items-center gap-2">
                    <span class="w-1.5 h-4 bg-blue-600 rounded"></span>
                    Riwayat Ulasan Spesifikasi Laptop Anda
                </h3>
                <p class="text-[11px] text-slate-400 mt-0.5">Seluruh ulasan terverifikasi yang Anda berikan untuk unit Bandung Computer.</p>
            </div>

            <?php if (empty($my_reviews)): ?>
                <div class="text-center p-8 border border-dashed rounded-xl text-xs text-slate-400">Anda belum memberikan ulasan ulasan pada produk apa pun.</div>
            <?php else: ?>
                <div class="divide-y divide-slate-100">
                    <?php foreach ($my_reviews as $rev): ?>
                        <div class="py-4 first:pt-0 flex flex-col md:flex-row gap-4 items-start md:items-center justify-between">
                            <div class="flex items-center gap-3">
                                <img src="<?= $rev['product_image'] ?>" class="w-10 h-10 object-contain bg-slate-50 border rounded-lg" referrerpolicy="no-referrer" />
                                <div>
                                    <h6 class="font-bold text-xs text-slate-850 line-clamp-1"><a href="<?= base_url('/detail/' . $rev['produk_id']) ?>" class="hover:text-blue-600"><?= esc($rev['product_name']) ?></a></h6>
                                    <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5 italic">"<?= esc($rev['comment']) ?>"</p>
                                </div>
                            </div>
                            <div class="flex flex-col md:items-end gap-1 shrink-0">
                                <div class="flex text-amber-400 text-xs">
                                    <?= str_repeat('★', $rev['rating']) ?>
                                </div>
                                <span class="text-[9px] text-slate-400"><?= $rev['date'] ?></span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>

        <!-- Panduan Pelayanan column (4 cols) -->
        <div class="lg:col-span-4 bg-white border border-slate-100 rounded-2xl p-6 shadow-sm space-y-4">
            <h4 class="font-bold text-slate-800 text-sm border-b pb-3 uppercase tracking-wider text-xs">Pusat Bantuan & Klaim</h4>
            <div class="space-y-3.5 text-xs text-slate-650">
                <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                    <div class="font-bold text-slate-800 text-[11px]">Bantuan Layanan Sales</div>
                    <p class="text-slate-400 text-[10px]">Tanyakan spesifikasi unit laptop, upgrade RAM/SSD via WA 0812-3456-7890.</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                    <div class="font-bold text-slate-800 text-[11px]">Klaim Garansi Showroom</div>
                    <p class="text-slate-400 text-[10px]">Cukup tunjukkan detail profil member ini berserta nota cetak di showroom.</p>
                </div>
                <div class="p-3 bg-slate-50 rounded-xl space-y-1">
                    <div class="font-bold text-slate-800 text-[11px]">Voucher Member Spesial</div>
                    <p class="text-slate-400 text-[10px]">Dapatkan diskon aksesoris daxa/logitech 5% untuk pembelian laptop kedua.</p>
                </div>
            </div>
        </div>

    </div>

</div>
