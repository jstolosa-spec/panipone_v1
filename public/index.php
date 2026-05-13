<?php
declare(strict_types=1);

/**
 * Front controller. All HTTP requests are routed through this file via
 * public/.htaccess (Apache) or a comparable rewrite rule on other servers.
 */

require __DIR__ . '/../app/bootstrap.php';

use App\Router;
use App\Controllers\AuthController;
use App\Controllers\DashboardController;
use App\Controllers\ResidentsController;
use App\Controllers\MarketplaceController;
use App\Controllers\AttendanceController;
use App\Controllers\DocumentsController;
use App\Controllers\BlotterController;
use App\Controllers\ApiController;

$router = new Router();

// ---------------------------------------------------------------------------
// Authentication
// ---------------------------------------------------------------------------
$router->get('/',           fn() => is_logged_in() ? redirect('/dashboard') : redirect('/login'));
$router->get('/login',      fn() => (new AuthController())->showLogin());
$router->post('/login',     fn() => (new AuthController())->login());
$router->post('/logout',    fn() => (new AuthController())->logout());

// ---------------------------------------------------------------------------
// Pages
// ---------------------------------------------------------------------------
$router->get('/dashboard',         fn() => (new DashboardController())->index());

$router->get('/residents',         fn() => (new ResidentsController())->index());
$router->post('/residents',        fn() => (new ResidentsController())->create());

$router->get('/marketplace',       fn() => (new MarketplaceController())->index());

$router->get('/attendance',        fn() => (new AttendanceController())->index());
$router->post('/attendance',       fn() => (new AttendanceController())->record());

$router->get('/documents',         fn() => (new DocumentsController())->index());
$router->post('/documents',        fn() => (new DocumentsController())->create());
$router->post('/documents/{id}/status', fn(string $id) => (new DocumentsController())->updateStatus($id));

$router->get('/blotter',           fn() => (new BlotterController())->index());
$router->post('/blotter',          fn() => (new BlotterController())->create());
$router->post('/blotter/{id}/status', fn(string $id) => (new BlotterController())->updateStatus($id));

// ---------------------------------------------------------------------------
// JSON API
// ---------------------------------------------------------------------------
$router->get('/api/health',        fn() => (new ApiController())->health());
$router->get('/api/stats',         fn() => (new ApiController())->stats());
$router->get('/api/services',      fn() => (new ApiController())->services());
$router->get('/api/announcements', fn() => (new ApiController())->announcements());
$router->get('/api/attendance/logs', fn() => (new AttendanceController())->logs());
$router->post('/api/iot/attendance', fn() => (new AttendanceController())->record());
$router->post('/api/ai/chat',      fn() => (new ApiController())->chat());

// ---------------------------------------------------------------------------
// Dispatch
// ---------------------------------------------------------------------------
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uri = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?? '/';

// Strip the configured base path so route patterns can stay relative.
$basePath = rtrim((string) ($GLOBALS['app_config']['app']['base_path'] ?? ''), '/');
if ($basePath !== '' && str_starts_with($uri, $basePath)) {
    $uri = substr($uri, strlen($basePath)) ?: '/';
}

$router->dispatch($method, $uri);
