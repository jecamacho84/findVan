<?php

declare(strict_types=1);

require dirname(__DIR__) . '/app/Core/helpers.php';

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\';
    if (!str_starts_with($class, $prefix)) {
        return;
    }
    $path = dirname(__DIR__) . '/' . str_replace('App\\', 'app/', $class) . '.php';
    $path = str_replace('\\', '/', $path);
    if (is_file($path)) {
        require $path;
    }
});

session_name(config('app.session_name'));
session_start();

use App\Controllers\AuthController;
use App\Controllers\CompanyController;
use App\Controllers\DashboardController;
use App\Controllers\DriverAreaController;
use App\Controllers\DriverController;
use App\Controllers\FinanceController;
use App\Controllers\MonitoringController;
use App\Controllers\OperationController;
use App\Controllers\PassengerAreaController;
use App\Controllers\PassengerController;
use App\Controllers\RouteController;
use App\Controllers\UserController;
use App\Controllers\VehicleController;
use App\Core\Router;

$router = new Router();
$router->get('/', [AuthController::class, 'loginForm']);
$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/dashboard', [DashboardController::class, 'index']);

foreach ([
    '/companies' => [CompanyController::class, 'index'], '/companies/create' => [CompanyController::class, 'create'], '/companies/store' => [CompanyController::class, 'store'],
    '/users' => [UserController::class, 'index'], '/users/create' => [UserController::class, 'create'], '/users/store' => [UserController::class, 'store'],
    '/drivers' => [DriverController::class, 'index'], '/drivers/create' => [DriverController::class, 'create'], '/drivers/store' => [DriverController::class, 'store'],
    '/vehicles' => [VehicleController::class, 'index'], '/vehicles/create' => [VehicleController::class, 'create'], '/vehicles/store' => [VehicleController::class, 'store'],
    '/passengers' => [PassengerController::class, 'index'], '/passengers/create' => [PassengerController::class, 'create'], '/passengers/store' => [PassengerController::class, 'store'],
    '/routes' => [RouteController::class, 'index'], '/routes/create' => [RouteController::class, 'create'], '/routes/store' => [RouteController::class, 'store'],
    '/finance' => [FinanceController::class, 'index'],
    '/operations' => [OperationController::class, 'index'],
    '/monitoring' => [MonitoringController::class, 'index'],
    '/passenger-area' => [PassengerAreaController::class, 'index'], '/passenger-area/cancel' => [PassengerAreaController::class, 'cancel'],
    '/driver-area' => [DriverAreaController::class, 'index'], '/driver-area/location' => [DriverAreaController::class, 'location'],
    '/api/positions' => [MonitoringController::class, 'positions'],
] as $path => $action) {
    $method = str_contains($path, '/store') || str_contains($path, '/cancel') || str_contains($path, '/location') ? 'post' : 'get';
    $router->{$method}($path, $action);
}

$router->dispatch($_SERVER['REQUEST_METHOD'], $_SERVER['REQUEST_URI']);
