<?php
/**
 * Shared Helper Functions
 */

declare(strict_types=1);

require_once __DIR__ . '/../config/database.php';

/**
 * Escape output safely for HTML context.
 */
function e(?string $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Build URL relative to BASE_URL.
 */
function url(string $path = ''): string
{
    $clean = ltrim($path, '/');
    return BASE_URL . '/' . $clean;
}

/**
 * Resolve image URL (supports external https:// URLs or local relative paths).
 */
function resolveImageUrl(?string $path, string $fallback = 'assets/images/placeholder-school.svg'): string
{
    $path = trim((string)$path);
    if ($path === '') {
        return url($fallback);
    }
    if (preg_match('#^https?://#i', $path)) {
        return $path;
    }
    return url(ltrim($path, '/'));
}

/**
 * Generate or return current CSRF token.
 */
function csrfToken(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Render hidden CSRF input field.
 */
function csrfField(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrfToken()) . '">';
}

/**
 * Verify submitted CSRF token (supports form POST or X-CSRF-Token header).
 */
function verifyCsrfToken(?string $token = null): bool
{
    $submitted = $token
        ?? ($_POST['csrf_token'] ?? '')
        ?: ($_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');

    if ($submitted === '' || empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], (string)$submitted);
}

/**
 * Require valid CSRF token or abort with JSON/HTTP 403.
 */
function requireCsrf(bool $asJson = false): void
{
    if (!verifyCsrfToken()) {
        if ($asJson) {
            jsonResponse([
                'success' => false,
                'message' => 'Xavfsizlik tekshiruvi (CSRF) muvaffaqiyatsiz yakunlandi. Sahifani yangilab qayta urinib ko\'ring.',
            ], 403);
        }
        http_response_code(403);
        exit('Xavfsizlik tekshiruvi (CSRF) muvaffaqiyatsiz yakunlandi.');
    }
}

/**
 * Send JSON response and terminate execution.
 */
function jsonResponse(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=utf-8');
    header('X-Content-Type-Options: nosniff');
    echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

/**
 * Redirect helper.
 */
function redirect(string $path): void
{
    header('Location: ' . (preg_match('#^https?://#i', $path) ? $path : url($path)));
    exit;
}

/**
 * Create URL-friendly slug from Uzbek Latin text.
 */
function slugify(string $text): string
{
    $text = str_replace(["o'", "O'", "o‘", "O‘", "g'", "G'", "g‘", "G‘", "'", "’", "‘"], ['o', 'o', 'o', 'o', 'g', 'g', 'g', 'g', '', '', ''], $text);
    $text = mb_strtolower($text, 'UTF-8');
    $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
    $text = trim($text, '-');
    return $text !== '' ? $text : 'yangilik-' . time();
}

/**
 * Format date into readable Uzbek Latin string (e.g., "08 Dekabr, 2026").
 */
function formatUzDate(?string $dateStr, bool $withYear = true): string
{
    if (empty($dateStr)) {
        return '';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return e($dateStr);
    }
    $months = [
        1  => 'Yanvar',
        2  => 'Fevral',
        3  => 'Mart',
        4  => 'Aprel',
        5  => 'May',
        6  => 'Iyun',
        7  => 'Iyul',
        8  => 'Avgust',
        9  => 'Sentabr',
        10 => 'Oktabr',
        11 => 'Noyabr',
        12 => 'Dekabr',
    ];
    $day   = date('d', $ts);
    $month = $months[(int)date('n', $ts)] ?? '';
    $year  = date('Y', $ts);

    return $withYear ? "$day $month, $year" : "$day $month";
}

/**
 * Return short Uzbek month name for calendar badges.
 */
function formatUzMonthShort(?string $dateStr): string
{
    if (empty($dateStr)) {
        return '';
    }
    $ts = strtotime($dateStr);
    if ($ts === false) {
        return '';
    }
    $months = [
        1 => 'YAN', 2 => 'FEV', 3 => 'MAR', 4 => 'APR',
        5 => 'MAY', 6 => 'IYN', 7 => 'IYL', 8 => 'AVG',
        9 => 'SEN', 10 => 'OKT', 11 => 'NOY', 12 => 'DEK',
    ];
    return $months[(int)date('n', $ts)] ?? '';
}

/**
 * Truncate text cleanly at word boundaries.
 */
function truncateText(string $text, int $limit = 140): string
{
    $plain = trim(strip_tags($text));
    if (mb_strlen($plain, 'UTF-8') <= $limit) {
        return $plain;
    }
    $cut = mb_substr($plain, 0, $limit, 'UTF-8');
    $lastSpace = mb_strrpos($cut, ' ', 0, 'UTF-8');
    if ($lastSpace !== false) {
        $cut = mb_substr($cut, 0, $lastSpace, 'UTF-8');
    }
    return $cut . '...';
}

/**
 * Load all school_settings into an associative array (cached per request).
 */
function getSettings(bool $refresh = false): array
{
    static $cache = null;
    if ($cache !== null && !$refresh) {
        return $cache;
    }

    $defaults = [
        'school_name'       => 'Umumiy O\'rta Ta\'lim Maktabi',
        'school_short_name' => '1-IDUM Maktab',
        'school_tagline'    => 'Bilimli avlod, yuksak kelajak va mustahkam qadriyatlar sari birgalikda.',
        'founded_year'      => '1998',
        'academic_year'     => '2026–2027 o\'quv yili',
        'admission_status'  => 'Qabul ochiq — 1–11-sinflar',
        'about_history'     => 'Zamonaviy ta\'lim standartlari va milliy qadriyatlar uyg\'unligiga asoslangan yetakchi ta\'lim maskani.',
        'about_mission'     => 'Har bir o\'quvchiga chuqur akademik bilim va zamonaviy ko\'nikmalar berish.',
        'about_vision'      => 'Xalqaro ta\'lim sifatiga mos namunaviy ta\'lim muassasasi bo\'lish.',
        'director_name'     => 'Karimov Dilshod Rustamovich',
        'director_title'    => 'Maktab direktori',
        'stat_students'     => '1480',
        'stat_teachers'     => '96',
        'stat_classrooms'   => '54',
        'stat_achievements' => '320',
        'contact_address'   => 'Toshkent shahri, Yunusobod tumani, Amir Temur shoh ko\'chasi, 108-uy',
        'contact_phone'     => '+998 (71) 234-56-78',
        'contact_phone_alt' => '+998 (90) 912-34-56',
        'contact_email'     => 'info@maktab-talim.uz',
        'working_hours'     => 'Dushanba – Shanba: 08:00 – 17:30',
        'map_lat'           => '41.338525',
        'map_lng'           => '69.284546',
        'map_query'         => 'Toshkent shahri, Yunusobod tumani, Amir Temur ko\'chasi 108',
        'social_telegram'   => 'https://t.me/maktab_rasmiy',
        'social_instagram'  => 'https://instagram.com/maktab_rasmiy',
        'social_youtube'    => 'https://youtube.com/@maktab_rasmiy',
        'social_facebook'   => 'https://facebook.com/maktab_rasmiy',
        'hero_image'        => 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=1800&q=85',
        'about_image'       => 'https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1400&q=85',
    ];

    try {
        $stmt = db()->query('SELECT setting_key, setting_value FROM school_settings');
        $rows = $stmt->fetchAll();
        foreach ($rows as $row) {
            $defaults[$row['setting_key']] = (string)($row['setting_value'] ?? '');
        }
    } catch (Throwable $e) {
        error_log('Settings fetch failed: ' . $e->getMessage());
    }

    $cache = $defaults;
    return $cache;
}

/**
 * Retrieve single setting value.
 */
function getSetting(string $key, string $default = ''): string
{
    $settings = getSettings();
    return $settings[$key] ?? $default;
}

/**
 * Flash message helpers for admin/UI feedback.
 */
function setFlash(string $type, string $message): void
{
    $_SESSION['flash'] = [
        'type'    => $type,
        'message' => $message,
    ];
}

function getFlash(): ?array
{
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Calculate pagination metadata.
 */
function paginateMeta(int $totalItems, int $currentPage, int $perPage): array
{
    $totalPages  = max(1, (int)ceil($totalItems / max(1, $perPage)));
    $currentPage = max(1, min($currentPage, $totalPages));
    $offset      = ($currentPage - 1) * $perPage;

    return [
        'total_items'  => $totalItems,
        'per_page'     => $perPage,
        'current_page' => $currentPage,
        'total_pages'  => $totalPages,
        'offset'       => $offset,
    ];
}

/**
 * Render clean pagination HTML.
 */
function renderPagination(array $meta, string $baseUrl, array $extraParams = []): string
{
    if ($meta['total_pages'] <= 1) {
        return '';
    }

    $buildLink = static function (int $page) use ($baseUrl, $extraParams): string {
        $params = array_merge($extraParams, ['page' => $page]);
        $query  = http_build_query(array_filter($params, static fn($v) => $v !== '' && $v !== null));
        return e($baseUrl . ($query !== '' ? '?' . $query : ''));
    };

    $html = '<nav class="pagination" aria-label="Sahifalash">';
    if ($meta['current_page'] > 1) {
        $html .= '<a class="pagination__btn" href="' . $buildLink($meta['current_page'] - 1) . '" aria-label="Oldingi sahifa"><i class="fa-solid fa-arrow-left"></i></a>';
    }

    $start = max(1, $meta['current_page'] - 2);
    $end   = min($meta['total_pages'], $meta['current_page'] + 2);

    for ($i = $start; $i <= $end; $i++) {
        $active = $i === $meta['current_page'] ? ' is-active' : '';
        $html  .= '<a class="pagination__num' . $active . '" href="' . $buildLink($i) . '">' . $i . '</a>';
    }

    if ($meta['current_page'] < $meta['total_pages']) {
        $html .= '<a class="pagination__btn" href="' . $buildLink($meta['current_page'] + 1) . '" aria-label="Keyingi sahifa"><i class="fa-solid fa-arrow-right"></i></a>';
    }
    $html .= '</nav>';

    return $html;
}

/**
 * Sanitize allowed HTML tags for rich article content.
 */
function sanitizeRichHtml(string $html): string
{
    $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><h3><h4><blockquote>';
    return strip_tags($html, $allowed);
}

/**
 * Get client IP address safely.
 */
function getClientIp(): string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';
    return filter_var($ip, FILTER_VALIDATE_IP) ? $ip : '127.0.0.1';
}
