<?php

require_once __DIR__ . '/config/app.php';
require_once __DIR__ . '/config/database.php';

// helper require_once __DIR__ . '/helpers/app.php';
require_once __DIR__ . '/core/util.php';
require_once __DIR__ . '/core/database.php';
require_once __DIR__ . '/core/session.php';

require_once __DIR__ . '/models/base.php';
require_once __DIR__ . '/models/user.php';
require_once __DIR__ . '/models/product.php';
require_once __DIR__ . '/models/cart.php';
require_once __DIR__ . '/models/cartItems.php';
require_once __DIR__ . '/models/order.php';

Session::start();

$requestMethod = strtolower($_SERVER['REQUEST_METHOD']);

$url = trim($_GET['url'] ?? '', '/');
$segments = explode('/', $url);

$controllerName = $segments[0] ?: 'index';

$action = $segments[1] ?? 'index';
$method = $requestMethod . '_' . $action;

$params = array_slice($segments, 2);

$controllerFile = __DIR__ . '/controllers/' . $controllerName . '.php';


function useLayout(string $controller): bool
{
    return !in_array($controller, ['admin', 'api'], true);
}

if (!file_exists($controllerFile)) {
    notFound();
}

require_once $controllerFile;

$className = ucfirst($controllerName) . 'Controller';

if (!class_exists($className)) {
    notFound();
}

$controller = new $className();

if (!method_exists($controller, $method)) {
    notFound();
}

call_user_func_array(
    [$controller, $method],
    $params
);
