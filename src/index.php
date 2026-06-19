<?php

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// helper require_once __DIR__ . '/helpers/app.php';
require_once __DIR__ . '/helpers/app.php';

$requestMethod = strtolower($_SERVER['REQUEST_METHOD']);

$url = trim($_GET['url'] ?? '', '/');
$segments = explode('/', $url);

$controllerName = $segments[0] ?: 'index';

$action = $segments[1] ?? 'index';
$method = $requestMethod . '_' . $action;

$params = array_slice($segments, 2);

$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';

function render404(): void
{
    http_response_code(404);
    view('404', ['pageTitle' => 'halaman tidak ditemukan']);
    exit;
}

function useLayout(string $controller): bool
{
    return !in_array($controller, ['admin', 'api'], true);
}

if (!file_exists($controllerFile)) {
    render404();
}

require_once $controllerFile;

$className = ucfirst($controllerName) . 'Controller';

if (!class_exists($className)) {
    render404();
}

$controller = new $className();

if (!method_exists($controller, $method)) {
    render404();
}

call_user_func_array(
    [$controller, $method],
    $params
);
