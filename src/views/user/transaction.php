<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6">
    <header class="mb-4">
        <h1 class="text-3xl font-extrabold text-white mb-2">Riwayat Transaksi</h1>
        <p class="text-sm text-brand-mute">Kelola dan pantau semua pesanan Anda</p>
    </header>

    <div class="flex flex-col gap-6">
        <!-- Filter Bar -->
        <div class="grid grid-cols-1 md:grid-cols-[1fr_200px_200px] gap-4 bg-brand-secondary p-4 rounded-xl border border-white/10 shadow-md">
            <div class="flex gap-2 bg-brand-input rounded overflow-hidden">
                <input type="text" class="bg-transparent text-white px-4 py-2 focus:outline-none text-sm w-full" placeholder="Cari order ID atau produk...">
                <button class="bg-primary hover:bg-primary-dark text-white px-4 flex items-center justify-center transition-colors"><i data-lucide="search" class="w-4 h-4"></i></button>
            </div>

            <div class="bg-brand-input rounded overflow-hidden">
                <select class="bg-brand-input text-white px-3 py-2.5 focus:outline-none text-sm w-full cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="sended">Dikirim</option>
                    <option value="processed">Diproses</option>
                    <option value="finished">Selesai</option>
                    <option value="ended">Berakhir</option>
                </select>
            </div>

            <div class="bg-brand-input rounded overflow-hidden">
                <select class="bg-brand-input text-white px-3 py-2.5 focus:outline-none text-sm w-full cursor-pointer">
                    <option value="terbaru">Terbaru</option>
                    <option value="terlama">Terlama</option>
                    <option value="terbesar">Total Terbesar</option>
                    <option value="terkecil">Total Terkecil</option>
                </select>
            </div>
        </div>

        <!-- Transaction List Desktop -->
        <div class="hidden md:block bg-brand-secondary rounded-xl border border-white/10 overflow-hidden shadow-lg">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-white/10">
                            <th class="p-4 text-xs font-bold text-brand-mute uppercase tracking-wider">Produk</th>
                            <th class="p-4 text-xs font-bold text-brand-mute uppercase tracking-wider">Order ID</th>
                            <th class="p-4 text-xs font-bold text-brand-mute uppercase tracking-wider">Tanggal</th>
                            <th class="p-4 text-xs font-bold text-brand-mute uppercase tracking-wider">Status</th>
                            <th class="p-4 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Total</th>
                            <th class="p-4 text-xs font-bold text-brand-mute uppercase tracking-wider text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Transaction Row 1 -->
                        <tr class="border-b border-white/5 last:border-none hover:bg-white/5 cursor-pointer transition-colors" onclick="window.location.href='/my/transaction/1/ABC123'">
                            <td class="p-4 text-sm text-white">
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/50/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-white truncate max-w-xs">Kaos Polos Premium</p>
                                        <p class="text-xs text-brand-mute">1 item</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-white font-medium text-brand-mute">#ORD-2026-001234</td>
                            <td class="p-4 text-sm text-white">10 Juni 2026</td>
                            <td class="p-4 text-sm">
                                <span class="inline-flex items-center gap-1 bg-amber-500/20 text-amber-400 text-xs px-2.5 py-0.5 rounded border border-amber-500/30 font-medium">
                                    <i data-lucide="clock" class="w-3 h-3"></i>
                                    Diproses
                                </span>
                            </td>
                            <td class="p-4 text-sm text-right text-white font-semibold">Rp 120.000</td>
                            <td class="p-4 text-center">
                                <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 p-2 rounded-lg transition-colors" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 2 -->
                        <tr class="border-b border-white/5 last:border-none hover:bg-white/5 cursor-pointer transition-colors" onclick="window.location.href='/my/transaction/2/XYZ789'">
                            <td class="p-4 text-sm text-white">
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/50/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-white truncate max-w-xs">Botol Minum Stainless Steel</p>
                                        <p class="text-xs text-brand-mute">2 items</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-white font-medium text-brand-mute">#ORD-2026-001220</td>
                            <td class="p-4 text-sm text-white">28 Mei 2026</td>
                            <td class="p-4 text-sm">
                                <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i>
                                    Selesai
                                </span>
                            </td>
                            <td class="p-4 text-sm text-right text-white font-semibold">Rp 160.000</td>
                            <td class="p-4 text-center">
                                <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 p-2 rounded-lg transition-colors" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 3 -->
                        <tr class="border-b border-white/5 last:border-none hover:bg-white/5 cursor-pointer transition-colors" onclick="window.location.href='/my/transaction/3/DEF456'">
                            <td class="p-4 text-sm text-white">
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/50/FFA500/FFFFFF?text=Keyboard" alt="Keyboard" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-white truncate max-w-xs">Keyboard Mechanical RGB</p>
                                        <p class="text-xs text-brand-mute">3 items</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-white font-medium text-brand-mute">#ORD-2026-001215</td>
                            <td class="p-4 text-sm text-white">15 Mei 2026</td>
                            <td class="p-4 text-sm">
                                <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i>
                                    Selesai
                                </span>
                            </td>
                            <td class="p-4 text-sm text-right text-white font-semibold">Rp 400.000</td>
                            <td class="p-4 text-center">
                                <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 p-2 rounded-lg transition-colors" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 4 -->
                        <tr class="border-b border-white/5 last:border-none hover:bg-white/5 cursor-pointer transition-colors" onclick="window.location.href='/my/transaction/4/GHI789'">
                            <td class="p-4 text-sm text-white">
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/50/8B4513/FFFFFF?text=Mouse" alt="Mouse" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-white truncate max-w-xs">Mouse Gaming Wireless</p>
                                        <p class="text-xs text-brand-mute">1 item</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-white font-medium text-brand-mute">#ORD-2026-001200</td>
                            <td class="p-4 text-sm text-white">5 Mei 2026</td>
                            <td class="p-4 text-sm">
                                <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">
                                    <i data-lucide="check-circle" class="w-3 h-3"></i>
                                    Selesai
                                </span>
                            </td>
                            <td class="p-4 text-sm text-right text-white font-semibold">Rp 250.000</td>
                            <td class="p-4 text-center">
                                <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 p-2 rounded-lg transition-colors" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 5 -->
                        <tr class="border-b border-white/5 last:border-none hover:bg-white/5 cursor-pointer transition-colors" onclick="window.location.href='/my/transaction/5/JKL012'">
                            <td class="p-4 text-sm text-white">
                                <div class="flex items-center gap-3">
                                    <img src="https://via.placeholder.com/50/6495ED/FFFFFF?text=Monitor" alt="Monitor" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                    <div class="flex flex-col">
                                        <p class="font-semibold text-white truncate max-w-xs">Monitor LED 24 inch</p>
                                        <p class="text-xs text-brand-mute">1 item</p>
                                    </div>
                                </div>
                            </td>
                            <td class="p-4 text-sm text-white font-medium text-brand-mute">#ORD-2026-001190</td>
                            <td class="p-4 text-sm text-white">20 April 2026</td>
                            <td class="p-4 text-sm">
                                <span class="inline-flex items-center gap-1 bg-white/5 text-brand-mute text-xs px-2.5 py-0.5 rounded border border-white/10 font-medium">
                                    <i data-lucide="x-circle" class="w-3 h-3"></i>
                                    Berakhir
                                </span>
                            </td>
                            <td class="p-4 text-sm text-right text-white font-semibold">Rp 1.500.000</td>
                            <td class="p-4 text-center">
                                <button class="bg-brand-input hover:bg-white/5 text-white border border-white/10 p-2 rounded-lg transition-colors" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="w-4 h-4"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transaction List Mobile -->
        <div class="md:hidden flex flex-col gap-4">
            <!-- Mobile Card 1 -->
            <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 shadow-md flex flex-col gap-4 cursor-pointer hover:border-primary/50 transition-colors" onclick="window.location.href='/my/transaction/1/ABC123'">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex items-center gap-3">
                        <img src="https://via.placeholder.com/60/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="w-14 h-14 rounded-lg object-cover border border-white/10">
                        <div class="flex flex-col">
                            <p class="font-semibold text-white text-sm line-clamp-1">Kaos Polos Premium</p>
                            <p class="text-xs text-brand-mute">1 item</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 bg-amber-500/20 text-amber-400 text-[10px] px-2 py-0.5 rounded border border-amber-500/30 font-medium">
                        <i data-lucide="clock" class="w-3 h-3"></i>
                        Diproses
                    </span>
                </div>
                <div class="flex flex-col gap-2 bg-brand-input p-3 rounded-lg text-xs border border-white/5">
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Order ID</span>
                        <span class="text-white font-semibold">#ORD-2026-001234</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Tanggal</span>
                        <span class="text-white font-semibold">10 Juni 2026</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Total</span>
                        <span class="text-sm font-bold text-primary">Rp 120.000</span>
                    </div>
                </div>
                <button class="w-full bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 rounded-lg flex items-center justify-center gap-1 text-xs font-semibold transition-colors" onclick="event.stopPropagation()">
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    Lihat Detail
                </button>
            </div>

            <!-- Mobile Card 2 -->
            <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 shadow-md flex flex-col gap-4 cursor-pointer hover:border-primary/50 transition-colors" onclick="window.location.href='/my/transaction/2/XYZ789'">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex items-center gap-3">
                        <img src="https://via.placeholder.com/60/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="w-14 h-14 rounded-lg object-cover border border-white/10">
                        <div class="flex flex-col">
                            <p class="font-semibold text-white text-sm line-clamp-1">Botol Minum Stainless</p>
                            <p class="text-xs text-brand-mute">2 items</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-[10px] px-2 py-0.5 rounded border border-emerald-500/30 font-medium">
                        <i data-lucide="check-circle" class="w-3 h-3"></i>
                        Selesai
                    </span>
                </div>
                <div class="flex flex-col gap-2 bg-brand-input p-3 rounded-lg text-xs border border-white/5">
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Order ID</span>
                        <span class="text-white font-semibold">#ORD-2026-001220</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Tanggal</span>
                        <span class="text-white font-semibold">28 Mei 2026</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Total</span>
                        <span class="text-sm font-bold text-primary">Rp 160.000</span>
                    </div>
                </div>
                <button class="w-full bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 rounded-lg flex items-center justify-center gap-1 text-xs font-semibold transition-colors" onclick="event.stopPropagation()">
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    Lihat Detail
                </button>
            </div>

            <!-- Mobile Card 3 -->
            <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 shadow-md flex flex-col gap-4 cursor-pointer hover:border-primary/50 transition-colors" onclick="window.location.href='/my/transaction/3/DEF456'">
                <div class="flex justify-between items-start gap-3">
                    <div class="flex items-center gap-3">
                        <img src="https://via.placeholder.com/60/FFA500/FFFFFF?text=Keyboard" alt="Keyboard" class="w-14 h-14 rounded-lg object-cover border border-white/10">
                        <div class="flex flex-col">
                            <p class="font-semibold text-white text-sm line-clamp-1">Keyboard Mechanical</p>
                            <p class="text-xs text-brand-mute">3 items</p>
                        </div>
                    </div>
                    <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-[10px] px-2 py-0.5 rounded border border-emerald-500/30 font-medium">
                        <i data-lucide="check-circle" class="w-3 h-3"></i>
                        Selesai
                    </span>
                </div>
                <div class="flex flex-col gap-2 bg-brand-input p-3 rounded-lg text-xs border border-white/5">
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Order ID</span>
                        <span class="text-white font-semibold">#ORD-2026-001215</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Tanggal</span>
                        <span class="text-white font-semibold">15 Mei 2026</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-brand-mute">Total</span>
                        <span class="text-sm font-bold text-primary">Rp 400.000</span>
                    </div>
                </div>
                <button class="w-full bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 rounded-lg flex items-center justify-center gap-1 text-xs font-semibold transition-colors" onclick="event.stopPropagation()">
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Empty State (hidden by default) -->
        <div class="flex flex-col items-center justify-center text-center p-12 bg-brand-secondary rounded-xl border border-white/10 shadow-lg" style="display: none;">
            <i data-lucide="inbox" class="w-16 h-16 text-brand-mute mb-4"></i>
            <h3 class="text-lg font-bold text-white mb-2">Belum ada transaksi</h3>
            <p class="text-sm text-brand-mute max-w-sm mb-6 leading-relaxed">Anda belum melakukan pembelian apapun. Mulai belanja sekarang!</p>
            <a href="/browse" class="bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 px-6 rounded-lg flex items-center gap-2 text-sm transition-all shadow-lg hover:shadow-primary/30">
                <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                Jelajahi Produk
            </a>
        </div>
    </div>

    <!-- Pagination -->
    <div class="flex items-center justify-center gap-2 mt-4">
        <button class="w-9 h-9 border border-white/10 bg-transparent hover:border-primary hover:text-primary rounded text-sm font-semibold flex items-center justify-center transition-colors"><i data-lucide="chevron-left" class="w-4 h-4"></i></button>
        <button class="w-9 h-9 bg-primary text-white border border-primary rounded text-sm font-semibold flex items-center justify-center">1</button>
        <button class="w-9 h-9 border border-white/10 bg-transparent hover:border-primary hover:text-primary rounded text-sm font-semibold flex items-center justify-center transition-colors">2</button>
        <button class="w-9 h-9 border border-white/10 bg-transparent hover:border-primary hover:text-primary rounded text-sm font-semibold flex items-center justify-center transition-colors">3</button>
        <span class="text-brand-mute px-1">...</span>
        <button class="w-9 h-9 border border-white/10 bg-transparent hover:border-primary hover:text-primary rounded text-sm font-semibold flex items-center justify-center transition-colors">10</button>
        <button class="w-9 h-9 border border-white/10 bg-transparent hover:border-primary hover:text-primary rounded text-sm font-semibold flex items-center justify-center transition-colors"><i data-lucide="chevron-right" class="w-4 h-4"></i></button>
    </div>
</section>

