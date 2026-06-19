<section class="transaction-list container">
    <header class="transaction-list-header">
        <h1 class="page-title">Riwayat Transaksi</h1>
        <p class="page-subtitle">Kelola dan pantau semua pesanan Anda</p>
    </header>

    <div class="transaction-list-content">
        <!-- Filter Bar -->
        <div class="transaction-filter">
            <div class="filter-search">
                <input type="text" class="form-input search-input" placeholder="Cari order ID atau produk...">
                <button class="btn-search"><i data-lucide="search" class="btn-icon"></i></button>
            </div>

            <div class="filter-status">
                <select class="form-input status-filter">
                    <option value="">Semua Status</option>
                    <option value="sended">Dikirim</option>
                    <option value="processed">Diproses</option>
                    <option value="finished">Selesai</option>
                    <option value="ended">Berakhir</option>
                </select>
            </div>

            <div class="filter-sort">
                <select class="form-input sort-filter">
                    <option value="terbaru">Terbaru</option>
                    <option value="terlama">Terlama</option>
                    <option value="terbesar">Total Terbesar</option>
                    <option value="terkecil">Total Terkecil</option>
                </select>
            </div>
        </div>

        <!-- Transaction List Desktop -->
        <div class="transaction-list-desktop">
            <div class="transaction-table-wrapper">
                <table class="transaction-table">
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Order ID</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th class="text-right">Total</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Transaction Row 1 -->
                        <tr class="transaction-row" onclick="window.location.href='/my/transaction/1/ABC123'">
                            <td class="product-preview-cell">
                                <div class="product-preview">
                                    <img src="https://via.placeholder.com/50/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="preview-image">
                                    <div class="preview-info">
                                        <p class="preview-name">Kaos Polos Premium</p>
                                        <p class="preview-qty">1 item</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="order-id">#ORD-2026-001234</span>
                            </td>
                            <td>
                                <span class="order-date">10 Juni 2026</span>
                            </td>
                            <td>
                                <span class="status-badge badge-processing">
                                    <i data-lucide="clock" class="badge-icon-sm"></i>
                                    Diproses
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="order-total">Rp 120.000</span>
                            </td>
                            <td class="text-center">
                                <button class="btn-action-view" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="btn-icon"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 2 -->
                        <tr class="transaction-row" onclick="window.location.href='/my/transaction/2/XYZ789'">
                            <td class="product-preview-cell">
                                <div class="product-preview">
                                    <img src="https://via.placeholder.com/50/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="preview-image">
                                    <div class="preview-info">
                                        <p class="preview-name">Botol Minum Stainless Steel</p>
                                        <p class="preview-qty">2 items</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="order-id">#ORD-2026-001220</span>
                            </td>
                            <td>
                                <span class="order-date">28 Mei 2026</span>
                            </td>
                            <td>
                                <span class="status-badge badge-finished">
                                    <i data-lucide="check-circle" class="badge-icon-sm"></i>
                                    Selesai
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="order-total">Rp 160.000</span>
                            </td>
                            <td class="text-center">
                                <button class="btn-action-view" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="btn-icon"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 3 -->
                        <tr class="transaction-row" onclick="window.location.href='/my/transaction/3/DEF456'">
                            <td class="product-preview-cell">
                                <div class="product-preview">
                                    <img src="https://via.placeholder.com/50/FFA500/FFFFFF?text=Keyboard" alt="Keyboard" class="preview-image">
                                    <div class="preview-info">
                                        <p class="preview-name">Keyboard Mechanical RGB</p>
                                        <p class="preview-qty">3 items</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="order-id">#ORD-2026-001215</span>
                            </td>
                            <td>
                                <span class="order-date">15 Mei 2026</span>
                            </td>
                            <td>
                                <span class="status-badge badge-finished">
                                    <i data-lucide="check-circle" class="badge-icon-sm"></i>
                                    Selesai
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="order-total">Rp 400.000</span>
                            </td>
                            <td class="text-center">
                                <button class="btn-action-view" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="btn-icon"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 4 -->
                        <tr class="transaction-row" onclick="window.location.href='/my/transaction/4/GHI789'">
                            <td class="product-preview-cell">
                                <div class="product-preview">
                                    <img src="https://via.placeholder.com/50/8B4513/FFFFFF?text=Mouse" alt="Mouse" class="preview-image">
                                    <div class="preview-info">
                                        <p class="preview-name">Mouse Gaming Wireless</p>
                                        <p class="preview-qty">1 item</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="order-id">#ORD-2026-001200</span>
                            </td>
                            <td>
                                <span class="order-date">5 Mei 2026</span>
                            </td>
                            <td>
                                <span class="status-badge badge-finished">
                                    <i data-lucide="check-circle" class="badge-icon-sm"></i>
                                    Selesai
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="order-total">Rp 250.000</span>
                            </td>
                            <td class="text-center">
                                <button class="btn-action-view" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="btn-icon"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Transaction Row 5 -->
                        <tr class="transaction-row" onclick="window.location.href='/my/transaction/5/JKL012'">
                            <td class="product-preview-cell">
                                <div class="product-preview">
                                    <img src="https://via.placeholder.com/50/6495ED/FFFFFF?text=Monitor" alt="Monitor" class="preview-image">
                                    <div class="preview-info">
                                        <p class="preview-name">Monitor LED 24 inch</p>
                                        <p class="preview-qty">1 item</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="order-id">#ORD-2026-001190</span>
                            </td>
                            <td>
                                <span class="order-date">20 April 2026</span>
                            </td>
                            <td>
                                <span class="status-badge badge-ended">
                                    <i data-lucide="x-circle" class="badge-icon-sm"></i>
                                    Berakhir
                                </span>
                            </td>
                            <td class="text-right">
                                <span class="order-total">Rp 1.500.000</span>
                            </td>
                            <td class="text-center">
                                <button class="btn-action-view" onclick="event.stopPropagation()">
                                    <i data-lucide="eye" class="btn-icon"></i>
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Transaction List Mobile -->
        <div class="transaction-list-mobile">
            <!-- Mobile Card 1 -->
            <div class="transaction-card-mobile" onclick="window.location.href='/my/transaction/1/ABC123'">
                <div class="card-mobile-header">
                    <div class="product-preview-mobile">
                        <img src="https://via.placeholder.com/60/FF6B6B/FFFFFF?text=Kaos" alt="Kaos" class="preview-image-mobile">
                        <div class="preview-info-mobile">
                            <p class="preview-name-mobile">Kaos Polos Premium</p>
                            <p class="preview-qty-mobile">1 item</p>
                        </div>
                    </div>
                    <span class="status-badge-mobile badge-processing">
                        <i data-lucide="clock" class="badge-icon-sm"></i>
                        Diproses
                    </span>
                </div>
                <div class="card-mobile-body">
                    <div class="card-row">
                        <span class="card-label">Order ID</span>
                        <span class="card-value order-id">#ORD-2026-001234</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Tanggal</span>
                        <span class="card-value">10 Juni 2026</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Total</span>
                        <span class="card-value total">Rp 120.000</span>
                    </div>
                </div>
                <button class="btn-view-mobile" onclick="event.stopPropagation()">
                    <i data-lucide="arrow-right" class="btn-icon"></i>
                    Lihat Detail
                </button>
            </div>

            <!-- Mobile Card 2 -->
            <div class="transaction-card-mobile" onclick="window.location.href='/my/transaction/2/XYZ789'">
                <div class="card-mobile-header">
                    <div class="product-preview-mobile">
                        <img src="https://via.placeholder.com/60/4ECDC4/FFFFFF?text=Botol" alt="Botol" class="preview-image-mobile">
                        <div class="preview-info-mobile">
                            <p class="preview-name-mobile">Botol Minum Stainless</p>
                            <p class="preview-qty-mobile">2 items</p>
                        </div>
                    </div>
                    <span class="status-badge-mobile badge-finished">
                        <i data-lucide="check-circle" class="badge-icon-sm"></i>
                        Selesai
                    </span>
                </div>
                <div class="card-mobile-body">
                    <div class="card-row">
                        <span class="card-label">Order ID</span>
                        <span class="card-value order-id">#ORD-2026-001220</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Tanggal</span>
                        <span class="card-value">28 Mei 2026</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Total</span>
                        <span class="card-value total">Rp 160.000</span>
                    </div>
                </div>
                <button class="btn-view-mobile" onclick="event.stopPropagation()">
                    <i data-lucide="arrow-right" class="btn-icon"></i>
                    Lihat Detail
                </button>
            </div>

            <!-- Mobile Card 3 -->
            <div class="transaction-card-mobile" onclick="window.location.href='/my/transaction/3/DEF456'">
                <div class="card-mobile-header">
                    <div class="product-preview-mobile">
                        <img src="https://via.placeholder.com/60/FFA500/FFFFFF?text=Keyboard" alt="Keyboard" class="preview-image-mobile">
                        <div class="preview-info-mobile">
                            <p class="preview-name-mobile">Keyboard Mechanical</p>
                            <p class="preview-qty-mobile">3 items</p>
                        </div>
                    </div>
                    <span class="status-badge-mobile badge-finished">
                        <i data-lucide="check-circle" class="badge-icon-sm"></i>
                        Selesai
                    </span>
                </div>
                <div class="card-mobile-body">
                    <div class="card-row">
                        <span class="card-label">Order ID</span>
                        <span class="card-value order-id">#ORD-2026-001215</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Tanggal</span>
                        <span class="card-value">15 Mei 2026</span>
                    </div>
                    <div class="card-row">
                        <span class="card-label">Total</span>
                        <span class="card-value total">Rp 400.000</span>
                    </div>
                </div>
                <button class="btn-view-mobile" onclick="event.stopPropagation()">
                    <i data-lucide="arrow-right" class="btn-icon"></i>
                    Lihat Detail
                </button>
            </div>
        </div>

        <!-- Empty State (hidden by default) -->
        <div class="empty-state" style="display: none;">
            <i data-lucide="inbox" class="empty-icon"></i>
            <h3 class="empty-title">Belum ada transaksi</h3>
            <p class="empty-text">Anda belum melakukan pembelian apapun. Mulai belanja sekarang!</p>
            <a href="/browse" class="btn-empty-action">
                <i data-lucide="shopping-bag" class="btn-icon"></i>
                Jelajahi Produk
            </a>
        </div>
    </div>

    <!-- Pagination -->
    <div class="pagination transaction-pagination">
        <button class="btn-pagination"><i data-lucide="chevron-left" class="btn-icon"></i></button>
        <button class="btn-pagination active">1</button>
        <button class="btn-pagination">2</button>
        <button class="btn-pagination">3</button>
        <span class="pagination-dots">...</span>
        <button class="btn-pagination">10</button>
        <button class="btn-pagination"><i data-lucide="chevron-right" class="btn-icon"></i></button>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>
