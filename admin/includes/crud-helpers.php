<?php
/**
 * Shared Admin CRUD Helpers (Image Upload + URL Fallback)
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/upload.php';

/**
 * Resolve image field on Admin Create/Update:
 * Priority: 1) Uploaded file -> 2) Provided URL string -> 3) Existing image path.
 */
function resolveAdminImageInput(string $fileInputName, string $urlInputName, string $existingPath, string $subfolder, array &$errors): string
{
    if (!empty($_FILES[$fileInputName]['name'])) {
        $upload = handleImageUpload($_FILES[$fileInputName], $subfolder);
        if (!$upload['success']) {
            $errors[] = $upload['error'] ?? 'Rasm yuklashda xatolik.';
            return $existingPath;
        }
        if ($existingPath !== '' && $existingPath !== $upload['path']) {
            deleteLocalUpload($existingPath);
        }
        return $upload['path'];
    }

    $urlVal = trim((string)($_POST[$urlInputName] ?? ''));
    if ($urlVal !== '') {
        if (!preg_match('#^(https?://|uploads/|assets/)#i', $urlVal)) {
            $errors[] = 'Rasm manzili https:// bilan boshlanishi yoki fayl yuklanishi kerak.';
            return $existingPath;
        }
        return $urlVal;
    }

    return $existingPath;
}
