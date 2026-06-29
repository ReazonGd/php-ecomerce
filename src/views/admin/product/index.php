<?php 

$products   = $products ?? [];
$pagination = $pagination ?? ['page' => 1, 'totalPages' => 1, 'total' => 0, 'perPage' => 10];
$filters    = $filters ?? ['search' => '', 'catalog_id' => '', 'status' => ''];
$catalogs   = $catalogs ?? [];
$url        = '/admin/product'
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1">Kelola Produk</h1>
            <p class="text-sm text-brand-mute">Katalog inventori produk beserta harga dan ketersediaan stok</p>
        </div>
        <a href="/admin/product/form" class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-primary/20">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Produk</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content -->
        <main class="flex flex-col gap-6">
            <!-- Filter Bar -->
            <form method="GET" action="/admin/product" id="filter-form" class="bg-brand-secondary p-4 rounded-xl border border-white/10 shadow-lg">
                <div class="flex flex-col sm:flex-row gap-3 items-end">
                    <!-- Search -->
                    <div class="flex-1 min-w-0">
                        <label for="filter-search" class="block text-xs font-semibold text-brand-mute uppercase tracking-wider mb-1.5">Cari Produk</label>
                        <div class="relative">
                            <i data-lucide="search" class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-brand-mute pointer-events-none"></i>
                            <input
                                type="text"
                                id="filter-search"
                                name="search"
                                value="<?= htmlspecialchars($filters['search']) ?>"
                                placeholder="Nama atau SKU..."
                                class="w-full bg-brand-primary border border-white/10 rounded-lg pl-9 pr-3 py-2 text-sm text-white placeholder:text-brand-mute focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/30 transition-all"
                            >
                        </div>
                    </div>

                    <!-- Catalog Filter -->
                    <div class="w-full sm:w-44">
                        <label for="filter-catalog" class="block text-xs font-semibold text-brand-mute uppercase tracking-wider mb-1.5">Katalog</label>
                        <select
                            id="filter-catalog"
                            name="catalog_id"
                            class="w-full bg-brand-primary border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/30 transition-all appearance-none cursor-pointer"
                        >
                            <option value="">Semua Katalog</option>
                            <?php foreach ($catalogs as $cat): ?>
                                <option value="<?= $cat['id'] ?>" <?= ($filters['catalog_id'] == $cat['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($cat['name']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Status Filter -->
                    <div class="w-full sm:w-36">
                        <label for="filter-status" class="block text-xs font-semibold text-brand-mute uppercase tracking-wider mb-1.5">Status</label>
                        <select
                            id="filter-status"
                            name="status"
                            class="w-full bg-brand-primary border border-white/10 rounded-lg px-3 py-2 text-sm text-white focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/30 transition-all appearance-none cursor-pointer"
                        >
                            <option value="">Semua</option>
                            <option value="1" <?= ($filters['status'] === '1') ? 'selected' : '' ?>>Aktif</option>
                            <option value="0" <?= ($filters['status'] === '0') ? 'selected' : '' ?>>Arsip</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-2">
                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-1.5">
                            <i data-lucide="filter" class="w-3.5 h-3.5"></i>
                            Filter
                        </button>
                        <a href="/admin/product" class="bg-white/5 hover:bg-white/10 text-brand-mute border border-white/10 px-3 py-2 rounded-lg text-sm font-semibold transition-all flex items-center gap-1.5">
                            <i data-lucide="x" class="w-3.5 h-3.5"></i>
                            Reset
                        </a>
                    </div>
                </div>

                <!-- Active Filter Tags -->
                <?php
                $hasActiveFilter = $filters['search'] || $filters['catalog_id'] || $filters['status'] !== '';
                if ($hasActiveFilter):
                ?>
                <div class="flex flex-wrap gap-2 mt-3 pt-3 border-t border-white/5">
                    <span class="text-xs text-brand-mute py-1">Filter aktif:</span>
                    <?php if ($filters['search']): ?>
                        <span class="inline-flex items-center gap-1 bg-primary/15 text-primary text-xs px-2.5 py-1 rounded-full border border-primary/25 font-medium">
                            <i data-lucide="search" class="w-3 h-3"></i>
                            "<?= htmlspecialchars($filters['search']) ?>"
                        </span>
                    <?php endif; ?>
                    <?php if ($filters['catalog_id']):
                        $catName = '';
                        foreach ($catalogs as $c) { if ($c['id'] == $filters['catalog_id']) { $catName = $c['name']; break; } }
                    ?>
                        <span class="inline-flex items-center gap-1 bg-violet-500/15 text-violet-400 text-xs px-2.5 py-1 rounded-full border border-violet-500/25 font-medium">
                            <i data-lucide="folder" class="w-3 h-3"></i>
                            <?= htmlspecialchars($catName) ?>
                        </span>
                    <?php endif; ?>
                    <?php if ($filters['status'] !== ''): ?>
                        <span class="inline-flex items-center gap-1 bg-amber-500/15 text-amber-400 text-xs px-2.5 py-1 rounded-full border border-amber-500/25 font-medium">
                            <i data-lucide="toggle-right" class="w-3 h-3"></i>
                            <?= $filters['status'] === '1' ? 'Aktif' : 'Arsip' ?>
                        </span>
                    <?php endif; ?>
                    <span class="text-xs text-brand-mute py-1 ml-1">&mdash; <?= $pagination['total'] ?> produk ditemukan</span>
                </div>
                <?php endif; ?> 
            </form>

            <!-- Table Card -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <?php $error = Session::getFlash('error');
                if ($error): ?>
                    <div class="bg-red-600/20 p-2 rounded-lg border border-red-600 mb-1"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php $success = Session::getFlash('success');
                if ($success): ?>
                    <div class="bg-primary/20 p-2 rounded-lg border border-primary mb-1"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>

                <!-- Result count info -->
                <div class="flex items-center justify-between">
                    <p class="text-xs text-brand-mute">
                        Menampilkan <span class="text-white font-semibold"><?= count($products) ?></span> dari
                        <span class="text-white font-semibold"><?= $pagination['total'] ?></span> produk
                        <?php if ($pagination['totalPages'] > 1): ?>
                            &bull; Halaman <span class="text-white font-semibold"><?= $pagination['page'] ?></span> dari <span class="text-white font-semibold"><?= $pagination['totalPages'] ?></span>
                        <?php endif; ?>
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Produk</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Katalog</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Harga</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Stok</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Status</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($products as $prod): ?>
                                <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                    <!-- Product Info with Image -->
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="<?= htmlspecialchars($prod['image_url']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" class="w-10 h-10 rounded-lg object-cover border border-white/10">
                                            <div>
                                                <p class="text-sm font-semibold text-white"><?= htmlspecialchars($prod['name']) ?></p>
                                                <p class="text-[10px] text-brand-mute uppercase tracking-wider">SKU: <?= htmlspecialchars($prod['sku']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Catalog Name -->
                                    <td class="py-4 text-sm text-brand-mute"><?= htmlspecialchars($prod['catalog_name'] ?? '-') ?></td>
                                    <!-- Price -->
                                    <td class="py-4 text-sm font-semibold text-white">Rp<?= number_format($prod['price'], 0, ',', '.') ?></td>
                                    <!-- Stock with Warning thresholds -->
                                    <td class="py-4 text-sm">
                                        <?php if ($prod['stock_qty'] <= 0): ?>
                                            <span class="inline-flex items-center gap-1 text-rose-400 font-medium">
                                                <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span>
                                                Habis
                                            </span>
                                        <?php elseif ($prod['stock_qty'] <= 3): ?>
                                            <span class="inline-flex items-center gap-1 text-amber-400 font-medium">
                                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                                Tipis (<?= $prod['stock_qty'] ?>)
                                            </span>
                                        <?php else: ?>
                                            <span class="text-white font-medium"><?= $prod['stock_qty'] ?> unit</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Status Active -->
                                    <td class="py-4 text-sm">
                                        <?php if ($prod['is_active']): ?>
                                            <span class="inline-block bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded-full border border-emerald-500/30 font-medium">Aktif</span>
                                        <?php else: ?>
                                            <span class="inline-block bg-white/5 text-brand-mute text-xs px-2.5 py-0.5 rounded-full border border-white/10 font-medium">Arsip</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Actions -->
                                    <td class="py-4 text-sm text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/admin/product/form/<?= $prod['id'] ?>" class="bg-primary/10 hover:bg-primary/20 text-primary border border-primary/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                                Edit
                                            </a>
                                            <!-- Simulated deletion with post request -->
                                            <form action="/admin/product/delete/<?= $prod['id'] ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus produk ini?');" class="inline">
                                                <button type="submit" class="bg-rose-500/20 hover:bg-rose-500/30 text-rose-400 border border-rose-500/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <?php if (count($products) == 0): ?>
                        <div class="min-h-40 flex flex-col gap-3 items-center justify-center">
                            <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center">
                                <i data-lucide="package-x" class="w-6 h-6 text-brand-mute"></i>
                            </div>
                            <?php if ($hasActiveFilter ?? false): ?>
                                <p class="text-brand-mute text-sm">Tidak ada produk yang cocok dengan filter.</p>
                                <a href="/admin/product" class="text-primary hover:text-primary-dark text-sm font-semibold transition-colors">Reset Filter</a>
                            <?php else: ?>
                                <p class="text-brand-mute text-sm">Tidak ada produk. Mulai bikin:</p>
                                <a href="/admin/product/form" class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-primary/20">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    <span>Tambah Produk</span>
                                </a>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php include __DIR__ . '/q../../components/pagination.php';  ?>
            </div>
        </main>
    </div>
</section>