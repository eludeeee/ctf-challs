<?php
// PHAR CORP Seller Hub — front controller.
// Routing via ?page=; request handling runs before any output, then a view
// is rendered. The vulnerable bits live in lib/jwt.php (JWT `kid` handling)
// and lib/handlers.php (avatar upload).

define('APP_ROOT', __DIR__);

require APP_ROOT . '/config.php';          // $USERS, $SECRET_DIR
require APP_ROOT . '/lib/jwt.php';         // JWT + session helpers
require APP_ROOT . '/views/layout.php';    // dashboard chrome helpers

$me   = current_user();
$page = $_GET['page'] ?? 'home';

require APP_ROOT . '/lib/handlers.php';    // logout / login / forgot / auth gate / upload
                                           // (may redirect+exit, or set $page = 'forbidden')

$routes = [
    'home', 'login', 'forgot', 'forbidden',
    'dashboard', 'analytics', 'orders', 'products', 'customers',
    'payouts', 'reviews', 'promotions', 'settings', 'profile',
];

if (in_array($page, $routes, true)) {
    require APP_ROOT . '/views/' . $page . '.php';
} else {
    header('Location: ?page=home');
    exit;
}
