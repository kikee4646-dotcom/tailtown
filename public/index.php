<?php
declare(strict_types=1);
ini_set('display_errors', '1');
error_reporting(E_ALL);
define('ROOT_PATH', dirname(__DIR__));
define('SRC_PATH', ROOT_PATH . '/src');
define('PUBLIC_PATH', __DIR__);
session_start();
require ROOT_PATH . '/config/database.php';
require SRC_PATH . '/helpers/functions.php';
require SRC_PATH . '/helpers/auth_guard.php';
require SRC_PATH . '/helpers/upload_helper.php';
spl_autoload_register(function (string $class): void {
    foreach (['models', 'controllers'] as $folder) {
        $file = SRC_PATH . '/' . $folder . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }
});
$routes = [
    'home' => [HomeController::class, 'index'],
    'search' => [HomeController::class, 'search'],
    'offers' => [HomeController::class, 'offers'],
    'pets' => [PetController::class, 'index'],
    'products' => [ProductController::class, 'index'],
    'item' => [ProductController::class, 'show'],
    'cart' => [CartController::class, 'index'],
    'cart-add' => [CartController::class, 'add'],
    'cart-update' => [CartController::class, 'update'],
    'cart-remove' => [CartController::class, 'remove'],
    'contact' => [ContactController::class, 'index'],
    'contact-send' => [ContactController::class, 'send'],
    'login' => [AuthController::class, 'login'],
    'register' => [AuthController::class, 'register'],
    'logout' => [AuthController::class, 'logout'],
    'admin' => [AdminController::class, 'dashboard'],
    'admin-pets' => [AdminController::class, 'pets'],
    'admin-pet-form' => [AdminController::class, 'petForm'],
    'admin-pet-save' => [AdminController::class, 'savePet'],
    'admin-pet-delete' => [AdminController::class, 'deletePet'],
    'admin-products' => [AdminController::class, 'products'],
    'admin-offers' => [AdminController::class, 'offers'],
    'admin-banners' => [AdminController::class, 'banners'],
    'admin-messages' => [AdminController::class, 'messages'],
    'admin-message-read' => [AdminController::class, 'markRead'],
];
$page = $_GET['page'] ?? 'home';
if (!isset($routes[$page])) {
    http_response_code(404);
    render('views/home/not-found', ['pageTitle' => 'Page not found']);
    exit;
}
[$controller, $method] = $routes[$page];
(new $controller())->$method();
