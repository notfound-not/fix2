<!-- LOGIN AND REGISTER COMBINED VIEW -->
<div class="max-w-4xl mx-auto py-10 animate-fade-in" id="auth-container" x-data="{ mode: 'login' }">
    
    <div class="bg-white border rounded-3xl overflow-hidden shadow-xl grid grid-cols-1 md:grid-cols-2 min-h-[500px]">
        
        <!-- Side Banner (Left) -->
        <div class="hidden md:block bg-gradient-to-tr from-slate-900 via-indigo-950 to-slate-900 p-8 text-white relative flex flex-col justify-between">
            <div class="absolute inset-0 bg-[linear-gradient(to_right,#ffffff05_1px,transparent_1px)] bg-[size:20px_20px]"></div>
            
            <div class="relative z-10 space-y-2">
                <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center font-bold text-white border border-white/10 shadow hover:scale-105 transition-transform duration-300">★</div>
                <h3 class="font-black text-xl tracking-tight leading-tight pt-4">Bandung Computer Member Club</h3>
                <p class="text-xs text-slate-400">Daftarkan diri Anda untuk menyimpan spesifikasi unit laptop, mengirimkan komparasi bintang ulasan, rilis kupon eksklusif.</p>
            </div>

            <!-- Operational Badge -->
            <div class="p-4 bg-white/5 border border-white/10 rounded-2xl relative z-10">
                <span class="text-[10px] font-bold text-blue-400 uppercase tracking-widest block mb-0.5">Keanggotaan Gratis</span>
                <span class="text-xs text-slate-300">Tanpa biaya bulanan, nikmati dukungan langsung garansi prioritas partner showroom.</span>
            </div>
        </div>

        <!-- Forms Column (Right) -->
        <div class="p-8 md:p-12 flex flex-col justify-center">
            
            <!-- ====== LOGIN BOARD VIEW ====== -->
            <div x-show="mode === 'login'" class="space-y-6">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">Masuk Sebagai Member</h2>
                    <p class="text-xs text-slate-400 mt-1">Gunakan rincian akun Anda untuk melanjutkan aktivitas.</p>
                </div>

                <form action="<?= base_url('/auth/login') ?>" method="POST" class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="nama@email.com" 
                            class="w-full text-xs p-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 w-full"
                            required
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kata Sandi</label>
                        <input 
                            type="password" 
                            name="password" 
                            placeholder="Masukkan password..." 
                            class="w-full text-xs p-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 w-full"
                            required
                        />
                    </div>

                    <button type="submit" class="w-full py-4 bg-blue-600 hover:bg-slate-900 text-white font-bold rounded-xl text-xs transition-colors shadow">
                        Masuk Sekarang
                    </button>
                </form>

                <div class="text-xs text-slate-400 text-center">
                    Belum bergabung? 
                    <button @click="mode = 'register'" class="text-blue-600 font-bold hover:underline">Daftar Akun Baru</button>
                </div>
            </div>

            <!-- ====== REGISTER BOARD VIEW ====== -->
            <div x-show="mode === 'register'" class="space-y-6" style="display: none;">
                <div>
                    <h2 class="text-2xl font-black text-slate-800 tracking-tight leading-tight">Registrasi Member Baru</h2>
                    <p class="text-xs text-slate-400 mt-1">Gabung sekarang dan nikmati penawaran personal laptop.</p>
                </div>

                <form action="<?= base_url('/auth/register') ?>" method="POST" class="space-y-4">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nama Lengkap</label>
                        <input 
                            type="text" 
                            name="fullName" 
                            placeholder="M. Ridwan..." 
                            class="w-full text-xs p-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 w-full"
                            required
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Email</label>
                        <input 
                            type="email" 
                            name="email" 
                            placeholder="nama@email.com" 
                            class="w-full text-xs p-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 w-full"
                            required
                        />
                    </div>

                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kata Sandi Baru</label>
                        <input 
                            type="password" 
                            name="password" 
                            placeholder="Minimal 6 karakter..." 
                            class="w-full text-xs p-3.5 bg-slate-50 border border-slate-200 rounded-xl focus:outline-none focus:border-blue-500 w-full"
                            required
                        />
                    </div>

                    <button type="submit" class="w-full py-4 bg-indigo-600 hover:bg-slate-900 text-white font-bold rounded-xl text-xs transition-colors shadow">
                        Daftar Keanggotaan
                    </button>
                </form>

                <div class="text-xs text-slate-400 text-center">
                    Sudah memiliki akun? 
                    <button @click="mode = 'login'" class="text-blue-600 font-bold hover:underline">Masuk Di Sini</button>
                </div>
            </div>

        </div>

    </div>

</div>
