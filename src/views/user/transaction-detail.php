<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6">
    <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg">
        <div class="flex flex-col">
            <h1 class="text-2xl font-bold text-white mb-1">Detail Transaksi</h1>
            <p class="text-sm text-brand-mute">Order ID: #1234567890</p>
        </div>
        <div>
            <span class="inline-flex items-center gap-1.5 bg-amber-500/20 text-amber-400 text-sm px-3.5 py-1.5 rounded-lg border border-amber-500/30 font-semibold uppercase tracking-wider">
                <i data-lucide="clock" class="w-4 h-4"></i>
                Diproses
            </span>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6">
        <main class="flex flex-col gap-6">
            <!-- Timeline -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="package-check" class="w-5 h-5 text-primary"></i> Status Pengiriman</h2>
                <div class="flex flex-col gap-6 relative pl-6 before:absolute before:left-[7px] before:top-2 before:bottom-2 before:w-[2px] before:bg-white/10">
                    <div class="flex flex-col gap-1.5 relative">
                        <div class="absolute -left-[23px] w-3 h-3 rounded-full bg-emerald-500 border border-emerald-500 z-10"></div>
                        <div class="flex flex-col">
                            <h4 class="text-sm font-semibold text-white">Pesanan Diterima</h4>
                            <p class="text-xs text-brand-mute">10 Juni 2026, 14:30</p>
                            <p class="text-xs text-brand-mute mt-1">Pesanan Anda telah diterima dan sedang diproses</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 relative">
                        <div class="absolute -left-[23px] w-3 h-3 rounded-full bg-emerald-500 border border-emerald-500 z-10"></div>
                        <div class="flex flex-col">
                            <h4 class="text-sm font-semibold text-white">Pembayaran Dikonfirmasi</h4>
                            <p class="text-xs text-brand-mute">10 Juni 2026, 15:45</p>
                            <p class="text-xs text-brand-mute mt-1">Pembayaran telah berhasil diverifikasi</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 relative">
                        <div class="absolute -left-[23px] w-3 h-3 rounded-full bg-emerald-500 border border-emerald-500 z-10"></div>
                        <div class="flex flex-col">
                            <h4 class="text-sm font-semibold text-white">Barang Dikemas</h4>
                            <p class="text-xs text-brand-mute">11 Juni 2026, 09:20</p>
                            <p class="text-xs text-brand-mute mt-1">Barang Anda sedang dikemas oleh warehouse</p>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 relative">
                        <div class="absolute -left-[23px] w-3 h-3 rounded-full bg-primary border-4 border-primary/30 z-10"></div>
                        <div class="flex flex-col">
                            <h4 class="text-sm font-semibold text-primary">Sedang Dikirim</h4>
                            <p class="text-xs text-brand-mute">Estimasi: 13 Juni 2026</p>
                            <p class="text-xs text-brand-mute mt-1">Paket sedang dalam perjalanan ke tujuan</p>
                            <a href="#" class="text-xs text-primary hover:underline font-semibold flex items-center gap-1 mt-2"><i data-lucide="truck" class="w-3.5 h-3.5"></i> Lacak Paket</a>
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5 relative opacity-40">
                        <div class="absolute -left-[23px] w-3 h-3 rounded-full bg-brand-input border border-white/10 z-10"></div>
                        <div class="flex flex-col">
                            <h4 class="text-sm font-semibold text-brand-mute">Tiba di Tujuan</h4>
                            <p class="text-xs text-brand-mute">Menunggu...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="shopping-bag" class="w-5 h-5 text-primary"></i> Produk yang Dipesan</h2>
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                        <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="Keyboard" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-white truncate">Keyboard Mechanical Premium</h4>
                            <p class="text-xs text-brand-mute mb-0.5">SKU: KAO-001</p>
                            <p class="text-xs text-brand-mute">Qty: 1</p>
                        </div>
                        <div class="flex flex-col sm:items-end gap-2 shrink-0">
                            <p class="text-sm font-bold text-primary">Rp 120.000</p>
                            <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 py-1.5 px-3 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors"><i data-lucide="message-square" class="w-3.5 h-3.5"></i> Beri Ulasan</button>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                        <img src="https://images.pexels.com/photos/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-white truncate">Botol Minum Stainless Steel</h4>
                            <p class="text-xs text-brand-mute mb-0.5">SKU: BOT-002</p>
                            <p class="text-xs text-brand-mute">Qty: 2</p>
                        </div>
                        <div class="flex flex-col sm:items-end gap-2 shrink-0">
                            <p class="text-sm font-bold text-primary">Rp 160.000</p>
                            <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 py-1.5 px-3 rounded-lg text-xs font-semibold flex items-center gap-1.5 transition-colors"><i data-lucide="message-square" class="w-3.5 h-3.5"></i> Beri Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="map-pin" class="w-5 h-5 text-primary"></i> Alamat Pengiriman</h2>
                <div class="text-sm">
                    <p class="font-semibold text-white">John Doe</p>
                    <p class="text-xs text-brand-mute mt-0.5">+62 812-3456-7890</p>
                    <p class="text-brand-mute mt-2.5 leading-relaxed">Jl. Merdeka No. 123, Blok C Apt. 5<br>Jakarta Selatan, DKI Jakarta 12000<br>Indonesia</p>
                </div>
            </div>
        </main>

        <!-- Summary Sidebar -->
        <aside class="flex flex-col gap-6">
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-4">
                <h3 class="text-lg font-bold text-white mb-2">Ringkasan Transaksi</h3>

                <div class="flex justify-between items-center text-sm border-b border-white/5 pb-3">
                    <span class="text-brand-mute">No. Pesanan</span>
                    <span class="text-white font-semibold">#1234567890</span>
                </div>

                <div class="flex justify-between items-center text-sm border-b border-white/5 pb-3">
                    <span class="text-brand-mute">Tanggal Pesanan</span>
                    <span class="text-white font-semibold">10 Juni 2026</span>
                </div>

                <div class="flex justify-between items-center text-sm border-b border-white/5 pb-3">
                    <span class="text-brand-mute">Status Pembayaran</span>
                    <span class="inline-flex items-center gap-1 text-emerald-400 font-semibold">
                        <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> Terbayar
                    </span>
                </div>

                <div class="flex justify-between items-center text-sm border-b border-white/5 pb-3">
                    <span class="text-brand-mute">Metode Pembayaran</span>
                    <span class="text-white font-semibold">Transfer Bank BCA</span>
                </div>

                <div class="flex flex-col gap-3 pt-3">
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-brand-mute">Subtotal</span>
                        <span class="text-white font-medium">Rp 280.000</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-brand-mute">Ongkos Kirim</span>
                        <span class="text-white font-medium">Rp 25.000</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-brand-mute">Diskon</span>
                        <span class="text-rose-400 font-semibold">-Rp 10.000</span>
                    </div>
                    <div class="flex justify-between items-center text-sm">
                        <span class="text-brand-mute">Pajak</span>
                        <span class="text-white font-medium">Rp 2.700</span>
                    </div>
                </div>

                <div class="border-t border-white/10 my-1"></div>

                <div class="flex justify-between items-center text-base font-bold text-white">
                    <span class="text-brand-mute font-medium text-sm">Total Pembayaran</span>
                    <span class="text-xl font-extrabold text-primary">Rp 297.700</span>
                </div>

                <button class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-3 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-primary/30 mt-2">
                    <i data-lucide="contact" class="w-4 h-4"></i>
                    Hubungi Penjual
                </button>

                <button class="w-full bg-transparent border border-white/10 hover:bg-white/5 text-white py-3 rounded-lg flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Pesanan
                </button>
            </div>

            <!-- Help Section -->
            <div class="bg-brand-secondary/50 p-5 rounded-xl border border-white/5 shadow-lg flex flex-col gap-2">
                <h4 class="text-sm font-bold text-white flex items-center gap-2"><i data-lucide="help-circle" class="w-4 h-4 text-primary"></i> Butuh Bantuan?</h4>
                <p class="text-xs text-brand-mute leading-relaxed">Jika ada masalah dengan pesanan Anda, hubungi customer service kami.</p>
                <button class="w-full bg-brand-input hover:bg-white/5 border border-white/10 text-white font-semibold py-2.5 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors mt-2">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    Chat Support
                </button>
            </div>
        </aside>
    </div>
</section>

