<?php
/**
 * SIMBADA - Front Controller
 * Semua request masuk melalui file ini (Apache mod_rewrite)
 */

define('SIMBADA_APP', true);
require_once __DIR__ . '/config/config.php';
require_once CONFIG_PATH . 'database.php';

startSecureSession();
setSecurityHeaders();

// ─── Simple Router ─────────────────────────────────────────────────────────────
$uri    = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$base   = rtrim(parse_url(BASE_URL, PHP_URL_PATH), '/');
$path   = trim(substr($uri, strlen($base)), '/');
$parts  = explode('/', $path ?: 'dashboard');
$module = $parts[0] ?? 'dashboard';
$action = $parts[1] ?? 'index';
$id     = $parts[2] ?? null;

$routes = [
    ''          => ['controller' => 'DashboardController', 'action' => 'index'],
    'login'     => ['controller' => 'AuthController',      'action' => 'login'],
    'logout'    => ['controller' => 'AuthController',      'action' => 'logout'],
    'dashboard' => ['controller' => 'DashboardController', 'action' => 'index'],
    'assets'    => ['controller' => 'AssetController',     'action' => $action],
    'categories'=> ['controller' => 'CategoryController',  'action' => $action],
    'locations' => ['controller' => 'LocationController',  'action' => $action],
    'rooms'     => ['controller' => 'RoomController',      'action' => $action],
    'units'     => ['controller' => 'UnitController',      'action' => $action],
    'vendors'   => ['controller' => 'VendorController',    'action' => $action],
    'borrowings'=> ['controller' => 'BorrowingController', 'action' => $action],
    'mutations' => ['controller' => 'MutationController',  'action' => $action],
    'disposals' => ['controller' => 'DisposalController',  'action' => $action],
    'reports'   => ['controller' => 'ReportController',    'action' => $action],
    'users'     => ['controller' => 'UserController',      'action' => $action],
    'audit'     => ['controller' => 'AuditController',     'action' => $action],
    'settings'  => ['controller' => 'SettingController',   'action' => $action],
    'api'       => ['controller' => 'ApiController',       'action' => $action],
    'profile'   => ['controller' => 'ProfileController',   'action' => $action],
    'notifications' => ['controller' => 'NotificationController', 'action' => $action],
];

$route = $routes[$module] ?? null;
if (!$route) {
    http_response_code(404);
    require VIEW_PATH . 'errors/404.php';
    exit;
}

$controllerFile  = CTRL_PATH . $route['controller'] . '.php';
$controllerClass = $route['controller'];
$method          = $route['action'];

if (!file_exists($controllerFile)) {
    http_response_code(404);
    require VIEW_PATH . 'errors/404.php';
    exit;
}

require_once $controllerFile;
$controller = new $controllerClass();

if (!method_exists($controller, $method)) {
    http_response_code(404);
    require VIEW_PATH . 'errors/404.php';
    exit;
}

// Panggil controller method dengan ID jika ada
if ($id !== null) {
    $controller->$method($id);
} else {
    $controller->$method();
}
