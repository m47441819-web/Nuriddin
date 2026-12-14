<?php
/**
 * REST API Endpoint: Gallery Items
 * GET /api/gallery.php?category=...
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/models/SchoolRepository.php';

$category = trim((string)($_GET['category'] ?? ''));
$limit    = max(1, min(60, (int)($_GET['limit'] ?? 24)));

try {
    $items = SchoolRepository::getGallery($limit, $category);
    $data  = array_map(static function (array $row): array {
        return [
            'id'           => (int)$row['id'],
            'title'        => $row['title'],
            'category'     => $row['category'],
            'caption'      => $row['caption'] ?? '',
            'image_url'    => resolveImageUrl($row['image_url']),
            'aspect_ratio' => $row['aspect_ratio'],
        ];
    }, $items);

    jsonResponse([
        'success' => true,
        'count'   => count($data),
        'items'   => $data,
    ]);
} catch (Throwable $e) {
    error_log('Gallery API error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Galereyani yuklashda xatolik yuz berdi.'], 500);
}
