<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#3f88c5',
                            dark: '#2e6fa8',
                        },
                        brand: {
                            bg: '#2a2b2a',
                            secondary: '#323232',
                            input: '#202020',
                            mute: '#c8c8c8',
                            inverted: '#0d0d0d',
                        }
                    }
                }
            }
        }
    </script>
    <style type="text/tailwindcss">
        @layer base {
            body {
                @apply bg-brand-bg text-white min-h-screen font-sans;
            }
            input, select, textarea {
                @apply bg-brand-input text-white border-none rounded px-3 py-2 text-base focus:outline-none focus:ring-2 focus:ring-primary;
            }
        }
    </style>
</head>

<body class="flex flex-col min-h-screen bg-brand-bg text-white">
    <nav class="bg-brand-secondary py-3 sticky top-0 z-[9999] w-full shadow-md">
        <div class="max-w-[67rem] mx-auto px-5 flex items-center justify-between">
            <!-- Logo -->
            <div class="text-2xl font-bold text-white shrink-0">
                <a href="/" class="hover:text-primary transition-colors">
                    KOMP JAYA
                </a>
            </div>


            <div class="hidden md:flex items-center gap-4">
                <!-- Desktop Nav Links (hidden on mobile) -->
                <div class="hidden md:flex items-center gap-6">
                    <a href="/" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Home</a>
                    <a href="/browse" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Produk</a>

                    <?php if (Session::isLogged() && Session::get('role') === 'admin'): ?>
                        <a href="/admin/dashboard" class="text-sm font-medium text-white/80 hover:text-white transition-colors">Dashboard</a>
                    <?php else: ?>
                        <form class="flex gap-1" action="/browse" method="GET">
                            <input
                                type="text"
                                id="filter-search"
                                name="search"
                                value="<?= htmlspecialchars($_GET['search'] ?? '') ?>"
                                placeholder="cari barang"
                                class="w-full bg-brand-primary border border-white/10 rounded-lg px-3 py-1 text-sm text-white placeholder:text-brand-mute focus:outline-none focus:border-primary/50 focus:ring-1 focus:ring-primary/30 transition-all">

                            <button type="submit" class="px-3 py-1 bg-primary hover:bg-primary-dark text-white rounded-lg font-semibold flex items-center justify-center gap-2 transition-colors">
                                <i data-lucide="search" class="w-4 h-4"></i>
                                cari
                            </button>
                        </form>
                    <?php endif; ?>
                </div>

                <!-- Desktop Auth Buttons (hidden on mobile) -->
                <?php if (Session::isLogged()): ?>
                    <a class="border border-white/10 hover:bg-white/5 text-white px-4 py-2 rounded text-sm font-medium transition-colors" href="<?= Session::get('role') == 'admin' ? '/admin/dashboard' : '/my' ?>">
                        <i data-lucide="user" class="w-4 h-4"></i>
                    </a>
                <?php else: ?>
                    <a class="border border-white/10 hover:bg-white/5 text-white px-4 py-2 rounded text-sm font-medium transition-colors" href="/auth/register">daftar</a>
                    <a class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded text-sm font-medium transition-colors" href="/auth/login?from=<?= $_SERVER['REQUEST_URI'] ?>">login</a>
                <?php endif; ?>
            </div>

            <!-- Hamburger Button (visible on mobile only) -->
            <button id="mobile-menu-btn" class="md:hidden flex flex-col gap-[5px] p-2 rounded hover:bg-white/5 transition-colors" onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
                <span class="block w-5 h-[2px] bg-white rounded transition-transform"></span>
                <span class="block w-5 h-[2px] bg-white rounded transition-opacity"></span>
                <span class="block w-5 h-[2px] bg-white rounded transition-transform"></span>
            </button>
        </div>

        <!-- Mobile Menu (hidden by default) -->
        <div id="mobile-menu" class="hidden md:hidden border-t border-white/10 mt-3">
            <div class="max-w-[67rem] mx-auto px-5 py-3 flex flex-col gap-2">
                <a href="/" class="text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 px-3 py-2 rounded transition-colors">Home</a>
                <a href="/browse" class="text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 px-3 py-2 rounded transition-colors">Produk</a>
                <?php if (Session::isLogged() && Session::get('role') === 'admin'): ?>
                    <a href="/admin/dashboard" class="text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 px-3 py-2 rounded transition-colors">Dashboard</a>
                <?php endif; ?>

                <div class="border-t border-white/10 my-1"></div>

                <?php if (Session::isLogged()): ?>
                    <a class="text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 px-3 py-2 rounded transition-colors" href="<?= Session::get('role') == 'admin' ? '/admin/dashboard' : '/my' ?>">Profil</a>
                <?php else: ?>
                    <a class="text-sm font-medium text-white/80 hover:text-white hover:bg-white/5 px-3 py-2 rounded transition-colors" href="/auth/register">Daftar</a>
                    <a class="bg-primary hover:bg-primary-dark text-white px-3 py-2 rounded text-sm font-medium transition-colors text-center" href="/auth/login?from=<?= $_SERVER['REQUEST_URI'] ?>">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </nav>