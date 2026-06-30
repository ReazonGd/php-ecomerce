<?php

$orders = $orders ?? [];
$pagination = $pagination ?? [];
$count = $count ?? [];

?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1">Dashboard Admin</h1>
            <p class="text-sm text-brand-mute">Ringkasan operasional dan performa toko KOMP JAYA</p>
        </div>
        <div class="text-xs text-brand-mute bg-brand-secondary px-3 py-2 rounded-lg border border-white/10">
            Waktu Server: <span class="text-white font-medium"><?= date('d M Y, H:i') ?></span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../components/sidebar-admin.php'; ?>

        <!-- Main Dashboard Content -->
        <main class="flex flex-col gap-6">
            <!-- KPI Counters Grid -->
            <!-- <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                <!-- Total User --
                <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 flex items-center justify-between shadow-lg">
                    <div>
                        <p class="text-xs font-bold text-brand-mute uppercase tracking-wider mb-1">Total User</p>
                        <h3 class="text-3xl font-extrabold text-white">36</h3>
                        <p class="text-[10px] text-emerald-400 mt-2 flex items-center gap-1 font-semibold">
                            <i data-lucide="trending-up" class="w-3 h-3"></i>
                            <span>+4 user baru minggu ini</span>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-emerald-500/10 border border-emerald-500/20 flex items-center justify-center text-emerald-400">
                        <i data-lucide="users" class="w-6 h-6"></i>
                    </div>
                </div>

                <!-- Total Produk --
                <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 flex items-center justify-between shadow-lg">
                    <div>
                        <p class="text-xs font-bold text-brand-mute uppercase tracking-wider mb-1">Total Produk</p>
                        <h3 class="text-3xl font-extrabold text-white">18</h3>
                        <p class="text-[10px] text-primary mt-2 flex items-center gap-1 font-semibold">
                            <i data-lucide="layers" class="w-3 h-3"></i>
                            <span>Tersebar di 4 katalog aktif</span>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-primary/10 border border-primary/20 flex items-center justify-center text-primary">
                        <i data-lucide="package" class="w-6 h-6"></i>
                    </div>
                </div>

                <!-- Pesanan Hari Ini --
                <div class="bg-brand-secondary p-5 rounded-xl border border-white/10 flex items-center justify-between shadow-lg sm:col-span-2 lg:col-span-1">
                    <div>
                        <p class="text-xs font-bold text-brand-mute uppercase tracking-wider mb-1">Pesanan Hari Ini</p>
                        <h3 class="text-3xl font-extrabold text-white">5</h3>
                        <p class="text-[10px] text-amber-400 mt-2 flex items-center gap-1 font-semibold">
                            <i data-lucide="dollar-sign" class="w-3 h-3"></i>
                            <span>Estimasi Rp4.250.000 hari ini</span>
                        </p>
                    </div>
                    <div class="w-12 h-12 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center text-amber-400">
                        <i data-lucide="shopping-cart" class="w-6 h-6"></i>
                    </div>
                </div>
            </div> -->

            <!-- Orders Status Lifecycle Section -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <div>
                    <h2 class="text-lg font-bold text-white flex items-center gap-2">
                        <i data-lucide="activity" class="w-5 h-5 text-primary"></i>
                        Status Pesanan Aktif
                    </h2>
                    <p class="text-xs text-brand-mute mt-1">Distribusi dan alur status dari <?= $pagination['total'] ?> total pesanan terkini</p>
                </div>

                <!-- Lifecycle Grid Cards -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <!-- Sended (Submitted) -->
                    <div class="bg-brand-bg/50 p-4 rounded-lg border border-sky-500/20 relative overflow-hidden group hover:border-sky-500/35 transition-all">
                        <div class="absolute right-2 -bottom-2 text-sky-500/5 group-hover:scale-110 transition-transform">
                            <i data-lucide="send" class="w-16 h-16"></i>
                        </div>
                        <span class="inline-block bg-sky-500/20 text-sky-400 text-[10px] px-2 py-0.5 rounded border border-sky-500/30 font-semibold mb-2">SENDED</span>
                        <h4 class="text-2xl font-bold text-white"><?= $count['sended'] ?></h4>
                        <p class="text-[10px] text-brand-mute mt-1">Baru masuk & menanti konfirmasi</p>
                    </div>

                    <!-- Processed (Preparing) -->
                    <div class="bg-brand-bg/50 p-4 rounded-lg border border-amber-500/20 relative overflow-hidden group hover:border-amber-500/35 transition-all">
                        <div class="absolute right-2 -bottom-2 text-amber-500/5 group-hover:scale-110 transition-transform">
                            <i data-lucide="cog" class="w-16 h-16"></i>
                        </div>
                        <span class="inline-block bg-amber-500/20 text-amber-400 text-[10px] px-2 py-0.5 rounded border border-amber-500/30 font-semibold mb-2">PROCESSED</span>
                        <h4 class="text-2xl font-bold text-white"><?= $count['processed'] ?></h4>
                        <p class="text-[10px] text-brand-mute mt-1">Sedang dikemas di gudang</p>
                    </div>

                    <!-- Finished (Shipped/Delivered) -->
                    <div class="bg-brand-bg/50 p-4 rounded-lg border border-emerald-500/20 relative overflow-hidden group hover:border-emerald-500/35 transition-all">
                        <div class="absolute right-2 -bottom-2 text-emerald-500/5 group-hover:scale-110 transition-transform">
                            <i data-lucide="truck" class="w-16 h-16"></i>
                        </div>
                        <span class="inline-block bg-emerald-500/20 text-emerald-400 text-[10px] px-2 py-0.5 rounded border border-emerald-500/30 font-semibold mb-2">FINISHED</span>
                        <h4 class="text-2xl font-bold text-white"><?= $count['finished'] ?></h4>
                        <p class="text-[10px] text-brand-mute mt-1">Sudah terkirim ke customer</p>
                    </div>

                    <!-- Ended (Closed) -->
                    <div class="bg-brand-bg/50 p-4 rounded-lg border border-white/10 relative overflow-hidden group hover:border-white/15 transition-all">
                        <div class="absolute right-2 -bottom-2 text-white/5 group-hover:scale-110 transition-transform">
                            <i data-lucide="check-square" class="w-16 h-16"></i>
                        </div>
                        <span class="inline-block bg-white/10 text-brand-mute text-[10px] px-2 py-0.5 rounded border border-white/10 font-semibold mb-2">ENDED</span>
                        <h4 class="text-2xl font-bold text-white"><?= $count['ended'] ?></h4>
                        <p class="text-[10px] text-brand-mute mt-1">Transaksi selesai/diarsipkan</p>
                    </div>
                </div>
            </div>

            <!-- Recent Orders Table Preview -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <div class="flex justify-between items-center">
                    <div>
                        <h2 class="text-lg font-bold text-white flex items-center gap-2">
                            <i data-lucide="receipt" class="w-5 h-5 text-primary"></i>
                            Aktivitas Pesanan Terbaru
                        </h2>
                        <p class="text-xs text-brand-mute mt-1">Daftar pesanan yang baru masuk hari ini</p>
                    </div>
                    <a href="/admin/order" class="bg-white/5 hover:bg-white/10 text-white px-3 py-1.5 rounded-lg text-xs font-semibold border border-white/10 transition-all">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">ID Pesanan</th>
                                <!-- <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Customer</th> -->
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Tanggal</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Status</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Total</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $od): ?>
                                <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                    <td class="py-4 text-sm text-white"><strong>#<?= $od['id'] ?></strong></td>
                                    <!-- <td class="py-4 text-sm text-white"><strong>#<?= $od[''] ?></strong></td> -->
                                    <td class="py-4 text-sm text-white"><?= (new DateTime($od['ordered_at']))->format('d-m-Y') ?></td>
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
                                    <td class="py-4 text-sm text-center">
                                        <a href="/admin/order/show/<?= $od['id'] ?>" class="bg-primary/20 hover:bg-primary/30 text-primary border border-primary/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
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