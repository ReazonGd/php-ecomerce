<?php

$id = $id ?? null; // ID passed from AdminController
$isEdit = !empty($id);
$catalogData = $catalogData ?? [
    'name' => '',
    'description' => '',
    'id' => '',
    'slug' => '',
    'is_active' => 1
];

$lastForm = Session::getFlash('form');
if ($lastForm) $catalogData = $lastForm;
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1"><?= $isEdit ? 'Edit Katalog' : 'Tambah Katalog Baru' ?></h1>
            <p class="text-sm text-brand-mute"><?= $isEdit ? 'Perbarui informasi katalog yang ada' : 'Masukkan informasi untuk membuat kategori katalog baru' ?></p>
        </div>
        <a href="/admin/catalog" class="bg-white/5 hover:bg-white/10 text-white border border-white/10 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2 transition-all">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali</span>
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-6">
        <!-- Sidebar Navigation Component -->
        <?php include __DIR__ . '/../../components/sidebar-admin.php'; ?>

        <!-- Main Content -->
        <main class="flex flex-col gap-6">
            <div class="bg-brand-secondary p-6 rounded-xl border border-white/10 shadow-lg">
                <?php $error = Session::getFlash('error');
                if ($error): ?>
                    <div class="bg-red-600/20 p-2 rounded-lg border border-red-600 mb-1"><?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <form action="/admin/catalog/save/<?= $id ?>" method="post" class="flex flex-col gap-6">
                    <!-- Catalog Name -->
                    <div class="flex flex-col gap-2">
                        <label for="name" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Nama Katalog</label>
                        <input type="text" name="name" id="name" required placeholder="Contoh: Aksesoris Gaming" class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary" value="<?= htmlspecialchars($catalogData['name']) ?>">
                    </div>

                    <!-- Slug (Auto-generated) -->
                    <div class="flex flex-col gap-2">
                        <label for="slug" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Slug URL</label>
                        <div class="relative flex items-center bg-brand-input border border-white/5 rounded">
                            <span class="bg-white/5 px-3 py-2 text-sm text-brand-mute select-none border-r border-white/5">/catalog/</span>
                            <input type="text" name="slug" id="slug" required placeholder="aksesoris-gaming" class="w-full bg-transparent border-none text-white px-3 py-2 text-base focus:outline-none" value="<?= htmlspecialchars($catalogData['slug']) ?>">
                        </div>
                        <p class="text-[10px] text-brand-mute italic mt-1">Slug ini otomatis dibuat dari Nama Katalog namun dapat Anda sesuaikan.</p>
                    </div>

                    <!-- Description -->
                    <div class="flex flex-col gap-2">
                        <label for="description" class="text-xs font-bold text-brand-mute uppercase tracking-wider">Deskripsi</label>
                        <textarea name="description" id="description" rows="4" placeholder="Tuliskan deskripsi singkat mengenai isi dari katalog ini..." class="w-full bg-brand-input text-white border border-white/5 rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary"><?= htmlspecialchars($catalogData['description']) ?></textarea>
                    </div>

                    <!-- Active Toggle -->
                    <div class="flex items-center gap-4 bg-brand-bg/50 p-4 rounded-lg border border-white/5">
                        <div class="flex-1">
                            <p class="text-sm font-semibold text-white">Status Aktif</p>
                            <p class="text-xs text-brand-mute">Katalog yang tidak aktif tidak akan ditampilkan ke customer di beranda.</p>
                        </div>

                        <!-- Premium Styled Checkbox Toggle Switch -->
                        <label class="relative inline-flex items-center cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" class="sr-only peer" <?= $catalogData['is_active'] ? 'checked' : '' ?>>
                            <div class="w-11 h-6 bg-brand-input peer-focus:outline-none rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-brand-mute after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-primary peer-checked:after:bg-white border border-white/10"></div>
                        </label> 
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex items-center justify-end gap-3 border-t border-white/5 pt-6 mt-4">
                        <a href="/admin/catalog" class="bg-transparent hover:bg-white/5 text-white border border-white/10 px-5 py-2.5 rounded-lg text-sm font-semibold transition-all">
                            Batal
                        </a>
                        <button type="submit" class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-lg text-sm font-bold transition-all shadow-md hover:shadow-primary/20">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </main>
    </div>
</section>

<!-- Auto-generate Slug Script -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const slugInput = document.getElementById('slug');

        nameInput.addEventListener('input', function() {
            if (slugInput.dataset.manual === 'true') return;

            const nameVal = nameInput.value;
            const slugVal = nameVal
                .toLowerCase()
                .trim()
                .replace(/[^\w\s-]/g, '') // Remove non-word characters
                .replace(/[\s_]+/g, '-') // Replace spaces and underscores with hyphens
                .replace(/-+/g, '-'); // Replace consecutive hyphens

            slugInput.value = slugVal;
        });

        slugInput.addEventListener('keydown', function() {
            slugInput.dataset.manual = 'true';
        });
    });
</script>