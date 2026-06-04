<!-- PRODUCT DETAILS VIEW WITH HIGH FIDELITY DESIGN SPEC TABS -->
<div class="space-y-10 animate-fade-in" id="product-detail-module" x-data="{ currentTab: 'deskripsi' }">
    
    <!-- Breadcrumbs indicator navigation -->
    <nav class="flex items-center gap-2.5 text-xs text-slate-400 font-semibold" id="breadcrumbs">
        <a href="<?= base_url('/') ?>" class="hover:text-blue-600 transition-colors">Beranda</a>
        <span>/</span>
        <a href="<?= base_url('/katalog') ?>" class="hover:text-blue-600 transition-colors">Katalog</a>
        <span>/</span>
        <span class="text-slate-650 truncate max-w-sm font-bold"><?= esc($product['name']) ?></span>
    </nav>

    <!-- Main upper content (Product grid, specs card info) -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8" id="product-overview-box">
        
        <!-- LEFT COLUMN: Large Image Display & Safety Badges (5 cols) -->
        <div class="lg:col-span-5 flex flex-col gap-4" id="detail-left-col">
            <div class="relative aspect-square sm:aspect-video lg:aspect-square bg-white border border-slate-100 rounded-3xl overflow-hidden shadow-xs flex items-center justify-center p-6">
                <!-- Floating Stamp (Orange-yellow banner) -->
                <?php if (!empty($product['badge'])): ?>
                    <span class="absolute top-4 left-4 z-10 px-3 py-1.5 text-[9px] font-black rounded-lg uppercase tracking-wider shadow-sm
                        <?= $product['badge'] === 'GAMING' ? 'bg-red-600 text-white' : 
                            ($product['badge'] === 'BEST SELLER' ? 'bg-amber-500 text-white' : 
                            ($product['badge'] === 'CREATOR' ? 'bg-purple-600 text-white' : 'bg-emerald-600 text-white')) ?>">
                        <?= $product['badge'] ?>
                    </span>
                <?php endif; ?>

                <img 
                    src="<?= $product['image'] ?>" 
                    alt="<?= esc($product['name']) ?>" 
                    class="w-full h-full object-cover rounded-2xl" 
                    referrerpolicy="no-referrer"
                    id="detail-main-img"
                />
            </div>

            <!-- Quick Service Guarantee Cards below image -->
            <div class="grid grid-cols-3 gap-3 font-semibold text-slate-700" id="service-value-labels">
                <div class="bg-blue-50/50 p-3 rounded-2xl flex flex-col items-center justify-center text-center border border-blue-100/50">
                    <svg class="w-5 h-5 text-blue-600 mb-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"></path>
                    </svg>
                    <span class="text-[9px] font-black text-slate-800 uppercase leading-none mt-1 shadow-xs">100% ORIGINAL</span>
                    <p class="text-[8px] text-slate-400 mt-0.5 font-medium">Garansi Resmi</p>
                </div>
                <div class="bg-emerald-50/50 p-3 rounded-2xl flex flex-col items-center justify-center text-center border border-emerald-100/50">
                    <svg class="w-5 h-5 text-emerald-600 mb-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <rect x="1" y="3" width="15" height="13"></rect>
                        <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"></polygon>
                        <circle cx="5.5" cy="18.5" r="2.5"></circle>
                        <circle cx="18.5" cy="18.5" r="2.5"></circle>
                    </svg>
                    <span class="text-[9px] font-black text-slate-800 uppercase leading-none mt-1 shadow-xs">SIAP KIRIM</span>
                    <p class="text-[8px] text-slate-400 mt-0.5 font-medium">Instan Kalsel</p>
                </div>
                <div class="bg-amber-50/50 p-3 rounded-2xl flex flex-col items-center justify-center text-center border border-amber-100/50">
                    <svg class="w-5 h-5 text-amber-600 mb-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M21.5 2v6h-6M21.34 15.57a10 10 0 1 1-.57-8.38l5.67-5.67"></path>
                    </svg>
                    <span class="text-[9px] font-black text-slate-800 uppercase leading-none mt-1 shadow-xs">GARANSI TOKO</span>
                    <p class="text-[8px] text-slate-400 mt-0.5 font-medium">14 Hari Ganti Baru</p>
                </div>
            </div>
        </div>

        <!-- RIGHT COLUMN: Specifications, Price, Wishlist, and Alpine Tabs (7 cols) -->
        <div class="lg:col-span-7 flex flex-col gap-6" id="detail-right-col">
            
            <div class="flex flex-col gap-2">
                <div class="flex items-center justify-between">
                    <span class="text-[11px] text-blue-650 font-black tracking-widest uppercase"><?= esc($product['nama_merk']) ?></span>
                    <span class="text-xs bg-slate-100 text-slate-655 font-bold px-2.5 py-1 rounded-lg leading-none"><?= esc($product['nama_kategori']) ?></span>
                </div>
                <h2 class="text-2xl md:text-3xl font-black text-slate-800 tracking-tight leading-snug">
                    <?= esc($product['name']) ?>
                </h2>
                
                <!-- Stars scoring indicator -->
                <div class="flex items-center gap-2 mt-1 header-ratings">
                    <div class="flex items-center text-yellow-400">
                        <?php 
                        $starsCount = round($product['rating']);
                        for ($i = 1; $i <= 5; $i++): 
                        ?>
                            <span class="text-base <?= $i <= $starsCount ? 'text-yellow-400' : 'text-slate-200' ?>">★</span>
                        <?php endfor; ?>
                    </div>
                    <span class="text-sm font-bold text-slate-800"><?= number_format($product['rating'], 1) ?> / 5.0</span>
                    <span class="text-slate-300">•</span>
                    <span class="text-xs text-slate-500 font-semibold">(<?= count($reviews) ?> Ulasan Pelanggan)</span>
                </div>
            </div>

            <!-- Price Showroom Block with Inline Option for Wishlist Actions -->
            <div class="bg-slate-50 p-5 rounded-3xl border border-slate-100 flex items-center justify-between gap-4">
                <div>
                    <h5 class="text-[10px] text-slate-400 font-extrabold tracking-wider uppercase mb-1">Harga Showroom Banjarmasin</h5>
                    <h4 class="text-2xl md:text-3xl font-black text-blue-600 tracking-tight leading-none">
                        Rp <?= number_format($product['price'], 0, ',', '.') ?>
                    </h4>
                </div>

                <!-- Toggle Wishlist button capsule -->
                <a 
                    href="<?= base_url('/wishlist/toggle/' . $product['id']) ?>" 
                    class="px-5 py-3 rounded-2xl font-bold text-xs flex items-center gap-2 border transition-all cursor-pointer shadow-xs
                    <?= ($isWishlisted ?? false) ? 'bg-rose-50 text-rose-600 border-rose-200 shadow-sm' : 'bg-white hover:bg-slate-50 text-slate-700 border-slate-250 hover:scale-[1.02]' ?>"
                    id="btn-wishlist-toggle"
                >
                    <svg class="w-4 h-4 <?= ($isWishlisted ?? false) ? 'fill-rose-500 text-rose-500' : 'text-slate-400' ?>" fill="<?= ($isWishlisted ?? false) ? 'currentColor' : 'none' ?>" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.09C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54L12 21.35z"></path>
                    </svg>
                    <span><?= ($isWishlisted ?? false) ? 'Disimpan di Wishlist' : 'Tambah Ke Wishlist' ?></span>
                </a>
            </div>

            <!-- WhatsApp Inquire Support Strip -->
            <div class="flex items-center justify-between p-3.5 bg-emerald-50 rounded-2xl border border-emerald-100/70 text-xs text-slate-800 font-semibold" id="contact-showroom-bar">
                <div class="flex items-center gap-2 text-slate-700">
                    <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="currentColor" viewBox="0 0 24 24"><path d="M12.012 2C6.5 2 2.012 6.5 2.012 12a9.96 9.96 0 002.32 6.452L2.012 22l3.65-2.012a9.927 9.927 0 006.35 1.012c5.512 0 10-4.488 10-10S17.525 2 12.012 2zm.012 18.012a7.994 7.994 0 01-4.743-1.542l-.34-.234-2.145 1.18.232-2.14-.24-.345a7.995 7.995 0 01-1.222-4.148c0-4.412 3.587-8 8-8s8 3.588 8 8-3.588 8-8 8z"/></svg>
                    <span>Konsul unit &amp; ketersediaan stok fisik di Banjarmasin?</span>
                </div>
                <a 
                    href="https://api.whatsapp.com/send?phone=6281234567890&text=Halo%20Bandung%20Computer,%20saya%20tertarik%20dengan%20unit%20<?= urlencode($product['name']) ?>" 
                    target="_blank" 
                    class="px-3.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-[10px] font-black transition-colors shadow-xs uppercase tracking-wide"
                >
                    Chat Whatsapp
                </a>
            </div>

            <!-- TABS ROW INDICATION SELECTOR -->
            <div class="border-b border-slate-200 flex gap-4" id="specification-tabs">
                <button
                    @click="currentTab = 'deskripsi'"
                    class="pb-3 text-sm font-bold border-b-2 transition-colors cursor-pointer flex items-center gap-2 focus:outline-none"
                    :class="currentTab === 'deskripsi' ? 'border-blue-600 text-blue-600 font-extrabold' : 'border-transparent text-slate-400 hover:text-slate-800'"
                    id="tab-btn-description"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                        <polyline points="14 2 14 8 20 8"></polyline>
                        <line x1="16" y1="13" x2="8" y2="13"></line>
                        <line x1="16" y1="17" x2="8" y2="17"></line>
                        <polyline points="10 9 9 9 8 9"></polyline>
                    </svg>
                    <span>Sajian Deskripsi</span>
                </button>
                <button
                    @click="currentTab = 'specs'"
                    class="pb-3 text-sm font-bold border-b-2 transition-colors cursor-pointer flex items-center gap-2 focus:outline-none"
                    :class="currentTab === 'specs' ? 'border-blue-600 text-blue-600 font-extrabold' : 'border-transparent text-slate-400 hover:text-slate-800'"
                    id="tab-btn-specs"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="3"></circle>
                        <path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"></path>
                    </svg>
                    <span>Spesifikasi Lengkap</span>
                </button>
                <button
                    @click="currentTab = 'ulasan'"
                    class="pb-3 text-sm font-bold border-b-2 transition-colors cursor-pointer flex items-center gap-2 focus:outline-none"
                    :class="currentTab === 'ulasan' ? 'border-blue-600 text-blue-600 font-extrabold' : 'border-transparent text-slate-400 hover:text-slate-800'"
                    id="tab-btn-reviews"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
                    </svg>
                    <span>Ulasan &amp; Rating (<?= count($reviews) ?>)</span>
                </button>
            </div>

            <!-- ACTIVE CONTENT ACCORDING TO TABS -->
            <div class="min-h-[220px]" id="tab-content-render">
                
                <!-- TABS CONTENT: DESKRIPSI -->
                <div x-show="currentTab === 'deskripsi'" class="flex flex-col gap-4">
                    <p class="text-slate-700 text-sm leading-relaxed text-justify">
                        <?= esc($product['description']) ?>
                    </p>
                    <div class="mt-4 bg-blue-50/50 rounded-2xl p-4 border border-blue-105">
                        <h4 class="text-xs font-black text-blue-850 uppercase tracking-widest block mb-2">Mengapa Membeli di Bandung Computer?</h4>
                        <ul class="text-xs text-slate-700 space-y-2.5 leading-relaxed font-semibold">
                            <li class="flex items-start gap-2">
                                <span class="text-blue-600 font-bold shrink-0">•</span>
                                <span>Unit dijamin 100% Baru, Segel, dan Original bergaransi vendor resmi manufaktur.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-blue-600 font-bold shrink-0">•</span>
                                <span>Gratis konsultasi teknis pemakaian serta panduan registrasi garansi.</span>
                            </li>
                            <li class="flex items-start gap-2">
                                <span class="text-blue-600 font-bold shrink-0">•</span>
                                <span>Tim teknisi andalan kami siap melayani klaim garansi yang cepat &amp; transparan bagi sobat Banjarmasin.</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- TABS CONTENT: SPECS -->
                <div x-show="currentTab === 'specs'" class="flex flex-col gap-3" style="display: none;">
                    <?php if ($product['nama_kategori'] === 'Laptop'): ?>
                        <table class="w-full text-xs text-left border-collapse rounded-xl overflow-hidden shadow-xs">
                            <thead>
                                <tr class="bg-slate-100 text-slate-600 border-b border-white">
                                    <th class="p-3 font-extrabold uppercase tracking-wide">Parameter Hardware</th>
                                    <th class="p-3 font-extrabold uppercase tracking-wide">Nilai Spesifikasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="p-3 font-bold text-slate-500 uppercase bg-slate-50/50 w-1/3">Processor</td>
                                    <td class="p-3 text-slate-800 font-bold"><?= esc($product['specs_processor']) ?></td>
                                </tr>
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="p-3 font-bold text-slate-500 uppercase bg-slate-50/50">Memori RAM</td>
                                    <td class="p-3 text-slate-800 font-bold"><?= esc($product['specs_ram']) ?></td>
                                </tr>
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="p-3 font-bold text-slate-500 uppercase bg-slate-50/50">Penyimpanan SSD</td>
                                    <td class="p-3 text-slate-800 font-bold"><?= esc($product['specs_storage']) ?></td>
                                </tr>
                                <tr class="hover:bg-slate-50/60 transition-colors">
                                    <td class="p-3 font-bold text-slate-500 uppercase bg-slate-50/50">VGA Card</td>
                                    <td class="p-3 text-slate-800 font-bold"><?= esc($product['specs_vga']) ?></td>
                                </tr>
                                
                                <!-- Render other customized properties if exist inside json -->
                                <?php 
                                    $json = json_decode($product['specs_others'], true);
                                    if (!empty($json)):
                                    foreach ($json as $k => $v):
                                ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="p-3 font-bold text-slate-500 uppercase bg-slate-50/50 tracking-wider text-[10px]"><?= esc(str_replace('_', ' ', $k)) ?></td>
                                        <td class="p-3 text-slate-800 font-bold"><?= esc($v) ?></td>
                                    </tr>
                                <?php endforeach; endif; ?>
                            </tbody>
                        </table>
                    <?php else: ?>
                        <table class="w-full text-xs text-left border-collapse rounded-xl overflow-hidden shadow-xs">
                            <thead>
                                <tr class="bg-slate-100 text-slate-600 border-b border-white">
                                    <th class="p-3 font-extrabold uppercase tracking-wide">Parameter Hardware</th>
                                    <th class="p-3 font-extrabold uppercase tracking-wide">Nilai Spesifikasi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 bg-white">
                                <?php 
                                    $json = json_decode($product['specs_others'], true);
                                    if (!empty($json)):
                                    foreach ($json as $k => $v):
                                ?>
                                    <tr class="hover:bg-slate-50/60 transition-colors">
                                        <td class="p-3 font-bold text-slate-500 uppercase bg-slate-50/50 w-1/3 tracking-wider text-[10px]"><?= esc(str_replace('_', ' ', $k)) ?></td>
                                        <td class="p-3 text-slate-800 font-bold"><?= esc($v) ?></td>
                                    </tr>
                                <?php endforeach; else: ?>
                                    <tr>
                                        <td class="p-3 text-slate-400 italic text-center" colspan="2">Spesifikasi tabular tidak tersedia</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    <?php endif; ?>
                </div>

                <!-- TABS CONTENT: ULASAN & FEEDBACKS -->
                <div x-show="currentTab === 'ulasan'" class="flex flex-col gap-6" style="display: none;">
                    
                    <!-- Review List Past Feeds -->
                    <div class="flex flex-col gap-3">
                        <h5 class="text-[10px] font-black text-slate-400 uppercase tracking-widest block mb-1">Daftar Feedback Member</h5>
                        
                        <?php if (empty($reviews)): ?>
                            <div class="text-center py-6 text-slate-400 bg-slate-50 rounded-2xl border border-slate-100 border-dashed text-xs font-semibold">
                                Belum ada ulasan untuk produk showroom ini. Jadilah yang pertama memberikan review tepercaya Anda!
                            </div>
                        <?php else: ?>
                            <div class="space-y-4 max-h-[300px] overflow-y-auto pr-1">
                                <?php foreach ($reviews as $rev): ?>
                                    <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex flex-col gap-2">
                                        <div class="flex items-center justify-between gap-2">
                                            <div class="flex items-center gap-2.5">
                                                <div class="w-8 h-8 rounded-full bg-blue-105 border border-blue-200 text-blue-600 flex items-center justify-center font-black text-xs uppercase shadow-xs">
                                                    <?= substr($rev['fullName'], 0, 1) ?>
                                                </div>
                                                <div>
                                                    <p class="text-xs font-extrabold text-slate-850 leading-none"><?= esc($rev['fullName']) ?></p>
                                                    <p class="text-[9px] text-slate-400 mt-0.5 leading-none font-semibold">Aktif Member</p>
                                                </div>
                                            </div>
                                            
                                            <div class="text-right">
                                                <span class="text-yellow-400 text-xs tracking-tight">
                                                    <?= str_repeat('★', $rev['rating']) . str_repeat('☆', 5 - $rev['rating']) ?>
                                                </span>
                                                <span class="text-[9px] text-slate-400 font-bold block mt-0.5"><?= $rev['date'] ?></span>
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-700 italic font-semibold leading-relaxed mt-1 pl-10">
                                            "<?= esc($rev['comment']) ?>"
                                        </p>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <!-- Reviews posting engine -->
                    <div class="border-t border-slate-100 pt-6">
                        <h4 class="text-xs font-black text-slate-900 uppercase tracking-widest mb-3">Tulis Ulasan Anda</h4>
                        
                        <?php if (session()->has('user')): ?>
                            <?php 
                                // Check if user already leaves a review earlier to avoid duplication (Hihg-fidelity feedback screenshot)
                                $hasReviewed = false;
                                foreach ($reviews as $rev) {
                                    if (session()->get('user')['fullName'] === $rev['fullName']) {
                                        $hasReviewed = true;
                                        break;
                                    }
                                }
                            ?>

                            <?php if ($hasReviewed): ?>
                                <!-- Duplicate warning container (exact text & style of Image 7) -->
                                <div class="bg-amber-50 rounded-2xl p-4 border border-amber-100 flex items-start gap-2.5 text-xs text-amber-800">
                                    <svg class="w-5 h-5 shrink-0 text-amber-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path>
                                        <line x1="12" y1="9" x2="12" y2="13"></line>
                                        <line x1="12" y1="17" x2="12.01" y2="17"></line>
                                    </svg>
                                    <div>
                                        <p class="font-extrabold text-[12px] uppercase tracking-wide">Anda Sudah Memberikan Ulasan</p>
                                        <p class="mt-1 font-semibold leading-relaxed text-amber-700/90 text-justify">
                                            Anda sudah memposting ulasan Anda untuk produk komputer/aksesoris ini sebelumnya. Terima kasih telah membagikan tanggapan tepercaya Anda kepada pelanggan kami.
                                        </p>
                                    </div>
                                </div>
                            <?php else: ?>
                                <form action="<?= base_url('/detail/add_review/' . $product['id']) ?>" method="POST" class="flex flex-col gap-4">
                                    <div x-data="{ userRating: 5 }" class="flex items-center gap-2">
                                        <span class="text-xs text-slate-500 font-bold">Bintang Penilaian:</span>
                                        <div class="flex gap-1">
                                            <template x-for="i in 5">
                                                <button 
                                                    type="button" 
                                                    @click="userRating = i" 
                                                    class="p-0.5 cursor-pointer hover:scale-110 transition-transform focus:outline-none text-2xl"
                                                    :class="i <= userRating ? 'text-amber-400' : 'text-slate-200'"
                                                    x-text="'★'"
                                                ></button>
                                            </template>
                                        </div>
                                        <input type="hidden" name="rating" :value="userRating" />
                                    </div>

                                    <textarea 
                                        name="comment" 
                                        rows="3" 
                                        placeholder="Ketik ulasan jujur Anda di sini... (Contoh: Barang bagus, pelayanan Bandung Computer Banjarmasin mantap!)" 
                                        class="w-full bg-slate-50 border border-slate-100 rounded-xl p-3 text-xs text-slate-800 focus:outline-none focus:bg-white focus:border-blue-500 focus:ring-1 focus:ring-blue-100 transition-all font-semibold placeholder-slate-400 shadow-inner"
                                        required
                                    ></textarea>

                                    <button 
                                        type="submit" 
                                        class="self-end px-5 py-2.5 bg-blue-600 text-white font-black text-xs rounded-xl shadow-md hover:bg-blue-700 transition-all cursor-pointer flex items-center gap-1.5"
                                    >
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                            <line x1="22" y1="2" x2="11" y2="13"></line>
                                            <polygon points="22 2 15 22 11 13 2 9 22 2"></polygon>
                                        </svg>
                                        <span>Kirim Ulasan</span>
                                    </button>
                                </form>
                            <?php endif; ?>

                        <?php else: ?>
                            <div class="bg-blue-50 rounded-2xl p-4 border border-blue-100 flex items-start gap-3 text-xs text-blue-900 leading-relaxed font-semibold">
                                <svg class="w-5 h-5 shrink-0 text-blue-600 mt-0.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <circle cx="12" cy="12" r="10"></circle>
                                    <line x1="12" y1="16" x2="12" y2="12"></line>
                                    <line x1="12" y1="8" x2="12.01" y2="8"></line>
                                </svg>
                                <div>
                                    <p class="font-extrabold">Ingin memberikan rating &amp; ulasan?</p>
                                    <p class="mt-0.5 font-medium text-slate-650">
                                        Khusus member Bandung Computer yang telah terverifikasi. Silakan login terlebih dahulu untuk menyampaikan pengalaman belanja Anda kepada yang lain.
                                    </p>
                                    <a 
                                        href="<?= base_url('/auth') ?>" 
                                        class="inline-block mt-3 px-4 py-1.5 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors cursor-pointer font-bold shrink-0 shadow-xs"
                                    >
                                        Login Sekarang
                                    </a>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

            </div>
        </div>

    </div>

    <!-- SUGGESTED RELATED LAPTOPS (Rekomendasi Produk Komparatif) -->
    <?php if (!empty($related_products)): ?>
        <section class="space-y-6 pt-8 border-t border-slate-100" id="product-similar-recommendations">
            <div>
                <h3 class="text-base font-black text-slate-400 uppercase tracking-widest leading-none">🚨 Rekomendasi Produk Komparatif</h3>
                <h4 class="text-xl font-extrabold text-slate-900 tracking-tight mt-1.5">Produk Sejenis yang Dapat Anda Bandingkan</h4>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6" id="similar-grid">
                <?php foreach ($related_products as $rp): ?>
                    <div 
                        onclick="window.location.href='<?= base_url('/detail/' . $rp['id']) ?>'"
                        class="bg-white rounded-2xl border border-slate-100 p-4 flex flex-col shadow-xs hover:border-blue-400 hover:shadow-md transition-all group cursor-pointer"
                        id="similar-card-<?= $rp['id'] ?>"
                    >
                        <div class="relative aspect-video bg-slate-50 rounded-xl overflow-hidden mb-3">
                            <img 
                                src="<?= $rp['image'] ?>" 
                                alt="<?= esc($rp['name']) ?>" 
                                class="w-full h-full object-cover group-hover:scale-105 transition-transform" 
                                referrerpolicy="no-referrer" 
                            />
                            <div class="absolute top-2 left-2">
                                <span class="bg-slate-800 text-[8px] font-black text-white px-2 py-0.5 rounded tracking-tighter uppercase">
                                    <?= esc($rp['nama_merk']) ?>
                                </span>
                            </div>
                        </div>

                        <h5 class="font-extrabold text-slate-800 text-xs line-clamp-1 group-hover:text-blue-600 transition-colors leading-tight"><?= esc($rp['name']) ?></h5>
                        <span class="text-blue-600 font-extrabold text-xs block mt-1">Rp <?= number_format($rp['price'], 0, ',', '.') ?></span>
                        
                        <div class="flex items-center gap-1 mt-2 text-[10px] text-slate-500 font-bold">
                            <span class="text-yellow-400">★</span>
                            <span><?= number_format($rp['rating'], 1) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </section>
    <?php endif; ?>

</div>
