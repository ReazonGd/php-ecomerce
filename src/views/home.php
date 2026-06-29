<?php
$products = $products ?? [];
?>

<!-- hero section -->
<section class="max-w-[67rem] mx-auto px-5 py-12 flex flex-col-reverse md:flex-row items-center gap-8 min-h-[70vh]">
    <div class="w-full flex flex-col justify-center items-start text-left">
        <h1 class="text-4xl md:text-5xl font-extrabold tracking-tight mb-4 text-white">
            Toko Komputer, <span class="text-primary">KOMP JAYA</span>
        </h1>
        <p class="text-lg text-brand-mute mb-8 max-w-lg">
            Sedia PC, Router, Monitor, Aksesoris, dan berbagai perangkat keras berkualitas tinggi dengan harga bersaing.
        </p>

        <div class="flex items-center gap-3">
            <a href="/browse" class="bg-primary hover:bg-primary-dark text-white px-6 py-3 rounded-lg font-semibold transition-all shadow-lg hover:shadow-primary/30">
                Lihat Semua Produk
            </a>
            <a href="#contact" class="bg-transparent border border-white/10 hover:bg-white/5 text-white px-6 py-3 rounded-lg font-semibold transition-all">
                Hubungi Kami
            </a>
        </div>
    </div>
    <div class="w-full">
        <img class="w-full aspect-[4/3] object-cover rounded-xl shadow-2xl border border-white/10" src="https://images.pexels.com/photos/31076950/pexels-photo-31076950.jpeg" alt="KOMP JAYA Hero">
    </div>
</section>

<!-- produk unggulan -->
<section class="max-w-[67rem] mx-auto px-5 py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
        <div>
            <h2 class="text-3xl font-extrabold tracking-tight text-white">Produk Unggulan</h2>
            <p class="text-sm text-brand-mute mt-1">Dapatkan penawaran produk komputer terbaik dan terbaru di KOMP JAYA</p>
        </div>
        <a href="/browse" class="inline-flex items-center gap-2 text-primary hover:text-primary-dark font-semibold text-sm transition-colors border-b border-primary/20 hover:border-primary pb-1">
            Lihat Semua Produk
            <i data-lucide="arrow-right" class="w-4 h-4"></i>
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-6 mb-8">
        <?php foreach ($products as $prod): ?>
            <a href="/browse/view/<?= $prod['sku'] ?>" class="block group h-full">
                <div class="bg-brand-secondary rounded-xl overflow-hidden border border-white/10 hover:border-primary/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-xl hover:shadow-black/30 flex flex-col h-full">
                    <div class="relative overflow-hidden aspect-square bg-brand-input flex items-center justify-center">
                        <img src="<?= htmlspecialchars($prod['image_url']) ?>" alt="<?= htmlspecialchars($prod['name']) ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                        <div class="absolute inset-0 bg-black/60 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-opacity duration-300">
                            <span class="bg-primary hover:bg-primary-dark text-white text-xs font-semibold py-2 px-3 rounded-lg transition-transform hover:scale-105 flex items-center gap-1.5 shadow-lg">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i> Detail
                            </span>
                        </div>
                    </div>
                    <div class="p-4 flex flex-col flex-1 gap-2">
                        <h4 class="font-semibold text-sm text-white group-hover:text-primary transition-colors line-clamp-2 min-h-[40px]"><?= htmlspecialchars($prod['name']) ?></h4>
                        <p class="text-base font-bold text-primary">Rp<?= number_format($prod['price'], 0, ',', '.') ?></p>
                        <div class="flex items-center justify-between mt-auto pt-2 border-t border-white/5">
                            <span class="text-xs text-brand-mute"><?= htmlspecialchars($prod['catalog_name'] ?? '-') ?></span>
                            <span class="text-xs text-brand-mute flex items-center gap-1"><i data-lucide="package" class="w-3 h-3"></i> <?= $prod['stock_qty'] ?></span>
                        </div>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
        <?php if (count($products) == 0): ?>
            <div class="col-span-full min-h-[200px] flex flex-col items-center justify-center gap-3 bg-brand-secondary/50 rounded-xl border border-white/5">
                <i data-lucide="package-x" class="w-8 h-8 text-brand-mute"></i>
                <p class="text-brand-mute text-sm">Belum ada produk yang tersedia.</p>
            </div>
        <?php endif; ?>
    </div>

    <div class="flex justify-center mt-6">
        <a href="/browse" class="bg-primary hover:bg-primary-dark text-white px-8 py-3 rounded-lg font-semibold transition-all shadow-lg hover:shadow-primary/30 flex items-center gap-2">
            <i data-lucide="layout-grid" class="w-4 h-4"></i> Semua Produk
        </a>
    </div>
