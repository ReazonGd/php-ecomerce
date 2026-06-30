<?php
$userData = $userData ?? [];
$cartData = $cartData ?? [];
$cartList = $cartList ?? [];
$orders = $orders ?? [];

$total = 0;
foreach ($cartList as $item) {
    $total += $item['quantity'] * $item['unit_price'];
}

?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <header class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg">
        <div class="flex flex-col sm:flex-row items-center gap-6">
            <!-- <img src="https://via.placeholder.com/120/0000FF/FFFFFF?text=JD" alt="User Profile" class="w-24 h-24 rounded-full border-2 border-primary object-cover"> -->
            <div class="text-center sm:text-left">
                <h2 class="text-2xl font-bold text-white mb-1"><?= $userData['name'] ?></h2>
                <!-- <p class="text-sm text-primary font-semibold">Premium Customer</p> -->
                <p id="join-at" class="text-xs text-brand-mute">Bergabung sejak </p>
            </div>
        </div>
    </header>

    <div class="grid grid-cols-1 lg:grid-cols-[300px_1fr] gap-6">
        <aside class="bg-brand-secondary p-6 rounded-xl border border-white/10 h-fit flex flex-col gap-5">
            <h4 class="text-lg font-bold text-white flex items-center gap-2">Informasi Profil</h4>
            <div class="flex flex-col gap-4">
                <div class="border-b border-white/5 pb-3 last:border-none last:pb-0">
                    <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">EMAIL</p>
                    <p class="text-sm text-white font-medium"><?= $userData['email'] ?></p>
                </div>
                <div class="border-b border-white/5 pb-3 last:border-none last:pb-0">
                    <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">TELEPON</p>
                    <p class="text-sm text-white font-medium"><?= $userData['phone'] ?></p>
                </div>
                <div class="border-b border-white/5 pb-3 last:border-none last:pb-0">
                    <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">ALAMAT</p>
                    <p class="text-sm text-white font-medium"><?= $userData['address'] ?? '-' ?></p>
                </div>
                <a href="/auth/logout" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs font-medium text-brand-mute hover:bg-white/5 hover:text-white transition-all">
                    <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
                    <span>keluar</span>
                </a>
            </div>
        </aside>

        <main class="flex flex-col gap-6">
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h4 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="shopping-cart" class="w-5 h-5 text-primary"></i> Keranjang Belanja</h4>
                <?php if (empty($cartList)): ?>
                    <div class="min-h-40 flex flex-col gap-3 items-center justify-center">
                        <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center">
                            <i data-lucide="package-x" class="w-6 h-6 text-brand-mute"></i>
                        </div>
                        <p class="text-brand-mute text-sm">wah, kosong nih..</p>
                        <a href="/browse" class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-primary/20">
                            <i data-lucide="shopping-cart" class="w-4 h-4"></i>
                            <span>Mulai belanja</span>
                        </a>
                    </div>
                <?php else: ?>
                    <div class="flex flex-col gap-4">
                        <?php foreach ($cartList as $cl): ?>
                            <div class="flex items-center gap-4 border-b border-white/5 pb-4 last:border-none last:pb-0">
                                <img src="<?= $cl['image_url'] ?>" class="w-16 h-16 rounded-lg object-cover border border-white/10">
                                <div class="flex-1 min-w-0">
                                    <p class="text-sm font-semibold text-white truncate"><?= $cl['name'] ?></p>
                                    <p class="text-xs text-brand-mute mb-1"><?= $cl['sku'] ?></p>
                                    <p class="text-xs text-brand-mute"><strong><?= number_format($cl['unit_price'], 0, ',', '.'); ?></strong> × <?= $cl['quantity'] ?> = <strong><?= number_format($cl['unit_price'] * $cl['quantity'], 0, ',', '.') ?></strong></p>
                                </div>
                            </div>
                        <?php endforeach; ?>

                    </div>
                    <div class="flex justify-between items-center border-t border-white/10 pt-4 mt-2">
                        <span class="text-sm text-brand-mute font-medium">Total Keranjang:</span>
                        <div class="flex gap-4 items-center">
                            <span class="text-lg font-bold text-primary">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                            <a href="/my/checkout" class="bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg flex items-center justify-center gap-2 transition-all shadow-lg hover:shadow-primary/30">
                                <i data-lucide="shopping-cart" class="w-5 h-5"></i>
                                Checkout
                            </a>

                        </div>
                    </div>
                <?php endif; ?>

            </div>

            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h4 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="list" class="w-5 h-5 text-primary"></i> Histori Transaksi</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Tanggal</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Order</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Status</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Total</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $od): ?>
                                <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                    <td class="py-4 text-sm text-white"><?= (new DateTime($od['ordered_at']))->format('d-m-Y') ?></td>
                                    <td class="py-4 text-sm text-white"><strong>#<?= $od['id'] ?></strong></td>
                                    <td class="py-4 text-sm">
                                        <?php if ($od['status'] === 'sended'): ?>
                                            <span class="inline-block bg-sky-500/20 text-sky-400 text-xs px-2.5 py-0.5 rounded border border-sky-500/30 font-medium">sended</span>
                                        <?php elseif ($od['status'] === 'processed'): ?>
                                            <span class="inline-block bg-amber-500/20 text-amber-400 text-xs px-2.5 py-0.5 rounded border border-amber-500/30 font-medium">processed</span>
                                        <?php elseif ($od['status'] === 'finished'): ?>
                                            <span class="inline-block bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">finished</span>
                                        <?php else: ?>
                                            <span class="inline-block bg-white/10 text-brand-mute text-xs px-2.5 py-0.5 rounded border border-white/10 font-medium">ended</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 text-sm text-right text-white">Rp <?= number_format($od['total_amount'], 0, ',', '.'); ?></td>
                                    <td class="py-4 text-sm text-right">
                                        <a href="/my/transaction/<?= $od['id'] ?>" class="bg-primary/20 hover:bg-primary/30 text-primary border border-primary/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</section>

<script>
    document.querySelector("#join-at").innerHTML += new Date('<?= $userData['created_at'] ?>').toLocaleDateString('id', {
        day: '2-digit',
        month: 'long',
        'year': 'numeric'
    })
</script>