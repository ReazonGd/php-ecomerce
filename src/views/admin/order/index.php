<?php
// Mock Database of Orders
$orders = [
    [
        'id' => 1239,
        'customer_name' => 'Budi Setiadi',
        'total_amount' => 850000.00,
        'status' => 'sended',
        'ordered_at' => '22 Jun 2026 09:30'
    ],
    [
        'id' => 1238,
        'customer_name' => 'Ahmad Fauzi',
        'total_amount' => 1200000.00,
        'status' => 'processed',
        'ordered_at' => '22 Jun 2026 08:15'
    ],
    [
        'id' => 1237,
        'customer_name' => 'Siti Rahma',
        'total_amount' => 420000.00,
        'status' => 'sended',
        'ordered_at' => '22 Jun 2026 07:05'
    ],
    [
        'id' => 1236,
        'customer_name' => 'John Doe',
        'total_amount' => 280000.00,
        'status' => 'finished',
        'ordered_at' => '21 Jun 2026 18:40'
    ],
    [
        'id' => 1235,
        'customer_name' => 'Linda Kartika',
        'total_amount' => 3150000.00,
        'status' => 'ended',
        'ordered_at' => '20 Jun 2026 14:20'
    ],
    [
        'id' => 1234,
        'customer_name' => 'John Doe',
        'total_amount' => 120000.00,
        'status' => 'processed',
        'ordered_at' => '20 Jun 2026 10:10'
    ]
];

// Active status filter via GET param
$statusFilter = $_GET['status_filter'] ?? 'all';

// Filter orders array dynamically
$filteredOrders = array_filter($orders, function($order) use ($statusFilter) {
    if ($statusFilter === 'all') return true;
    return $order['status'] === $statusFilter;
});

