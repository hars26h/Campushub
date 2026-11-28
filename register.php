<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/validation.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/mailer.php';

start_secure_session();
if (is_logged_in()) {
    redirect('dashboard.php');
}

$branches = ['CSE', 'ECE', 'ME', 'CE', 'EE'];
$errors = [];
$old = [
    'name' => '',
    'email' => '',
    'enrollment' => '',
    'branch' => '',
    'semester' => '1',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    // Preserve sticky values for re-displaying in form
    $old['name'] = trim((string) ($_POST['name'] ?? ''));
    $old['email'] = trim((string) ($_POST['email'] ?? ''));
    $old['enrollment'] = strtoupper(trim((string) ($_POST['enrollment'] ?? '')));
    $old['branch'] = (string) ($_POST['branch'] ?? '');
    $old['semester'] = trim((string) ($_POST['semester'] ?? '1'));

    $password = (string) ($_POST['password'] ?? '');
    $confirm = (string) ($_POST['confirm'] ?? '');

    // Validate inputs using filter extension (Section 19)
    [$clean, $errors] = validate_student_input($_POST);

    // Password validation rules
    if (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters long.';
    }
    if ($password !== $confirm) {
        $errors['confirm'] = 'The confirmation password does not match.';
    }

    if ($errors === []) {
        try {
            // Check if email or enrollment already exists
            $existing = db_one(
                'SELECT id FROM users WHERE email = ? OR enrollment = ?',
                [$clean['email'], $clean['enrollment']]
            );

            if ($existing !== null) {
                $errors['email'] = 'A user with this email or enrollment number is already registered.';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

                db_execute(
                    'INSERT INTO users (name, email, enrollment, branch, semester, role, password_hash)
                     VALUES (?, ?, ?, ?, ?, ?, ?)',
                    [
                        $clean['name'],
                        $clean['email'],
                        $clean['enrollment'],
                        $clean['branch'],
                        $clean['semester'],
                        'student',
                        $hashedPassword,
                    ]
                );

                // Send welcome email (Section 14)
                $emailSubject = 'Welcome to Campus Hub';
                $emailBody = '<h2>Welcome to Campus Hub, ' . e($clean['name']) . '!</h2>'
                    . '<p>Your student portal account has been successfully created.</p>'
                    . '<p><strong>Enrollment Number:</strong> ' . e($clean['enrollment']) . '<br>'
                    . '<strong>Branch:</strong> ' . e($clean['branch']) . '<br>'
                    . '<strong>Semester:</strong> ' . e((string) $clean['semester']) . '</p>'
                    . '<p>You can now log in at <a href="http://localhost/campushub/login.php">Campus Hub Portal</a>.</p>';

                send_mail($clean['email'], $clean['name'], $emailSubject, $emailBody);

                set_flash('pass', 'Registration successful! You may now log in with your credentials.');
                redirect('login.php?registered=1'); // Post/Redirect/Get pattern
            }
        } catch (DatabaseException $ex) {
            app_log('Registration DB Error: ' . $ex->getMessage());
            $errors['email'] = 'Could not register due to a database error. Please try again.';
        }
    }
}

$pageTitle = 'Student Registration';
require __DIR__ . '/includes/header.php';
?>

<div class="form-container">
    <div class="card">
        <h2>Student Registration</h2>
        <p class="form-subtitle">Create your Campus Hub student account to view marks, notices, and upload records.</p>

        <?php if (!empty($errors['email']) && !isset($_POST['name'])): ?>
            <div class="alert alert-error"><?= e($errors['email']) ?></div>
        <?php endif; ?>

        <form method="post" action="register.php" novalidate>
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="name">Full Name <span class="required">*</span></label>
                <input type="text" id="name" name="name" value="<?= e($old['name']) ?>" placeholder="e.g. Asha Verma" required>
                <?= field_error($errors, 'name') ?>
            </div>

            <div class="form-group">
                <label for="email">College Email Address <span class="required">*</span></label>
                <input type="email" id="email" name="email" value="<?= e($old['email']) ?>" placeholder="e.g. asha@campus.edu" required>
                <?= field_error($errors, 'email') ?>
            </div>

            <div class="form-group">
                <label for="enrollment">Enrollment Number <span class="required">*</span></label>
                <input type="text" id="enrollment" name="enrollment" value="<?= e($old['enrollment']) ?>" placeholder="e.g. CH2201042" required>
                <small class="help-text">2 uppercase letters followed by 7 digits.</small>
                <?= field_error($errors, 'enrollment') ?>
            </div>

            <div class="form-row">
                <div class="form-group col-half">
                    <label for="branch">Engineering Branch <span class="required">*</span></label>
                    <select id="branch" name="branch" required>
                        <option value="">Select Branch...</option>
                        <?php foreach ($branches as $b): ?>
                            <option value="<?= e($b) ?>" <?= $old['branch'] === $b ? 'selected' : '' ?>><?= e($b) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <?= field_error($errors, 'branch') ?>
                </div>

                <div class="form-group col-half">
                    <label for="semester">Current Semester (1-8) <span class="required">*</span></label>
                    <input type="number" id="semester" name="semester" min="1" max="8" value="<?= e((string) $old['semester']) ?>" required>
                    <?= field_error($errors, 'semester') ?>
                </div>
            </div>

            <div class="form-row">
                <div class="form-group col-half">
                    <label for="password">Password <span class="required">*</span></label>
                    <input type="password" id="password" name="password" placeholder="At least 8 characters" required>
                    <?= field_error($errors, 'password') ?>
                </div>

                <div class="form-group col-half">
                    <label for="confirm">Confirm Password <span class="required">*</span></label>
                    <input type="password" id="confirm" name="confirm" placeholder="Re-type password" required>
                    <?= field_error($errors, 'confirm') ?>
                </div>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-block">Register Account</button>
            </div>

            <p class="form-footer-text">
                Already registered? <a href="login.php">Log in here</a>
            </p>
        </form>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
