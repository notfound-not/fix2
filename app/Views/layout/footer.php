    </main>

    <!-- Footer Area Section -->
    <footer class="bg-white border-t border-slate-100 py-8 px-4 md:px-8 mt-auto" id="app-foot">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row items-center justify-between text-xs text-slate-400 gap-4">
            <div class="flex flex-col md:flex-row gap-2 md:gap-6 uppercase tracking-wider text-center md:text-left font-bold" id="foot-left">
                <span>© 2026 Bandung Computer Banjarmasin</span>
                <span class="text-blue-600 font-semibold text-center-sm">Jam Operasional Showroom: 09:00 - 21:00 WITA</span>
            </div>
            
            <div class="flex items-center gap-6" id="foot-right">
                <span class="flex items-center gap-1.5 font-bold">
                    <span class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse" />
                    <span class="text-slate-600">Toko Buka (UTC+8)</span>
                </span>
                <span class="hover:text-blue-600 cursor-pointer transition-colors hover:underline">Bantuan Layanan</span>
                <span class="hover:text-blue-600 cursor-pointer transition-colors hover:underline">Kebijakan Garansi</span>
            </div>
        </div>
    </footer>

    <!-- Compare Drawer Module Widget (Integrated Globally via Alpine / Local Storage) -->
    <div 
        x-data="compareWidget()" 
        @add-compare-global.window="addCompare($event.detail.id, $event.detail.name, $event.detail.image, $event.detail.price, $event.detail.brand, $event.detail.processor, $event.detail.ram, $event.detail.storage, $event.detail.vga)"
        x-show="list.length > 0" 
        class="fixed bottom-6 right-6 z-50 max-w-sm w-full bg-white rounded-2xl shadow-2xl border border-slate-100 p-5 animate-fade-in"
        style="display: none;"
    >
        <div class="flex items-center justify-between mb-3.5">
            <h5 class="font-bold text-slate-800 flex items-center gap-2 text-sm uppercase tracking-wider">
                <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M16 3h5v5M4 20L20 4M21 16v5h-5M15 15l6 6M4 4l5 5"></path></svg>
                Bandingkan (<span x-text="list.length"></span>/2)
            </h5>
            <button @click="clearCompare()" class="text-xs text-slate-400 hover:text-red-500 font-semibold">Reset</button>
        </div>

        <!-- Selected comparison products list -->
        <div class="grid grid-cols-2 gap-2.5 mb-4">
            <template x-for="item in list" :key="item.id">
                <div class="p-2 bg-slate-50 rounded-xl relative flex items-center gap-2 border border-slate-100">
                    <img :src="item.image" class="w-10 h-10 object-cover rounded-md" referrerPolicy="no-referrer" />
                    <div class="min-w-0 flex-1">
                        <p class="text-xs font-bold text-slate-800 truncate" x-text="item.name"></p>
                        <p class="text-[10px] text-blue-600 font-bold" x-text="'Rp ' + Number(item.price).toLocaleString('id-ID')"></p>
                    </div>
                    <button @click="removeCompare(item.id)" class="absolute -top-1.5 -right-1.5 bg-slate-200 hover:bg-red-500 hover:text-white text-slate-700 w-4 h-4 rounded-full flex items-center justify-center text-[8px] font-bold">×</button>
                </div>
            </template>
            <template x-if="list.length === 1">
                <div class="border border-dashed border-slate-200 rounded-xl flex items-center justify-center text-[10px] text-slate-400 p-4">
                    + Pilih 1 lagi
                </div>
            </template>
        </div>

        <button 
            @click="openCompareModal()" 
            class="w-full py-2 bg-blue-600 text-white font-bold rounded-xl text-xs hover:bg-slate-900 transition-colors shadow-lg shadow-blue-100"
            :disabled="list.length < 2"
            :class="list.length < 2 ? 'opacity-50 cursor-not-allowed' : ''"
        >
            Bandingkan Sekarang
        </button>

        <!-- Compare Modal Backdrop -->
        <div x-show="showModal" class="fixed inset-0 bg-slate-950/40 backdrop-blur-sm z-50 flex items-center justify-center p-4">
            <div @click.away="showModal = false" class="bg-white rounded-2xl max-w-4xl w-full max-h-[85vh] overflow-y-auto p-6 md:p-8 animate-fade-in shadow-2xl relative">
                <button @click="showModal = false" class="absolute top-4 right-4 text-slate-400 hover:text-slate-800 text-xl font-bold">×</button>
                
                <h4 class="font-extrabold text-slate-900 text-xl tracking-tight mb-6 flex items-center gap-3">
                    <span class="w-1.5 h-6 bg-blue-600 rounded-full"></span>
                    Perbandingan Spesifikasi Teknis Laptop
                </h4>

                <div class="grid grid-cols-3 divide-x divide-slate-100" x-if="list.length === 2">
                    <!-- Column 1: Labels -->
                    <div class="pr-4 space-y-6 text-xs text-slate-400 font-bold uppercase tracking-wider text-right self-end pb-3">
                        <div class="h-44 flex items-center justify-end">Spesifikasi Utama</div>
                        <div class="py-2.5">Brand / Merek</div>
                        <div class="py-2.5">Processor CPU</div>
                        <div class="py-2.5">Memory RAM</div>
                        <div class="py-2.5">Penyimpanan SSD</div>
                        <div class="py-2.5">Kartu Grafis VGA</div>
                        <div class="py-2.5">Harga Baru</div>
                    </div>

                    <!-- Column 2: Product A -->
                    <div class="px-4 text-center">
                        <div class="h-44 flex flex-col items-center justify-center gap-2">
                            <img :src="list[0]?.image" class="w-20 h-20 object-cover rounded-xl shadow-md" referrerPolicy="no-referrer" />
                            <h6 class="font-bold text-sm text-slate-800 line-clamp-2" x-text="list[0]?.name"></h6>
                        </div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[0]?.brand || '-'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[0]?.processor || 'Tidak spesifik'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[0]?.ram || 'Tidak spesifik'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[0]?.storage || 'Tidak spesifik'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[0]?.vga || 'Tidak spesifik'"></div>
                        <div class="py-2.5 font-extrabold text-base text-blue-600" x-text="'Rp ' + Number(list[0]?.price).toLocaleString('id-ID')"></div>
                    </div>

                    <!-- Column 3: Product B -->
                    <div class="pl-4 text-center">
                        <div class="h-44 flex flex-col items-center justify-center gap-2">
                            <img :src="list[1]?.image" class="w-20 h-20 object-cover rounded-xl shadow-md" referrerPolicy="no-referrer" />
                            <h6 class="font-bold text-sm text-slate-800 line-clamp-2" x-text="list[1]?.name"></h6>
                        </div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[1]?.brand || '-'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[1]?.processor || 'Tidak spesifik'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[1]?.ram || 'Tidak spesifik'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[1]?.storage || 'Tidak spesifik'"></div>
                        <div class="py-2.5 text-sm font-semibold text-slate-700" x-text="list[1]?.vga || 'Tidak spesifik'"></div>
                        <div class="py-2.5 font-extrabold text-base text-blue-600" x-text="'Rp ' + Number(list[1]?.price).toLocaleString('id-ID')"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Alpine Compare Widget Script Handler -->
    <script>
        function compareWidget() {
            return {
                list: JSON.parse(localStorage.getItem('ci4_compare_list')) || [],
                showModal: false,
                
                addCompare(id, name, image, price, brand, processor, ram, storage, vga) {
                    if (this.list.find(i => i.id === id)) {
                        alert("Laptop ini sudah masuk daftar perbandingan!");
                        return;
                    }
                    if (this.list.length >= 2) {
                        alert("Maksimal hanya dapat membandingkan 2 laptop!");
                        return;
                    }
                    this.list.push({ id, name, image, price, brand, processor, ram, storage, vga });
                    localStorage.setItem('ci4_compare_list', JSON.stringify(this.list));
                    window.dispatchEvent(new CustomEvent('compare-sync-update'));
                },

                removeCompare(id) {
                    this.list = this.list.filter(i => i.id !== id);
                    localStorage.setItem('ci4_compare_list', JSON.stringify(this.list));
                    window.dispatchEvent(new CustomEvent('compare-sync-update'));
                },

                clearCompare() {
                    this.list = [];
                    localStorage.removeItem('ci4_compare_list');
                    window.dispatchEvent(new CustomEvent('compare-sync-update'));
                },

                openCompareModal() {
                    if (this.list.length === 2) {
                        this.showModal = true;
                    }
                }
            }
        }
    </script>
</body>
</html>
