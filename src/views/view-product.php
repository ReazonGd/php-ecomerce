<section class="product-detail container">
    <div class="product-grid">
        <div class="product-image">
            <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="Keyboard Mechanical" class="main-image">
            <div class="gallery-thumbs">
                <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="thumb" class="gallery-thumb">
                <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="thumb" class="gallery-thumb">
                <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="thumb" class="gallery-thumb">
            </div>
        </div>

        <div class="product-info">
            <h1 class="product-title">Keyboard Mechanical Premium</h1>
            <p class="product-brand">Brand: Logitech</p>

            <div class="product-rating">
                <div class="stars">
                    <i data-lucide="star" class="star-icon filled"></i>
                    <i data-lucide="star" class="star-icon filled"></i>
                    <i data-lucide="star" class="star-icon filled"></i>
                    <i data-lucide="star" class="star-icon filled"></i>
                    <i data-lucide="star" class="star-icon"></i>
                </div>
                <p class="rating-text">4.5 (128 ulasan)</p>
            </div>

            <div class="product-price">
                <span class="price-current">Rp 400.000</span>
                <span class="price-original">Rp 550.000</span>
                <span class="discount-badge">27% OFF</span>
            </div>

            <div class="product-stock">
                <p class="stock-label">Stok Tersedia:</p>
                <p class="stock-value">2 unit</p>
            </div>

            <div class="product-description">
                <h3 class="section-title">Deskripsi Produk</h3>
                <p>Keyboard mechanical ini dirancang untuk penggunaan intensif sehari-hari dengan switch mekanis yang responsif dan suara klik yang halus. Rangka kokoh, keycaps ergonomis, dan backlight yang lembut menjadikannya ideal untuk gaming, kerja, dan pengetikan panjang. Dengan desain modern, daya tahan tinggi, dan kinerja stabil, keyboard ini meningkatkan kenyamanan pengguna serta memberikan pengalaman mengetik yang presisi.</p>
            </div>

            <div class="product-specs">
                <h3 class="section-title">Spesifikasi</h3>
                <table class="specs-table">
                    <tr>
                        <td>Tipe Switch</td>
                        <td>Blue Mechanical</td>
                    </tr>
                    <tr>
                        <td>Konektivitas</td>
                        <td>USB-C / Wireless</td>
                    </tr>
                    <tr>
                        <td>Backlight</td>
                        <td>RGB Per-Key</td>
                    </tr>
                    <tr>
                        <td>Material</td>
                        <td>Aluminum + ABS</td>
                    </tr>
                </table>
            </div>

            <div class="product-actions">
                <div class="quantity-selector">
                    <button class="qty-btn"><i data-lucide="minus" class="qty-icon"></i></button>
                    <input type="number" class="qty-input" value="1" min="1" max="2">
                    <button class="qty-btn"><i data-lucide="plus" class="qty-icon"></i></button>
                </div>

                <button class="btn-add-cart">
                    <i data-lucide="shopping-cart" class="btn-icon"></i>
                    Tambah ke Keranjang
                </button>

                <button class="btn-wishlist">
                    <i data-lucide="heart" class="btn-icon"></i>
                    Wishlist
                </button>
            </div>

            <div class="product-features">
                <div class="feature-item">
                    <i data-lucide="truck" class="feature-icon"></i>
                    <p>Gratis Ongkir</p>
                </div>
                <div class="feature-item">
                    <i data-lucide="shield-check" class="feature-icon"></i>
                    <p>Garansi Resmi</p>
                </div>
                <div class="feature-item">
                    <i data-lucide="undo-2" class="feature-icon"></i>
                    <p>Retur 30 Hari</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Related Products / Catalog -->
<section class="container related-products">
    <h2 class="section-heading">Produk Serupa</h2>
    <div class="products-grid">
        <?php for ($i = 1; $i <= 4; $i++) { ?>
            <div class="product-card">
                <div class="product-card-image">
                    <img src="https://images.pexels.com/photos/8989524/pexels-photo-8989524.jpeg" alt="Product">
                    <div class="product-card-badge">20% OFF</div>
                </div>
                <div class="product-card-info">
                    <h4 class="product-card-name">Keyboard Mechanical RGB</h4>
                    <div class="product-card-rating">
                        <i data-lucide="star" class="star-sm filled"></i>
                        <span class="rating-value">4.8</span>
                    </div>
                    <p class="product-card-price">Rp 350.000</p>
                    <p class="product-card-stock">Stok: 15</p>
                    <button class="btn-add-quick">
                        <i data-lucide="shopping-cart" class="btn-icon-sm"></i>
                        Tambah
                    </button>
                </div>
            </div>
        <?php } ?>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
</script>