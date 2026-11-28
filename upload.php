<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/upload.php';
require_once __DIR__ . '/includes/db.php';

require_login();

$user = current_user();
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    verify_csrf();

    $uploadConfig = (require __DIR__ . '/config/config.php')['upload'];

    try {
        $file = $_FILES['document'] ?? [];
        $stored = save_uploaded_file(
            $file,
            $uploadConfig['allowed_types'],
            $uploadConfig['max_bytes'],
            $uploadConfig['target_dir']
        );

        // Record document metadata in database (Exercise 20.6)
        $originalName = basename((string) ($file['name'] ?? 'document'));
        $fileSize = (int) ($file['size'] ?? 0);
        $fileType = (string) ($file['type'] ?? '');

        db_execute(
            'INSERT INTO documents (user_id, original_name, stored_name, file_size, file_type) 
             VALUES (?, ?, ?, ?, ?)',
            [$user['id'], $originalName, $stored, $fileSize, $fileType]
        );

        set_flash('pass', 'Document "' . $originalName . '" uploaded and secured successfully.');
        redirect('dashboard.php');
    } catch (RuntimeException $ex) {
        $error = $ex->getMessage();
    } catch (DatabaseException $ex) {
        app_log('Document DB record error: ' . $ex->getMessage());
        $error = 'File was uploaded but could not record document in database.';
    }
}

$pageTitle = 'Upload Document';
require __DIR__ . '/includes/header.php';
?>

<div class="form-container">
    <div class="card">
        <h2>Upload Academic Document / ID Proof</h2>
        <p class="form-subtitle">Supported formats: PDF (.pdf), JPEG (.jpg, .jpeg), PNG (.png). Maximum size: 2 MB.</p>

        <?php if ($error !== ''): ?>
            <div class="alert alert-error"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="post" action="upload.php" enctype="multipart/form-data">
            <input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">

            <div class="form-group">
                <label for="document">Choose File to Upload</label>
                <input type="file" id="document" name="document" accept=".pdf,.jpg,.jpeg,.png" required>
                <small class="help-text">Files are validated by actual MIME binary signature, renamed with cryptographic hashes, and stored outside web root.</small>
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary">Upload Document</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>

        <div class="security-note" style="margin-top: 1.5rem; padding: 1rem; background: #f8fafc; border-radius: 6px; font-size: 0.9rem;">
            <strong>🔒 Upload Security Highlights:</strong>
            <ul style="margin: 0.5rem 0 0 1.25rem; color: #475569;">
                <li>Original filenames are never executed or preserved directly on disk.</li>
                <li>Direct URL access to the storage directory is denied by Apache (<code>.htaccess</code>).</li>
                <li>Files can only be retrieved by their authorized student owner through <code>download.php</code>.</li>
            </ul>
        </div>
    </div>
</div>

<?php
require __DIR__ . '/includes/footer.php';
?>
