<section class="payment-page container">
    <header class="payment-header">
        <h1 class="payment-title">Status Pembayaran</h1>
        <p class="payment-subtitle">Order #1234567890</p>
    </header>

    <div class="payment-grid">
        <!-- Main Content -->
        <main class="payment-main">
            <!-- Payment Status -->
            <div class="payment-card status-success">
                <div class="status-icon-large">
                    <i data-lucide="check-circle" class="success-icon"></i>
                </div>
                <h2 class="status-title">Pembayaran Berhasil!</h2>
                <p class="status-message">Transaksi Anda telah berhasil diproses. Terima kasih telah berbelanja dengan kami.</p>
            </div>

            <!-- Payment Details -->
            <div class="payment-card">
                <h2 class="card-title"><i data-lucide="credit-card" class="icon-inline"></i> Rincian Pembayaran</h2>
                <div class="payment-details">
                    <div class="detail-row">
                        <span class="detail-label">Nama Pemesan</span>
                        <span class="detail-value">John Doe</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Nomor Pesanan</span>
                        <span class="detail-value">ORD-2026-001234</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Tanggal Transaksi</span>
                        <span class="detail-value">10 Juni 2026, 14:30</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Metode Pembayaran</span>
                        <span class="detail-value">Transfer Bank BCA</span>
                    </div>
                    <div class="detail-row">
                        <span class="detail-label">Status</span>
                        <span class="detail-value">
                            <span class="badge badge-success">
                                <i data-lucide="check" class="badge-icon-sm"></i> Terbayar
                            </span>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Bank Transfer Details -->
            <div class="payment-card">
                <h2 class="card-title"><i data-lucide="building-2" class="icon-inline"></i> Bukti Transfer</h2>
                <div class="transfer-info">
                    <div class="transfer-item">
                        <p class="transfer-label">Bank Pengirim</p>
                        <p class="transfer-value">Bank Mandiri</p>
                    </div>
                    <div class="transfer-item">
                        <p class="transfer-label">Nomor Rekening Pengirim</p>
                        <p class="transfer-value">123456789012</p>
                    </div>
                    <div class="transfer-item">
                        <p class="transfer-label">Nama Pengirim</p>
                        <p class="transfer-value">JOHN DOE</p>
                    </div>
                    <div class="transfer-item">
                        <p class="transfer-label">Waktu Transfer</p>
                        <p class="transfer-value">10 Juni 2026, 14:25:15</p>
                    </div>
                    <div class="transfer-item">
                        <p class="transfer-label">Referensi Transfer</p>
                        <p class="transfer-value transfer-ref">20260610.142515.ABC123DEF</p>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="payment-card">
                <h2 class="card-title"><i data-lucide="shopping-bag" class="icon-inline"></i> Ringkasan Pesanan</h2>
                <div class="order-summary-table">
                    <div class="order-summary-item">
                        <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="Keyboard" class="summary-image">
                        <div class="summary-details">
                            <p class="summary-name">Keyboard Mechanical Premium</p>
                            <p class="summary-info">1 × Rp 120.000</p>
                        </div>
                        <div class="summary-price">Rp 120.000</div>
                    </div>

                    <div class="order-summary-item">
                        <img src="https://via.placeholder.com/60/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="summary-image">
                        <div class="summary-details">
                            <p class="summary-name">Botol Minum Stainless Steel</p>
                            <p class="summary-info">2 × Rp 80.000</p>
                        </div>
                        <div class="summary-price">Rp 160.000</div>
                    </div>
                </div>
            </div>

            <!-- Invoice -->
            <div class="payment-card">
                <h2 class="card-title"><i data-lucide="file-text" class="icon-inline"></i> Invoice</h2>
                <div class="invoice-container">
                    <table class="invoice-table">
                        <thead>
                            <tr>
                                <th>Deskripsi</th>
                                <th class="text-right">Jumlah</th>
                                <th class="text-right">Harga Satuan</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Keyboard Mechanical Premium</td>
                                <td class="text-right">1</td>
                                <td class="text-right">Rp 120.000</td>
                                <td class="text-right">Rp 120.000</td>
                            </tr>
                            <tr>
                                <td>Botol Minum Stainless Steel</td>
                                <td class="text-right">2</td>
                                <td class="text-right">Rp 80.000</td>
                                <td class="text-right">Rp 160.000</td>
                            </tr>
                        </tbody>
                    </table>

                    <div class="invoice-summary">
                        <div class="invoice-row">
                            <span>Subtotal</span>
                            <span>Rp 280.000</span>
                        </div>
                        <div class="invoice-row">
                            <span>Ongkos Kirim</span>
                            <span>Rp 25.000</span>
                        </div>
                        <div class="invoice-row">
                            <span>Diskon Promo</span>
                            <span class="text-discount">-Rp 10.000</span>
                        </div>
                        <div class="invoice-row">
                            <span>Pajak (PPN)</span>
                            <span>Rp 2.700</span>
                        </div>
                        <div class="invoice-row total">
                            <span>Total Pembayaran</span>
                            <span>Rp 297.700</span>
                        </div>
                    </div>
                </div>

                <div class="invoice-actions">
                    <button class="btn-invoice"><i data-lucide="download" class="btn-icon"></i> Unduh Invoice</button>
                    <button class="btn-invoice"><i data-lucide="printer" class="btn-icon"></i> Cetak</button>
                </div>
            </div>
        </main>

        <!-- Sidebar -->
        <aside class="payment-sidebar">
            <!-- Order Status Card -->
            <div class="status-card">
                <h3 class="status-card-title">Status Pesanan</h3>
                <div class="status-steps">
                    <div class="step completed">
                        <div class="step-circle"><i data-lucide="check" class="step-icon"></i></div>
                        <p class="step-label">Pembayaran</p>
                    </div>
                    <div class="step active">
                        <div class="step-circle">2</div>
                        <p class="step-label">Disiapkan</p>
                    </div>
                    <div class="step">
                        <div class="step-circle">3</div>
                        <p class="step-label">Dikirim</p>
                    </div>
                    <div class="step">
                        <div class="step-circle">4</div>
                        <p class="step-label">Selesai</p>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="/my/transaction" class="btn-action-primary">
                    <i data-lucide="package-check" class="btn-icon"></i>
                    Lihat Status Pengiriman
                </a>
                <a href="/browse" class="btn-action-secondary">
                    <i data-lucide="shopping-bag" class="btn-icon"></i>
                    Lanjut Belanja
                </a>
            </div>

            <!-- Estimated Arrival -->
            <div class="info-card arrival">
                <h4 class="info-title"><i data-lucide="truck" class="icon-inline"></i> Estimasi Tiba</h4>
                <p class="info-value">13 Juni 2026</p>
                <p class="info-text">Paket akan tiba dalam 3 hari kerja</p>
            </div>

            <!-- Support Card -->
            <div class="info-card support">
                <h4 class="info-title"><i data-lucide="headset" class="icon-inline"></i> Butuh Bantuan?</h4>
                <p class="info-text">Tim customer service kami siap membantu Anda 24/7</p>
                <button class="btn-support">
                    <i data-lucide="message-circle" class="btn-icon"></i>
                    Hubungi Kami
                </button>
            </div>
        </aside>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
