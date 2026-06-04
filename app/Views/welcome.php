<?php
/** 
 * @var \CodeIgniter\View\View $this 
 * @var array $featured_products
 * @var array $brands
 */
?>


<!-- HERO JUMBOTRON SECTION -->
<section class="bg-gradient-to-tr from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-8 md:p-16 mb-12 relative overflow-hidden shadow-2xl animate-fade-in" id="hero-hero">
    
    <!-- Pattern Grids Background -->
    <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff0a_1px,transparent_1px),linear-gradient(to_bottom,#ffffff0a_1px,transparent_1px)] bg-[size:24px_24px]"></div>
    <div class="absolute -top-32 -left-32 w-96 h-96 bg-blue-500/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-32 -right-32 w-96 h-96 bg-indigo-500/10 rounded-full blur-3xl"></div>

    <div class="relative z-10 max-w-2xl flex flex-col items-start gap-4">
        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-blue-500/10 border border-blue-500/20 text-blue-400 font-bold rounded-xl text-xs uppercase tracking-wider">
            ★ Official Partner & Warranty Partner
        </span>
        <h1 class="text-4xl md:text-5xl font-extrabold text-white leading-tight tracking-tight">
            Distributor Resmi <br class="hidden sm:block" />
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-400 to-indigo-300">Laptop Terbaik</span> di Banjarmasin
        </h1>
        <p class="text-slate-300 text-sm md:text-base max-w-lg leading-relaxed">
            Menghadirkan lini laptop premium terlengkap bergaransi resmi, printer bisnis hemat tinta, serta aksesoris peripherals gaming andalan Anda demi menunjang produktivitas tanpa kompromi.
        </p>

        <!-- CTA Operations Button Groups -->
        <div class="flex flex-wrap items-center gap-4 mt-4 w-full sm:w-auto">
            <a href="<?= base_url('/katalog') ?>" class="w-full sm:w-auto text-center px-6 py-3.5 bg-blue-600 hover:bg-blue-500 text-white font-semibold rounded-xl text-sm transition-all shadow-lg shadow-blue-500/20 hover:-translate-y-0.5">
                Jelajahi Katalog Laptop
            </a>
            <a href="https://wa.me/628123456789" target="_blank" class="w-full sm:w-auto text-center inline-flex items-center justify-center gap-2 px-6 py-3.5 bg-white/10 hover:bg-white/15 text-white font-semibold rounded-xl text-sm transition-all border border-white/10 hover:border-white/20">
                <!-- Whatsapp icon svg -->
                <svg class="w-4 h-4 text-emerald-400" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.022-.015-.022-.057-.107-.199-.085-.141-.497-.992-.54-.108a.508.508 0 01-.198.15c-.17.06-.328-.022-.44-.12a15.86 15.86 0 01-1.285-1.24c-.45-.486-.689-.86-.689-.86s.181-.198.312-.34c.125-.136.216-.271.306-.412.03-.046.015-.125-.014-.199-.03-.075-.497-1.198-.54-1.298a.533.533 0 00-.317-.282.518.518 0 00-.33.023c-.15.06-.52.24-.627.514-.1.258-.168.498-.108.887.119.76.51 1.455.992 2.115a11.144 11.144 0 004.145 3.7c.692.329 1.458.503 2.195.498a3.155 3.155 0 001.996-1.1c.148-.255.197-.55.132-.782a.567.567 0 00-.328-.312l-1.472-.634a.455.455 0 00-.363.046z"/><path d="M12.012 2C6.5 2 2.012 6.5 2.012 12a9.96 9.96 0 002.32 6.452L2.012 22l3.65-2.012a9.927 9.927 0 006.35 1.012c5.512 0 10-4.488 10-10S17.525 2 12.012 2zm.012 18.012a7.994 7.994 0 01-4.743-1.542l-.34-.234-2.145 1.18.232-2.14-.24-.345a7.995 7.995 0 01-1.222-4.148c0-4.412 3.587-8 8-8s8 3.588 8 8-3.588 8-8 8z"/></svg>
                Konsultasi WhatsApp
            </a>
        </div>
    </div>
</section>

<!-- TELUSURI KATEGORI UTAMA SECTION -->
<div class="mb-8">
    <div class="mb-5">
        <span class="text-[11px] font-extrabold text-blue-600 uppercase tracking-widest block font-sans">TELUSURI KATEGORI UTAMA</span>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
        <!-- Card 1: Komputer & Laptop -->
        <a href="<?= base_url('/katalog?kategori=Laptop') ?>" class="group bg-white p-5 border border-slate-100 rounded-3xl flex items-center gap-4 hover:border-blue-500 hover:shadow-xl hover:shadow-blue-500/5 hover:-translate-y-0.5 transition-all duration-300 shadow-sm cursor-pointer">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-blue-600 group-hover:text-white transition-all duration-300">
                <svg class="w-6 h-6 transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect>
                    <line x1="2" y1="20" x2="22" y2="20"></line>
                    <line x1="12" y1="17" x2="12" y2="20"></line>
                </svg>
            </div>
            <div>
                <h4 class="font-extrabold text-slate-800 text-sm tracking-tight">Komputer & Laptop</h4>
                <p class="text-xs text-slate-400 mt-1">Gaming, Ultrabook, harian</p>
            </div>
        </a>

        <!-- Card 2: Printer Elektronik -->
        <a href="<?= base_url('/katalog?kategori=Printer') ?>" class="group bg-white p-5 border border-slate-100 rounded-3xl flex items-center gap-4 hover:border-orange-500 hover:shadow-xl hover:shadow-orange-500/5 hover:-translate-y-0.5 transition-all duration-300 shadow-sm cursor-pointer">
            <div class="w-14 h-14 bg-orange-50 text-orange-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-orange-600 group-hover:text-white transition-all duration-300">
                <svg class="w-6 h-6 transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <polyline points="6 9 6 2 18 2 18 9"></polyline>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"></path>
                    <rect x="6" y="14" width="12" height="8" rx="1"></rect>
                </svg>
            </div>
            <div>
                <h4 class="font-extrabold text-slate-800 text-sm tracking-tight">Printer Elektronik</h4>
                <p class="text-xs text-slate-400 mt-1">InkTank, Laser, Infus, Nirkabel</p>
            </div>
        </a>

        <!-- Card 3: Periferal & Aksesoris -->
        <a href="<?= base_url('/katalog?kategori=Aksesoris') ?>" class="group bg-white p-5 border border-slate-100 rounded-3xl flex items-center gap-4 hover:border-emerald-500 hover:shadow-xl hover:shadow-emerald-500/5 hover:-translate-y-0.5 transition-all duration-300 shadow-sm cursor-pointer">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center shrink-0 group-hover:bg-emerald-600 group-hover:text-white transition-all duration-300">
                <svg class="w-6 h-6 transition-colors duration-300" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <rect x="2" y="4" width="20" height="16" rx="2" ry="2"></rect>
                    <line x1="6" y1="8" x2="6" y2="8.01"></line>
                    <line x1="10" y1="8" x2="10" y2="8.01"></line>
                    <line x1="14" y1="8" x2="14" y2="8.01"></line>
                    <line x1="18" y1="8" x2="18" y2="8.01"></line>
                    <line x1="6" y1="12" x2="6" y2="12.01"></line>
                    <line x1="10" y1="12" x2="10" y2="12.01"></line>
                    <line x1="14" y1="12" x2="14" y2="12.01"></line>
                    <line x1="18" y1="12" x2="18" y2="12.01"></line>
                    <line x1="7" y1="16" x2="17" y2="16"></line>
                </svg>
            </div>
            <div>
                <h4 class="font-extrabold text-slate-800 text-sm tracking-tight">Periferal & Aksesoris</h4>
                <p class="text-xs text-slate-400 mt-1">Keyboard, Mouse, Headset</p>
            </div>
        </a>
    </div>
</div>

<!-- PARTNER RESMI SHOWROOM SECTION -->
<div class="bg-white border border-slate-100 rounded-3xl p-6 shadow-sm mb-14 animate-fade-in">
    <div class="flex items-center justify-between mb-5">
        <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-widest block font-sans">PARTNER RESMI SHOWROOM</span>
        <a href="<?= base_url('/katalog') ?>" class="text-xs font-black text-blue-600 hover:underline flex items-center gap-1.2 transition-colors">
            Lihat Semua Produk
            <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path d="M5 19L19 5M19 5H9M19 5V15"></path></svg>
        </a>
    </div>
    <div class="flex flex-wrap gap-2.5">
        <?php foreach ($brands as $b): ?>
            <?php if ($b !== 'Semua'): ?>
                <a href="<?= base_url('/katalog?merk=' . $b) ?>" class="px-5 py-2.5 bg-slate-50 border border-transparent rounded-2xl text-slate-705 text-slate-600 font-extrabold text-xs tracking-tight text-center duration-200 transition-all hover:bg-slate-100 hover:scale-[1.02] shadow-sm">
                    <?= $b ?>
                </a>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>

<!-- FEATURED SHOWCASE SLIDER SECTION -->
<section class="mb-16" x-data="{ 
    compareList: JSON.parse(localStorage.getItem('ci4_compare_list')) || [],
    isCompared(id) {
        return this.compareList.some(item => item.id === id);
    }
}" @compare-sync-update.window="compareList = JSON.parse(localStorage.getItem('ci4_compare_list')) || []">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
        <div class="space-y-1">
            <div class="flex items-center gap-2 text-blue-600 font-black">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M9.813 15.904L9 21l8.944-5.284M18.187 15.904L19 21l-8.944-5.284M13.5 10.5H21M13.5 13.5H19M13.5 16.5H17M21 3v6h-6V3h6z"></path>
                </svg>
                <h2 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight">Rekomendasi Teknisi Kami</h2>
            </div>
            <p class="text-xs md:text-sm text-slate-500 font-medium">Pilihan laptop & aksesoris terbaik bulan ini dengan performa & garansi terjamin.</p>
        </div>
        <a href="<?= base_url('/katalog') ?>" class="inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-550 text-white font-extrabold rounded-xl text-xs sm:text-xs tracking-tight transition-all shadow-md shrink-0 self-start md:self-center hover:bg-blue-500">
            Ke Katalog Lengkap
        </a>
    </div>

    <!-- Product Bento Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <?php foreach ($featured_products as $p): ?>
            <div class="bg-white border border-slate-100 hover:border-blue-500 rounded-[2rem] overflow-hidden hover:shadow-xl p-4 transition-all duration-300 flex flex-col group relative shadow-md">
                
                <!-- Graphic Photo Container -->
                <div class="relative pt-[62%] bg-slate-50 overflow-hidden shrink-0 rounded-2xl">
                    <img 
                        src="<?= $p['image'] ?>" 
                        alt="<?= $p['name'] ?>" 
                        class="absolute inset-0 w-full h-full object-cover rounded-2xl group-hover:scale-105 transition-transform duration-500" 
                        referrerpolicy="no-referrer"
                    />

                    <!-- Floated Badge Label (GAMING, BEST SELLER, etc.) -->
                    <?php if (!empty($p['badge'])): ?>
                        <span class="absolute top-3.5 left-3.5 z-10 px-2.5 py-1 text-[9px] font-black rounded-lg uppercase tracking-wider shadow-sm 
                            <?= $p['badge'] === 'GAMING' ? 'bg-rose-600 text-white' : 
                               ($p['badge'] === 'BEST SELLER' ? 'bg-amber-500 text-white' : 
                               ($p['badge'] === 'CREATOR' ? 'bg-violet-600 text-white' : 'bg-emerald-600 text-white')) ?>">
                            <?= esc($p['badge']) ?>
                        </span>
                    <?php endif; ?>

                    <!-- Floated Compare trigger button -->
                    <button 
                        type="button"
                        @click.prevent.stop="$dispatch('add-compare-global', {
                            id: <?= $p['id'] ?>, 
                            name: '<?= addslashes($p['name']) ?>', 
                            image: '<?= $p['image'] ?>', 
                            price: <?= $p['price'] ?>, 
                            brand: '<?= addslashes($p['nama_merk']) ?>', 
                            processor: '<?= addslashes($p['specs_processor'] ?? '') ?>', 
                            ram: '<?= addslashes($p['specs_ram'] ?? '') ?>', 
                            storage: '<?= addslashes($p['specs_storage'] ?? '') ?>', 
                            vga: '<?= addslashes($p['specs_vga'] ?? '') ?>'
                        })"
                        class="absolute top-[44px] left-3.5 z-10 flex items-center gap-1 px-2 py-0.5 bg-white/90 hover:bg-white text-slate-850 border border-slate-200 text-slate-800 font-extrabold text-[8px] uppercase rounded-md tracking-widest transition-all shadow-xs"
                        :class="isCompared(<?= $p['id'] ?>) ? 'bg-blue-50 border-blue-500 text-blue-600' : ''"
                    >
                        <span x-text="isCompared(<?= $p['id'] ?>) ? 'TERBANDING' : 'BANDING+'"></span>
                    </button>

                    <!-- Star Floating Rating -->
                    <div class="absolute bottom-3 right-3 bg-white/95 backdrop-blur-xs px-2.5 py-1 rounded-full flex items-center gap-1 text-[11px] font-extrabold text-slate-850 border border-slate-100 shadow-sm text-slate-800">
                        <span class="text-amber-400">★</span> 
                        <span><?= number_format($p['rating'] ?: 4.8, 1) ?></span> 
                        <span class="text-slate-400 font-semibold">(<?= $p['reviewCount'] ?: 10 ?>)</span>
                    </div>
                </div>

                <!-- Card Body content -->
                <div class="pt-4 flex flex-col flex-grow">
                    <span class="text-[11px] font-black text-blue-600 uppercase tracking-widest block mb-1">
                        <?= esc($p['nama_merk']) ?>
                    </span>
                    <h3 class="font-black text-slate-800 text-base leading-snug hover:text-blue-600 transition-colors line-clamp-1 mb-3">
                        <a href="<?= base_url('/detail/' . $p['id']) ?>"><?= esc($p['name']) ?></a>
                    </h3>

                    <!-- Specs compact bar design line -->
                    <div class="bg-slate-50 px-3.5 py-2.5 rounded-xl text-[10px] uppercase font-bold text-slate-400 tracking-wider mb-4 truncate text-left">
                        <?php if ($p['nama_kategori'] === 'Laptop'): ?>
                            <?= esc($p['specs_processor']) ?> • <?= esc($p['specs_ram']) ?> • <?= esc($p['specs_vga'] ?: 'RTX GPU') ?>
                        <?php else: ?>
                            <?php 
                                $others = json_decode($p['specs_others'], true) ?: [];
                                echo implode(' • ', array_slice($others, 0, 3)) ?: '-';
                            ?>
                        <?php endif; ?>
                    </div>

                    <!-- Under bottom Pricing & Link Action button -->
                    <div class="mt-auto pt-3.5 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[9px] text-slate-400 font-extrabold uppercase tracking-widest block">Harga Showroom</div>
                            <div class="font-black text-blue-600 text-sm md:text-base leading-none mt-1">
                                Rp <?= number_format($p['price'], 0, ',', '.') ?>
                            </div>
                        </div>

                        <a 
                            href="<?= base_url('/detail/' . $p['id']) ?>" 
                            class="w-10 h-10 bg-slate-50 border border-slate-200/60 rounded-xl flex items-center justify-center text-slate-500 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 transition-all duration-300 shadow-sm shrink-0 cursor-pointer"
                            title="Lihat Detail"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.8" viewBox="0 0 24 24">
                                <path d="M5 19L19 5M19 5H9M19 5V15"></path>
                            </svg>
                        </a>
                    </div>
                </div>

            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- OFFLINE STORE SHOWROOM HIGHLIGHT -->
