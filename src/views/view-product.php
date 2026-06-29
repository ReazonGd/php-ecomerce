<?php
$productData = $productData ?? [
    'name' => '',
    'catalog_id' => '',
    'catalog_name' => '',
    'description' => '',
    'price' => '',
    'stock_qty' => 0,
    'sku' => '',
    'image_url' => '',
    'is_active' => 1
];

$moreProduct = $moreProduct ?? [];
$productOnCart = $productOnCart ?? [];
?>

<section class="max-w-[67rem] mx-auto px-5 py-8">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="flex flex-col gap-4">
            <img src="<?= $productData['image_url'] ?>" class="w-full aspect-[4/3] object-cover rounded-xl border border-white/10 shadow-lg">
            <!-- <div class="grid grid-cols-3 gap-4">
                <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="thumb" class="aspect-[4/3] object-cover rounded-lg border border-white/10 cursor-pointer hover:border-primary transition-all">
                <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="thumb" class="aspect-[4/3] object-cover rounded-lg border border-white/10 cursor-pointer hover:border-primary transition-all">
                <img src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="thumb" class="aspect-[4/3] object-cover rounded-lg border border-white/10 cursor-pointer hover:border-primary transition-all">
            </div> -->
        </div>

        <div class="flex flex-col gap-5">
            <div>
                <h1 class="text-3xl font-extrabold text-white mb-2"><?= $productData['name'] ?></h1>
                <p class="text-sm text-brand-mute"><?= $productData['catalog_name'] ?></p>
            </div>



            <div class="flex items-baseline gap-3">
                <span class="text-3xl font-extrabold text-primary">Rp <?= number_format($productData['price'], 0, ',', '.') ?></span>
                <!-- <span class="text-sm text-brand-mute line-through">Rp 550.000</span> -->
                <!-- <span class="bg-rose-500/20 text-rose-400 text-xs font-bold px-2 py-0.5 rounded border border-rose-500/30">27% OFF</span> -->
            </div>

            <div class="flex items-center gap-2">
                <span class="text-sm text-brand-mute">Stok Tersedia:</span>
                <span class="text-sm font-semibold bg-emerald-500/20 text-emerald-400 px-2 py-0.5 rounded border border-emerald-500/30"><?= $productData['stock_qty'] ?> unit</span>
            </div>

            <div class="border-t border-white/10 pt-5">
                <h3 class="text-lg font-bold text-white mb-3">Deskripsi Produk</h3>
                <p class="text-brand-mute text-sm leading-relaxed"><?= $productData['description'] ?></p>
            </div>

            <?php $error = Session::getFlash('error');
            if ($error): ?>
                <div class="bg-red-600/20 p-2 rounded-lg border border-red-600"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>
            <?php $success = Session::getFlash('success');
            if ($success): ?>
                <div class="bg-primary/20 p-2 rounded-lg border border-primary"><?= htmlspecialchars($success) ?></div>
            <?php endif; ?>

            <form action="/my/cart/delete" method="post" id="form-delete">
                <input type="hidden" name="product_id" value="<?= $productData['id'] ?>">
                <input type="hidden" name="_from" value="<?= $_SERVER['REQUEST_URI'] ?>">
            </form>

            <form method="post" action="/my/cart/save" class="flex flex-wrap items-center gap-4 border-t border-white/10 pt-6">
                <input type="hidden" name="product_id" value="<?= $productData['id'] ?>">
                <input type="hidden" name="_from" value="<?= $_SERVER['REQUEST_URI'] ?>">

                <div class="flex items-center bg-brand-input rounded-lg border border-white/10 overflow-hidden">
                    <div id="quantity-minus" class="px-3 py-2.5 text-brand-mute hover:text-white hover:bg-white/5 transition-colors"><i data-lucide="minus" class="w-4 h-4"></i></div>
                    <input id="quantity-input" name="quantity" type="number" class="w-12 bg-transparent text-center border-none text-white focus:ring-0 focus:outline-none p-0 [appearance:textfield] [&::-webkit-outer-spin-button]:appearance-none [&::-webkit-inner-spin-button]:appearance-none" value="<?= $productOnCart['quantity'] ?? 1 ?>" min="1" max="<?= $productData['stock_qty'] ?>">
                    <div id="quantity-add" class="px-3 py-2.5 text-brand-mute hover:text-white hover:bg-white/5 transition-colors"><i data-lucide="plus" class="w-4 h-4"></i></div>
                </div>


                <?php if (Session::isLogged()): ?>
                    <div class="flex-1 flex gap-4">
                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-primary/30">
                            <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                            <?= $productOnCart ? 'Simpan Perubahan' : 'Tambah ke Keranjang' ?>
                        </button>
                        <?php if ($productOnCart): ?>
                            <div onclick="document.querySelector('#form-delete').submit()" class="bg-red-600 hover:bg-red-700 text-white font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-red-600/30">
                                <i data-lucide="trash-2" class="w-5 h-5"></i>
                            </div>
                        <?php endif ?>
                    </div>
                <?php else: ?>
                    <a href="/auth/login?from=<?= $_SERVER['REQUEST_URI'] ?>" class="flex-1 bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-primary/30">
                        <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                        Tambah ke Keranjang
                    </a>
                <?php endif; ?>
            </form>
        </div>
    </div>
</section>

<!-- Related Products / Catalog -->
<section class="max-w-[67rem] mx-auto px-5 py-12">
    <h2 class="text-2xl font-bold text-white mb-6">Produk Serupa</h2>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($moreProduct as $prod): ?>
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
</section>

<script>
    const addButton = document.querySelector("#quantity-add");
    const minusButton = document.querySelector("#quantity-minus");
    const quantityInput = document.querySelector("#quantity-input");

    addButton.addEventListener('click', () => {
        quantityInput.value = Math.min(Number(quantityInput.value) + 1, <?= $productData['stock_qty'] ?>)
    })
    minusButton.addEventListener('click', () => {
        quantityInput.value = Math.max(Number(quantityInput.value) - 1, 1)
    })
</script>