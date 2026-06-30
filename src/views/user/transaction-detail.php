<?php
$cart = $cart ?? [];
$order = $order ?? [];
$userData = $userData ?? [];
$cartList = $cartList ?? [];

$total = 0;
foreach ($cartList as $item) {
    $total += $item['quantity'] * $item['unit_price'];
}

$ppn = $total * 0.11;
$grandTotal = $total + $ppn;
?>

<style>
    @media print {

        h2,
        button,
        nav,
        ::-webkit-scrollbar,
        .non-print {
            display: none !important;
        }

        * {
            box-shadow: none !important;
            color: black !important;
        }

        section {
            max-width: none !important;
            width: 100%;
        }
    }
</style>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6">
    <header class="mb-4">
        <h1 class="text-3xl font-extrabold text-white mb-2">Detail Pesanan</h1>
        <p class="text-sm text-brand-mute">Order #<?= $order['id'] ?></p>
    </header>

    <?php $error = Session::getFlash('error');
    if ($error): ?>
        <div class="bg-red-600/20 p-2 rounded-lg border border-red-600"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <?php $success = Session::getFlash('success');
    if ($success): ?>
        <div class="bg-primary/20 p-2 rounded-lg border border-primary"><?= htmlspecialchars($success) ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-6">
        <!-- Main Content -->
        <main class="flex flex-col gap-6">
            <!-- Payment Status -->
            <div class="non-print">

                <?php if ($order['payment_status'] == 'paid'): ?>
                    <div class="bg-emerald-500/10 border border-emerald-500/20 p-6 rounded-xl shadow-lg flex flex-col items-center text-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-emerald-500/20 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-10 h-10 text-emerald-400"></i>
                        </div>
                        <h2 class="text-xl font-bold text-white">Pembayaran Berhasil!</h2>
                        <p class="text-brand-mute text-sm max-w-md leading-relaxed">Transaksi Anda telah berhasil diproses. Terima kasih telah berbelanja dengan kami.</p>
                    </div>
                <?php elseif ($order['payment_status'] == 'pending'): ?>
                    <div class="bg-gray-500/10 border border-pray-500/20 p-6 rounded-xl shadow-lg flex flex-col items-center text-center gap-4">
                        <div class="w-16 h-16 rounded-full bg-gray-500/20 flex items-center justify-center">
                            <i data-lucide="receipt-text" class="w-10 h-10 text-orange-400"></i>
                        </div>
                        <h2 class="text-xl font-bold text-white">Pembayaran (demo)</h2>
                        <p class="text-brand-mute text-sm max-w-md leading-relaxed">untuk demo, silahkan klik tobol berikut untuk menyelesaikan pembayaran.</p>
                        <form action="/my/transaction/pay/<?= $order['id'] ?>" method="post">
                            <button class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-primary/20">
                                <span>Selesaikan Pembayaran</span>
                            </button>
                        </form>
                    </div>
                <?php endif ?>
            </div>


            <!-- Payment Details -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="credit-card" class="w-5 h-5 text-primary"></i> Rincian Pesanan</h2>
                <div class="flex flex-col gap-3">
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Nama Pemesan</span>
                        <span class="text-white font-semibold"><?= $userData['name'] ?></span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Nomor Pesanan</span>
                        <span class="text-white font-semibold"><?= $order['id'] ?></span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Tanggal Pesan</span>
                        <span class="text-white font-semibold"><?= (new DateTime($order['ordered_at']))->format('d-m-Y h:m') ?></span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Metode Pembayaran</span>
                        <span class="text-white font-semibold"><?= $order['payment_method'] ?></span>
                    </div>
                    <div class="flex justify-between items-center text-sm border-b border-white/5 pb-2.5 last:border-none last:pb-0">
                        <span class="text-brand-mute font-medium">Status</span>
                        <span>
                            <?php if ($order['payment_status'] == 'pending'): ?>
                                <span class="inline-flex items-center gap-1 bg-gray-500/20 text-gray-400 text-xs px-2.5 py-0.5 rounded border border-gray-500/30 font-medium">
                                    belum selesai
                                </span>
                            <?php elseif ($order['payment_status'] == 'paid'): ?>
                                <span class="inline-flex items-center gap-1 bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">
                                    dibayarkan
                                </span>
                            <?php elseif ($order['payment_status'] == 'failed'): ?>
                                <span class="inline-flex items-center gap-1 bg-red-500/20 text-red-400 text-xs px-2.5 py-0.5 rounded border border-red-500/30 font-medium">
                                    gagal
                                </span>
                            <?php elseif ($order['payment_status'] == 'refunded'): ?>
                                <span class="inline-flex items-center gap-1 bg-orange-500/20 text-orange-400 text-xs px-2.5 py-0.5 rounded border border-orange-500/30 font-medium">
                                    dikembalikan
                                </span>
                            <?php endif; ?>
                        </span>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="non-print bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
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


        </main>

        <!-- Sidebar -->
        <aside class="flex flex-col gap-6">
            <!-- Order Status Card -->
            <?php
            $statusSteps = [
                'sended'    => ['label' => 'Mengirim Pesanan..', 'icon' => 'send',          'desc' => 'Pesanan telah diterima oleh sistem'],
                'processed' => ['label' => 'Sedang Diproses',   'icon' => 'package-check', 'desc' => 'Pemilik sedang menyiapkan pesanan'],
                'finished'  => ['label' => 'Pengiriman',        'icon' => 'truck',         'desc' => 'Paket sedang dalam perjalanan'],
                'ended'     => ['label' => 'Selesai',           'icon' => 'circle-check',  'desc' => 'Transaksi telah selesai'],
            ];
            $statusKeys = array_keys($statusSteps);
            $currentIndex = array_search($order['status'], $statusKeys);
            if ($currentIndex === false) $currentIndex = 0;
            ?>
            <div class="non-print bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h3 class="text-lg font-bold text-white flex items-center gap-2">
                    <i data-lucide="list-checks" class="w-5 h-5 text-primary"></i>
                    Status Pesanan
                </h3>
                <div class="flex flex-col gap-1 relative pl-8 before:absolute before:left-[11px] before:top-3 before:bottom-3 before:w-[2px] before:bg-white/10">
                    <?php foreach ($statusSteps as $key => $step):
                        $stepIndex = array_search($key, $statusKeys);
                        $isCompleted = $stepIndex < $currentIndex;
                        $isCurrent   = $stepIndex === $currentIndex;
                        $isPending   = $stepIndex > $currentIndex;
                    ?>
                        <div class="flex items-start gap-3 relative py-3 <?= $isPending ? 'opacity-40' : '' ?>">
                            <?php if ($isCompleted): ?>
                                <!-- Completed step -->
                                <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-emerald-500 text-white flex items-center justify-center z-10 shadow-md shadow-emerald-500/30">
                                    <i data-lucide="check" class="w-3.5 h-3.5"></i>
                                </div>
                            <?php elseif ($isCurrent): ?>
                                <!-- Active step -->
                                <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-primary text-white flex items-center justify-center z-10 animate-pulse shadow-md shadow-primary/40">
                                    <i data-lucide="<?= $step['icon'] ?>" class="w-3.5 h-3.5"></i>
                                </div>
                            <?php else: ?>
                                <!-- Pending step -->
                                <div class="absolute -left-[29px] w-6 h-6 rounded-full bg-brand-input text-brand-mute border border-white/10 flex items-center justify-center z-10">
                                    <i data-lucide="<?= $step['icon'] ?>" class="w-3.5 h-3.5"></i>
                                </div>
                            <?php endif; ?>

                            <div class="flex flex-col gap-0.5">
                                <p class="text-sm font-semibold <?= $isCompleted ? 'text-emerald-400' : ($isCurrent ? 'text-white' : 'text-brand-mute') ?>">
                                    <?= $step['label'] ?>
                                </p>
                                <p class="text-xs <?= $isCompleted ? 'text-emerald-400/60' : ($isCurrent ? 'text-brand-mute' : 'text-brand-mute/60') ?>">
                                    <?= $step['desc'] ?>
                                </p>
                                <?php if ($isCurrent): ?>
                                    <span class="inline-flex items-center gap-1 mt-1.5 bg-primary/15 text-primary text-[10px] px-2 py-0.5 rounded-full border border-primary/20 font-semibold w-fit">
                                        <span class="w-1.5 h-1.5 rounded-full bg-primary animate-pulse"></span>
                                        Saat ini
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
                <?php if ($order['status'] === 'finished'): ?>
                <form action="/my/transaction/finish/<?= $order['id'] ?>" method="post" class="flex flex-col gap-2">
                    <p class="text-sm font-bold text-white flex items-center gap-2">Pesanan sudah tiba?</p>
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <button type="submit" class="w-full bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all shrink-0">
                            selesaikan pesanan
                        </button>
                    </div>
                </form>
                <?php endif; ?>
            </div>


            <!-- Invoice -->
            <div class="print-this bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h2 class="text-lg font-bold text-white flex items-center gap-2"><i data-lucide="file-text" class="w-5 h-5 text-primary"></i> Invoice</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider">nama</th>
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Jumlah</th>
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Harga Satuan</th>
                                <th class="pb-2 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartList as $cl): ?>
                                <tr class="border-b border-white/5">
                                    <td class="py-3 text-white"><?= $cl['name'] ?></td>
                                    <td class="py-3 text-right text-white"> <?= $cl['quantity'] ?> </td>
                                    <td class="py-3 text-right text-white">Rp <?= number_format($cl['unit_price'], 0, ',', '.'); ?> </td>
                                    <td class="py-3 text-right text-white">Rp <?= number_format($cl['unit_price'] * $cl['quantity'], 0, ',', '.') ?> </td>
                                </tr>
                            <?php endforeach; ?>

                        </tbody>
                    </table>

                    <div class="flex flex-col gap-3 mt-4 border-t border-white/10 pt-4 max-w-sm ml-auto">
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Subtotal</span>
                            <span class="text-white font-semibold">Rp <?= number_format($total, 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Ongkos Kirim</span>
                            <span class="text-white font-semibold">Rp 0</span>
                        </div>
                        <div class="flex justify-between items-center text-sm">
                            <span class="text-brand-mute">Pajak (PPN)</span>
                            <span class="text-white font-semibold">Rp <?= number_format($ppn, 0, ',', '.'); ?></span>
                        </div>
                        <div class="flex justify-between items-center text-base font-bold pt-2 border-t border-white/5 mt-1">
                            <span class="text-brand-mute font-medium text-sm">Total Pembayaran</span>
                            <span class="text-lg font-extrabold text-primary">Rp <?= number_format($grandTotal, 0, ',', '.'); ?></span>
                        </div>
                    </div>
                </div>

                <div class="flex gap-3 non-print">
                    <!-- <button class="flex-1 sm:flex-initial bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm transition-colors"><i data-lucide="download" class="w-4 h-4"></i> Unduh Invoice</button> -->
                    <button onclick="window.print()" class="flex-1 sm:flex-initial bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm transition-colors"><i data-lucide="printer" class="w-4 h-4"></i> Cetak</button>
                </div>
            </div>
            <!-- Action Buttons -->
            <div class="non-print flex flex-col gap-3">
                <a href="/browse" class="bg-brand-secondary border border-white/10 hover:bg-white/5 text-white font-semibold py-3 px-4 rounded-lg flex items-center justify-center gap-2 transition-colors text-center w-full">
                    <i data-lucide="shopping-bag" class="w-4 h-4"></i>
                    Lanjut Belanja
                </a>
            </div>
            <!-- Support Card -->
            <div class="non-print bg-brand-secondary p-5 rounded-xl border border-white/10 shadow-lg flex flex-col gap-2">
                <h4 class="text-sm font-bold text-white flex items-center gap-2"><i data-lucide="headset" class="w-4 h-4 text-primary"></i> Butuh Bantuan?</h4>
                <p class="text-xs text-brand-mute leading-relaxed">Tim customer service kami siap membantu Anda 24/7</p>
                <button class="w-full bg-brand-input hover:bg-white/5 border border-white/10 text-white font-semibold py-2.5 rounded-lg flex items-center justify-center gap-2 text-sm transition-colors mt-2">
                    <i data-lucide="message-circle" class="w-4 h-4"></i>
                    Hubungi Kami
                </button>
            </div>
        </aside>
    </div>
</section>