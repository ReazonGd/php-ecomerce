<?php
// Mock database of orders for detail lookup
$mockOrders = [
    1239 => [
        'id' => 1239,
        'customer_name' => 'Budi Setiadi',
        'customer_email' => 'budi.setiadi@example.com',
        'customer_phone' => '+62 813-1122-3344',
        'ordered_at' => '22 Jun 2026 09:30',
        'payment_method' => 'Bank Transfer (Mandiri)',
        'shipping_address' => 'Jl. Kebon Jeruk No. 12, RT 05/RW 03, Jakarta Barat, 11530',
        'notes' => 'Kirim sebelum jam 5 sore kalau bisa, terima kasih.',
        'status' => 'sended',
        'items' => [
            [
                'name' => 'Kaos Polos Premium L',
                'sku' => 'KAO-001-L',
                'price' => 120000.00,
                'quantity' => 2,
                'subtotal' => 240000.00,
                'image' => 'https://images.unsplash.com/photo-1521572267360-ee0c2909d518?auto=format&fit=crop&w=80&q=80'
            ],
            [
                'name' => 'Botol Minum Stainless Steel 750ml',
                'sku' => 'BOT-002-SLV',
                'price' => 80000.00,
                'quantity' => 3,
                'subtotal' => 240000.00,
                'image' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&w=80&q=80'
            ],
            [
                'name' => 'Mousepad Gaming XL Blackout',
                'sku' => 'MPAD-01-XL',
                'price' => 370000.00,
                'quantity' => 1,
                'subtotal' => 370000.00,
                'image' => 'https://images.unsplash.com/photo-1616509091215-57431e78453c?auto=format&fit=crop&w=80&q=80'
            ]
        ],
        'total' => 850000.00
    ],
    1238 => [
        'id' => 1238,
        'customer_name' => 'Ahmad Fauzi',
        'customer_email' => 'ahmad.fauzi@example.com',
        'customer_phone' => '+62 812-9988-7766',
        'ordered_at' => '22 Jun 2026 08:15',
        'payment_method' => 'Bank Transfer (BCA)',
        'shipping_address' => 'Gedung Cyber 2 Lantai 15, Jl. H.R. Rasuna Said No. X5, Jakarta Selatan, 12950',
        'notes' => 'Tolong bubble wrap yang tebal ya min, barang rawan pecah/rusak.',
        'status' => 'processed',
        'items' => [
            [
                'name' => 'Corsair HS50 Pro Gaming Headset',
                'sku' => 'HS50-PRO-BLK',
                'price' => 600000.00,
                'quantity' => 2,
                'subtotal' => 1200000.00,
                'image' => 'https://images.unsplash.com/photo-1546435770-a3e426bf472b?auto=format&fit=crop&w=80&q=80'
            ]
        ],
        'total' => 1200000.00
    ],
    1237 => [
        'id' => 1237,
        'customer_name' => 'Siti Rahma',
        'customer_email' => 'siti.rahma@example.com',
        'customer_phone' => '+62 819-5566-7788',
        'ordered_at' => '22 Jun 2026 07:05',
        'payment_method' => 'E-Wallet (Gopay)',
        'shipping_address' => 'Kost Asri Kamar C3, Jl. Margonda Raya No. 456, Depok, Jawa Barat, 16424',
        'notes' => 'Titip di satpam depan kosan saja jika saya sedang tidak di tempat.',
        'status' => 'sended',
        'items' => [
            [
                'name' => 'Mousepad Gaming XL Blackout',
                'sku' => 'MPAD-01-XL',
                'price' => 370000.00,
                'quantity' => 1,
                'subtotal' => 370000.00,
                'image' => 'https://images.unsplash.com/photo-1616509091215-57431e78453c?auto=format&fit=crop&w=80&q=80'
            ],
            [
                'name' => 'Pembersih Layar Monitor 100ml',
                'sku' => 'CLN-MON-100',
                'price' => 50000.00,
                'quantity' => 1,
                'subtotal' => 50000.00,
                'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?auto=format&fit=crop&w=80&q=80'
            ]
        ],
        'total' => 420000.00
    ]
];

