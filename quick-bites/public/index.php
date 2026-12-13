<?php
declare(strict_types=1);

// Show errors only on your own computer; log them on the server
$isLocalHost = in_array($_SERVER['SERVER_NAME'] ?? '', ['localhost', '127.0.0.1'], true);
ini_set('display_errors', $isLocalHost ? '1' : '0');
error_reporting(E_ALL);

define('BASE_PATH', dirname(__DIR__));

session_set_cookie_params([
    'lifetime' => 0,
    'httponly' => true,
    'samesite' => 'Lax',
    // 'secure' => true,  // enable when deployed on HTTPS
]);
session_start();
date_default_timezone_set('Africa/Accra');

require BASE_PATH . '/app/helpers.php';
require BASE_PATH . '/app/config/Database.php';
require BASE_PATH . '/app/models/User.php';
require BASE_PATH . '/app/models/Product.php';
require BASE_PATH . '/app/controllers/HomeController.php';
require BASE_PATH . '/app/controllers/AuthController.php';
require BASE_PATH . '/app/models/Cart.php';
require BASE_PATH . '/app/controllers/ProductController.php';
require BASE_PATH . '/app/controllers/CartController.php';
require BASE_PATH . '/app/models/Order.php';
require BASE_PATH . '/app/controllers/OrderController.php';
require BASE_PATH . '/app/models/Combo.php';
require BASE_PATH . '/app/models/JuiceMix.php';
require BASE_PATH . '/app/models/Fruit.php';
require BASE_PATH . '/app/models/EventBooking.php';
require BASE_PATH . '/app/controllers/JuiceController.php';
require BASE_PATH . '/app/controllers/EventController.php';
require BASE_PATH . '/app/controllers/AdminBookingController.php';
require BASE_PATH . '/app/models/Paystack.php';
require BASE_PATH . '/app/models/Payment.php';
require BASE_PATH . '/app/controllers/PaymentController.php';
require BASE_PATH . '/app/controllers/AdminController.php';
require BASE_PATH . '/app/controllers/AdminProductController.php';
require BASE_PATH . '/app/controllers/AdminComboController.php';
require BASE_PATH . '/app/controllers/AdminJuiceController.php';
require BASE_PATH . '/app/controllers/AdminOrderController.php';

// Security headers
header('X-Frame-Options: DENY');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');
header("Content-Security-Policy: default-src 'self'; style-src 'self'; script-src 'self'; img-src 'self' data:");

// Route table: "METHOD /path" => [Controller, method]
$routes = [
    'GET /'             => ['HomeController', 'index'],
    'GET /menu'         => ['ProductController', 'index'],
    'GET /product'      => ['ProductController', 'show'],
    'GET /cart'         => ['CartController', 'index'],
    'POST /cart/add'    => ['CartController', 'add'],
    'POST /cart/update' => ['CartController', 'update'],
    'POST /cart/remove' => ['CartController', 'remove'],
    'GET /register'     => ['AuthController', 'showRegister'],
    'POST /register'    => ['AuthController', 'register'],
    'GET /login'        => ['AuthController', 'showLogin'],
    'POST /login'       => ['AuthController', 'login'],
    'POST /logout'      => ['AuthController', 'logout'],
    'GET /checkout'     => ['OrderController', 'checkout'],
    'POST /checkout'    => ['OrderController', 'place'],
    'GET /order'        => ['OrderController', 'show'],
    'GET /orders'       => ['OrderController', 'history'],
    'POST /cart/add-combo'         => ['CartController', 'addCombo'],
    'GET /juice'                   => ['JuiceController', 'studio'],
    'POST /juice'                  => ['JuiceController', 'submit'],
    'POST /juice/add-mix'          => ['JuiceController', 'addMix'],
    'POST /juice/delete'           => ['JuiceController', 'destroy'],
    'GET /events'                  => ['EventController', 'form'],
    'POST /events'                 => ['EventController', 'store'],
    'GET /booking'                 => ['EventController', 'show'],
    'GET /bookings'                => ['EventController', 'history'],
    'POST /pay/order'              => ['PaymentController', 'payOrder'],
    'POST /pay/booking'            => ['PaymentController', 'payBooking'],
    'GET /pay/callback'            => ['PaymentController', 'callback'],
    'POST /pay/webhook'            => ['PaymentController', 'webhook'],
    'GET /admin'                   => ['AdminController', 'dashboard'],
    'GET /admin/products'          => ['AdminProductController', 'index'],
    'GET /admin/products/new'      => ['AdminProductController', 'showCreate'],
    'POST /admin/products/create'  => ['AdminProductController', 'store'],
    'GET /admin/products/edit'     => ['AdminProductController', 'showEdit'],
    'POST /admin/products/update'  => ['AdminProductController', 'update'],
    'POST /admin/products/toggle'  => ['AdminProductController', 'toggle'],
    'POST /admin/products/delete'  => ['AdminProductController', 'destroy'],
    'GET /admin/combos'            => ['AdminComboController', 'index'],
    'GET /admin/combos/new'        => ['AdminComboController', 'showCreate'],
    'POST /admin/combos/create'    => ['AdminComboController', 'store'],
    'GET /admin/combos/edit'       => ['AdminComboController', 'showEdit'],
    'POST /admin/combos/update'    => ['AdminComboController', 'update'],
    'POST /admin/combos/toggle'    => ['AdminComboController', 'toggle'],
    'POST /admin/combos/delete'    => ['AdminComboController', 'destroy'],
    'GET /admin/juice'                 => ['AdminJuiceController', 'index'],
    'GET /admin/juice/fruit/new'       => ['AdminJuiceController', 'fruitNew'],
    'POST /admin/juice/fruit/create'   => ['AdminJuiceController', 'fruitCreate'],
    'GET /admin/juice/fruit/edit'      => ['AdminJuiceController', 'fruitEdit'],
    'POST /admin/juice/fruit/update'   => ['AdminJuiceController', 'fruitUpdate'],
    'POST /admin/juice/fruit/toggle'   => ['AdminJuiceController', 'fruitToggle'],
    'POST /admin/juice/fruit/delete'   => ['AdminJuiceController', 'fruitDelete'],
    'GET /admin/juice/mix/new'         => ['AdminJuiceController', 'mixNew'],
    'POST /admin/juice/mix/create'     => ['AdminJuiceController', 'mixCreate'],
    'GET /admin/juice/mix/edit'        => ['AdminJuiceController', 'mixEdit'],
    'POST /admin/juice/mix/update'     => ['AdminJuiceController', 'mixUpdate'],
    'POST /admin/juice/mix/delete'     => ['AdminJuiceController', 'mixDelete'],
    'GET /admin/orders'            => ['AdminOrderController', 'index'],
    'GET /admin/order'             => ['AdminOrderController', 'show'],
    'POST /admin/order/status'     => ['AdminOrderController', 'updateStatus'],
    'GET /admin/bookings'          => ['AdminBookingController', 'index'],
    'GET /admin/booking'           => ['AdminBookingController', 'show'],
    'POST /admin/booking/status'   => ['AdminBookingController', 'updateStatus'],
    'POST /admin/booking/deposit'  => ['AdminBookingController', 'toggleDeposit'],
];

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base = rtrim((string) config('base_url'), '/');
if ($base !== '' && str_starts_with($path, $base)) {
    $path = substr($path, strlen($base));
}
$path = rtrim($path, '/') ?: '/';
$key  = $_SERVER['REQUEST_METHOD'] . ' ' . $path;

if (!isset($routes[$key])) {
    http_response_code(404);
    echo 'Page not found';
    exit;
}

[$class, $method] = $routes[$key];
(new $class())->$method();

