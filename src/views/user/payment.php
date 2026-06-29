<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6">
    <header class="mb-4">
        <h1 class="text-3xl font-extrabold text-white mb-2">Status Pembayaran</h1>
        <p class="text-sm text-brand-mute">Order #1234567890</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6">
        <!-- Main Content -->
        <main class="flex flex-col gap-6">
            <!-- Payment Status -->
            <div class="bg-emerald-500/10 border border-emerald-500/20 p-6 rounded-xl shadow-lg flex flex-col items-center text-center gap-4">
                <div class="w-16 h-16 rounded-full bg-emerald-500/20 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-10 h-10 text-emerald-400"></i>
                </div>
                <h2 class="text-xl font-bold text-white">Pembayaran Berhasil!</h2>
                <p class="text-brand-mute text-sm max-w-md leading-relaxed">Transaksi Anda telah berhasil diproses. Terima kasih telah berbelanja dengan kami.</p>
            </div>

            <!-- Payment Details -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="credit-card" class="w-5 h-5 text-primary"></i> Rincian Pembayaran</h2>
                <div class="flex flex-col gap-3">
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Nama Pemesan</span>
                        <span class="text-white font-semibold">John Doe</span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Nomor Pesanan</span>
                        <span class="text-white font-semibold">ORD-2026-001234</span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Tanggal Transaksi</span>
                        <span class="text-white font-semibold">10 Juni 2026, 14:30</span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Metode Pembayaran</span>
                        <span class="text-white font-semibold">Transfer Bank BCA</span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Status</span>
                        <span>
                            <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">
                                <i data-lucide="check" class="w-3 h-3"></i> Terbayar
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bank Transfer Details -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="building-2" class="w-5 h-5 text-primary"></i> Bukti Transfer</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="flex flex-col gap-1 border-b border-white/5 sm:border-none pb-2 sm:pb-0">
                        <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase">Bank Pengirim</p>
                        <p class="text-sm font-semibold text-white">Bank Mandiri</p>
                    </div>
                    <div class="flex flex-col gap-1 border-b border-white/5 sm:border-none pb-2 sm:pb-0">
                        <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase">Nomor Rekening Pengirim</p>
                        <p class="text-sm font-semibold text-white">123456789012</p>
                    </div>
                    <div class="flex flex-col gap-1 border-b border-white/5 sm:border-none pb-2 sm:pb-0">
                        <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase">Nama Pengirim</p>
                        <p class="text-sm font-semibold text-white">JOHN DOE</p>
                    </div>
                    <div class="flex flex-col gap-1 border-b border-white/5 sm:border-none pb-2 sm:pb-0">
                        <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase">Waktu Transfer</p>
                        <p class="text-sm font-semibold text-white">10 Juni 2026, 14:25:15</p>
                    </div>
                    <div class="flex flex-col gap-1 sm:col-span-2">
                        <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase">Referensi Transfer</p>
                        <p class="text-sm font-semibold text-primary select-all">20260610.142515.ABC123DEF</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="shopping-bag" class="w-5 h-5 text-primary"></i> Ringkasan Pesanan</h2>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                        <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="Keyboard" class="w-14 h-14 rounded-lg object-cover border border-white/10 shadow-md">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">Keyboard Mechanical Premium</p>
                            <p class="text-xs text-brand-mute">1 × Rp 120.000</p>
                        </div>
                        <div class="text-sm font-bold text-primary">Rp 120.000</div>
                    </div>

                    <div class="flex items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                        <img src="https://via.placeholder.com/60/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="w-14 h-14 rounded-lg object-cover border border-white/10 shadow-md">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">Botol Minum Stainless Steel</p>
                            <p class="text-xs text-brand-mute">2 × Rp 80.000</p>
                        </div>
                        <div class="text-sm font-bold text-primary">Rp 160.000</div>
                    </div>
                </div>
            </div>

            <!-- Invoice -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="file-text" class="w-5 h-5 text-primary"></i> Invoice</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider">Deskripsi</th>
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Jumlah</th>
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Harga Satuan</th>
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="border-b border-white/5">
                                <td class="py-3 text-white">Keyboard Mechanical Premium</td>
                                <td class="py-3 text-right text-white">1</td>
                                <td class="py-3 text-right text-white">Rp 120.000</td>
                                <td class="py-3 text-right text-white">Rp 120.000</td>
                            </tr>
                            <tr class="border-b border-white/5">
                                <td class="py-3 text-white">Botol Minum Stainless Steel</td>
                                <td class="py-3 text-right text-white">2</td>
                                <td class="py-3 text-right text-white">Rp 80.000</td>
                                <td class="py-3 text-right text-white">Rp 160.000</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="flex flex-col gap-3 mt-4 border-t border-white/10 pt-4 max-w-sm ml-auto">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Subtotal</span>
                            <span class="text-white font-semibold">Rp 280.000</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Ongkos Kirim</span>
                            <span class="text-white font-semibold">Rp 25.000</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Diskon Promo</span>
                            <span class="text-rose-400 font-semibold">-Rp 10.000</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Pajak (PPN)</span>
                            <span class="text-white font-semibold">Rp 2.700</span>
                        </div>
                        <div class="flex justify-between items-center text-base font-bold pt-2 text-white border-t border-white/5 mt-1">
                            <span class="text-brand-mute font-medium text-sm">Total Pembayaran</span>
                            <span class="text-lg font-extrabold text-primary">Rp 297.700</span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3">
                    <button class="flex-1 sm:flex-initial bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm transition-colors"><i data-lucide="download" class="w-4 h-4"></i> Unduh Invoice</button>
                    <button class="flex-1 sm:flex-initial bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm transition-colors"><i data-lucide="printer" class="w-4 h-4"></i> Cetak</button>
                </div>
            </div>
        </main>

        <!-- Sidebar -->
        <aside class="flex flex-col gap-6">
            <!-- Order Status Card -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h3 class="text-lg font-bold text-white">Status Pesanan</h3>
                <div class="flex flex-col gap-4 relative pl-8 before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-[2px] before:bg-white/10">
                    <div class="flex items-center gap-4 relative">
                        <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center text-xs font-bold z-10"><i data-lucide="check" class="w-3.5 h-3.5"></i></div>
                        <p class="text-sm font-semibold text-emerald-400">Pembayaran</p>
                    </div>
                    <div class="flex items-center gap-4 relative">
                        <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center text-xs font-bold z-10 animate-pulse">2</div>
                        <p class="text-sm font-semibold text-white">Disiapkan</p>
                    </div>
                    <div class="flex items-center gap-4 relative opacity-40">
                        <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-brand-input text-brand-mute border border-white/10 flex items-center justify-center text-xs font-bold z-10">3</div>
                        <p class="text-sm font-semibold text-brand-mute">Dikirim</p>
                    </div>
                    <div class="flex items-center gap-4 relative opacity-40">
                        <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-brand-input text-brand-mute border border-white/10 flex items-center justify-center text-xs font-bold z-10">4</div>
                        <p class="text-sm font-semibold text-brand-mute">Selesai</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex flex-col gap-3">
                <a href="/my/transaction" class="bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-4 rounded-lg flex items-center justify-center gap-2 transition-colors text-center w-full shadow-lg hover:shadow-primary/30">
                    <i data-lucide="package-check" class="w-4 h-4"></i>
                    Lihat Status Pengiriman
                </a>
                <a href="/browse" class="bg-brand-secondary border border-white/10 hover:bg-white/5 text-white font-semibold py-3 px-4 rounded-lg flex items-center justify-center gap-2 transition-colors text-center w-full">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    Lanjut Belanja
                </a>
            </div>

            <!-- Estimated Arrival -->
            <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 shadow-lg flex flex-col gap-2">
                <h4 class="text-sm font-bold text-white flex items-center gap-2"><i data-lucide="truck" class="w-4 h-4 text-primary"></i> Estimasi Tiba</h4>
                <p class="text-2xl font-extrabold text-primary my-1">13 Juni 2026</p>
                <p class="text-xs text-brand-mute leading-relaxed">Paket akan tiba dalam 3 hari kerja</p>
            </div>

            <!-- Support Card -->
            <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 shadow-lg flex flex-col gap-2">
                <h4 class="text-sm font-bold text-white flex items-center gap-2"><i data-lucide="headset" class="w-4 h-4 text-primary"></i> Butuh Bantuan?</h4>
                <p class="text-xs text-brand-mute leading-relaxed">Tim customer service kami siap membantu Anda 24/7</p>
                <button class="w-full bg-brand-input hover:bg-white/5 border border-white/10 text-white font-semibold py-2.5 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors mt-2">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    Hubungi Kami
                </button>
            </div>
        </aside>
    </div>
</section>