$id = $id ?? 1238; // Fallback to 1238 if not matched
// Handle non-existing ID by routing to first one
if (!isset($mockOrders[$id])) {
    // try to convert to int if numeric
    $idInt = (int)$id;
    if (isset($mockOrders[$idInt])) {
        $id = $idInt;
    } else {
        $id = 1238; // Default fallback
    }
}

$order = $mockOrders[$id];

// Simulate dynamic status update from redirect query params
$orderStatus = $_GET['state'] ?? $order['status'];
$isUpdated = isset($_GET['status']) && $_GET['status'] === 'updated';
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <div class="flex items-center gap-3">
                <h1 class="text-2xl font-bold text-white">Detail Pesanan #<?= $order['id'] ?></h1>
                
                <!-- Status Badge -->
                <?php if ($orderStatus === 'sended'): ?>
                    <span id="badge-status" class="inline-block bg-sky-500/20 text-sky-400 text-xs px-2.5 py-0.5 rounded border border-sky-500/30 font-semibold uppercase">sended</span>
                <?php elseif ($orderStatus === 'processed'): ?>
                    <span id="badge-status" class="inline-block bg-amber-500/20 text-amber-400 text-xs px-2.5 py-0.5 rounded border border-amber-500/30 font-semibold uppercase">processed</span>
                <?php elseif ($orderStatus === 'finished'): ?>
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
            <?php if ($isUpdated): ?>
                <div class="bg-emerald-500/10 border border-emerald-500/20 rounded-lg p-4 flex items-center gap-3">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-400"></i>
                    <p class="text-sm text-emerald-400 font-medium">Status pesanan berhasil diperbarui menjadi <span class="uppercase font-extrabold"><?= htmlspecialchars($orderStatus) ?></span>!</p>
                </div>
            <?php endif; ?>

            <!-- Status Control Card & Progress Timeline -->
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg flex flex-col gap-6">
                <!-- Status Switcher Dropdown Form -->
                <form action="/admin/order/update-status/<?= $order['id'] ?>" method="post" class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 bg-brand-bg/50 p-4 rounded-lg border border-white/5">
                    <div>
                        <h4 class="text-sm font-bold text-white">Ubah Status Pesanan</h4>
                        <p class="text-xs text-brand-mute">Alur lifecycle: sended → processed → finished → ended</p>
                    </div>
                    
                    <div class="flex items-center gap-2 w-full sm:w-auto">
                        <select name="status" class="bg-brand-input text-white text-sm border border-white/10 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-primary w-full sm:w-48">
                            <option value="sended" <?= $orderStatus === 'sended' ? 'selected' : '' ?>>Sended (Masuk)</option>
                            <option value="processed" <?= $orderStatus === 'processed' ? 'selected' : '' ?>>Processed (Diproses)</option>
                            <option value="finished" <?= $orderStatus === 'finished' ? 'selected' : '' ?>>Finished (Terkirim)</option>
                            <option value="ended" <?= $orderStatus === 'ended' ? 'selected' : '' ?>>Ended (Selesai)</option>
                        </select>
                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white text-sm font-semibold px-4 py-2 rounded-lg transition-all shrink-0">
                            Update
                        </button>
                    </div>
                </form>

                <!-- Premium Timeline Indicator -->
                <div class="pt-2">
                    <h4 class="text-xs font-bold text-brand-mute uppercase tracking-wider mb-6">Status Alur Pengiriman</h4>
                    <div class="relative flex items-center justify-between w-full max-w-xl mx-auto px-4">
                        <!-- Horizontal connector lines -->
                        <div class="absolute left-[30px] right-[30px] h-[3px] bg-white/5 top-[18px] z-0"></div>
                        <div class="absolute left-[30px] h-[3px] bg-primary top-[18px] z-0 transition-all duration-500" style="width: <?= $orderStatus === 'sended' ? '0%' : ($orderStatus === 'processed' ? '33.33%' : ($orderStatus === 'finished' ? '66.66%' : '100%')) ?>"></div>

                        <!-- Step 1: Sended -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= in_array($orderStatus, ['sended', 'processed', 'finished', 'ended']) ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="send" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= in_array($orderStatus, ['sended', 'processed', 'finished', 'ended']) ? 'text-primary' : 'text-brand-mute' ?>">Sended</span>
                        </div>

                        <!-- Step 2: Processed -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= in_array($orderStatus, ['processed', 'finished', 'ended']) ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="cog" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= in_array($orderStatus, ['processed', 'finished', 'ended']) ? 'text-primary' : 'text-brand-mute' ?>">Processed</span>
                        </div>

                        <!-- Step 3: Finished -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= in_array($orderStatus, ['finished', 'ended']) ? 'bg-primary text-white border-primary shadow-lg shadow-primary/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="truck" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= in_array($orderStatus, ['finished', 'ended']) ? 'text-primary' : 'text-brand-mute' ?>">Finished</span>
                        </div>

                        <!-- Step 4: Ended -->
                        <div class="flex flex-col items-center gap-2 z-10">
                            <div class="w-10 h-10 rounded-full border-2 flex items-center justify-center transition-all <?= $orderStatus === 'ended' ? 'bg-emerald-500 text-white border-emerald-500 shadow-lg shadow-emerald-500/20' : 'bg-brand-input text-brand-mute border-white/10' ?>">
                                <i data-lucide="check-square" class="w-4 h-4"></i>
                            </div>
                            <span class="text-[10px] font-bold tracking-wider uppercase <?= $orderStatus === 'ended' ? 'text-emerald-400' : 'text-brand-mute' ?>">Ended</span>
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
                            <p class="text-sm text-white font-medium"><?= htmlspecialchars($order['customer_name']) ?></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold tracking-wider text-brand-mute uppercase mb-1">KONTAK</p>
                            <p class="text-sm text-white font-medium"><?= htmlspecialchars($order['customer_phone']) ?></p>
                            <p class="text-xs text-brand-mute mt-0.5"><?= htmlspecialchars($order['customer_email']) ?></p>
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

                    <div class="border-t border-white/5 pt-4 flex flex-col gap-3">
                        <div class="flex justify-between items-center text-xs text-brand-mute">
                            <span>Subtotal</span>
                            <span>Rp<?= number_format($order['total'], 0, ',', '.') ?></span>
                        </div>
                        <div class="flex justify-between items-center text-xs text-brand-mute">
                            <span>Biaya Pengiriman</span>
                            <span class="text-emerald-400 font-medium">Gratis</span>
                        </div>
                        <div class="flex justify-between items-center pt-3 border-t border-white/5">
                            <span class="text-sm font-bold text-white">Total Akhir</span>
                            <span class="text-lg font-black text-primary">Rp<?= number_format($order['total'], 0, ',', '.') ?></span>
                        </div>
                    </div>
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
                            <?php foreach ($order['items'] as $item): ?>
                                <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                    <!-- Image and details -->
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <img src="<?= htmlspecialchars($item['image']) ?>" alt="<?= htmlspecialchars($item['name']) ?>" class="w-12 h-12 rounded-lg object-cover border border-white/10">
                                            <div>
                                                <p class="text-sm font-semibold text-white"><?= htmlspecialchars($item['name']) ?></p>
                                                <p class="text-[10px] text-brand-mute uppercase tracking-wider">SKU: <?= htmlspecialchars($item['sku']) ?></p>
                                            </div>
                                        </div>
                                    </td>
                                    <!-- Price -->
                                    <td class="py-4 text-sm text-right text-white">Rp<?= number_format($item['price'], 0, ',', '.') ?></td>
                                    <!-- Qty -->
                                    <td class="py-4 text-sm text-center text-white font-medium"><?= $item['quantity'] ?></td>
                                    <!-- Subtotal -->
                                    <td class="py-4 text-sm text-right font-semibold text-white">Rp<?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</section>