</section>

<!-- hubungi kami -->
<section id="contact" class="border-t border-white/5 bg-brand-secondary/30 py-16">
    <div class="max-w-[67rem] mx-auto px-5">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-extrabold tracking-tight text-white mb-2">Hubungi Kami</h2>
            <p class="text-brand-mute max-w-lg mx-auto">Ada pertanyaan atau butuh bantuan memilih spesifikasi PC? Silakan hubungi kami atau kunjungi toko fisik kami.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 items-start">
            <!-- info & social media -->
            <div class="bg-brand-secondary/60 border border-white/10 rounded-2xl p-6 md:p-8 flex flex-col gap-6">
                <div>
                    <h3 class="text-lg font-semibold text-white mb-4">Informasi Kontak</h3>
                    <div class="flex flex-col gap-4">
                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                <i data-lucide="map-pin" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-brand-mute uppercase tracking-wider">Alamat Toko</h4>
                                <p class="text-sm text-white mt-1">Jl. Komputer Raya No. 45, Jakarta Selatan, Indonesia</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                <i data-lucide="phone" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-brand-mute uppercase tracking-wider">Telepon / WhatsApp</h4>
                                <p class="text-sm text-white mt-1">+62 812-3456-7890</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4">
                            <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center text-primary shrink-0">
                                <i data-lucide="mail" class="w-5 h-5"></i>
                            </div>
                            <div>
                                <h4 class="text-xs font-semibold text-brand-mute uppercase tracking-wider">Email</h4>
                                <p class="text-sm text-white mt-1">info@kompjaya.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <h3 class="text-lg font-semibold text-white mb-4">Temukan Kami di Sosial Media</h3>
                    <div class="flex gap-4">
                        <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-lg bg-brand-bg hover:bg-primary border border-white/10 hover:border-primary flex items-center justify-center transition-all group shadow-md" aria-label="Instagram">
                            <i data-lucide="instagram" class="w-5 h-5 text-white/80 group-hover:text-white group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-lg bg-brand-bg hover:bg-primary border border-white/10 hover:border-primary flex items-center justify-center transition-all group shadow-md" aria-label="Facebook">
                            <i data-lucide="facebook" class="w-5 h-5 text-white/80 group-hover:text-white group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://twitter.com" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-lg bg-brand-bg hover:bg-primary border border-white/10 hover:border-primary flex items-center justify-center transition-all group shadow-md" aria-label="Twitter">
                            <i data-lucide="twitter" class="w-5 h-5 text-white/80 group-hover:text-white group-hover:scale-110 transition-transform"></i>
                        </a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="w-11 h-11 rounded-lg bg-brand-bg hover:bg-primary border border-white/10 hover:border-primary flex items-center justify-center transition-all group shadow-md" aria-label="WhatsApp">
                            <i data-lucide="message-circle" class="w-5 h-5 text-white/80 group-hover:text-white group-hover:scale-110 transition-transform"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- map embed -->
            <div class="bg-brand-secondary/60 border border-white/10 rounded-2xl p-2 h-[340px] md:h-[380px] overflow-hidden shadow-2xl relative">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d15865.048704253163!2d106.822764!3d-6.223485!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zNsKwMTMnMjQuNiJTIDEwNsKwNDknMjkuMSJF!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                    class="w-full h-full rounded-xl border border-white/5 opacity-80 hover:opacity-100 transition-opacity duration-300"
                    allowfullscreen=""
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
        </div>
    </div>
</section>