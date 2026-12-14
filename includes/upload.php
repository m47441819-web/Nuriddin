<?php
/**
 * Secure Image Upload Handler
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/config.php';

/**
 * Validate and store an uploaded image inside /uploads/{subfolder}.
 *
 * @return array{success: bool, path?: string, error?: string}
 */
function handleImageUpload(array $file, string $subfolder = 'general'): array
{
    if (!isset($file['error']) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return ['success' => false, 'error' => 'Rasm fayli tanlanmadi.'];
    }

    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'error' => 'Fayl yuklashda server xatoligi yuz berdi.'];
    }

    if (($file['size'] ?? 0) > MAX_UPLOAD_SIZE) {
        return ['success' => false, 'error' => 'Rasm hajmi 5 MB dan oshmasligi kerak.'];
    }

    $tmpPath = $file['tmp_name'] ?? '';
    if ($tmpPath === '' || !is_uploaded_file($tmpPath)) {
        return ['success' => false, 'error' => 'Yaroqsiz yuklangan fayl.'];
    }

    // Verify MIME type using finfo (not client-supplied $_FILES['type'])
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime  = $finfo->file($tmpPath);

    $allowedMimes = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
    ];

    if (!isset($allowedMimes[$mime])) {
        return ['success' => false, 'error' => 'Faqat JPG, PNG yoki WEBP formatidagi rasmlar qabul qilinadi.'];
    }

    // Verify actual image dimensions/header
    if (@getimagesize($tmpPath) === false) {
        return ['success' => false, 'error' => 'Fayl haqiqiy rasm sifatida tasdiqlanmadi.'];
    }

    $safeFolder = preg_replace('/[^a-z0-9_-]/i', '', $subfolder) ?: 'general';
    $targetDir  = UPLOAD_DIR . DIRECTORY_SEPARATOR . $safeFolder;

    if (!is_dir($targetDir) && !mkdir($targetDir, 0755, true)) {
        return ['success' => false, 'error' => 'Yuklash papkasini yaratib bo\'lmadi.'];
    }

    $ext      = $allowedMimes[$mime];
    $filename = bin2hex(random_bytes(16)) . '.' . $ext;
    $destPath = $targetDir . DIRECTORY_SEPARATOR . $filename;

    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['success' => false, 'error' => 'Faylni saqlashda xatolik yuz berdi.'];
    }

    return [
        'success' => true,
        'path'    => 'uploads/' . $safeFolder . '/' . $filename,
    ];
}

/**
 * Safely delete a locally uploaded file (ignores external URLs).
 */
function deleteLocalUpload(?string $relativePath): void
{
    $relativePath = ltrim((string)$relativePath, '/');
    if ($relativePath === '' || strpos($relativePath, 'uploads/') !== 0) {
        return;
    }

    $fullPath = realpath(ROOT_PATH . DIRECTORY_SEPARATOR . $relativePath);
    $uploadsRoot = realpath(UPLOAD_DIR);

    if ($fullPath !== false && $uploadsRoot !== false && strpos($fullPath, $uploadsRoot) === 0 && is_file($fullPath)) {
        @unlink($fullPath);
    }
}
