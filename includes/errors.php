<?php
declare(strict_types=1);

$config = require __DIR__ . '/../config/config.php';

error_reporting(E_ALL);
ini_set('display_errors', $config['debug'] ? '1' : '0');
ini_set('log_errors', '1');
ini_set('error_log', $config['log_file']);

/** Append one line to the application log with timestamp and rotation (Exercise 17.5). */
function app_log(string $message): void
{
    $file = (require __DIR__ . '/../config/config.php')['log_file'];
    
    // Auto-rotate if file size exceeds 1 MB
    if (file_exists($file) && filesize($file) > 1024 * 1024) {
        @rename($file, $file . '.old');
    }

    file_put_contents(
        $file,
        '[' . date('Y-m-d H:i:s') . '] ' . $message . PHP_EOL,
        FILE_APPEND | LOCK_EX
    );
}

// Convert warnings and notices into ErrorException (Section 18)
set_error_handler(function (int $level, string $message, string $file, int $line): bool {
    if (!(error_reporting() & $level) || ($level & (E_DEPRECATED | E_USER_DEPRECATED))) {
        return false; // ignore silenced and deprecation notices
    }
    throw new ErrorException($message, 0, $level, $file, $line);
});

// Central exception handler (Section 18)
set_exception_handler(function (Throwable $ex) use ($config): void {
    app_log(get_class($ex) . ': ' . $ex->getMessage() . ' in ' . $ex->getFile() . ':' . $ex->getLine());
    
    if (!headers_sent()) {
        http_response_code(500);
    }

    if ($config['debug']) {
        echo '<div style="background:#fee2e2;border:1px solid #ef4444;color:#991b1b;padding:1rem;margin:1rem;border-radius:6px;font-family:monospace;">';
        echo '<h3 style="margin-top:0;">Application Exception (Debug Mode)</h3>';
        echo '<pre>' . htmlspecialchars((string) $ex) . '</pre>';
        echo '</div>';
    } else {
        echo '<!DOCTYPE html><html><head><title>System Error</title><style>body{font-family:sans-serif;text-align:center;padding:50px;color:#333;}</style></head><body>';
        echo '<h1>Sorry, something went wrong.</h1><p>Our team has been notified. Please try again later.</p>';
        echo '<p><a href="index.php">Return to Home</a></p>';
        echo '</body></html>';
    }
});
