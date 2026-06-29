<?php 

$catalogs = $catalogs ?? [];
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1">Kelola Katalog</h1>
            <p class="text-sm text-brand-mute">Kelompokkan produk Anda ke dalam kategori katalog</p>
        </div>
        <a href="/admin/catalog/form" class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-primary/20">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Tambah Katalog</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content -->
        <main class="flex flex-col gap-6">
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
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-white/10">
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Nama Katalog</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Status Aktif</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-center">Jumlah Produk</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($catalogs as $cat): ?>
                                <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                    <td class="py-4 text-sm font-semibold text-white"><?= htmlspecialchars($cat['name']) ?></td>
                                    <td class="py-4 text-sm">
                                        <?php if ($cat['is_active']): ?>
                                            <span class="inline-block bg-emerald-500/20 text-emerald-400 text-xs px-2.5 py-0.5 rounded-full border border-emerald-500/30 font-medium">Aktif</span>
                                        <?php else: ?>
                                            <span class="inline-block bg-white/5 text-brand-mute text-xs px-2.5 py-0.5 rounded-full border border-white/10 font-medium">Tidak Aktif</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-4 text-sm text-center text-white font-medium"><?= $cat['product_count'] ?></td>
                                    <td class="py-4 text-sm text-right">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="/admin/catalog/form/<?= $cat['id'] ?>" class="bg-primary/10 hover:bg-primary/20 text-primary border border-primary/30 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                                Edit
                                            </a>
                                            <!-- Simulated deletion with post request -->
                                            <form action="/admin/catalog/delete/<?= $cat['id'] ?>" method="post" onsubmit="return confirm('Apakah Anda yakin ingin menghapus katalog ini?');" class="inline">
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
                    <?php
                    if (count($catalogs) == 0) {
                    ?>
                        <div class="min-h-40 flex flex-col gap-1 items-center justify-center">
                            <p>Tidak ada katalog. mulai bikin:</p>
                            <a href="/admin/catalog/form" class="bg-primary hover:bg-primary-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all shadow-md hover:shadow-primary/20">
                                <i data-lucide="plus" class="w-4 h-4"></i>
                                <span>Tambah Katalog</span>
                            </a>
                        </div>
                    <?php
                    }
                    ?>
                </div>
            </div>
        </main>
    </div>
</section>