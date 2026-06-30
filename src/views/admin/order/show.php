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
        section h1,
        h3,
        section h4,
        button,
        nav,
        ::-webkit-scrollbar,
        .non-print,
        img {
            display: none !important;
        }

        * {
            box-shadow: none !important;
            color: black !important;
            padding: 0 !important;
        }

        section {
            max-width: none !important;
            width: 100%;
        }

        hr {
            border-color: black !important;
        }
    }
</style>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="non-print flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-white">Detail Pesanan #<?= $order['id'] ?></h1>

                <!-- Status Badge -->
                <?php if ($order['status'] === 'sended'): ?>
                    <span id="badge-status" class="inline-block bg-sky-500/20 text-sky-400 text-xs px-2.5 py-0.5 rounded border border-sky-500/30 font-semibold uppercase">sended</span>
                <?php elseif ($order['status'] === 'processed'): ?>
                    <span id="badge-status" class="inline-block bg-amber-500/20 text-amber-400 text-xs px-2.5 py-0.5 rounded border border-amber-500/30 font-semibold uppercase">processed</span>
                <?php elseif ($order['status'] === 'finished'): ?>
                    <span id="badge-status" class="inline-block bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-semibold uppercase">finished</span>
                <?php else: ?>
                    <span id="badge-status" class="inline-block bg-white/10 text-brand-mute text-xs px-2.5 py-0.5 rounded border border-white/10 font-semibold uppercase">ended</span>
                <?php endif; ?>
            </div>
            <p class="text-sm text-brand-mute mt-1">Dipesan pada tanggal <?= $order['ordered_at'] ?></p>
        </div>
        <a href="/admin/order" class="bg-white/5 hover:bg-white/10 text-white border border-white/10 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content -->
        <main class="flex flex-col gap-6">
            <!-- Toast Success alert -->
            <!--?php if ($isUpdated): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-lg p-4 flex items-center gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400"></i>
                    <p class="text-sm text-emerald-400 font-medium">Status pesanan berhasil diperbarui menjadi <span class="uppercase font-extrabold"><?= htmlspecialchars($order['status']) ?></span>!</p>
                </div>
            <-?php endif; ?-->

            <div class="non-print ">

                <?php $error = Session::getFlash('error');
                if ($error): ?>
                    <div class="bg-red-600/20 p-2 rounded-lg border border-red-600"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>
                <?php $success = Session::getFlash('success');
                if ($success): ?>
                    <div class="bg-primary/20 p-2 rounded-lg border border-primary"><?= htmlspecialchars($success) ?></div>
                <?php endif; ?>
            </div>

            <!-- Status Control Card & Progress Timeline -->
            <div class="non-print bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-6">
                <!-- Status Switcher Form -->
                <form action="/admin/order/update-status/<?= $order['id'] ?>" method="post" class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-brand-bg/50 p-4 rounded-lg border border-white/5">
                    <?php if ($order['status'] === 'sended'): ?>
                        <input type="hidden" name="status" value="processed">
                        <div>
                            <h4 class="text-sm font-bold text-white">Proses pesananan</h4>
                            <p class="text-xs text-brand-mute">Ubah status pesanan menjadi diproses</p>
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all shrink-0">
                                Proses
                            </button>
                        </div>
                    <?php elseif ($order['status'] === 'processed'): ?>
                        <input type="hidden" name="status" value="finished">
                        <div>
                            <h4 class="text-sm font-bold text-white">Selesaikan Pesanan</h4>
                            <p class="text-xs text-brand-mute">Ubah status pesanan selesai, dan menunggu konsumen untuk mengakhiri.</p>
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all shrink-0">
                                pesanan selesai
                            </button>
                        </div>
                    <?php elseif ($order['status'] === 'finished'): ?>
                        <input type="hidden" name="status" value="ended">
                        <div>
                            <h4 class="text-sm font-bold text-white">Menuggu konfirmasi</h4>
                            <p class="text-xs text-brand-mute">Pesanan udah selesai. tinggal nunggu konfirmasi konsumen</p>
                        </div>
                        <div class="flex items-center gap-2 w-full sm:w-auto">
                            <button type="submit" class="bg-orange-700 hover:bg-orange-800 text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all shrink-0">
                                selesaikan sekarang
                            </button>
                        </div>
                    <?php else: ?>
                        <div>
                            <h4 class="text-sm font-bold text-white">Selesai</h4>
                            <p class="text-xs text-brand-mute">Pesanan udah selesai dan disetujui konsumen</p>
                        </div>
                    <?php endif; ?>
                </form>



                <!-- Premium Timeline Indicator -->
                <div class="non-print pt-2">
                    <h4 class="text-xs font-bold text-brand-mute uppercase tracking-wider mb-6">Status Alur Pengiriman</h4>
                    <div class="relative flex items-center justify-between w-full max-w-xl mx-auto px-4">
                        <!-- Horizontal connector lines -->
                        <div class="absolute left-[30px] right-[30px] h-[3px] bg-white/5 top-[18px] z-0">
                            <div class="h-[3px] bg-primary" style="width: <?= $order['status'] === 'sended' ? '0%' : ($order['status'] === 'processed' ? '33.33%' : ($order['status'] === 'finished' ? '66.66%' : '100%')) ?>"></div>
                        </div>

                        <!-- Step 1: Sended -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= in_array($order['status'], ['sended', 'processed', 'finished', 'ended']) ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= in_array($order['status'], ['sended', 'processed', 'finished', 'ended']) ? 'text-primary' : 'text-brand-mute' ?>">Sended</span>
                        </div>

                        <!-- Step 2: Processed -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= in_array($order['status'], ['processed', 'finished', 'ended']) ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="cog" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= in_array($order['status'], ['processed', 'finished', 'ended']) ? 'text-primary' : 'text-brand-mute' ?>">Processed</span>
                        </div>

                        <!-- Step 3: Finished -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= in_array($order['status'], ['finished', 'ended']) ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="truck" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= in_array($order['status'], ['finished', 'ended']) ? 'text-primary' : 'text-brand-mute' ?>">Finished</span>
                        </div>

                        <!-- Step 4: Ended -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= $order['status'] === 'ended' ? 'bg-emerald-500 text-white border-emerald-500 shadow-lg shadow-emerald-500/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="check-square" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= $order['status'] === 'ended' ? 'text-emerald-400' : 'text-brand-mute' ?>">Ended</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Two Columns for Address & Summary -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Customer & Address info (Takes 2 cols) -->
                <div class="md:col-span-2 bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-6">
                    <h3 class="text-base font-bold text-white flex items-center gap-2">
                        <i data-lucide="user" class="w-4 h-4 text-primary"></i>
                        Informasi Pelanggan & Pengiriman
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">NAMA LENGKAP</p>
                            <p class="text-sm text-white font-medium"><?= htmlspecialchars($userData['name']) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">KONTAK</p>
                            <p class="text-sm text-white font-medium"><?= htmlspecialchars($userData['phone']) ?></p>
                            <p class="text-xs text-brand-mute mt-0.5"><?= htmlspecialchars($userData['email']) ?></p>
                        </div>
                    </div>

                    <div class="border-t border-white/5 pt-4">
                        <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">ALAMAT PENGIRIMAN</p>
                        <p class="text-sm text-white font-medium leading-relaxed"><?= htmlspecialchars($order['shipping_address']) ?></p>
                    </div>

                    <?php if (!empty($order['notes'])): ?>
                        <div class="bg-brand-bg/40 p-3.5 rounded-lg border border-white/5 text-xs text-brand-mute">
                            <strong class="text-white block mb-1">Catatan Pesanan:</strong>
                            "<?= htmlspecialchars($order['notes']) ?>"
                        </div>
                    <?php endif; ?>

                    <button onclick="window.print()" class="flex-1 sm:flex-initial bg-brand-input hover:bg-white/5 text-white border border-white/10 py-2.5 px-4 rounded-lg font-semibold flex items-center justify-center gap-2 text-sm transition-colors">
                        <i data-lucide="printer" class="w-4 h-4"></i> Cetak
                    </button>
                </div>

                <!-- Payment Summary (Takes 1 col) -->
                <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5 justify-between">
                    <div class="flex flex-col gap-4">
                        <h3 class="text-base font-bold text-white flex items-center gap-2">
                            <i data-lucide="credit-card" class="w-4 h-4 text-primary"></i>
                            Metode Pembayaran
                        </h3>

                        <div class="bg-brand-bg/50 p-3 rounded-lg border border-white/5">
                            <p class="text-xs text-brand-mute">METODE</p>
                            <p class="text-sm text-white font-bold mt-1"><?= $order['payment_method'] ?></p>
                        </div>
                    </div>

                    <hr class="border-white/5">
                </div>
            </div>

            <!-- Purchased Items Table Card -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <h3 class="text-base font-bold text-white flex items-center gap-2">
                    <i data-lucide="shopping-bag" class="w-4 h-4 text-primary"></i>
                    Daftar Item yang Dibeli
                </h3>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Produk</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Harga Satuan</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-center">Jumlah</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($cartList as $item): ?>
                                <tr class="last:border-none hover:bg-white/5 transition-colors">

                                    <!-- Image and details -->
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="<?= htmlspecialchars($item['image_url']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                            <div>
                                                <p class="text-sm font-semibold text-white"><?= htmlspecialchars($item['name']) ?></p>
                                                <p class="text-[10px] text-brand-mute uppercase tracking-wider">SKU: <?= htmlspecialchars($item['sku']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Price -->
                                    <td class="py-4 text-sm text-right text-white">Rp<?= number_format($item['unit_price'], 0, ',', '.') ?></td>
                                    <!-- Qty -->
                                    <td class="py-4 text-sm text-center text-white font-medium"><?= $item['quantity'] ?></td>
                                    <!-- Subtotal -->
                                    <td class="py-4 text-sm text-right font-semibold text-white">Rp<?= number_format($item['unit_price'] * $item['quantity'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                </div>
                <div class="pt-4 flex flex-col gap-3">

                    <div class="flex justify-between items-center text-xs text-brand-mute">
                        <span>Subtotal</span>
                        <span>Rp<?= number_format($total, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-brand-mute">
                        <span>PPN</span>
                        <span class="font-medium">Rp<?= number_format($ppn, 0, ',', '.') ?></span>
                    </div>
                    <div class="flex justify-between items-center text-xs text-brand-mute">
                        <span>Biaya Pengiriman</span>
                        <span class="text-emerald-400 font-medium">Gratis</span>
                    </div>
                    <hr class="border-white/5">
                    <div class="flex justify-between items-center pt-3 ">
                        <span class="text-sm font-bold text-white">Total Akhir</span>
                        <span class="text-lg font-black text-primary">Rp<?= number_format($order['total_amount'], 0, ',', '.') ?></span>
                    </div>
                </div>
            </div>
        </main>
    </div>
</section>