<?php

function view(string $path, array $data = []): void
{
    extract($data);

    require __DIR__ . '/../views/components/header.php';
    require __DIR__ .
        '/../views/' .
        $path .
        '.php';
    require __DIR__ . '/../views/components/footer.php';
}

function notFound()
{
    http_response_code(404);
    view('404', ['pageTitle' => 'halaman tidak ditemukan']);
    exit;
}
function notAllowed()
{
    http_response_code(403);
    view('403', ['pageTitle' => 'Akses ditolak']);
    exit;
}
