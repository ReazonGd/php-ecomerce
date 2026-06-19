<section class="transaction-detail container">
    <header class="transaction-header">
        <div class="transaction-header-content">
            <h1 class="transaction-title">Detail Transaksi</h1>
            <p class="transaction-id">Order ID: #1234567890</p>
        </div>
        <div class="transaction-status">
            <span class="status-badge status-processing">
                <i data-lucide="clock" class="badge-icon"></i>
                Diproses
            </span>
        </div>
    </header>

    <div class="transaction-grid">
        <main class="transaction-main">
            <!-- Timeline -->
            <div class="transaction-card">
                <h2 class="card-title"><i data-lucide="package-check" class="icon-inline"></i> Status Pengiriman</h2>
                <div class="timeline">
                    <div class="timeline-item completed">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h4 class="timeline-title">Pesanan Diterima</h4>
                            <p class="timeline-date">10 Juni 2026, 14:30</p>
                            <p class="timeline-desc">Pesanan Anda telah diterima dan sedang diproses</p>
                        </div>
                    </div>

                    <div class="timeline-item completed">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h4 class="timeline-title">Pembayaran Dikonfirmasi</h4>
                            <p class="timeline-date">10 Juni 2026, 15:45</p>
                            <p class="timeline-desc">Pembayaran telah berhasil diverifikasi</p>
                        </div>
                    </div>

                    <div class="timeline-item completed">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h4 class="timeline-title">Barang Dikemas</h4>
                            <p class="timeline-date">11 Juni 2026, 09:20</p>
                            <p class="timeline-desc">Barang Anda sedang dikemas oleh warehouse</p>
                        </div>
                    </div>

                    <div class="timeline-item active">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h4 class="timeline-title">Sedang Dikirim</h4>
                            <p class="timeline-date">Estimasi: 13 Juni 2026</p>
                            <p class="timeline-desc">Paket sedang dalam perjalanan ke tujuan</p>
                            <a href="#" class="tracking-link"><i data-lucide="truck" class="icon-sm"></i> Lacak Paket</a>
                        </div>
                    </div>

                    <div class="timeline-item">
                        <div class="timeline-marker"></div>
                        <div class="timeline-content">
                            <h4 class="timeline-title">Tiba di Tujuan</h4>
                            <p class="timeline-date">Menunggu...</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Order Items -->
            <div class="transaction-card">
                <h2 class="card-title"><i data-lucide="shopping-bag" class="icon-inline"></i> Produk yang Dipesan</h2>
                <div class="order-items">
                    <div class="order-item">
                        <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="Keyboard" class="order-item-image">
                        <div class="order-item-info">
                            <h4 class="order-item-name">Keyboard Mechanical Premium</h4>
                            <p class="order-item-sku">SKU: KAO-001</p>
                            <p class="order-item-qty">Qty: 1</p>
                        </div>
                        <div class="order-item-price">
                            <p class="item-price">Rp 120.000</p>
                            <button class="btn-review"><i data-lucide="message-square" class="btn-icon"></i> Beri Ulasan</button>
                        </div>
                    </div>

                    <div class="order-item">
                        <img src="https://images.pexels.com/photos/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="order-item-image">
                        <div class="order-item-info">
                            <h4 class="order-item-name">Botol Minum Stainless Steel</h4>
                            <p class="order-item-sku">SKU: BOT-002</p>
                            <p class="order-item-qty">Qty: 2</p>
                        </div>
                        <div class="order-item-price">
                            <p class="item-price">Rp 160.000</p>
                            <button class="btn-review"><i data-lucide="message-square" class="btn-icon"></i> Beri Ulasan</button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="transaction-card">
                <h2 class="card-title"><i data-lucide="map-pin" class="icon-inline"></i> Alamat Pengiriman</h2>
                <div class="address-info">
                    <p class="address-name">John Doe</p>
                    <p class="address-phone">+62 812-3456-7890</p>
                    <p class="address-full">Jl. Merdeka No. 123, Blok C Apt. 5<br>Jakarta Selatan, DKI Jakarta 12000<br>Indonesia</p>
                </div>
            </div>
        </main>

        <!-- Summary Sidebar -->
        <aside class="transaction-sidebar">
            <div class="transaction-summary">
                <h3 class="summary-title">Ringkasan Transaksi</h3>

                <div class="summary-item">
                    <span class="summary-label">No. Pesanan</span>
                    <span class="summary-value">#1234567890</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Tanggal Pesanan</span>
                    <span class="summary-value">10 Juni 2026</span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Status Pembayaran</span>
                    <span class="summary-value payment-confirmed">
                        <i data-lucide="check-circle" class="icon-sm"></i> Terbayar
                    </span>
                </div>

                <div class="summary-item">
                    <span class="summary-label">Metode Pembayaran</span>
                    <span class="summary-value">Transfer Bank BCA</span>
                </div>

                <div class="summary-divider"></div>

                <div class="price-breakdown">
                    <div class="price-row">
                        <span>Subtotal</span>
                        <span>Rp 280.000</span>
                    </div>
                    <div class="price-row">
                        <span>Ongkos Kirim</span>
                        <span>Rp 25.000</span>
                    </div>
                    <div class="price-row">
                        <span>Diskon</span>
                        <span class="text-discount">-Rp 10.000</span>
                    </div>
                    <div class="price-row">
                        <span>Pajak</span>
                        <span>Rp 2.700</span>
                    </div>
                </div>

                <div class="summary-divider"></div>

                <div class="price-total">
                    <span>Total Pembayaran</span>
                    <span class="total-amount">Rp 297.700</span>
                </div>

                <button class="btn-action-primary">
                    <i data-lucide="contact" class="btn-icon"></i>
                    Hubungi Penjual
                </button>

                <button class="btn-action-secondary">
                    <i data-lucide="arrow-left" class="btn-icon"></i>
                    Kembali ke Pesanan
                </button>
            </div>

            <!-- Help Section -->
            <div class="help-section">
                <h4 class="help-title"><i data-lucide="help-circle" class="icon-inline"></i> Butuh Bantuan?</h4>
                <p class="help-text">Jika ada masalah dengan pesanan Anda, hubungi customer service kami.</p>
                <button class="btn-help">
                    <i data-lucide="message-circle" class="btn-icon"></i>
                    Chat Support
                </button>
            </div>
        </aside>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
