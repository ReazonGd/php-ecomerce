<section class="browse-page container">
    <div class="browse-header">
        <h1 class="browse-title">Jelajahi Produk</h1>
        <p class="browse-subtitle">Temukan ribuan produk berkualitas</p>
    </div>

    <div class="browse-layout">
        <aside class="browse-sidebar">
            <form class="filter-form" action="/browse" method="get">
                <div class="filter-group">
                    <h3 class="filter-title">Kategori</h3>
                    <select name="category" id="category" class="form-input">
                        <option value="all">Semua Kategori</option>
                        <option value="komputer">Komputer</option>
                        <option value="peripherals">Peripherals</option>
                        <option value="aksesoris">Aksesoris</option>
                    </select>
                </div>

                <div class="filter-group">
                    <h3 class="filter-title">Harga</h3>
                    <div class="price-range">
                        <input type="range" min="0" max="10000000" class="range-slider" id="priceRange">
                        <p class="price-display">Rp 0 - Rp 10.000.000</p>
                    </div>
                </div>

                <div class="filter-group">
                    <h3 class="filter-title">Rating</h3>
                    <div class="filter-checkbox">
                        <label>
                            <input type="checkbox" name="rating" value="5"> <i data-lucide="star" class="star-sm filled"></i> 5 Bintang
                        </label>
                    </div>
                    <div class="filter-checkbox">
                        <label>
                            <input type="checkbox" name="rating" value="4"> <i data-lucide="star" class="star-sm filled"></i> 4+ Bintang
                        </label>
                    </div>
                    <div class="filter-checkbox">
                        <label>
                            <input type="checkbox" name="rating" value="3"> <i data-lucide="star" class="star-sm filled"></i> 3+ Bintang
                        </label>
                    </div>
                </div>

                <button type="submit" class="btn-filter">
                    <i data-lucide="sliders-horizontal" class="btn-icon"></i>
                    Terapkan Filter
                </button>
            </form>
        </aside>

        <main class="browse-content">
            <div class="browse-toolbar">
                <div class="search-box">
                    <input type="text" name="s" class="form-input search-input" placeholder="Cari produk..." id="searchInput">
                    <button class="btn-search"><i data-lucide="search" class="btn-icon"></i></button>
                </div>

                <div class="sort-box">
                    <select class="form-input sort-select" id="sortBy">
                        <option value="terbaru">Terbaru</option>
                        <option value="terpopuler">Terpopuler</option>
                        <option value="harga-rendah">Harga: Rendah ke Tinggi</option>
                        <option value="harga-tinggi">Harga: Tinggi ke Rendah</option>
                        <option value="rating">Rating Terbaik</option>
                    </select>
                </div>
            </div>

            <div class="products-container">
                <?php for ($i = 1; $i <= 20; $i++) { ?>
                    <a href="/product/view/abc" class="product-card-link">
                        <div class="product-card">
                            <div class="product-card-image">
                                <img src="https://images.pexels.com/photos/8989524/pexels-photo-8989524.jpeg" alt="Laptop">
                                <div class="product-card-badge">Best Seller</div>
                                <div class="product-card-overlay">
                                    <button class="btn-card-action"><i data-lucide="shopping-cart" class="btn-icon"></i></button>
                                    <button class="btn-card-action"><i data-lucide="heart" class="btn-icon"></i></button>
                                </div>
                            </div>
                            <div class="product-card-body">
                                <h4 class="product-card-name">Laptop LK332 16GB/256GB</h4>
                                <div class="product-card-rating">
                                    <div class="stars-small">
                                        <i data-lucide="star" class="star-sm filled"></i>
                                        <i data-lucide="star" class="star-sm filled"></i>
                                        <i data-lucide="star" class="star-sm filled"></i>
                                        <i data-lucide="star" class="star-sm filled"></i>
                                        <i data-lucide="star" class="star-sm"></i>
                                    </div>
                                    <span class="rating-count">(234)</span>
                                </div>
                                <p class="product-card-price">Rp 1.204.000</p>
                                <p class="product-card-stock"><i data-lucide="package" class="icon-sm"></i> Stok: 20</p>
                            </div>
                        </div>
                    </a>
                <?php } ?>
            </div>

            <div class="pagination">
                <button class="btn-pagination"><i data-lucide="chevron-left" class="btn-icon"></i></button>
                <button class="btn-pagination active">1</button>
                <button class="btn-pagination">2</button>
                <button class="btn-pagination">3</button>
                <span class="pagination-dots">...</span>
                <button class="btn-pagination">10</button>
                <button class="btn-pagination"><i data-lucide="chevron-right" class="btn-icon"></i></button>
            </div>
        </main>
    </div>
</section>

<script src="https://unpkg.com/lucide@latest"></script>
<script>
    lucide.createIcons();
    document.getElementById('searchInput').value = (new URLSearchParams(window.location.search)).get('s') || '';
</script>