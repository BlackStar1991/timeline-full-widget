<?php
/**
 * CI-only PHP error handler: fail on deprecations instead of silently logging them.
 * Used via auto_prepend_file for PHP 8.6 standalone tests.
 */
set_error_handler(static function (int $severity, string $message): bool {
    if (($severity & (E_DEPRECATED | E_USER_DEPRECATED)) !== 0
        && (error_reporting() & $severity) !== 0) {
        throw new ErrorException($message, 0, $severity);
    }
    return false;
});
