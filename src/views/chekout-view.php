<section class="checkout container">
    <header class="checkout-header">
        <h1 class="checkout-title">Checkout</h1>
        <p class="checkout-subtitle">Selesaikan pembelian Anda</p>
    </header>

    <div class="checkout-grid">
        <main class="checkout-main">
            <!-- Cart Summary -->
            <div class="checkout-card">
                <h2 class="card-title"><i data-lucide="shopping-bag" class="icon-inline"></i> Ringkasan Pesanan</h2>
                <div class="cart-summary">
                    <div class="cart-summary-item">
                        <img src="https://via.placeholder.com/100/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="cart-summary-image">
                        <div class="cart-summary-info">
                            <p class="cart-summary-name">Kaos Polos Premium</p>
                            <p class="cart-summary-sku">SKU: KAO-001</p>
                            <p class="cart-summary-qty">Qty: 1</p>
                        </div>
                        <div class="cart-summary-price">
                            <p class="price-label">Rp120.000</p>
                        </div>
                    </div>

                    <div class="cart-summary-item">
                        <img src="https://via.placeholder.com/100/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="cart-summary-image">
                        <div class="cart-summary-info">
                            <p class="cart-summary-name">Botol Minum Stainless Steel</p>
                            <p class="cart-summary-sku">SKU: BOT-002</p>
                            <p class="cart-summary-qty">Qty: 2</p>
                        </div>
                        <div class="cart-summary-price">
                            <p class="price-label">Rp160.000</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Shipping Address -->
            <div class="checkout-card">
                <h2 class="card-title"><i data-lucide="map-pin" class="icon-inline"></i> Alamat Pengiriman</h2>
                <form class="checkout-form">
                    <div class="form-group">
                        <label for="fullname" class="form-label">Nama Lengkap</label>
                        <input type="text" id="fullname" name="fullname" class="form-input" value="John Doe" readonly>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone" class="form-label">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="form-input" value="+62 812-3456-7890" readonly>
                        </div>
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-input" value="john.doe@example.com" readonly>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="address" class="form-label">Alamat Lengkap</label>
                        <textarea id="address" name="address" class="form-input textarea" readonly>Jl. Merdeka No. 123, Blok C Apt. 5
Jakarta Selatan, DKI Jakarta 12000
Indonesia</textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="city" class="form-label">Kota/Kabupaten</label>
                            <input type="text" id="city" name="city" class="form-input" value="Jakarta Selatan" readonly>
                        </div>
                        <div class="form-group">
                            <label for="postal" class="form-label">Kode Pos</label>
                            <input type="text" id="postal" name="postal" class="form-input" value="12000" readonly>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Payment Method -->
            <div class="checkout-card">
                <h2 class="card-title"><i data-lucide="credit-card" class="icon-inline"></i> Metode Pembayaran</h2>
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="payment" value="bank_transfer" checked>
                        <div class="payment-content">
                            <i data-lucide="building-2" class="payment-icon"></i>
                            <div class="payment-text">
                                <p class="payment-name">Transfer Bank</p>
                                <p class="payment-desc">Transfer ke rekening bank kami</p>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment" value="cod">
                        <div class="payment-content">
                            <i data-lucide="hand-coins" class="payment-icon"></i>
                            <div class="payment-text">
                                <p class="payment-name">Bayar di Tempat (COD)</p>
                                <p class="payment-desc">Bayar langsung saat barang tiba</p>
                            </div>
                        </div>
                    </label>

                    <label class="payment-option">
                        <input type="radio" name="payment" value="ewallet">
                        <div class="payment-content">
                            <i data-lucide="wallet" class="payment-icon"></i>
                            <div class="payment-text">
                                <p class="payment-name">E-Wallet</p>
                                <p class="payment-desc">GCash, Dana, atau OVO</p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>

            <!-- Order Notes -->
            <div class="checkout-card">
                <h2 class="card-title"><i data-lucide="message-square" class="icon-inline"></i> Catatan Pesanan</h2>
                <textarea class="form-input textarea" placeholder="Tambahkan catatan untuk penjual (opsional)...">Paksa dengan bubble wrap. Barang fragile!</textarea>
            </div>
        </main>

        <!-- Order Summary Sidebar -->
        <aside class="checkout-sidebar">
            <div class="order-summary">
                <h3 class="summary-title">Ringkasan Harga</h3>

                <div class="summary-row">
                    <span class="summary-label">Subtotal</span>
                    <span class="summary-value">Rp280.000</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Ongkos Kirim</span>
                    <span class="summary-value">Rp25.000</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Diskon</span>
                    <span class="summary-value discount">-Rp10.000</span>
                </div>

                <div class="summary-row">
                    <span class="summary-label">Pajak (PPN)</span>
                    <span class="summary-value">Rp2.700</span>
                </div>

                <div class="summary-divider"></div>

                <div class="summary-row total">
                    <span class="summary-label">Total Pembayaran</span>
                    <span class="summary-value-total">Rp297.700</span>
                </div>

                <button class="btn-checkout">
                    <i data-lucide="check" class="btn-icon"></i>
                    Konfirmasi & Bayar
                </button>

                <button class="btn-back">
                    <i data-lucide="arrow-left" class="btn-icon"></i>
                    Kembali ke Keranjang
                </button>
            </div>

            <!-- Promo Code -->
            <div class="promo-section">
                <h4 class="promo-title"><i data-lucide="tag" class="icon-inline"></i> Kode Promo</h4>
                <div class="promo-input-group">
                    <input type="text" class="form-input promo-input" placeholder="Masukkan kode promo...">
                    <button class="btn-promo">Terapkan</button>
                </div>
            </div>

            <!-- Security Info -->
            <div class="security-info">
                <div class="security-item">
                    <i data-lucide="shield-check" class="security-icon"></i>
                    <p class="security-text">Transaksi aman & terenkripsi</p>
                </div>
                <div class="security-item">
                    <i data-lucide="truck" class="security-icon"></i>
                    <p class="security-text">Gratis ongkir untuk pembelian min. Rp500k</p>
                </div>
                <div class="security-item">
                    <i data-lucide="undo-2" class="security-icon"></i>
                    <p class="security-text">Garansi uang kembali 30 hari</p>
                </div>
            </div>
        </aside>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
