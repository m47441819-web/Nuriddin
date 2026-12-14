<?php
/**
 * REST API Endpoint: Global Site Search
 * GET /api/search.php?q=...
 */

declare(strict_types=1);

require_once __DIR__ . '/../includes/models/SchoolRepository.php';

$query = trim((string)($_GET['q'] ?? ''));

if (mb_strlen($query, 'UTF-8') < 2) {
    jsonResponse([
        'success' => true,
        'query'   => $query,
        'results' => [],
    ]);
}

try {
    $results = SchoolRepository::globalSearch($query);
    jsonResponse([
        'success' => true,
        'query'   => $query,
        'count'   => count($results),
        'results' => $results,
    ]);
} catch (Throwable $e) {
    error_log('Search API error: ' . $e->getMessage());
    jsonResponse(['success' => false, 'message' => 'Qidiruvda xatolik yuz berdi.'], 500);
}
