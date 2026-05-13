<?php
declare(strict_types=1);

/**
 * Application bootstrap. Loaded by public/index.php.
 *
 * Responsibilities:
 *  - Load configuration (config/config.php, falling back to config.example.php).
 *  - Register a tiny PSR-4-style autoloader for App\* classes.
 *  - Configure error display, timezone, and session handling.
 *  - Expose helpers used by views (e(), url(), csrf_*, etc.).
 */

if (PHP_VERSION_ID < 70400) {
    http_response_code(500);
    exit('PanipOne requires PHP 7.4 or newer.');
}

define('APP_ROOT', dirname(__DIR__));

// Polyfills so the application runs cleanly on PHP 7.4.
if (!function_exists('str_contains')) {
    function str_contains(string $haystack, string $needle): bool
    {
        return $needle === '' || strpos($haystack, $needle) !== false;
    }
}
if (!function_exists('str_starts_with')) {
    function str_starts_with(string $haystack, string $needle): bool
    {
        return $needle === '' || strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}
if (!function_exists('str_ends_with')) {
    function str_ends_with(string $haystack, string $needle): bool
    {
        if ($needle === '') {
            return true;
        }
        $len = strlen($needle);
        return $len <= strlen($haystack) && substr_compare($haystack, $needle, -$len) === 0;
    }
}

// ---------------------------------------------------------------------------
// Configuration
// ---------------------------------------------------------------------------
$configPath = APP_ROOT . '/config/config.php';
if (!is_file($configPath)) {
    $configPath = APP_ROOT . '/config/config.example.php';
}
$config = require $configPath;

if (!is_array($config)) {
    http_response_code(500);
    exit('Invalid configuration file.');
}

date_default_timezone_set($config['app']['timezone'] ?? 'UTC');

// ---------------------------------------------------------------------------
// Error handling
// ---------------------------------------------------------------------------
$isDebug = !empty($config['app']['debug']);
ini_set('display_errors', $isDebug ? '1' : '0');
ini_set('display_startup_errors', $isDebug ? '1' : '0');
error_reporting(E_ALL);

set_exception_handler(static function (Throwable $e) use ($isDebug): void {
    error_log('[PanipOne] ' . $e->getMessage() . ' in ' . $e->getFile() . ':' . $e->getLine());
    if (!headers_sent()) {
        http_response_code(500);
    }
    if ($isDebug) {
        echo '<pre style="font:14px monospace;padding:1rem">';
        echo htmlspecialchars((string) $e, ENT_QUOTES, 'UTF-8');
        echo '</pre>';
    } else {
        echo 'An unexpected error occurred. Please try again later.';
    }
});

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $severity)) {
        return false;
    }
    throw new ErrorException($message, 0, $severity, $file, $line);
});

// ---------------------------------------------------------------------------
// Autoloader (App\… → app/…)
// ---------------------------------------------------------------------------
spl_autoload_register(static function (string $class): void {
    if (strncmp($class, 'App\\', 4) !== 0) {
        return;
    }
    $relative = str_replace('\\', '/', substr($class, 4));
    $path = APP_ROOT . '/app/' . $relative . '.php';
    if (is_file($path)) {
        require $path;
    }
});

// ---------------------------------------------------------------------------
// Session
// ---------------------------------------------------------------------------
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name($config['app']['session_name'] ?? 'panipone_sess');
    $secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $secure,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// ---------------------------------------------------------------------------
// Globals available to controllers / views
// ---------------------------------------------------------------------------
$GLOBALS['app_config'] = $config;

require APP_ROOT . '/app/Helpers.php';
\App\Helpers::register();
