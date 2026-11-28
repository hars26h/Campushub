<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

start_secure_session();
if (is_logged_in()) {
    redirect('dashboard.php');
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $email = trim((string) ($_POST['email'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');

    if ($email === '' || $password === '') {
        $error = 'Please enter both your email address and password.';
    } else {
        try {
            // Retrieve user credentials using parameterized query (Section 20)
            $user = db_one(
                'SELECT id, name, email, enrollment, branch, semester, role, password_hash 
                 FROM users 
                 WHERE email = ?',
                [$email]
            );

            // Verify password hash
            if ($user !== null && password_verify($password, $user['password_hash'])) {
                login_user($user);

                set_flash('pass', 'Welcome back, ' . $user['name'] . '!');

                // Role-based routing (Section 10 & 21)
                $redirectUrl = match ($user['role']) {
                    'faculty' => 'enter_marks.php',
                    'admin' => 'admin.php',
                    default => 'dashboard.php',
                };

                redirect($redirectUrl);
            } else {
                // Deliberately uniform error message to prevent user enumeration
                $error = 'Wrong email or password.';
            }
        } catch (DatabaseException $ex) {
            app_log('Login DB Error: ' . $ex->getMessage());
            $error = 'Authentication service is temporarily unavailable. Please try again.';
        }
    }
}

$pageTitle = 'Login';
require __DIR__ . '/includes/header.php';
?>

<div class="form-container">
    <div class="card">
        <h2>Account Login</h2>
        <p class="form-subtitle">Enter your registered email and password to access Campus Hub.</p>

        <?php if (isset($_GET['expired'])): ?>
            <div class="alert alert-warning">
                Your session has expired due to inactivity. Please log in again.
            </div>
        <?php endif; ?>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error">
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="post" action="login.php">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="email">College Email Address</label>
                <input type="email" id="email" name="email" value="<?= e($email) ?>" placeholder="e.g. asha@campus.edu" required autofocus>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" placeholder="••••••••" required>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Log In</button>
            </div>

            <div class="form-footer-links">
                <p>Don't have an account? <a href="register.php">Register as student</a></p>
                <p><small class="text-muted">Test login: <code>asha@campus.edu</code> / <code>Student@123</code></small></p>
            </div>
        </form>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
