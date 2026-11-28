<?php
declare(strict_types=1);

/**
 * Validate one uploaded file and store it under a secure randomized name (Section 15).
 * Returns the stored file name, or throws RuntimeException with a message safe to display.
 *
 * @param array<string,mixed> $file $_FILES['field_name']
 * @param array<string,string> $allowed MIME type => extension mapping
 * @param int $max_bytes maximum allowed file size in bytes
 * @param string $target_dir destination directory
 */
function save_uploaded_file(array $file, array $allowed, int $max_bytes, string $target_dir): string
{
    if (!isset($file['error']) || is_array($file['error'])) {
        throw new RuntimeException('Invalid file upload payload.');
    }

    switch ($file['error']) {
        case UPLOAD_ERR_OK:
            break;
        case UPLOAD_ERR_NO_FILE:
            throw new RuntimeException('Please select a file to upload.');
        case UPLOAD_ERR_INI_SIZE:
        case UPLOAD_ERR_FORM_SIZE:
            throw new RuntimeException('The uploaded file exceeds the allowed file size limit.');
        case UPLOAD_ERR_PARTIAL:
            throw new RuntimeException('The file was only partially uploaded. Please try again.');
        case UPLOAD_ERR_NO_TMP_DIR:
        case UPLOAD_ERR_CANT_WRITE:
            throw new RuntimeException('Server storage error while receiving file.');
        default:
            throw new RuntimeException('Upload failed with unknown error code. Please try again.');
    }

    if ($file['size'] > $max_bytes) {
        throw new RuntimeException('The file is larger than ' . round($max_bytes / 1048576, 1) . ' MB.');
    }

    if (!is_uploaded_file($file['tmp_name'])) {
        throw new RuntimeException('Uploaded file verification failed.');
    }

    // Inspect actual MIME type from file content using finfo (not client headers)
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = $finfo->file($file['tmp_name']);

    if (!isset($allowed[$mime])) {
        throw new RuntimeException('Invalid file format (' . ($mime ?: 'unknown') . '). Only PDF, JPG, and PNG documents are allowed.');
    }

    // Cryptographic random filename prevents file execution, collisions, and path traversal
    $new_name = bin2hex(random_bytes(16)) . '.' . $allowed[$mime];

    if (!is_dir($target_dir)) {
        if (!mkdir($target_dir, 0750, true) && !is_dir($target_dir)) {
            throw new RuntimeException('Unable to prepare server upload directory.');
        }
    }

    if (!move_uploaded_file($file['tmp_name'], $target_dir . DIRECTORY_SEPARATOR . $new_name)) {
        throw new RuntimeException('Could not save uploaded file to persistent storage.');
    }

    return $new_name;
}
