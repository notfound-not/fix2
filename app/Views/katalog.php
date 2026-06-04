<!-- CATALOG LISTING SCREEN -->
<div class="space-y-8 animate-fade-in" id="catalog-module" x-data="{ 
    compareList: JSON.parse(localStorage.getItem('ci4_compare_list')) || [],
    isCompared(id) {
        return this.compareList.some(item => item.id === id);
    }
}" @compare-sync-update.window="compareList = JSON.parse(localStorage.getItem('ci4_compare_list')) || []">
    
    <form id="filterForm" action="<?= base_url('/katalog') ?>" method="GET" class="space-y-8">
        <!-- Hidden input helpers -->
        <input type="hidden" name="kategori" id="hiddenCategory" value="<?= esc($selectedCategory) ?>" />
        <input type="hidden" name="merk" id="hiddenBrand" value="<?= esc($selectedBrand) ?>" />
        <input type="hidden" name="search" value="<?= esc($searchQuery) ?>" />
        <input type="hidden" name="min_price" id="hiddenMinPrice" value="<?= esc($minPrice) ?>" />

        <!-- Header block with Title & Sorting options -->
        <div class="flex flex-col md:flex-row items-center justify-between gap-4 bg-white p-6 border border-slate-100 rounded-2xl shadow-sm">
            <div>
                <span class="text-[10px] text-slate-400 font-extrabold uppercase tracking-widest block">Katalog Produk</span>
                <h2 class="text-xl md:text-2xl font-black text-slate-800 tracking-tight mt-1">
                    Menampilkan <?= count($products) ?> laptop & aksesoris
                </h2>
            </div>

            <!-- Sorting options drop shadow -->
            <div class="flex items-center gap-2 shrink-0">
                <span class="text-xs font-bold text-slate-400">Urutkan:</span>
                <select 
                    name="sort" 
                    onchange="document.getElementById('filterForm').submit()"
                    class="border border-slate-200 rounded-xl px-4 py-2.5 text-xs font-bold text-slate-700 bg-white hover:border-blue-500 focus:outline-none focus:ring-1 focus:ring-blue-600 cursor-pointer shadow-xs min-w-[200px]"
                >
                    <option value="rating" <?= $sortBy === 'rating' ? 'selected' : '' ?>>Ulasan & Rating Terbaik</option>
                    <option value="harga_asc" <?= $sortBy === 'harga_asc' ? 'selected' : '' ?>>Harga Terendah</option>
                    <option value="harga_desc" <?= $sortBy === 'harga_desc' ? 'selected' : '' ?>>Harga Tertinggi</option>
                    <option value="nama_asc" <?= $sortBy === 'nama_asc' ? 'selected' : '' ?>>Nama Alfabetis (A-Z)</option>
                </select>
            </div>
        </div>

        <!-- Sidebar + Catalog Grid side-by-side -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
            
            <!-- SIDEBAR COLUMN -->
            <div class="lg:col-span-1 space-y-6">
                
                <!-- Base card wrapper -->
                <div class="bg-white p-6 border border-slate-100 rounded-3xl shadow-sm space-y-6">
                    
                    <!-- Search visual reset saring -->
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2.5">
                            <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path d="M12 3c.132 0 .263 0 .393.007a7.5 7.5 0 0 0-7.92 12.446l-2.022 2.022A1 1 0 0 0 3.164 19H8.5a1 1 0 0 0 1-1v-5.336a1 1 0 0 0-1.707-.707L5.807 13.94A5.5 5.5 0 1 1 12 17.5a1 1 0 1 0 0 2 7.5 7.5 0 1 0 0-15z"></path>
                            </svg>
                            <span class="font-extrabold text-slate-800 text-sm tracking-tight font-sans">Saring Pencarian</span>
                        </div>
                        <a href="<?= base_url('/katalog') ?>" class="text-[11px] font-black text-blue-600 hover:underline">Reset All</a>
                    </div>

                    <!-- Kategori select section -->
                    <div class="space-y-3">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block font-sans">Kategori</span>
                        <div class="space-y-2">
                            <!-- Toggle Button 1: Semua -->
                            <button 
                                type="button"
                                onclick="setCategory('Semua')"
                                class="w-full flex items-center justify-between px-4 py-3 border duration-200 transition-all text-xs font-bold rounded-2xl cursor-pointer <?= ($selectedCategory ?? 'Semua') === 'Semua' ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100' : 'bg-slate-50 border-transparent text-slate-700 hover:bg-slate-100/80' ?>"
                            >
                                <span>Semua Produk</span>
                                <?php if (($selectedCategory ?? 'Semua') === 'Semua'): ?>
                                    <span class="text-xs">✓</span>
                                <?php endif; ?>
                            </button>
                            
                            <!-- Toggle Button Loop others -->
                            <?php foreach (['Laptop', 'Printer', 'Aksesoris'] as $cat): ?>
                                <button 
                                    type="button"
                                    onclick="setCategory('<?= $cat ?>')"
                                    class="w-full flex items-center justify-between px-4 py-3 border duration-200 transition-all text-xs font-bold rounded-2xl cursor-pointer <?= ($selectedCategory ?? 'Semua') === $cat ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100' : 'bg-slate-50 border-transparent text-slate-700 hover:bg-slate-100/80' ?>"
                                >
                                    <span><?= $cat ?></span>
                                    <?php if (($selectedCategory ?? 'Semua') === $cat): ?>
                                        <span class="text-xs">✓</span>
                                    <?php endif; ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Merk / Brand selection section -->
                    <div class="space-y-3">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block font-sans">Merk Brand</span>
                        <div class="space-y-2.5">
                            <button 
                                type="button"
                                onclick="setBrand('Semua')"
                                class="w-full block text-center px-4 py-3 border duration-200 transition-all text-xs font-bold rounded-2xl cursor-pointer <?= ($selectedBrand ?? 'Semua') === 'Semua' ? 'bg-blue-600 text-white border-blue-600 shadow-md shadow-blue-100' : 'bg-slate-50 border-transparent text-slate-700 hover:bg-slate-100/80' ?>"
                            >
                                Semua
                            </button>
                            <div class="grid grid-cols-2 gap-2">
                                <?php foreach ($brands as $br): ?>
                                    <?php if ($br !== 'Semua'): ?>
                                        <button 
                                            type="button"
                                            onclick="setBrand('<?= $br ?>')"
                                            class="block text-center px-3 py-2.5 border duration-200 transition-all text-[11px] font-bold rounded-xl cursor-pointer truncate <?= ($selectedBrand ?? 'Semua') === $br ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-slate-50 border-slate-100 text-slate-755 hover:bg-slate-100/80' ?>"
                                        >
                                            <?= $br ?>
                                        </button>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Rentang Harga -->
                    <div class="space-y-4 pt-4 border-t border-slate-100">
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest block font-sans">Rentang Harga</span>
                        <div class="space-y-4" x-data="{ maxPrice: <?= esc($maxPrice) ?> }">
                            <div class="flex items-center justify-between">
                                <span class="text-[11px] font-bold text-slate-405 uppercase tracking-widest font-sans">Maksimal Harga</span>
                                <span class="text-xs font-black text-blue-600" x-text="maxPrice >= 35000000 ? 'Rp 35jt+' : 'Rp ' + Number(maxPrice).toLocaleString('id-ID')"></span>
                            </div>
                            <input 
                                type="range" 
                                name="max_price" 
                                min="500000" 
                                max="35000000" 
                                step="500000"
                                x-model="maxPrice"
                                @change="document.getElementById('filterForm').submit()"
                                class="w-full h-1.5 bg-slate-100 rounded-lg appearance-none cursor-pointer accent-blue-600"
                            />
                            <div class="flex justify-between text-[9px] text-slate-400 font-bold">
                                <span>Rp 500rb</span>
                                <span>Rp 35jt+</span>
                            </div>
                        </div>

                        <!-- Saring Cepat button filters -->
                        <div class="space-y-2 pt-2">
                            <span class="text-[10px] font-bold text-slate-400">Saring Cepat:</span>
                            <?php
                                $cActive1 = ($minPrice == 0 && $maxPrice == 2000000);
                                $cActive2 = ($minPrice == 2000000 && $maxPrice == 10000000);
                                $cActive3 = ($minPrice == 10005000 || ($minPrice == 10000000 && $maxPrice == 25000000));
                                $cActive4 = ($minPrice == 25000000 && $maxPrice == 35000000);
                            ?>
                            <button 
                                type="button"
                                onclick="quickPrice(0, 2000000)"
                                class="w-full text-left px-4 py-2.5 border transition-all text-xs font-semibold rounded-xl text-slate-700 cursor-pointer <?= $cActive1 ? 'bg-blue-50 border-blue-200 text-blue-600 font-black shadow-sm' : 'bg-slate-50 border-transparent hover:bg-slate-100/90' ?>"
                            >
                                Di bawah Rp 2 Juta
                            </button>
                            <button 
                                type="button"
                                onclick="quickPrice(2000000, 10000000)"
                                class="w-full text-left px-4 py-2.5 border transition-all text-xs font-semibold rounded-xl text-slate-700 cursor-pointer <?= $cActive2 ? 'bg-blue-50 border-blue-200 text-blue-600 font-black shadow-sm' : 'bg-slate-50 border-transparent hover:bg-slate-100/90' ?>"
                            >
                                Rp 2 Juta - Rp 10 Juta
                            </button>
                            <button 
                                type="button"
                                onclick="quickPrice(10000000, 25000000)"
                                class="w-full text-left px-4 py-2.5 border transition-all text-xs font-semibold rounded-xl text-slate-700 cursor-pointer <?= $cActive3 ? 'bg-blue-50 border-blue-200 text-blue-600 font-black shadow-sm' : 'bg-slate-50 border-transparent hover:bg-slate-100/90' ?>"
                            >
                                Rp 10 Juta - Rp 25 Juta
                            </button>
                            <button 
                                type="button"
                                onclick="quickPrice(25000000, 35000000)"
                                class="w-full text-left px-4 py-2.5 border transition-all text-xs font-semibold rounded-xl text-slate-700 cursor-pointer <?= $cActive4 ? 'bg-blue-50 border-blue-200 text-blue-600 font-black shadow-sm' : 'bg-slate-50 border-transparent hover:bg-slate-100/90' ?>"
                            >
                                Di atas Rp 25 Juta
                            </button>
                        </div>

                        <!-- Current price bounds indicator tag -->
                        <div class="pt-3 border-t border-slate-100 text-center">
                            <span class="inline-block px-4 py-2.5 bg-slate-50 border border-slate-100 rounded-xl text-xs font-bold text-slate-800">
                                Rp <?= number_format($minPrice, 0, ',', '.') ?> - Rp <?= number_format($maxPrice, 0, ',', '.') ?>
                            </span>
                        </div>
                    </div>

                </div>
            </div>

            <!-- PRODUCT CATALOG LISTING GRID COLUMN -->
            <div class="lg:col-span-3">
                <?php if (empty($products)): ?>
                    <!-- Empty result container -->
                    <div class="bg-white border border-slate-100 rounded-3xl p-16 text-center shadow-sm flex flex-col items-center justify-center gap-4">
                        <div class="w-16 h-16 bg-slate-50 rounded-2xl border border-slate-105 flex items-center justify-center text-3xl">🔍</div>
                        <div>
                            <h4 class="font-extrabold text-slate-800 text-base">Produk Tidak Ditemukan</h4>
                            <p class="text-xs text-slate-400 mt-1.5 max-w-sm mx-auto leading-relaxed">Coba sesuaikan kata kunci pencarian Anda atau kembalikan filter kategori, merk, dan rentang harga.</p>
                        </div>
                        <a href="<?= base_url('/katalog') ?>" class="px-5 py-2.5 bg-blue-600 text-white font-bold rounded-xl text-xs shadow-md shadow-blue-105 tracking-tight transition-colors hover:bg-blue-500">Reset Search</a>
                    </div>
                <?php else: ?>
                    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                        <?php foreach ($products as $p): ?>
                            <div class="bg-white border border-slate-100 hover:border-blue-600/85 rounded-3xl overflow-hidden shadow-sm hover:shadow-xl transition-all duration-300 flex flex-col relative group">
                                
                                <!-- Product Card Image Container -->
                                <div class="relative pt-[62%] bg-slate-50 overflow-hidden shrink-0">
                                    <img 
                                        src="<?= $p['image'] ?>" 
                                        alt="<?= $p['name'] ?>" 
                                        class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" 
                                        referrerpolicy="no-referrer"
                                    />

                                    <!-- Floating upper-left tag badge (GAMING, BEST SELLER, etc.) -->
                                    <?php if (!empty($p['badge'])): ?>
                                        <span class="absolute top-4 left-4 z-10 px-2.5 py-1 text-[9px] font-black rounded-lg uppercase tracking-wider shadow-sm 
                                            <?= $p['badge'] === 'GAMING' ? 'bg-red-650 bg-rose-600 text-white' : 
                                               ($p['badge'] === 'BEST SELLER' ? 'bg-amber-500 text-white' : 
                                               ($p['badge'] === 'CREATOR' ? 'bg-violet-600 text-white' : 'bg-emerald-600 text-white')) ?>">
                                            <?= esc($p['badge']) ?>
                                        </span>
                                    <?php endif; ?>

                                    <!-- Floating Compare trigger button (absolute left-4 directly below the badge or at top-14) -->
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
                                        class="absolute top-12 left-4 z-10 flex items-center gap-1 px-2.5 py-1 bg-white/90 hover:bg-white text-slate-800 font-extrabold text-[9px] uppercase rounded-md tracking-wider transition-all shadow border"
                                        :class="isCompared(<?= $p['id'] ?>) ? 'bg-blue-50 border-blue-500 text-blue-600' : ''"
                                    >
                                        <svg class="w-3 h-3 text-slate-700" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                                            <path d="M16 3h5v5M4 20L20 4M21 16v5h-5M15 15l6 6M4 4l5 5"></path>
                                        </svg>
                                        <span x-text="isCompared(<?= $p['id'] ?>) ? 'TERBANDINGKAN' : 'BANDINGKAN+'"></span>
                                    </button>

                                    <!-- Floating Rating pill (absolute bottom-4 right-4) -->
                                    <div class="absolute bottom-4 right-4 bg-white/95 backdrop-blur-xs px-2.5 py-1 rounded-full flex items-center gap-1 text-[11px] font-extrabold text-slate-800 border border-slate-100 shadow-sm">
                                        <span class="text-amber-400">★</span> 
                                        <span><?= number_format($p['rating'], 1) ?></span> 
                                        <span class="text-slate-400 font-semibold">(<?= $p['reviewCount'] ?>)</span>
                                    </div>
                                </div>

                                <!-- Body specs layout -->
                                <div class="p-5 flex flex-col flex-grow">
                                    <span class="text-[11px] font-black text-blue-600 uppercase tracking-widest block mb-1">
                                        <?= esc($p['nama_merk']) ?>
                                    </span>
                                    <h3 class="font-black text-slate-800 text-base leading-snug hover:text-blue-600 transition-colors line-clamp-1 mb-4">
                                        <a href="<?= base_url('/detail/' . $p['id']) ?>"><?= esc($p['name']) ?></a>
                                    </h3>

                                    <!-- Specification grid matching the layout perfectly -->
                                    <?php if ($p['nama_kategori'] === 'Laptop'): ?>
                                        <div class="space-y-2 border-t border-b border-slate-100 py-4 my-2 font-sans text-xs flex-grow">
                                            <div class="grid grid-cols-12 gap-1 text-[11px]">
                                                <div class="col-span-4 text-slate-450 font-bold uppercase tracking-wider">PROCESSOR:</div>
                                                <div class="col-span-8 text-slate-700 font-bold truncate text-left">
                                                    <?= esc($p['specs_processor'] ?? '-') ?>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 gap-1 text-[11px]">
                                                <div class="col-span-4 text-slate-450 font-bold uppercase tracking-wider">RAM:</div>
                                                <div class="col-span-8 text-slate-700 font-bold truncate text-left">
                                                    <?= esc($p['specs_ram'] ?? '-') ?>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 gap-1 text-[11px]">
                                                <div class="col-span-4 text-slate-450 font-bold uppercase tracking-wider">STORAGE:</div>
                                                <div class="col-span-8 text-slate-700 font-bold truncate text-left">
                                                    <?= esc($p['specs_storage'] ?? '-') ?>
                                                </div>
                                            </div>
                                            <div class="grid grid-cols-12 gap-1 text-[11px]">
                                                <div class="col-span-4 text-slate-450 font-bold uppercase tracking-wider">VGA:</div>
                                                <div class="col-span-8 text-slate-700 font-bold truncate text-left">
                                                    <?= esc($p['specs_vga'] ?? '-') ?>
                                                </div>
                                            </div>
                                        </div>
                                    <?php else: ?>
                                        <?php 
                                            $specs = json_decode($p['specs_others'] ?? '{}', true) ?: [];
                                            $displaySpecs = array_slice($specs, 0, 4);
                                        ?>
                                        <div class="space-y-2 border-t border-b border-slate-100 py-4 my-2 font-sans text-xs flex-grow">
                                            <?php foreach ($displaySpecs as $key => $val): ?>
                                                <div class="grid grid-cols-12 gap-1 text-[11px]">
                                                    <div class="col-span-4 text-slate-450 font-bold uppercase tracking-wider truncate"><?= esc(strtoupper($key)) ?>:</div>
                                                    <div class="col-span-8 text-slate-700 font-bold truncate text-left"><?= esc($val) ?></div>
                                                </div>
                                            <?php endforeach; ?>
                                            <?php for ($i = count($displaySpecs); $i < 4; $i++): ?>
                                                <div class="grid grid-cols-12 gap-1 text-[11px] opacity-0 select-none">
                                                    <div class="col-span-4">-</div>
                                                    <div class="col-span-8">-</div>
                                                </div>
                                            <?php endfor; ?>
                                        </div>
                                    <?php endif; ?>

                                    <!-- Bottom section Actions and Pricing -->
                                    <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                                        <div>
                                            <div class="text-[9px] text-slate-400 font-extrabold uppercase tracking-widest block">Harga</div>
                                            <div class="font-black text-blue-600 text-sm md:text-base leading-none mt-1">
                                                Rp <?= number_format($p['price'], 0, ',', '.') ?>
                                            </div>
                                        </div>

                                        <a 
                                            href="<?= base_url('/detail/' . $p['id']) ?>" 
                                            class="px-5 py-2.5 bg-slate-50 border border-slate-200/60 group-hover:bg-blue-600 group-hover:text-white group-hover:border-blue-600 text-slate-700 font-extrabold rounded-xl text-xs font-sans tracking-tight transition-all duration-350 shadow-flex items-center justify-center shrink-0 cursor-pointer"
                                        >
                                            Lihat Detail
                                        </a>
                                    </div>

                                </div>

                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>

        </div>

    </form>
    
    <!-- Helpers JS section inside Alpine bounds -->
    <script>
        function setCategory(cat) {
            document.getElementById('hiddenCategory').value = cat;
            document.getElementById('filterForm').submit();
        }
        function setBrand(brand) {
            document.getElementById('hiddenBrand').value = brand;
            document.getElementById('filterForm').submit();
        }
        function quickPrice(min, max) {
            document.getElementById('hiddenMinPrice').value = min;
            document.getElementById('filterForm').max_price.value = max;
            document.getElementById('filterForm').submit();
        }
    </script>

</div>
