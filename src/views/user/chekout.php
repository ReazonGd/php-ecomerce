<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6">
    <header class="mb-4">
        <h1 class="text-3xl font-extrabold text-white mb-2">Checkout</h1>
        <p class="text-sm text-brand-mute">Selesaikan pembelian Anda</p>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6">
        <main class="flex flex-col gap-6">
            <!-- Cart Summary -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="shopping-bag" class="w-5 h-5 text-primary"></i> Ringkasan Pesanan</h2>
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                        <img src="https://via.placeholder.com/100/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">Kaos Polos Premium</p>
                            <p class="text-xs text-brand-mute mb-0.5">SKU: KAO-001</p>
                            <p class="text-xs text-brand-mute">Qty: 1</p>
                        </div>
                        <div class="text-sm font-bold text-primary">
                            <p>Rp120.000</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                        <img src="https://via.placeholder.com/100/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-semibold text-white truncate">Botol Minum Stainless Steel</p>
                            <p class="text-xs text-brand-mute mb-0.5">SKU: BOT-002</p>
                            <p class="text-xs text-brand-mute">Qty: 2</p>
                        </div>
                        <div class="text-sm font-bold text-primary">
                            <p>Rp160.000</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="map-pin" class="w-5 h-5 text-primary"></i> Alamat Pengiriman</h2>
                <form class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <label for="fullname" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Nama Lengkap</label>
                        <input type="text" id="fullname" name="fullname" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="John Doe" readonly>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <label for="phone" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="+62 812-3456-7890" readonly>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="email" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Email</label>
                            <input type="email" id="email" name="email" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="john.doe@example.com" readonly>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="address" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Alamat Lengkap</label>
                        <textarea id="address" name="address" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none h-24 resize-none" readonly>Jl. Merdeka No. 123, Blok C Apt. 5
Jakarta Selatan, DKI Jakarta 12000
Indonesia</textarea>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <label for="city" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Kota/Kabupaten</label>
                            <input type="text" id="city" name="city" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="Jakarta Selatan" readonly>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="postal" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Kode Pos</label>
                            <input type="text" id="postal" name="postal" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="12000" readonly>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Payment Method -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="credit-card" class="w-5 h-5 text-primary"></i> Metode Pembayaran</h2>
                <div class="flex flex-col gap-3">
                    <label class="flex items-center gap-4 bg-brand-input hover:bg-white/5 border border-white/5 rounded-xl p-4 cursor-pointer transition-colors relative group">
                        <input type="radio" name="payment" value="bank_transfer" class="w-4 h-4 text-primary focus:ring-primary cursor-pointer accent-primary" checked>
                        <div class="flex items-center gap-3 w-full">
                            <i data-lucide="building-2" class="w-6 h-6 text-primary"></i>
                            <div class="flex flex-col">
                                <p class="text-sm font-semibold text-white">Transfer Bank</p>
                                <p class="text-xs text-brand-mute">Transfer ke rekening bank kami</p>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center gap-4 bg-brand-input hover:bg-white/5 border border-white/5 rounded-xl p-4 cursor-pointer transition-colors relative group">
                        <input type="radio" name="payment" value="cod" class="w-4 h-4 text-primary focus:ring-primary cursor-pointer accent-primary">
                        <div class="flex items-center gap-3 w-full">
                            <i data-lucide="hand-coins" class="w-6 h-6 text-primary"></i>
                            <div class="flex flex-col">
                                <p class="text-sm font-semibold text-white">Bayar di Tempat (COD)</p>
                                <p class="text-xs text-brand-mute">Bayar langsung saat barang tiba</p>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center gap-4 bg-brand-input hover:bg-white/5 border border-white/5 rounded-xl p-4 cursor-pointer transition-colors relative group">
                        <input type="radio" name="payment" value="ewallet" class="w-4 h-4 text-primary focus:ring-primary cursor-pointer accent-primary">
                        <div class="flex items-center gap-3 w-full">
                            <i data-lucide="wallet" class="w-6 h-6 text-primary"></i>
                            <div class="flex flex-col">
                                <p class="text-sm font-semibold text-white">E-Wallet</p>
                                <p class="text-xs text-brand-mute">GCash, Dana, atau OVO</p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Order Notes -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="message-square" class="w-5 h-5 text-primary"></i> Catatan Pesanan</h2>
                <textarea class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-sm focus:outline-none h-24 resize-none" placeholder="Tambahkan catatan untuk penjual (opsional)...">Paksa dengan bubble wrap. Barang fragile!</textarea>
            </div>
        </main>

        <!-- Order Summary Sidebar -->
        <aside class="flex flex-col gap-6">
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-4">
                <h3 class="text-lg font-bold text-white mb-2">Ringkasan Harga</h3>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Subtotal</span>
                    <span class="text-white font-medium">Rp280.000</span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Ongkos Kirim</span>
                    <span class="text-white font-medium">Rp25.000</span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Diskon</span>
                    <span class="text-rose-400 font-semibold">-Rp10.000</span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Pajak (PPN)</span>
                    <span class="text-white font-medium">Rp2.700</span>
                </div>

                <div class="border-t border-white/10 my-1"></div>

                <div class="flex justify-between items-center text-base font-bold pt-2 text-white">
                    <span class="text-brand-mute font-medium text-sm">Total Pembayaran</span>
                    <span class="text-xl font-extrabold text-primary">Rp297.700</span>
                </div>

                <button class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-3 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-primary/30 mt-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Konfirmasi & Bayar
                </button>

                <button class="w-full bg-transparent border border-white/10 hover:bg-white/5 text-white py-3 rounded-lg flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Keranjang
                </button>
            </div>

            <!-- Promo Code -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-4">
                <h4 class="text-base font-bold text-white flex items-center gap-2"><i data-lucide="tag" class="w-4 h-4 text-primary"></i> Kode Promo</h4>
                <div class="flex items-center gap-2">
                    <input type="text" class="bg-brand-input text-white rounded-lg p-2.5 border border-white/5 focus:ring-2 focus:ring-primary flex-1 text-sm focus:outline-none" placeholder="Masukkan kode promo...">
                    <button class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2.5 rounded-lg transition-colors">Terapkan</button>
                </div>
            </div>

            <!-- Security Info -->
            <div class="flex flex-col gap-3.5 bg-brand-secondary/50 p-4 rounded-xl border border-white/5">
                <div class="flex items-start gap-3">
                    <i data-lucide="shield-check" class="w-5 h-5 text-primary shrink-0 mt-0.5"></i>
                    <p class="text-xs text-brand-mute leading-normal">Transaksi aman & terenkripsi</p>
                </div>
                <div class="flex items-start gap-3">
                    <i data-lucide="truck" class="w-5 h-5 text-primary shrink-0 mt-0.5"></i>
                    <p class="text-xs text-brand-mute leading-normal">Gratis ongkir untuk pembelian min. Rp500k</p>
                </div>
                <div class="flex items-start gap-3">
                    <i data-lucide="undo-2" class="w-5 h-5 text-primary shrink-0 mt-0.5"></i>
                    <p class="text-xs text-brand-mute leading-normal">Garansi uang kembali 30 hari</p>
                </div>
            </div>
        </aside>
    </div>
</section>

