<?php
declare(strict_types=1);

require_once __DIR__ . '/functions.php';

/**
 * Configure secure cookie and start session if not started.
 */
function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        // Only set cookie params if headers not sent
        if (!headers_sent()) {
            session_set_cookie_params([
                'lifetime' => 0, // Session cookie lasts until browser close
                'path' => '/',
                'httponly' => true, // Stops JavaScript access (mitigates XSS cookie theft)
                'samesite' => 'Lax', // Protects against standard CSRF
                'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
            ]);
        }
        session_start();
    }
}

/**
 * Check if the user is authenticated.
 */
function is_logged_in(): bool
{
    start_secure_session();
    return isset($_SESSION['user']);
}

/**
 * Get currently logged-in user profile array.
 */
function current_user(): ?array
{
    start_secure_session();
    return $_SESSION['user'] ?? null;
}

/**
 * Establish a logged-in user session.
 */
function login_user(array $user): void
{
    start_secure_session();
    session_regenerate_id(true); // Prevents session fixation attacks
    $_SESSION['user'] = [
        'id' => (int) $user['id'],
        'name' => (string) $user['name'],
        'email' => (string) ($user['email'] ?? ''),
        'role' => (string) $user['role'],
        'enrollment' => (string) ($user['enrollment'] ?? ''),
        'branch' => (string) ($user['branch'] ?? ''),
        'semester' => (int) ($user['semester'] ?? 1),
    ];
    $_SESSION['last_active'] = time();
}

/**
 * Log out user, purge session and clear session cookie.
 */
function logout_user(): void
{
    start_secure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $p['path'],
            $p['domain'],
            $p['secure'],
            $p['httponly']
        );
    }
    session_destroy();
}

/**
 * Guard protected pages; enforces active session, 30-min idle timeout and RBAC.
 */
function require_login(string $role = ''): void
{
    start_secure_session();
    if (!is_logged_in()) {
        redirect('login.php');
    }

    // 30-minute idle session timeout
    if (time() - ($_SESSION['last_active'] ?? time()) > 1800) {
        logout_user();
        redirect('login.php?expired=1');
    }
    $_SESSION['last_active'] = time();

    // Role-based access control
    if ($role !== '' && ($_SESSION['user']['role'] ?? '') !== $role) {
        http_response_code(403);
        $pageTitle = 'Access Denied';
        require __DIR__ . '/header.php';
        echo '<div class="alert alert-error"><h3>403 Forbidden</h3><p>You do not have permission to view this page. Required role: <strong>' . e($role) . '</strong>.</p><p><a href="dashboard.php" class="btn">Return to Dashboard</a></p></div>';
        require __DIR__ . '/footer.php';
        exit;
    }
}

/**
 * Generate or retrieve CSRF token.
 */
function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

/**
 * Verify CSRF token on POST requests.
 */
function verify_csrf(): void
{
    start_secure_session();
    $sent = $_POST['csrf'] ?? '';
    if (!is_string($sent) || !hash_equals($_SESSION['csrf'] ?? '', $sent)) {
        http_response_code(400);
        exit('Invalid form submission / CSRF token mismatch. Reload the page and try again.');
    }
}

/**
 * Set flash message to display on the next page view.
 */
function set_flash(string $type, string $message): void
{
    start_secure_session();
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Retrieve and clear flash message.
 */
function get_flash(): ?array
{
    start_secure_session();
    $flash = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $flash;
}
