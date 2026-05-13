<?php
declare(strict_types=1);

/**
 * Plain-function helpers used in views and controllers.
 * Loaded once by App\Helpers::register().
 */

if (!function_exists('e')) {
    /** Escape a value for safe HTML output. */
    function e($value): string
    {
        if ($value === null) {
            return '';
        }
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}

if (!function_exists('url')) {
    /** Build an in-app URL respecting the configured base_path. */
    function url(string $path = '/'): string
    {
        $base = rtrim((string) ($GLOBALS['app_config']['app']['base_path'] ?? ''), '/');
        if ($path === '' || $path[0] !== '/') {
            $path = '/' . $path;
        }
        return $base . $path;
    }
}

if (!function_exists('redirect')) {
    function redirect(string $path): void
    {
        header('Location: ' . url($path));
        exit;
    }
}

if (!function_exists('current_user')) {
    /** @return array{id:string,email:string,role:string,name:string}|null */
    function current_user(): ?array
    {
        return $_SESSION['user'] ?? null;
    }
}

if (!function_exists('is_logged_in')) {
    function is_logged_in(): bool
    {
        return isset($_SESSION['user']);
    }
}

if (!function_exists('require_login')) {
    function require_login(): void
    {
        if (!is_logged_in()) {
            redirect('/login');
        }
    }
}

if (!function_exists('require_role')) {
    /** @param string[] $roles */
    function require_role(array $roles): void
    {
        require_login();
        $user = current_user();
        if (!in_array($user['role'] ?? '', $roles, true)) {
            http_response_code(403);
            echo 'Forbidden';
            exit;
        }
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['_csrf'])) {
            $_SESSION['_csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['_csrf'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field(): string
    {
        return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify(): bool
    {
        $sent = $_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '';
        $token = $_SESSION['_csrf'] ?? '';
        if ($sent === '' || $token === '') {
            return false;
        }
        return hash_equals($token, (string) $sent);
    }
}

if (!function_exists('require_csrf')) {
    function require_csrf(): void
    {
        if (!csrf_verify()) {
            http_response_code(419);
            if (str_contains((string) ($_SERVER['HTTP_ACCEPT'] ?? ''), 'application/json')) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'Invalid CSRF token']);
            } else {
                echo 'Invalid or expired CSRF token. Please reload and try again.';
            }
            exit;
        }
    }
}

if (!function_exists('flash')) {
    /** Store a one-shot flash message, or pop and return all when called with no args. */
    function flash(?string $key = null, ?string $value = null)
    {
        if ($key === null) {
            $messages = $_SESSION['_flash'] ?? [];
            unset($_SESSION['_flash']);
            return $messages;
        }
        $_SESSION['_flash'][$key] = $value;
        return null;
    }
}

if (!function_exists('old')) {
    /**
     * Repopulate form fields after a validation error. The session entry is
     * consumed on the first call of the request, then cached in a static so
     * subsequent fields within the same render still see the values.
     */
    function old(string $key, $default = '')
    {
        static $cache = null;
        if ($cache === null) {
            $cache = $_SESSION['_old'] ?? [];
            unset($_SESSION['_old']);
        }
        return $cache[$key] ?? $default;
    }
}

if (!function_exists('keep_old')) {
    function keep_old(array $values): void
    {
        $_SESSION['_old'] = $values;
    }
}

if (!function_exists('view')) {
    /** Render a view with an optional layout. */
    function view(string $name, array $data = [], ?string $layout = 'layout'): string
    {
        $viewFile = APP_ROOT . '/views/' . str_replace('.', '/', $name) . '.php';
        if (!is_file($viewFile)) {
            throw new RuntimeException("View not found: {$name}");
        }
        extract($data, EXTR_SKIP);
        ob_start();
        require $viewFile;
        $content = (string) ob_get_clean();

        if ($layout === null) {
            return $content;
        }

        $layoutFile = APP_ROOT . '/views/' . $layout . '.php';
        if (!is_file($layoutFile)) {
            return $content;
        }
        $title = $data['title'] ?? 'PanipOne';
        $active = $data['active'] ?? '';
        ob_start();
        require $layoutFile;
        return (string) ob_get_clean();
    }
}

if (!function_exists('render')) {
    function render(string $name, array $data = [], ?string $layout = 'layout'): void
    {
        echo view($name, $data, $layout);
    }
}

if (!function_exists('json_response')) {
    function json_response($data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        exit;
    }
}

if (!function_exists('json_input')) {
    function json_input(): array
    {
        $raw = file_get_contents('php://input');
        if ($raw === false || $raw === '') {
            return [];
        }
        $decoded = json_decode($raw, true);
        return is_array($decoded) ? $decoded : [];
    }
}

if (!function_exists('uid')) {
    function uid(string $prefix = ''): string
    {
        $rand = bin2hex(random_bytes(4));
        return $prefix !== '' ? $prefix . '-' . strtoupper($rand) : strtoupper($rand);
    }
}
