<?php
$pagination = $pagination ?? ['page' => 1, 'totalPages' => 1, 'total' => 0, 'perPage' => 10];
$filters    = $filters ?? ['search' => '', 'catalog_id' => '', 'status' => ''];
$url        = $url ?? '/browse';

// Helper: build query string preserving current filters (use closure to capture $filters from extract scope)
$buildProductQs = function (array $overrides = []) use ($filters): string {
    $params = array_merge($filters, $overrides);
    // Remove empty values
    $params = array_filter($params, fn($v) => $v !== '' && $v !== null);
    return $params ? '?' . http_build_query($params) : '';
};

?>
<!-- Pagination -->
<?php if ($pagination['totalPages'] > 1): ?>
    <nav class="flex flex-col sm:flex-row items-center justify-between gap-3 pt-4 border-t border-white/10" aria-label="Pagination">
        <!-- Info -->
        <p class="text-xs text-brand-mute order-2 sm:order-1">
            Halaman <?= $pagination['page'] ?> dari <?= $pagination['totalPages'] ?>
        </p>

        <!-- Page Buttons -->
        <div class="flex items-center gap-1 order-1 sm:order-2">
            <!-- Previous -->
            <?php if ($pagination['page'] > 1): ?>
                <a href="<?= $url ?><?= $buildProductQs(['page' => $pagination['page'] - 1]) ?>"
                    class="flex items-center gap-1 bg-white/5 hover:bg-white/10 text-brand-mute hover:text-white border border-white/10 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                    <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                    Prev
                </a>
            <?php else: ?>
                <span class="flex items-center gap-1 bg-white/5 text-white/20 border border-white/5 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-not-allowed">
                    <i data-lucide="chevron-left" class="w-3.5 h-3.5"></i>
                    Prev
                </span>
            <?php endif; ?>

            <!-- Page Numbers -->
            <?php
            $currentPage = $pagination['page'];
            $totalPages  = $pagination['totalPages'];

            // Show max 5 page buttons with ellipsis
            $startPage = max(1, $currentPage - 2);
            $endPage   = min($totalPages, $currentPage + 2);

            // Adjust to always show 5 pages if possible
            if ($endPage - $startPage < 4) {
                if ($startPage === 1) {
                    $endPage = min($totalPages, $startPage + 4);
                } else {
                    $startPage = max(1, $endPage - 4);
                }
            }

            if ($startPage > 1): ?>
                <a href="<?= $url ?><?= $buildProductQs(['page' => 1]) ?>"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-white/5 hover:bg-white/10 text-brand-mute hover:text-white border border-white/10 transition-all">
                    1
                </a>
                <?php if ($startPage > 2): ?>
                    <span class="w-8 h-8 flex items-center justify-center text-brand-mute text-xs">...</span>
                <?php endif; ?>
            <?php endif; ?>

            <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                <?php if ($i === $currentPage): ?>
                    <span class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-bold bg-primary text-white border border-primary shadow-md shadow-primary/20">
                        <?= $i ?>
                    </span>
                <?php else: ?>
                    <a href="<?= $url ?><?= $buildProductQs(['page' => $i]) ?>"
                        class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-white/5 hover:bg-white/10 text-brand-mute hover:text-white border border-white/10 transition-all">
                        <?= $i ?>
                    </a>
                <?php endif; ?>
            <?php endfor; ?>

            <?php if ($endPage < $totalPages): ?>
                <?php if ($endPage < $totalPages - 1): ?>
                    <span class="w-8 h-8 flex items-center justify-center text-brand-mute text-xs">...</span>
                <?php endif; ?>
                <a href="<?= $url ?><?= $buildProductQs(['page' => $totalPages]) ?>"
                    class="w-8 h-8 flex items-center justify-center rounded-lg text-xs font-semibold bg-white/5 hover:bg-white/10 text-brand-mute hover:text-white border border-white/10 transition-all">
                    <?= $totalPages ?>
                </a>
            <?php endif; ?>

            <!-- Next -->
            <?php if ($pagination['page'] < $totalPages): ?>
                <a href="<?= $url ?><?= $buildProductQs(['page' => $pagination['page'] + 1]) ?>"
                    class="flex items-center gap-1 bg-white/5 hover:bg-white/10 text-brand-mute hover:text-white border border-white/10 px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                    Next
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </a>
            <?php else: ?>
                <span class="flex items-center gap-1 bg-white/5 text-white/20 border border-white/5 px-3 py-1.5 rounded-lg text-xs font-semibold cursor-not-allowed">
                    Next
                    <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                </span>
            <?php endif; ?>
        </div>
    </nav>
<?php endif; ?>