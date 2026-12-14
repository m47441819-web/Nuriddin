<?php
/**
 * SchoolRepository — Clean data-access layer using PDO prepared statements
 */

declare(strict_types=1);

require_once __DIR__ . '/../functions.php';

final class SchoolRepository
{
    /* =====================================================================
       NEWS
       ===================================================================== */
    public static function getPublishedNews(int $limit = 6, int $offset = 0, string $category = '', string $search = ''): array
    {
        $where  = ['status = "published"'];
        $params = [];

        if ($category !== '' && $category !== 'Barchasi') {
            $where[]             = 'category = :category';
            $params[':category'] = $category;
        }
        if ($search !== '') {
            $where[]           = '(title LIKE :q1 OR summary LIKE :q2 OR content LIKE :q3)';
            $term              = '%' . $search . '%';
            $params[':q1']     = $term;
            $params[':q2']     = $term;
            $params[':q3']     = $term;
        }

        $sql = 'SELECT id, title, slug, category, summary, image_url, author_name, views_count, is_featured, published_at
                FROM news
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY published_at DESC, id DESC
                LIMIT :limit OFFSET :offset';

        $stmt = db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function countPublishedNews(string $category = '', string $search = ''): int
    {
        $where  = ['status = "published"'];
        $params = [];

        if ($category !== '' && $category !== 'Barchasi') {
            $where[]             = 'category = :category';
            $params[':category'] = $category;
        }
        if ($search !== '') {
            $where[]       = '(title LIKE :q1 OR summary LIKE :q2 OR content LIKE :q3)';
            $term          = '%' . $search . '%';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
        }

        $stmt = db()->prepare('SELECT COUNT(*) FROM news WHERE ' . implode(' AND ', $where));
        $stmt->execute($params);
        return (int)$stmt->fetchColumn();
    }

    public static function getNewsCategories(): array
    {
        $stmt = db()->query('SELECT DISTINCT category FROM news WHERE status = "published" ORDER BY category ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    public static function getNewsBySlugOrId(string $slug, int $id = 0): ?array
    {
        if ($slug !== '') {
            $stmt = db()->prepare('SELECT * FROM news WHERE slug = :slug AND status = "published" LIMIT 1');
            $stmt->execute([':slug' => $slug]);
        } else {
            $stmt = db()->prepare('SELECT * FROM news WHERE id = :id AND status = "published" LIMIT 1');
            $stmt->execute([':id' => $id]);
        }

        $article = $stmt->fetch();
        if (!$article) {
            return null;
        }

        // Increment view counter safely
        $upd = db()->prepare('UPDATE news SET views_count = views_count + 1 WHERE id = :id');
        $upd->execute([':id' => (int)$article['id']]);
        $article['views_count'] = (int)$article['views_count'] + 1;

        return $article;
    }

    public static function getRelatedNews(int $excludeId, string $category, int $limit = 3): array
    {
        $stmt = db()->prepare(
            'SELECT id, title, slug, category, summary, image_url, published_at
             FROM news
             WHERE status = "published" AND id <> :id
             ORDER BY (category = :category) DESC, published_at DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':id', $excludeId, PDO::PARAM_INT);
        $stmt->bindValue(':category', $category, PDO::PARAM_STR);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* =====================================================================
       TEACHERS
       ===================================================================== */
    public static function getTeachers(int $limit = 50, int $offset = 0, string $department = '', string $search = '', bool $featuredOnly = false): array
    {
        $where  = ['status = "active"'];
        $params = [];

        if ($featuredOnly) {
            $where[] = 'is_featured = 1';
        }
        if ($department !== '' && $department !== 'Barchasi') {
            $where[]               = 'department = :department';
            $params[':department'] = $department;
        }
        if ($search !== '') {
            $where[]       = '(full_name LIKE :q1 OR subject LIKE :q2 OR position LIKE :q3)';
            $term          = '%' . $search . '%';
            $params[':q1'] = $term;
            $params[':q2'] = $term;
            $params[':q3'] = $term;
        }

        $sql = 'SELECT * FROM teachers
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY display_order ASC, id ASC
                LIMIT :limit OFFSET :offset';

        $stmt = db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function getTeacherDepartments(): array
    {
        $stmt = db()->query('SELECT DISTINCT department FROM teachers WHERE status = "active" ORDER BY department ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /* =====================================================================
       GALLERY
       ===================================================================== */
    public static function getGallery(int $limit = 24, string $category = ''): array
    {
        $where  = ['status = "active"'];
        $params = [];

        if ($category !== '' && $category !== 'Barchasi') {
            $where[]             = 'category = :category';
            $params[':category'] = $category;
        }

        $sql = 'SELECT * FROM gallery
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY display_order ASC, id DESC
                LIMIT :limit';

        $stmt = db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function getGalleryCategories(): array
    {
        $stmt = db()->query('SELECT DISTINCT category FROM gallery WHERE status = "active" ORDER BY category ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /* =====================================================================
       EVENTS
       ===================================================================== */
    public static function getEvents(int $limit = 12, string $statusFilter = 'all'): array
    {
        $where = ['status <> "cancelled"'];
        if ($statusFilter === 'upcoming') {
            $where = ['status = "upcoming"'];
        } elseif ($statusFilter === 'completed') {
            $where = ['status = "completed"'];
        }

        $sql = 'SELECT * FROM events
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY (status = "upcoming") DESC, event_date ASC, id DESC
                LIMIT :limit';

        $stmt = db()->prepare($sql);
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    /* =====================================================================
       ACHIEVEMENTS
       ===================================================================== */
    public static function getAchievements(int $limit = 20, string $category = ''): array
    {
        $where  = ['1=1'];
        $params = [];
        if ($category !== '' && $category !== 'Barchasi') {
            $where[]             = 'a.category = :category';
            $params[':category'] = $category;
        }

        $sql = 'SELECT a.*, t.full_name AS teacher_name
                FROM achievements a
                LEFT JOIN teachers t ON a.teacher_id = t.id
                WHERE ' . implode(' AND ', $where) . '
                ORDER BY a.year DESC, a.is_featured DESC, a.id DESC
                LIMIT :limit';

        $stmt = db()->prepare($sql);
        foreach ($params as $key => $val) {
            $stmt->bindValue($key, $val, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public static function getAchievementCategories(): array
    {
        $stmt = db()->query('SELECT DISTINCT category FROM achievements ORDER BY category ASC');
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /* =====================================================================
       TESTIMONIALS
       ===================================================================== */
    public static function getTestimonials(int $limit = 10): array
    {
        $stmt = db()->prepare(
            'SELECT * FROM testimonials
             WHERE status = "published"
             ORDER BY display_order ASC, id DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /* =====================================================================
       GLOBAL SEARCH
       ===================================================================== */
    public static function globalSearch(string $query): array
    {
        $term = '%' . trim($query) . '%';
        $results = [];

        // News
        $s1 = db()->prepare('SELECT id, title, slug, category, summary, published_at FROM news WHERE status = "published" AND (title LIKE :q1 OR summary LIKE :q2) ORDER BY published_at DESC LIMIT 5');
        $s1->execute([':q1' => $term, ':q2' => $term]);
        foreach ($s1->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Yangilik',
                'title'    => $row['title'],
                'subtitle' => $row['category'] . ' • ' . formatUzDate($row['published_at']),
                'url'      => url('news-detail.php?slug=' . urlencode($row['slug'])),
            ];
        }

        // Teachers
        $s2 = db()->prepare('SELECT id, full_name, subject, position FROM teachers WHERE status = "active" AND (full_name LIKE :q1 OR subject LIKE :q2 OR position LIKE :q3) ORDER BY display_order ASC LIMIT 5');
        $s2->execute([':q1' => $term, ':q2' => $term, ':q3' => $term]);
        foreach ($s2->fetchAll() as $row) {
            $results[] = [
                'type'     => 'O\'qituvchi',
                'title'    => $row['full_name'],
                'subtitle' => $row['subject'] . ' — ' . $row['position'],
                'url'      => url('teachers.php?q=' . urlencode($row['full_name'])),
            ];
        }

        // Events
        $s3 = db()->prepare('SELECT id, title, category, event_date, location FROM events WHERE status <> "cancelled" AND (title LIKE :q1 OR description LIKE :q2) ORDER BY event_date ASC LIMIT 4');
        $s3->execute([':q1' => $term, ':q2' => $term]);
        foreach ($s3->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Tadbir',
                'title'    => $row['title'],
                'subtitle' => formatUzDate($row['event_date']) . ' • ' . $row['location'],
                'url'      => url('events.php'),
            ];
        }

        // Achievements
        $s4 = db()->prepare('SELECT id, title, student_name, award_level, year FROM achievements WHERE title LIKE :q1 OR student_name LIKE :q2 ORDER BY year DESC LIMIT 4');
        $s4->execute([':q1' => $term, ':q2' => $term]);
        foreach ($s4->fetchAll() as $row) {
            $results[] = [
                'type'     => 'Yutuq',
                'title'    => $row['title'],
                'subtitle' => $row['student_name'] . ' • ' . $row['award_level'],
                'url'      => url('students.php'),
            ];
        }

        return $results;
    }

    /* =====================================================================
       CONTACT MESSAGES
       ===================================================================== */
    public static function saveContactMessage(array $data): int
    {
        $stmt = db()->prepare(
            'INSERT INTO contact_messages (full_name, email, phone, subject, message, ip_address)
             VALUES (:full_name, :email, :phone, :subject, :message, :ip_address)'
        );
        $stmt->execute([
            ':full_name'  => $data['full_name'],
            ':email'      => $data['email'],
            ':phone'      => $data['phone'],
            ':subject'    => $data['subject'],
            ':message'    => $data['message'],
            ':ip_address' => getClientIp(),
        ]);
        return (int)db()->lastInsertId();
    }
}
