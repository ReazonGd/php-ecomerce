<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? APP_NAME ?></title>
    <link rel="stylesheet" href="/public/style.css">
    <!-- <f?php
    $cssMapping = [
        'user-profile'     => 'profile',
        'chekout-view'     => 'checkout',
        'view-product'     => 'product',
        'browse'           => 'browse',
        'transaksi-detail' => 'transaction',
        'pembayaran'       => 'payment',
        'transaction'      => 'transaction-list',
    ];
    if (isset($path) && isset($cssMapping[$path])) {
        echo '    <link rel="stylesheet" href="/public/css/' . htmlspecialchars($cssMapping[$path]) . '.css">' . PHP_EOL;
    }
    ?> -->
    <!-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> -->
</head>

<body>
    <nav>
        <div class="container flex justify-between mobile-col">
            <div class="nav-title">
                <a href="/">
                    KOMP JAYA

                </a>
            </div>

            <div class="flex">
                <form action="/browse" method="get">
                    <div class="flex mobile-col">
                        <div class="flex w-full">
                            <input type="text" name="s" class="form-input" placeholder="cari">
                            <button type="submit" class="btn active"><svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-search-icon lucide-search">
                                    <path d="m21 21-4.34-4.34" />
                                    <circle cx="11" cy="11" r="8" />
                                </svg></button>
                        </div>
                    </div>
                </form>
                <a class="btn outline" href="/auth/register">daftar</a>
                <a class="btn outline" href="/auth/login">login</a>
            </div>
        </div>
    </nav>