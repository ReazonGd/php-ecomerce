<section class="user-profile container">
    <header class="profile-header">
        <div class="profile-header-content">
            <img src="https://via.placeholder.com/120/0000FF/FFFFFF?text=JD" alt="User Profile" class="profile-avatar">
            <div class="profile-header-info">
                <h2 class="profile-name">John Doe</h2>
                <p class="profile-status">Premium Customer</p>
                <p class="profile-joined">Bergabung sejak 15 Maret 2025</p>
            </div>
        </div>
    </header>

    <div class="profile-grid">
        <aside class="profile-sidebar">
            <h4 class="card-title flex">Informasi Profil</h4>
            <div class="profile-info">
                <div class="info-item">
                    <p class="info-label">NAMA LENGKAP</p>
                    <p class="info-value">John Doe</p>
                </div>
                <div class="info-item">
                    <p class="info-label">EMAIL</p>
                    <p class="info-value">john.doe@example.com</p>
                </div>
                <div class="info-item">
                    <p class="info-label">TELEPON</p>
                    <p class="info-value">+62 812-3456-7890</p>
                </div>
                <div class="info-item">
                    <p class="info-label">ALAMAT</p>
                    <p class="info-value">Jl. Merdeka No. 123, Jakarta Selatan</p>
                </div>
            </div>
        </aside>

        <main class="profile-main">
            <div class="profile-card">
                <h4 class="card-title flex"><i data-lucide="shopping-cart" class="icon-inline"></i> Keranjang Belanja (Preview)</h4>
                <div class="cart-items">
                    <div class="cart-item">
                        <img src="https://via.placeholder.com/80/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="cart-item-image">
                        <div class="cart-item-info">
                            <p class="cart-item-name">Kaos Polos Premium</p>
                            <p class="cart-item-sku">SKU: KAO-001</p>
                            <p class="cart-item-price"><strong>Rp120.000</strong> × 1 = <strong>Rp120.000</strong></p>
                        </div>
                    </div>
                    <div class="cart-item">
                        <img src="https://via.placeholder.com/80/4ECDC4/FFFFFF?text=Botol" alt="Botol Minum" class="cart-item-image">
                        <div class="cart-item-info">
                            <p class="cart-item-name">Botol Minum Stainless Steel</p>
                            <p class="cart-item-sku">SKU: BOT-002</p>
                            <p class="cart-item-price"><strong>Rp80.000</strong> × 2 = <strong>Rp160.000</strong></p>
                        </div>
                    </div>
                </div>
                <div class="cart-total">
                    <span class="total-label">Total Keranjang:</span>
                    <span class="total-value">Rp280.000</span>
                </div>
            </div>

            <div class="profile-card">
                <h4 class="card-title flex"><i data-lucide="package" class="icon-inline"></i> Status Transaksi</h4>
                <div class="status-list">
                    <div class="status-item status-processing">
                        <i data-lucide="send" class="status-icon"></i>
                        <div class="status-info">
                            <p class="status-order">Order #1234</p>
                            <p class="status-text">Status: <strong>Diproses</strong></p>
                        </div>
                    </div>
                    <div class="status-item status-finished">
                        <i data-lucide="check-circle" class="status-icon"></i>
                        <div class="status-info">
                            <p class="status-order">Order #1220</p>
                            <p class="status-text">Status: <strong>Selesai</strong></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="profile-card">
                <h4 class="card-title flex"><i data-lucide="list" class="icon-inline"></i> Histori Transaksi</h4>
                <div class="table-responsive">
                    <table class="history-table">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Order</th>
                                <th>Status</th>
                                <th class="text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>10 Jun 2026</td>
                                <td><strong>#1234</strong></td>
                                <td><span class="badge badge-processing">processed</span></td>
                                <td class="text-right">Rp120.000</td>
                            </tr>
                            <tr>
                                <td>28 Mei 2026</td>
                                <td><strong>#1220</strong></td>
                                <td><span class="badge badge-finished">finished</span></td>
                                <td class="text-right">Rp80.000</td>
                            </tr>
                            <tr>
                                <td>15 Mei 2026</td>
                                <td><strong>#1215</strong></td>
                                <td><span class="badge badge-finished">finished</span></td>
                                <td class="text-right">Rp250.000</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>