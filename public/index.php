<?php

declare(strict_types=1);

session_start();

require_once dirname(__DIR__) . '/app/Config/config.php';
require_once dirname(__DIR__) . '/app/Helpers/functions.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    $baseDir = dirname(__DIR__) . '/app/';
    $len = strlen($prefix);

    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relativeClass = substr($class, $len);
    $file = $baseDir . str_replace('\\', '/', $relativeClass) . '.php';
    if (file_exists($file)) {
        require_once $file;
    }
});

use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\FinanceController;
use App\Controllers\PeriodController;
use App\Controllers\ProfileController;

$uriPath = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$scriptBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
$route = '/' . ltrim(substr($uriPath, strlen($scriptBase)), '/');
$route = $route === '//' ? '/' : $route;

$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

$routes = [
    'GET' => [
        '/' => [AuthController::class, 'loginForm'],
        '/login' => [AuthController::class, 'loginForm'],
        '/dashboard' => [DashboardController::class, 'index'],
        '/periods' => [PeriodController::class, 'index'],
        '/periods/create' => [PeriodController::class, 'createForm'],
        '/residents' => [PeriodController::class, 'residents'],
        '/my-bills' => [PeriodController::class, 'myBills'],
        '/history' => [PeriodController::class, 'history'],
        '/periods/pay' => [PeriodController::class, 'payForm'],
        '/finance' => [FinanceController::class, 'index'],
        '/profile' => [ProfileController::class, 'index'],
    ],
    'POST' => [
        '/login' => [AuthController::class, 'login'],
        '/logout' => [AuthController::class, 'logout'],
        '/periods/store' => [PeriodController::class, 'store'],
        '/periods/pay' => [PeriodController::class, 'paySubmit'],
        '/transactions/verify' => [PeriodController::class, 'verify'],
        '/expenses/store' => [FinanceController::class, 'storeExpense'],
        '/profile/phone' => [ProfileController::class, 'updatePhone'],
    ],
];

if (!isset($routes[$method][$route])) {
    http_response_code(404);
    exit('404 Not Found');
}

[$controllerClass, $action] = $routes[$method][$route];
$controller = new $controllerClass();
$controller->{$action}();