// Calculate counter totals for badges
$counts = [
    'all' => count($orders),
    'sended' => count(array_filter($orders, fn($o) => $o['status'] === 'sended')),
    'processed' => count(array_filter($orders, fn($o) => $o['status'] === 'processed')),
    'finished' => count(array_filter($orders, fn($o) => $o['status'] === 'finished')),
    'ended' => count(array_filter($orders, fn($o) => $o['status'] === 'ended'))
];
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1">Kelola Pesanan</h1>
            <p class="text-sm text-brand-mute">Pantau status transaksi, logistik, dan kelola proses pesanan pelanggan</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content -->
        <main class="flex flex-col gap-6">
            <!-- Filter Navigation Tabs -->
            <div class="flex flex-wrap gap-2 bg-brand-secondary p-1.5 rounded-lg border border-white/5 shadow-md">
                <a href="/admin/order?status_filter=all" class="px-4 py-2 text-xs font-semibold rounded-md transition-all flex items-center gap-2 <?= $statusFilter === 'all' ? 'bg-primary text-white shadow-sm' : 'text-brand-mute hover:text-white' ?>">
                    <span>Semua</span>
                    <span class="bg-white/10 text-white text-[10px] px-1.5 py-0.5 rounded-full"><?= $counts['all'] ?></span>
                </a>
                <a href="/admin/order?status_filter=sended" class="px-4 py-2 text-xs font-semibold rounded-md transition-all flex items-center gap-2 <?= $statusFilter === 'sended' ? 'bg-sky-500/20 text-sky-400 border border-sky-500/30' : 'text-brand-mute hover:text-white' ?>">
                    <span>Sended</span>
                    <span class="bg-sky-500/10 text-sky-400 text-[10px] px-1.5 py-0.5 rounded-full"><?= $counts['sended'] ?></span>
                </a>
                <a href="/admin/order?status_filter=processed" class="px-4 py-2 text-xs font-semibold rounded-md transition-all flex items-center gap-2 <?= $statusFilter === 'processed' ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'text-brand-mute hover:text-white' ?>">
                    <span>Processed</span>
                    <span class="bg-amber-500/10 text-amber-400 text-[10px] px-1.5 py-0.5 rounded-full"><?= $counts['processed'] ?></span>
                </a>
                <a href="/admin/order?status_filter=finished" class="px-4 py-2 text-xs font-semibold rounded-md transition-all flex items-center gap-2 <?= $statusFilter === 'finished' ? 'bg-emerald-500/20 text-emerald-400 border border-emerald-500/30' : 'text-brand-mute hover:text-white' ?>">
                    <span>Finished</span>
                    <span class="bg-emerald-500/10 text-emerald-400 text-[10px] px-1.5 py-0.5 rounded-full"><?= $counts['finished'] ?></span>
                </a>
                <a href="/admin/order?status_filter=ended" class="px-4 py-2 text-xs font-semibold rounded-md transition-all flex items-center gap-2 <?= $statusFilter === 'ended' ? 'bg-white/10 text-brand-mute border border-white/10' : 'text-brand-mute hover:text-white' ?>">
                    <span>Ended</span>
                    <span class="bg-white/5 text-brand-mute text-[10px] px-1.5 py-0.5 rounded-full"><?= $counts['ended'] ?></span>
                </a>
            </div>

            <!-- Orders Table Card -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-5">
                <?php if (empty($filteredOrders)): ?>
                    <div class="py-12 flex flex-col items-center justify-center text-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-white/5 flex items-center justify-center text-brand-mute border border-white/10">
                            <i data-lucide="package-open" class="w-6 h-6"></i>
                        </div>
                        <p class="text-sm font-semibold text-white">Tidak ada pesanan</p>
                        <p class="text-xs text-brand-mute">Tidak ada pesanan dengan status "<?= strtoupper($statusFilter) ?>" saat ini.</p>
                    </div>
                <?php else: ?>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-white/10">
                                    <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">ID Pesanan</th>
                                    <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Customer</th>
                                    <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Tanggal</th>
                                    <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Total</th>
                                    <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Status</th>
                                    <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($filteredOrders as $ord): ?>
                                    <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                        <!-- Order ID -->
                                        <td class="py-4 text-sm font-bold text-white">#<?= $ord['id'] ?></td>
                                        <!-- Customer -->
                                        <td class="py-4 text-sm text-white font-medium"><?= htmlspecialchars($ord['customer_name']) ?></td>
                                        <!-- Date -->
                                        <td class="py-4 text-sm text-brand-mute"><?= $ord['ordered_at'] ?></td>
                                        <!-- Total -->
                                        <td class="py-4 text-sm font-bold text-white">Rp<?= number_format($ord['total_amount'], 0, ',', '.') ?></td>
                                        <!-- Status Badge -->
                                        <td class="py-4 text-sm">
                                            <?php if ($ord['status'] === 'sended'): ?>
                                                <span class="inline-block bg-sky-500/20 text-sky-400 text-xs px-2.5 py-0.5 rounded border border-sky-500/30 font-medium">sended</span>
                                            <?php elseif ($ord['status'] === 'processed'): ?>
                                                <span class="inline-block bg-amber-500/20 text-amber-400 text-xs px-2.5 py-0.5 rounded border border-amber-500/30 font-medium">processed</span>
                                            <?php elseif ($ord['status'] === 'finished'): ?>
                                                <span class="inline-block bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded border border-emerald-500/30 font-medium">finished</span>
                                            <?php else: ?>
                                                <span class="inline-block bg-white/10 text-brand-mute text-xs px-2.5 py-0.5 rounded border border-white/10 font-medium">ended</span>
                                            <?php endif; ?>
                                        </td>
                                        <!-- Detail Button -->
                                        <td class="py-4 text-sm text-right">
                                            <a href="/admin/order/show/<?= $ord['id'] ?>" class="bg-primary/20 hover:bg-primary/30 text-primary border border-primary/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                                Detail Pesanan
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </main>
    </div>
</section>