<section class="bg-white border border-slate-100 rounded-3xl p-6 md:p-10 shadow-sm flex flex-col lg:flex-row gap-8 items-center">
    <div class="lg:flex-1 space-y-4">
        <span class="px-3 py-1 bg-green-50 border border-green-200 text-green-700 font-bold rounded-xl text-xs uppercase tracking-wider">
            🏪 Showroom Offline Banjarmasin
        </span>
        <h2 class="text-2xl font-black text-slate-800 tracking-tight">Kunjungi Toko Fisik Kami Hari Ini</h2>
        <p class="text-slate-500 text-sm leading-relaxed">
            Ingin mencoba produk sebelum membeli? Bandung Computer memiliki showroom representatif yang buka setiap hari di Banjarmasin. Kami melayani demo unit produk terbaru ASUS ROG, Lenovo Legion, Epson EcoTank, serta konsultasi spesifikasi gratis oleh staff berpengalaman.
        </p>

        <!-- Dynamic Specs list -->
        <div class="grid grid-cols-2 gap-4">
            <div class="p-3 bg-slate-50 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mb-0.5">ALAMAT SHOWROOM</div>
                <div class="text-xs font-bold text-slate-800">Jl. Berkat Mulia No. 88, Banjarmasin</div>
            </div>
            <div class="p-3 bg-slate-50 rounded-xl">
                <div class="text-[10px] text-slate-400 font-semibold uppercase tracking-wider mb-0.5">LAYANAN DARURAT</div>
                <div class="text-xs font-bold text-slate-800">WhatsApp: 0812-3456-7890</div>
            </div>
        </div>
    </div>
    
    <div class="w-full lg:w-96 shrink-0 h-64 rounded-2xl overflow-hidden relative shadow">
        <!-- Store picture or beautiful vector -->
        <img 
            src="https://images.unsplash.com/photo-1531297484001-80022131f5a1?auto=format&fit=crop&w=600&q=80" 
            alt="Bandung Computer Store" 
            class="w-full h-full object-cover" 
        />
        <div class="absolute inset-0 bg-slate-900/40 p-4 flex flex-col justify-end">
            <div class="text-xs font-bold text-white uppercase tracking-wider">Jam Operasional</div>
            <div class="text-lg font-black text-white">09:00 - 21:00 WITA</div>
        </div>
    </div>
</section>
