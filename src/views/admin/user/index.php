<?php
$users = $users ?? [];
?>

<section class="max-w-[67rem] mx-auto px-5 py-8 flex flex-col gap-6 w-full">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-white/10 pb-5">
        <div>
            <h1 class="text-2xl font-bold text-white mb-1">Kelola User</h1>
            <p class="text-sm text-brand-mute">Manajemen pengguna terdaftar serta pembagian role akses admin dan customer</p>
        </div>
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
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Nama Pengguna</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Email</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Role Akses</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider">Tanggal Daftar</th>
                                <th class="pb-3 text-xs font-bold text-brand-mute uppercase tracking-wider text-right">Ubah Role</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $usr): ?>
                                <tr class="border-b border-white/5 last:border-none hover:bg-white/5 transition-colors">
                                    <!-- User Avatar & Name -->
                                    <td class="py-4">
                                        <div class="flex items-center gap-3">
                                            <div class="w-9 h-9 rounded-full bg-white/5 border border-white/10 flex items-center justify-center font-bold text-sm text-brand-mute uppercase">
                                                <?= substr($usr['name'], 0, 2) ?>
                                            </div>
                                            <span class="text-sm font-semibold text-white"><?= htmlspecialchars($usr['name']) ?></span>
                                        </div>
                                    </td>
                                    <!-- Email -->
                                    <td class="py-4 text-sm text-brand-mute"><?= htmlspecialchars($usr['email']) ?></td>
                                    <!-- Role Badge -->
                                    <td class="py-4 text-sm">
                                        <?php if ($usr['role'] === 'admin'): ?>
                                            <span class="inline-block bg-primary/20 text-primary text-xs px-2.5 py-0.5 rounded border border-primary/30 font-semibold uppercase">Admin</span>
                                        <?php else: ?>
                                            <span class="inline-block bg-white/5 text-brand-mute text-xs px-2.5 py-0.5 rounded border border-white/10 font-semibold uppercase">Customer</span>
                                        <?php endif; ?>
                                    </td>
                                    <!-- Joined Date -->
                                    <td class="py-4 text-sm text-brand-mute"><?= $usr['created_at'] ?></td>
                                    <!-- Role Toggle Form Selector -->
                                    <td class="py-4 text-sm text-right">
                                        <form action="/admin/user/change-role" method="post" class="inline-block">
                                            <input type="hidden" name="user_id" value="<?= $usr['id'] ?>">
                                            <select name="role" onchange="this.form.submit()" class="bg-brand-input text-white text-xs border border-white/10 rounded px-2.5 py-1.5 focus:outline-none focus:ring-1 focus:ring-primary w-28">
                                                <option value="customer" <?= $usr['role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                                                <option value="admin" <?= $usr['role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
                                            </select>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
</section>