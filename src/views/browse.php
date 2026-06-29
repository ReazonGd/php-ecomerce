<?php

$products   = $products ?? [];
$pagination = $pagination ?? ['page' => 1, 'totalPages' => 1, 'total' => 0, 'perPage' => 10];
$filters    = $filters ?? ['search' => '', 'catalog_id' => ''];
$catalogs   = $catalogs ?? [];
$url        = '/browse';
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 min-h-screen">
    <div class="mb-8">
        <h1 class="text-3xl font-extrabold text-white mb-2">Jelajahi Produk</h1>
        <p class="text-sm text-brand-mute"></p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-8">
        <aside class="bg-brand-secondary p-5 rounded-xl border border-white/10 h-fit top-24">
            <form class="flex flex-col gap-6" action="/browse" method="GET">
                <input
                    type="text"
                    id="filter-search"
                    name="search"
                    value="<?= htmlspecialchars($filters['search']) ?>"
                    placeholder="Nama atau SKU..."
                    class="w-full bg-brand-primary border border-white/10 rounded-lg pl-3 pr-3 py-2 text-sm text-white placeholder:text-brand-mute focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/30 transition-all">
                <div class="pb-6 border-b border-white/10">
                    <h3 class="text-xs font-bold text-white uppercase tracking-wider mb-3">Kategori</h3>
                    <select
                        id="filter-catalog"
                        name="catalog_id"
                        class="w-full bg-brand-primary border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/30 transition-all appearance-none cursor-pointer">
                        <option value="">Semua Katalog</option>
                        <?php foreach ($catalogs as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($filters['catalog_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>

                </div>
                <button type="submit" class="w-full py-3 bg-primary hover:bg-primary-dark text-white rounded-lg font-semibold flex items-center justify-center gap-2 transition-colors">
                    <i data-lucide="sliders-horizontal" class="w-4 h-4"></i>
                    Terapkan Filter
                </button>
            </form>
        </aside>

        <main class="flex flex-col gap-6">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 xl:grid-cols-4 gap-4">
                <?php foreach ($products as $prod): ?>
                    <a href="/browse/view/<?= $prod['sku'] ?>" class="block group h-full">
                        <div class="bg-brand-secondary rounded-xl overflow-hidden border border-white/10 hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-black/30 flex flex-col h-full">
                            <div class="relative overflow-hidden aspect-square">
                                <img src="<?= htmlspecialchars($prod['image_url']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                                <!-- <div class="absolute top-2 right-2 bg-rose-500 text-white text-[10px] font-bold px-2 py-1 rounded">Best Seller</div> -->
                                <div class="absolute inset-0 bg-black/60 flex items-center justify-center gap-3 opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                                    <button class="w-10 h-10 rounded-full bg-primary hover:bg-primary-dark text-white flex items-center justify-center transition-transform hover:scale-110 shadow-lg"><i data-lucide="shopping-cart" class="w-4 h-4"></i></button>
                                    <!-- <button class="w-10 h-10 rounded-full bg-primary hover:bg-primary-dark text-white flex items-center justify-center transition-transform hover:scale-110 shadow-lg"><i data-lucide="heart" class="w-4 h-4"></i></button> -->
                                </div>
                            </div>
                            <div class="p-4 flex flex-col flex-1 gap-2">
                                <h4 class="font-semibold text-sm text-white group-hover:text-primary transition-colors line-clamp-1"><?= htmlspecialchars($prod['name']) ?></h4>
                                <p class="text-base font-bold text-primary">Rp<?= number_format($prod['price'], 0, ',', '.') ?></p>
                                <div class="flex gap-3">
                                    <p class="text-xs text-brand-mute flex items-center gap-1.5 mt-auto"><?= htmlspecialchars($prod['catalog_name'] ?? '-') ?></p>
                                    <p class="text-xs text-brand-mute flex items-center gap-1.5 mt-auto"><i data-lucide="package" class="w-3.5 h-3.5"></i> Stok: <?= $prod['stock_qty'] ?></p>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
            <?php if (count($products) == 0): ?>
                <div class="min-h-40 flex flex-col gap-3 items-center justify-center">
                    <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center">
                        <i data-lucide="package-x" class="w-6 h-6 text-brand-mute"></i>
                    </div>

                    <p class="text-brand-mute text-sm">Tidak ada produk yang cocok dengan filter.</p>
                    <a href="/browse" class="text-primary hover:text-primary-dark text-sm font-semibold transition-colors">Reset Filter</a>

                </div>
            <?php endif; ?>

            <?php include __DIR__ . '/components/pagination.php';  ?>
        </main>
    </div>
</section>

<script>
    document.getElementById('searchInput').value = (new URLSearchParams(window.location.search)).get('s') || '';
</script>