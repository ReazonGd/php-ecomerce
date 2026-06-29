<?php
$userData = $userData ?? [];
$cartData = $cartData ?? [];
$cartList = $cartList ?? [];

$total = 0;
foreach ($cartList as $item) {
    $total += $item['quantity'] * $item['unit_price'];
}

$ppn = $total * 0.11;
$grandTotal = $total + $ppn;
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6">
    <header class="mb-4">
        <h1 class="text-3xl font-extrabold text-white mb-2">Checkout</h1>
        <p class="text-sm text-brand-mute">Selesaikan pembelian Anda</p>
    </header>


    <?php $error = Session::getFlash('error');
    if ($error): ?>
        <div class="bg-red-600/20 p-2 rounded-lg border border-red-600"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php $success = Session::getFlash('success');
    if ($success): ?>
        <div class="bg-primary/20 p-2 rounded-lg border border-primary"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>
    <form action="/my/checkout" method="post" class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6">

        <input type="hidden" name="_from" value="<?= $_SERVER['REQUEST_URI'] ?>">
        <input type="hidden" name="">

        <main class="flex flex-col gap-6">
            <!-- Cart Summary -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="shopping-bag" class="w-5 h-5 text-primary"></i> Ringkasan Pesanan</h2>
                <div class="flex flex-col gap-4">
                    <?php foreach ($cartList as $cl): ?>
                        <div class="flex items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                            <img src="<?= $cl['image_url'] ?>" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-semibold text-white truncate"><?= $cl['name'] ?></p>
                                <p class="text-xs text-brand-mute mb-0.5">SKU: <?= $cl['sku'] ?></p>
                                <p class="text-xs text-brand-mute">Qty: <?= $cl['quantity'] ?> </p>
                            </div>
                            <div class="text-sm font-bold text-primary">
                                <p>Rp <?= number_format($cl['unit_price'] * $cl['quantity'], 0, ',', '.') ?></p>
                            </div>
                        </div>
                    <?php endforeach; ?>

                </div>
            </div>

            <!-- Shipping Address -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="map-pin" class="w-5 h-5 text-primary"></i> Alamat Pengiriman</h2>
                <div class="flex flex-col gap-4">
                    <div class="flex flex-col gap-2">
                        <label for="fullname" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Nama</label>
                        <input type="text" id="fullname" name="fullname" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="<?= $userData['name'] ?>" readonly>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="flex flex-col gap-2">
                            <label for="phone" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Nomor Telepon</label>
                            <input type="tel" id="phone" name="phone" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="<?= $userData['phone'] ?>" readonly>
                        </div>
                        <div class="flex flex-col gap-2">
                            <label for="email" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Email</label>
                            <input type="email" id="email" name="email" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none" value="<?= $userData['email'] ?>" readonly>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2">
                        <label for="address" class="text-xs font-bold uppercase tracking-wider text-brand-mute">Alamat Lengkap <span class="text-red-600">*</span></label>
                        <textarea name='address' id="address" name="address" placeholder="isi alamatkamu disini.." required class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-base focus:outline-none h-24 resize-none"><?= $userData['address'] ?? '' ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Order Notes -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="message-square" class="w-5 h-5 text-primary"></i> Catatan Pesanan</h2>
                <textarea name="notes" class="bg-brand-input text-white rounded-lg p-3 border border-white/5 focus:ring-2 focus:ring-primary w-full text-sm focus:outline-none h-24 resize-none" placeholder="Tambahkan catatan untuk penjual (opsional)..."></textarea>
            </div>
        </main>

        <!-- Order Summary Sidebar -->
        <aside class="flex flex-col gap-6">
            <!-- Payment Method -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="credit-card" class="w-5 h-5 text-primary"></i> Metode Pembayaran</h2>
                <div class="flex flex-col gap-3">
                    <label class="flex items-center gap-4 bg-brand-input hover:bg-white/5 border border-white/5 rounded-xl p-4 cursor-pointer transition-colors relative group">
                        <input type="radio" name="payment" value="bank_transfer" class="w-4 h-4 text-primary focus:ring-primary cursor-pointer accent-primary" checked>
                        <div class="flex items-center gap-3 w-full">
                            <i data-lucide="building-2" class="w-6 h-6 text-primary"></i>
                            <div class="flex flex-col">
                                <p class="text-sm font-semibold text-white">Transfer Bank</p>
                                <p class="text-xs text-brand-mute">Transfer ke rekening bank kami</p>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center gap-4 bg-brand-input hover:bg-white/5 border border-white/5 rounded-xl p-4 cursor-pointer transition-colors relative group">
                        <input type="radio" name="payment" value="cod" class="w-4 h-4 text-primary focus:ring-primary cursor-pointer accent-primary">
                        <div class="flex items-center gap-3 w-full">
                            <i data-lucide="qr-code" class="w-6 h-6 text-primary"></i>
                            <div class="flex flex-col">
                                <p class="text-sm font-semibold text-white">Bayar pake Qris</p>
                                <p class="text-xs text-brand-mute">Bayar praktis dengan Qris</p>
                            </div>
                        </div>
                    </label>

                    <label class="flex items-center gap-4 bg-brand-input hover:bg-white/5 border border-white/5 rounded-xl p-4 cursor-pointer transition-colors relative group">
                        <input type="radio" name="payment" value="ewallet" class="w-4 h-4 text-primary focus:ring-primary cursor-pointer accent-primary">
                        <div class="flex items-center gap-3 w-full">
                            <i data-lucide="wallet" class="w-6 h-6 text-primary"></i>
                            <div class="flex flex-col">
                                <p class="text-sm font-semibold text-white">E-Wallet</p>
                                <p class="text-xs text-brand-mute">GCash, Dana, atau OVO</p>
                            </div>
                        </div>
                    </label>
                </div>
            </div>
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-4">
                <h3 class="text-lg font-bold text-white mb-2">Ringkasan Harga</h3>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Subtotal</span>
                    <span class="text-white font-medium">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                </div>

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Ongkos Kirim</span>
                    <span class="text-white font-medium">0</span>
                </div>

                <!-- <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Diskon</span>
                    <span class="text-rose-400 font-semibold">-Rp10.000</span>
                </div> -->

                <div class="flex justify-between items-center text-sm">
                    <span class="text-brand-mute">Pajak (PPN)</span>
                    <span class="text-white font-medium">Rp <?= number_format($ppn, 0, ',', '.'); ?></span>
                </div>

                <div class="border-t border-white/10 my-1"></div>

                <div class="flex justify-between items-center text-base font-bold pt-2 text-white">
                    <span class="text-brand-mute font-medium text-sm">Total Pembayaran</span>
                    <span class="text-xl font-extrabold text-primary">Rp <?= number_format($grandTotal, 0, ',', '.'); ?></span>
                </div>

                <button class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-3 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-primary/30 mt-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Konfirmasi & Bayar
                </button>

                <a href="/my" class="w-full bg-transparent border border-white/10 hover:bg-white/5 text-white py-3 rounded-lg flex items-center justify-center gap-2 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali
                </a>
            </div>



        </aside>
    </form>
</section>