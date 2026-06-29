<?php

$id = $id ?? null;
$catalogs = $catalogs ?? [];
$isEdit = !empty($id);
$productData = $productData ?? [
    'name' => '',
    'catalog_id' => '',
    'description' => '',
    'price' => '',
    'stock_qty' => 0,
    'sku' => '',
    'image_url' => '',
    'is_active' => 1
];

$lastForm = Session::getFlash('form');
if ($lastForm) $productData = $lastForm;
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1"><?= $isEdit ? 'Edit Produk' : 'Tambah Produk Baru' ?></h1>
            <p class="text-sm text-brand-mute"><?= $isEdit ? 'Perbarui informasi detail untuk produk' : 'Masukkan informasi detail untuk menambahkan produk baru' ?></p>
        </div>
        <a href="/admin/product" class="bg-white/5 hover:bg-white/10 text-white border border-white/10 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content Form -->
        <main class="flex flex-col gap-6">
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg">
                <?php $error = Session::getFlash('error');
                if ($error): ?>
                    <div class="bg-red-600/20 p-2 rounded-lg border border-red-600 mb-1"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="/admin/product/save/<?= $id ?>" method="post" class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <!-- Form Fields (Takes 2 columns on larger screens) -->
                    <div class="md:col-span-2 flex flex-col gap-5">
                        <!-- Product Name -->
                        <div class="flex flex-col gap-2">
                            <label for="name" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Nama Produk</label>
                            <input type="text" name="name" id="name" required placeholder="Contoh: AMD Ryzen 7 7800X3D" class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary" value="<?= htmlspecialchars($productData['name']) ?>">
                        </div>

                        <!-- Catalog Dropdown & SKU -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label for="catalog_id" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Pilih Katalog</label>
                                <select name="catalog_id" id="catalog_id" required class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary">
                                    <option value="" disabled <?= empty($productData['catalog_id']) ? 'selected' : '' ?>>Pilih Katalog...</option>
                                    <?php foreach ($catalogs as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= $productData['catalog_id'] == $cat['id'] ? 'selected' : '' ?>><?= htmlspecialchars($cat['name']) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="sku" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Kode SKU</label>
                                <input type="text" name="sku" id="sku" required placeholder="Contoh: PROD-12345" class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary" value="<?= htmlspecialchars($productData['sku']) ?>">
                            </div>
                        </div>

                        <!-- Price & Stock -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="flex flex-col gap-2">
                                <label for="price" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Harga (Rp)</label>
                                <input type="number" name="price" id="price" required min="0" placeholder="1500000" class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary" value="<?= htmlspecialchars($productData['price']) ?>">
                            </div>

                            <div class="flex flex-col gap-2">
                                <label for="stock_qty" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Jumlah Stok</label>
                                <input type="number" name="stock_qty" id="stock_qty" required min="0" placeholder="10" class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary" value="<?= htmlspecialchars($productData['stock_qty']) ?>">
                            </div>
                        </div>

                        <!-- Description -->
                        <div class="flex flex-col gap-2">
                            <label for="description" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Deskripsi Lengkap</label>
                            <textarea name="description" id="description" rows="5" placeholder="Tuliskan spesifikasi teknis dan rincian produk..." class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary"><?= htmlspecialchars($productData['description']) ?></textarea>
                        </div>
                    </div>

                    <!-- Image URL & Preview Column -->
                    <div class="flex flex-col gap-5 border-t md:border-t-0 md:border-l border-white/5 pt-6 md:pt-0 md:pl-6">
                        <!-- Image URL -->
                        <div class="flex flex-col gap-2">
                            <label for="image_url" class="text-xs font-bold text-brand-mute uppercase tracking-wider">URL Gambar</label>
                            <input type="url" name="image_url" id="image_url" placeholder="https://domain.com/gambar.jpg" class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary" value="<?= htmlspecialchars($productData['image_url'] ?? '') ?>">
                        </div>

                        <!-- Live Preview Card -->
                        <div class="flex flex-col gap-2">
                            <span class="text-xs font-bold text-brand-mute uppercase tracking-wider">Preview Gambar</span>
                            <div class="w-full aspect-square rounded-xl border border-white/10 bg-brand-input overflow-hidden flex items-center justify-center relative group">
                                <img id="image_preview" src="<?= !empty($productData['image_url']) ? htmlspecialchars($productData['image_url']) : 'https://via.placeholder.com/300/202020/FFFFFF?text=Preview+Gambar' ?>" alt="Product Preview" class="w-full h-full object-cover">
                            </div>
                        </div>

                        <!-- Active Toggle -->
                        <div class="flex items-center justify-between bg-brand-bg/50 p-4 rounded-lg border border-white/5 mt-auto">
                            <div>
                                <p class="text-xs font-semibold text-white">Produk Aktif</p>
                                <p class="text-[10px] text-brand-mute">Tampilkan di halaman publik</p>
                            </div>
                            <label class="relative inline-flex items-center cursor-pointer">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" <?= $productData['is_active'] ? 'checked' : '' ?>>
                                <div class="w-11 h-6 bg-brand-input peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-brand-mute after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary peer-checked:after:bg-white border border-white/10"></div>
                            </label>
                        </div>
                    </div>

                    <!-- Footer Action Buttons -->
                    <div class="col-span-1 md:col-span-3 flex items-center justify-end gap-3 border-t border-white/5 pt-6 mt-4">
                        <a href="/admin/product" class="bg-transparent hover:bg-white/5 text-white border border-white/10 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all">
                            Batal
                        </a>
                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-lg text-sm font-bold transition-all shadow-md hover:shadow-primary/20">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</section>

<!-- Live Image Preview Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const imgUrlInput = document.getElementById('image_url');
        const imgPreview = document.getElementById('image_preview');

        imgUrlInput.addEventListener('input', function() {
            const val = imgUrlInput.value.trim();
            if (val) {
                imgPreview.src = val;
            } else {
                imgPreview.src = 'https://via.placeholder.com/300/202020/FFFFFF?text=Preview+Gambar';
            }
        });

        // Handle broken image load
        imgPreview.addEventListener('error', function() {
            imgPreview.src = 'https://via.placeholder.com/300/202020/FFFFFF?text=Gambar+Rusak+/+Invalid';
        });

        const nameInput = document.getElementById('name');
        const skuInput = document.getElementById('sku');

        nameInput.addEventListener('input', function() {
            if (skuInput.dataset.manual === 'true') return;

            const nameVal = nameInput.value;
            const slugVal = nameVal
                .trim()
                .toUpperCase()
                .split(/\s+/)
                .map(word => {
                    if (word.length <= 1) return word;

                    return word[0] + word.slice(1).replace(/[AEIOU]/g, '');
                })
                .join('-')
                .replace(/[^A-Z0-9-]/g, '')
                .replace(/-+/g, '-')

            skuInput.value = slugVal;
        });

        skuInput.addEventListener('keydown', function() {
            skuInput.dataset.manual = 'true';
        });
    });
</script>