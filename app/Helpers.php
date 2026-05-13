<?php
declare(strict_types=1);

namespace App;

/**
 * Registers global template / controller helpers in the root namespace.
 */
final class Helpers
{
    public static function register(): void
    {
        require_once __DIR__ . '/_helpers_functions.php';
    }
}
