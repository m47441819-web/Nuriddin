<?php
/**
 * REST API Endpoint: News List
 * GET /api/news.php?category=...&q=...&page=1
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/models/SchoolRepository.php';

$category = trim((string)($_GET['category'] ?? ''));
$search   = trim((string)($_GET['q'] ?? ''));
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = max(1, min(24, (int)($_GET['limit'] ?? ITEMS_PER_PAGE)));

try {
    $total = SchoolRepository::countPublishedNews($category, $search);
    $meta  = paginateMeta($total, $page, $perPage);
    $rows  = SchoolRepository::getPublishedNews($perPage, $meta['offset'], $category, $search);

    $items = array_map(static function (array $row): array {
        return [
            'id'             => (int)$row['id'],
            'title'          => $row['title'],
            'slug'           => $row['slug'],
            'category'       => $row['category'],
            'summary'        => $row['summary'],
            'image_url'      => resolveImageUrl($row['image_url']),
            'author_name'    => $row['author_name'],
            'published_date' => formatUzDate($row['published_at']),
            'url'            => url('news-detail.php?slug=' . urlencode($row['slug'])),
        ];
    }, $rows);

    jsonResponse([
        'success' => true,
        'meta'    => $meta,
        'items'   => $items,
    ]);
} catch (Throwable $e) {
    error_log('News API error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Yangiliklarni yuklashda xatolik yuz berdi.'], 500);
}
