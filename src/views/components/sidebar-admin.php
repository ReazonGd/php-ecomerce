<?php
$currentUrl = trim($_GET['url'] ?? '', '/');
$segments = explode('/', $currentUrl);
$activeMenu = $segments[1] ?? 'dashboard';
?>
<aside class="bg-brand-secondary p-6 rounded-xl border border-white/10 h-fit flex flex-col gap-6 shadow-lg">
    <!-- User Info Header -->
    <div class="flex items-center gap-4 pb-4 border-b border-white/5">
        <div class="w-12 h-12 rounded-full bg-primary/20 border border-primary/40 flex items-center justify-center text-primary font-bold text-lg">
            A
        </div>
        <div>
            <h4 class="text-sm font-bold text-white leading-tight">Admin Area</h4>
            <p class="text-xs text-brand-mute">Komp Jaya Administrator</p>
        </div>
    </div>

    <!-- Navigation List -->
    <nav class="flex flex-col gap-2">
        <a href="/admin/dashboard" class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all group <?= $activeMenu === 'dashboard' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-brand-mute hover:bg-white/5 hover:text-white' ?>">
            <div class="flex items-center gap-3">
                <i data-lucide="layout-dashboard" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Ringkasan</span>
            </div>
        </a>

        <a href="/admin/catalog" class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all group <?= $activeMenu === 'catalog' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-brand-mute hover:bg-white/5 hover:text-white' ?>">
            <div class="flex items-center gap-3">
                <i data-lucide="folder" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Katalog</span>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-white/10 <?= $activeMenu === 'catalog' ? 'text-white' : 'text-brand-mute' ?>">4</span>
        </a>

        <a href="/admin/product" class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all group <?= $activeMenu === 'product' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-brand-mute hover:bg-white/5 hover:text-white' ?>">
            <div class="flex items-center gap-3">
                <i data-lucide="package" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Produk</span>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-white/10 <?= $activeMenu === 'product' ? 'text-white' : 'text-brand-mute' ?>">18</span>
        </a>

        <a href="/admin/order" class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all group <?= $activeMenu === 'order' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-brand-mute hover:bg-white/5 hover:text-white' ?>">
            <div class="flex items-center gap-3">
                <i data-lucide="shopping-bag" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>Pesanan</span>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-white/10 <?= $activeMenu === 'order' ? 'text-white' : 'text-brand-mute' ?>">12</span>
        </a>

        <a href="/admin/user" class="flex items-center justify-between px-4 py-3 rounded-lg text-sm font-medium transition-all group <?= $activeMenu === 'user' ? 'bg-primary text-white shadow-md shadow-primary/20' : 'text-brand-mute hover:bg-white/5 hover:text-white' ?>">
            <div class="flex items-center gap-3">
                <i data-lucide="users" class="w-4 h-4 transition-transform group-hover:scale-110"></i>
                <span>User</span>
            </div>
            <span class="text-xs font-semibold px-2 py-0.5 rounded-full bg-white/10 <?= $activeMenu === 'user' ? 'text-white' : 'text-brand-mute' ?>">36</span>
        </a>
    </nav>

    <!-- Quick Footer/Actions -->
    <div class="pt-4 border-t border-white/5 flex flex-col gap-2">
        <a href="/" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs font-medium text-brand-mute hover:bg-white/5 hover:text-white transition-all">
            <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
            <span>Kembali ke Toko</span>
        </a>
        <a href="/auth/logout" class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-xs font-medium text-brand-mute hover:bg-white/5 hover:text-white transition-all">
            <i data-lucide="log-out" class="w-3.5 h-3.5"></i>
            <span>keluar</span>
        </a>
    </div>
</aside>
