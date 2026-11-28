<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

require_login('faculty'); // Restrict strictly to faculty members

$students = db_select("SELECT id, name, enrollment, branch, semester FROM users WHERE role = 'student' ORDER BY name ASC");

$error = '';
$selectedStudentId = filter_input(INPUT_POST, 'student_id', FILTER_VALIDATE_INT) ?? 0;
$subject = trim((string) ($_POST['subject'] ?? ''));
$marks = filter_input(INPUT_POST, 'marks', FILTER_VALIDATE_INT);
$maxMarks = filter_input(INPUT_POST, 'max_marks', FILTER_VALIDATE_INT, ['options' => ['default' => 100]]);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    if ($selectedStudentId <= 0) {
        $error = 'Please select a student from the roster.';
    } elseif ($subject === '') {
        $error = 'Please enter a valid subject title.';
    } elseif ($marks === false || $marks < 0 || $marks > $maxMarks) {
        $error = "Marks must be a whole number between 0 and {$maxMarks}.";
    } else {
        try {
            // Use transaction to ensure data integrity (Section 20)
            db_begin_transaction();

            // Insert or update existing subject entry for student
            $existing = db_one(
                'SELECT id FROM marks WHERE user_id = ? AND subject = ?',
                [$selectedStudentId, $subject]
            );

            if ($existing !== null) {
                db_execute(
                    'UPDATE marks SET marks = ?, max_marks = ? WHERE id = ?',
                    [$marks, $maxMarks, $existing['id']]
                );
            } else {
                db_execute(
                    'INSERT INTO marks (user_id, subject, marks, max_marks) VALUES (?, ?, ?, ?)',
                    [$selectedStudentId, $subject, $marks, $maxMarks]
                );
            }

            db_commit();

            set_flash('pass', "Marks for '{$subject}' successfully recorded.");
            redirect('enter_marks.php');
        } catch (Throwable $ex) {
            db_rollback();
            app_log('Marks entry error: ' . $ex->getMessage());
            $error = 'Failed to record marks: ' . $ex->getMessage();
        }
    }
}

// Load recent marks records across all students
$recentMarks = db_select(
    'SELECT m.id, m.subject, m.marks, m.max_marks, u.name AS student_name, u.enrollment, u.branch 
     FROM marks m 
     JOIN users u ON m.user_id = u.id 
     ORDER BY m.id DESC 
     LIMIT 15'
);

$pageTitle = 'Faculty - Enter Marks';
require __DIR__ . '/includes/header.php';
?>

<div class="card">
    <h2>Faculty Grade Portal: Enter Student Marks</h2>
    <p class="subtitle">Record semester subject marks for enrolled students.</p>

    <?php if ($error !== ''): ?>
        <div class="alert alert-error"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" action="enter_marks.php">
        <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

        <div class="form-row">
            <div class="form-group col-half">
                <label for="student_id">Select Student <span class="required">*</span></label>
                <select id="student_id" name="student_id" required>
                    <option value="">-- Choose Student --</option>
                    <?php foreach ($students as $s): ?>
                        <option value="<?= (int) $s['id'] ?>" <?= $selectedStudentId === (int) $s['id'] ? 'selected' : '' ?>>
                            <?= e($s['name']) ?> (<?= e($s['enrollment']) ?> - <?= e($s['branch']) ?> Sem <?= e((string) $s['semester']) ?>)
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-group col-half">
                <label for="subject">Subject Title <span class="required">*</span></label>
                <input type="text" id="subject" name="subject" value="<?= e($subject) ?>" placeholder="e.g. Distributed Systems" required>
            </div>
        </div>

        <div class="form-row">
            <div class="form-group col-half">
                <label for="marks">Marks Obtained <span class="required">*</span></label>
                <input type="number" id="marks" name="marks" min="0" max="100" value="<?= $marks !== false ? e((string) $marks) : '' ?>" placeholder="0 - 100" required>
            </div>

            <div class="form-group col-half">
                <label for="max_marks">Maximum Marks <span class="required">*</span></label>
                <input type="number" id="max_marks" name="max_marks" min="1" max="500" value="<?= e((string) $maxMarks) ?>" required>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Save Subject Marks</button>
            <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
        </div>
    </form>
</div>

<div class="card" style="margin-top: 1.5rem;">
    <h2>Recently Posted Subject Marks</h2>
    <?php if ($recentMarks === []): ?>
        <p class="text-muted">No marks entries recorded yet.</p>
    <?php else: ?>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Student Name</th>
                    <th>Enrollment</th>
                    <th>Branch</th>
                    <th>Subject</th>
                    <th>Score</th>
                    <th>Percentage</th>
                    <th>Grade</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentMarks as $rm): 
                    $p = percentage((float) $rm['marks'], (float) $rm['max_marks']);
                    $g = grade_from_percentage($p);
                ?>
                    <tr>
                        <td><strong><?= e($rm['student_name']) ?></strong></td>
                        <td><?= e($rm['enrollment']) ?></td>
                        <td><?= e($rm['branch']) ?></td>
                        <td><?= e($rm['subject']) ?></td>
                        <td><?= e((string) $rm['marks']) ?> / <?= e((string) $rm['max_marks']) ?></td>
                        <td><?= $p ?>%</td>
                        <td><span class="grade-pill"><?= e($g) ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
