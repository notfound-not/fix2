<!-- MEMBER WISHLIST FAVORIT VIEW -->
<div class="space-y-8 animate-fade-in" id="wishlist-module">
    
    <!-- Wishlist Header resembling the design mockup -->
    <div class="flex items-center justify-between bg-white border border-slate-100 p-6 rounded-3xl shadow-xs">
        <div>
            <h1 class="text-2xl font-black text-slate-800 tracking-tight flex items-center gap-2">
                Wishlist Favorit <span class="text-rose-500 font-black tracking-tight">(<?= count($wishlisted_products) ?>)</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1 font-semibold leading-none">Laptop dan aksesoris showroom terverifikasi yang paling Anda incar.</p>
        </div>
        
        <div class="flex items-center gap-2">
            <span class="w-2.5 h-2.5 bg-rose-500 rounded-full animate-pulse shadow-xs"></span>
            <span class="text-xs font-extrabold text-rose-600 block bg-rose-50 px-3 py-1.5 rounded-xl uppercase tracking-wider">
                Member Priority
            </span>
        </div>
    </div>

    <!-- Layout listing grid -->
    <?php if (empty($wishlisted_products)): ?>
        <div class="bg-white border border-slate-100 rounded-3xl p-16 text-center shadow-xs flex flex-col items-center justify-center gap-4">
            <div class="w-16 h-16 bg-slate-50 border border-slate-100 rounded-full flex items-center justify-center text-2xl shadow-sm">💔</div>
            <div class="space-y-1.5">
                <h4 class="font-extrabold text-slate-800 text-base">Belum Ada Item Tersimpan</h4>
                <p class="text-xs text-slate-450 font-medium leading-relaxed max-w-sm mx-auto">
                    Katalog kami dipenuhi laptop &amp; aksesoris berharga miring dengan garansi terjamin resmi. Tekan ikon heart untuk menyimpannya di sini.
                </p>
            </div>
            <a href="<?= base_url('/katalog') ?>" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-750 text-white font-black rounded-xl text-xs shadow-md transition-transform hover:scale-103">
                Jelajahi Katalog Showroom
            </a>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="wishlist-grid">
            <?php foreach ($wishlisted_products as $p): ?>
                <div class="bg-white border border-slate-100 rounded-2xl p-4 flex flex-col shadow-xs hover:border-blue-400 hover:shadow-md transition-all group relative" id="wish-card-<?= $p['produk_id'] ?>">
                    
                    <!-- Thumbnail & floating heart badge to quick toggle remove -->
                    <div class="relative aspect-video bg-slate-50 rounded-xl overflow-hidden mb-3.5 shrink-0">
                        <img 
                            src="<?= $p['image'] ?>" 
                            alt="<?= esc($p['name']) ?>" 
                            class="w-full h-full object-cover group-hover:scale-105 transition-transform" 
                            referrerpolicy="no-referrer"
                        />
                        <a 
                            href="<?= base_url('/wishlist/toggle/' . $p['produk_id']) ?>" 
                            class="absolute top-2.5 right-2.5 w-8 h-8 rounded-full bg-white text-rose-500 border border-rose-100 flex items-center justify-center shadow-sm hover:scale-110 hover:bg-rose-50 transition-all"
                            title="Hapus dari Wishlist"
                        >
                            <svg class="w-4 h-4 fill-rose-500 text-rose-500" fill="currentColor" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                            </svg>
                        </a>
                        <div class="absolute top-2 left-2">
                            <span class="bg-slate-800 text-[8px] font-black text-white px-2 py-0.5 rounded tracking-tighter uppercase">
                                <?= esc($p['nama_merk']) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Laptop attributes info -->
                    <div class="flex flex-col flex-grow">
                        <span class="text-[9px] font-extrabold text-slate-400 uppercase tracking-widest block mb-1"><?= esc($p['nama_kategori']) ?></span>
                        <h4 class="font-bold text-slate-850 text-xs lines-clamp-1 leading-snug group-hover:text-blue-600 transition-colors">
                            <a href="<?= base_url('/detail/' . $p['produk_id']) ?>"><?= esc($p['name']) ?></a>
                        </h4>

                        <div class="font-extrabold text-blue-650 text-sm mt-2 leading-none">
                            Rp <?= number_format($p['price'], 0, ',', '.') ?>
                        </div>

                        <!-- Action footer options -->
                        <div class="mt-4 pt-3.5 border-t border-slate-50 flex items-center gap-2">
                            <a 
                                href="<?= base_url('/wishlist/toggle/' . $p['produk_id']) ?>" 
                                class="flex-1 text-center py-2 bg-rose-50 border border-rose-100 hover:bg-rose-100 hover:border-rose-200 text-rose-600 text-[10px] font-black rounded-xl transition-all uppercase"
                            >
                                Hapus
                            </a>
                            
                            <button 
                                onclick="window.location.href='<?= base_url('/detail/' . $p['produk_id']) ?>'"
                                class="flex-1 text-center py-2 bg-blue-600 hover:bg-blue-700 text-white text-[10px] font-black rounded-xl transition-all shadow-xs cursor-pointer uppercase"
                            >
                                Detail Unit
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>
