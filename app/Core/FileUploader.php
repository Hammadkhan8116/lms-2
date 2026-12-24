<?php
/**
 * Secure file upload handler.
 */
final class FileUploader
{
    /** Allowed extensions mapped to MIME groups. */
    private const ALLOWED = [
        'pdf'  => 'application/pdf',
        'ppt'  => 'application/vnd.ms-powerpoint',
        'pptx' => 'application/vnd.openxmlformats-officedocument.presentationml.presentation',
        'doc'  => 'application/msword',
        'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'xls'  => 'application/vnd.ms-excel',
        'xlsx' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        'txt'  => 'text/plain',
        'zip'  => 'application/zip',
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
        'mp4'  => 'video/mp4',
    ];

    /**
     * @param string $inputName $_FILES key
     * @param string $subdir    one of assignments|materials|profiles|documents
     * @return array{path,name,type,size} on success
     * @throws RuntimeException on failure
     */
    public static function store(string $inputName, string $subdir): array
    {
        if (empty($_FILES[$inputName]) || $_FILES[$inputName]['error'] !== UPLOAD_ERR_OK) {
            $code = $_FILES[$inputName]['error'] ?? UPLOAD_ERR_NO_FILE;
            throw new RuntimeException(self::errorMessage($code));
        }

        $file = $_FILES[$inputName];
        if ($file['size'] <= 0 || $file['size'] > MAX_UPLOAD_BYTES) {
            throw new RuntimeException('File size must be between 1 byte and ' . (MAX_UPLOAD_BYTES / 1048576) . ' MB.');
        }

        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!isset(self::ALLOWED[$ext])) {
            throw new RuntimeException('File type ".' . $ext . '" is not allowed.');
        }

        // Verify real MIME type from file contents (not the client-supplied header).
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($file['tmp_name']);
        $allowedMimes = self::mimeVariants($ext);
        if (!in_array($mime, $allowedMimes, true)) {
            throw new RuntimeException('File content does not match an allowed file type.');
        }

        $dir = UPLOAD_PATH . '/' . $subdir;
        if (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir)) {
            throw new RuntimeException('Upload directory is not writable.');
        }

        $safeBase = preg_replace('/[^A-Za-z0-9_\-.]+/', '_', pathinfo($file['name'], PATHINFO_FILENAME));
        $stored = date('Ymd_His') . '_' . bin2hex(random_bytes(6)) . '_' . $safeBase . '.' . $ext;
        $dest = $dir . '/' . $stored;

        if (!move_uploaded_file($file['tmp_name'], $dest)) {
            throw new RuntimeException('Failed to store the uploaded file.');
        }
        chmod($dest, 0640);

        $record = [
            'path' => $subdir . '/' . $stored,
            'name' => $file['name'],
            'type' => $mime,
            'size' => (int)$file['size'],
        ];

        DB::insert(
            'INSERT INTO file_records (user_id, file_name, file_path, file_type, file_size) VALUES (?,?,?,?,?)',
            [Auth::id(), $record['name'], $record['path'], $mime, $record['size']]
        );

        return $record;
    }

    /** Serve a protected upload with authorization enforced by the caller. */
    public static function download(string $relativePath): never
    {
        $full = realpath(UPLOAD_PATH . '/' . $relativePath);
        $root = realpath(UPLOAD_PATH);
        if ($full === false || $root === false || !str_starts_with($full, $root) || !is_file($full)) {
            http_response_code(404);
            exit('File not found.');
        }
        $name = basename($full);
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $name . '"');
        header('Content-Length: ' . filesize($full));
        header('X-Content-Type-Options: nosniff');
        readfile($full);
        exit;
    }

    public static function delete(string $relativePath): void
    {
        $full = realpath(UPLOAD_PATH . '/' . $relativePath);
        $root = realpath(UPLOAD_PATH);
        if ($full && $root && str_starts_with($full, $root) && is_file($full)) {
            @unlink($full);
        }
    }

    private static function mimeVariants(string $ext): array
    {
        $map = [
            'ppt'  => ['application/vnd.ms-powerpoint', 'application/powerpoint'],
            'xls'  => ['application/vnd.ms-excel'],
            'zip'  => ['application/zip', 'application/x-zip-compressed'],
            'jpg'  => ['image/jpeg'],
            'jpeg' => ['image/jpeg'],
            'txt'  => ['text/plain', 'text/x-asm', 'text/x-php', 'application/octet-stream'],
        ];
        return $map[$ext] ?? [self::ALLOWED[$ext]];
    }

    private static function errorMessage(int $code): string
    {
        return match ($code) {
            UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'File exceeds the maximum allowed size.',
            UPLOAD_ERR_PARTIAL => 'The file was only partially uploaded.',
            UPLOAD_ERR_NO_FILE => 'No file was uploaded.',
            UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary upload folder.',
            UPLOAD_ERR_CANT_WRITE => 'Failed to write file to disk.',
            default => 'Unknown upload error.',
        };
    }
}
