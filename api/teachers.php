<?php
/**
 * REST API Endpoint: Teachers Directory
 * GET /api/teachers.php?department=...&q=...
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/models/SchoolRepository.php';

$department = trim((string)($_GET['department'] ?? ''));
$search     = trim((string)($_GET['q'] ?? ''));

try {
    $rows = SchoolRepository::getTeachers(50, 0, $department, $search);
    $items = array_map(static function (array $row): array {
        return [
            'id'               => (int)$row['id'],
            'full_name'        => $row['full_name'],
            'subject'          => $row['subject'],
            'position'         => $row['position'],
            'department'       => $row['department'],
            'experience_years' => (int)$row['experience_years'],
            'qualification'    => $row['qualification'],
            'bio'              => $row['bio'] ?? '',
            'photo_url'        => resolveImageUrl($row['photo_url'], 'assets/images/placeholder-portrait.svg'),
        ];
    }, $rows);

    jsonResponse([
        'success' => true,
        'count'   => count($items),
        'items'   => $items,
    ]);
} catch (Throwable $e) {
    error_log('Teachers API error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'O\'qituvchilarni yuklashda xatolik yuz berdi.'], 500);
}
