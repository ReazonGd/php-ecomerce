<?php

function view(string $path, array $data = []): void
{
    extract($data);

    require __DIR__ . '/../views/components/ui/header.php';
    require __DIR__ .
        '/../views/' .
        $path .
        '.php';
    require __DIR__ . '/../views/components/ui/footer.php';
}

function redirect(string $url): void
{
    header("Location: $url");
    exit;
}
