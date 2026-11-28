<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/db.php';

require_login(); // Authentication guard

$user = current_user();
$docId = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($docId === null || $docId === false) {
    http_response_code(400);
    exit('Invalid document request.');
}

// Fetch document record from database (Section 20.6)
$doc = db_one('SELECT id, user_id, original_name, stored_name FROM documents WHERE id = ?', [$docId]);

if ($doc === null) {
    http_response_code(404);
    exit('Document not found.');
}

// Authorization check: Only the student owner or an admin may download the file
if ($user['role'] !== 'admin' && (int) $doc['user_id'] !== (int) $user['id']) {
    http_response_code(403);
    exit('Access denied: You do not have permission to view or download this document.');
}

// Sanitize filename against directory traversal attacks (Section 15)
$storedName = basename((string) $doc['stored_name']);
$filePath = __DIR__ . '/storage/uploads/' . $storedName;

if (!is_file($filePath)) {
    http_response_code(404);
    exit('File could not be found on storage server.');
}

$finfo = new finfo(FILEINFO_MIME_TYPE);
$mime = $finfo->file($filePath);

// Send security headers and pipe the file binary
header('Content-Type: ' . ($mime ?: 'application/octet-stream'));
header('Content-Length: ' . (string) filesize($filePath));
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="' . rawurlencode($doc['original_name']) . '"');

readfile($filePath);
exit;
