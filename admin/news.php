<?php
/**
 * Admin CRUD: News Management
 */

declare(strict_types=1);

$adminPage  = 'news';
$adminTitle = 'Yangiliklar boshqaruvi';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$action = (string)($_GET['action'] ?? 'list');
$editId = (int)($_GET['id'] ?? 0);
$errors = [];

// Handle Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    requireCsrf();
    $delId = (int)($_POST['id'] ?? 0);
    $row   = db()->prepare('SELECT image_url FROM news WHERE id = :id');
    $row->execute([':id' => $delId]);
    $item = $row->fetch();
    if ($item) {
        deleteLocalUpload($item['image_url']);
        $del = db()->prepare('DELETE FROM news WHERE id = :id');
        $del->execute([':id' => $delId]);
        setFlash('success', 'Yangilik muvaffaqiyatli o\'chirildi.');
    }
    redirect('admin/news.php');
}

// Handle Save (Create or Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    requireCsrf();
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim((string)($_POST['title'] ?? ''));
    $category    = trim((string)($_POST['category'] ?? 'Maktab hayoti'));
    $summary     = trim((string)($_POST['summary'] ?? ''));
    $content     = trim((string)($_POST['content'] ?? ''));
    $authorName  = trim((string)($_POST['author_name'] ?? $admin['full_name']));
    $publishedAt = trim((string)($_POST['published_at'] ?? date('Y-m-d')));
    $status      = in_array($_POST['status'] ?? '', ['published', 'draft'], true) ? $_POST['status'] : 'published';
    $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;

    $existingImg = '';
    if ($id > 0) {
        $q = db()->prepare('SELECT image_url FROM news WHERE id = :id');
        $q->execute([':id' => $id]);
        $existingImg = (string)($q->fetchColumn() ?: '');
    }

    if (mb_strlen($title, 'UTF-8') < 4) {
        $errors[] = 'Yangilik sarlavhasi kamida 4 ta belgidan iborat bo\'lishi kerak.';
    }
    if (mb_strlen($summary, 'UTF-8') < 10) {
        $errors[] = 'Qisqa tavsif kamida 10 ta belgidan iborat bo\'lishi kerak.';
    }
    if (mb_strlen(strip_tags($content), 'UTF-8') < 15) {
        $errors[] = 'Asosiy matn kamida 15 ta belgidan iborat bo\'lishi kerak.';
    }

    $imageUrl = resolveAdminImageInput('image_file', 'image_url', $existingImg, 'news', $errors);
    if ($imageUrl === '') {
        $errors[] = 'Iltimos, rasm yuklang yoki rasm havolasini kiriting.';
    }

    if (empty($errors)) {
        $baseSlug = slugify($title);
        $slug     = $baseSlug;
        $chk      = db()->prepare('SELECT COUNT(*) FROM news WHERE slug = :slug AND id <> :id');
        $chk->execute([':slug' => $slug, ':id' => $id]);
        if ((int)$chk->fetchColumn() > 0) {
            $slug = $baseSlug . '-' . time();
        }

        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE news SET title=:title, slug=:slug, category=:category, summary=:summary, content=:content,
                 image_url=:image_url, author_name=:author_name, is_featured=:is_featured, status=:status, published_at=:published_at
                 WHERE id=:id'
            );
            $stmt->execute([
                ':title'        => $title,
                ':slug'         => $slug,
                ':category'     => $category,
                ':summary'      => $summary,
                ':content'      => sanitizeRichHtml($content),
                ':image_url'    => $imageUrl,
                ':author_name'  => $authorName,
                ':is_featured'  => $isFeatured,
                ':status'       => $status,
                ':published_at' => $publishedAt,
                ':id'           => $id,
            ]);
            setFlash('success', 'Yangilik ma\'lumotlari yangilandi.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO news (title, slug, category, summary, content, image_url, author_id, author_name, is_featured, status, published_at)
                 VALUES (:title, :slug, :category, :summary, :content, :image_url, :author_id, :author_name, :is_featured, :status, :published_at)'
            );
            $stmt->execute([
                ':title'        => $title,
                ':slug'         => $slug,
                ':category'     => $category,
                ':summary'      => $summary,
                ':content'      => sanitizeRichHtml($content),
                ':image_url'    => $imageUrl,
                ':author_id'    => $admin['id'],
                ':author_name'  => $authorName,
                ':is_featured'  => $isFeatured,
                ':status'       => $status,
                ':published_at' => $publishedAt,
            ]);
            setFlash('success', 'Yangi yangilik muvaffaqiyatli qo\'shildi.');
        }
        redirect('admin/news.php');
    }

    $action = $id > 0 ? 'edit' : 'create';
    $editId = $id;
}

// Form Mode
if ($action === 'create' || $action === 'edit') {
    $record = [
        'id'           => 0,
        'title'        => $_POST['title'] ?? '',
        'category'     => $_POST['category'] ?? 'Maktab hayoti',
        'summary'      => $_POST['summary'] ?? '',
        'content'      => $_POST['content'] ?? '',
        'image_url'    => $_POST['image_url'] ?? '',
        'author_name'  => $_POST['author_name'] ?? $admin['full_name'],
        'published_at' => $_POST['published_at'] ?? date('Y-m-d'),
        'status'       => $_POST['status'] ?? 'published',
        'is_featured'  => isset($_POST['is_featured']) ? 1 : 0,
    ];

    if ($action === 'edit' && $editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = db()->prepare('SELECT * FROM news WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $found = $stmt->fetch();
        if (!$found) {
            setFlash('error', 'Yangilik topilmadi.');
            redirect('admin/news.php');
        }
        $record = $found;
    }
    ?>
    <div class="panel">
      <div class="panel__head">
        <h2 class="panel__title"><?= $record['id'] > 0 ? 'Yangilikni tahrirlash' : 'Yangi yangilik qo\'shish' ?></h2>
        <a href="<?= e(url('admin/news.php')) ?>" class="btn btn--sm btn--outline">&larr; Ro'yxatga qaytish</a>
      </div>
      <div class="panel__body">
        <?php if (!empty($errors)): ?>
          <div class="alert alert--error"><?= implode('<br>', array_map('e', $errors)) ?></div>
        <?php endif; ?>

        <form method="post" enctype="multipart/form-data">
          <?= csrfField() ?>
          <input type="hidden" name="form_action" value="save">
          <input type="hidden" name="id" value="<?= (int)$record['id'] ?>">

          <div class="form-grid">
            <div class="form-group form-group--full">
              <label class="form-label" for="title">Sarlavha *</label>
              <input type="text" id="title" name="title" class="form-control" value="<?= e($record['title']) ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="category">Toifa *</label>
              <input type="text" id="category" name="category" class="form-control" value="<?= e($record['category']) ?>" list="newsCats" required>
              <datalist id="newsCats">
                <option value="Maktab hayoti"><option value="Innovatsiya"><option value="Yutuqlar"><option value="Qabul"><option value="E'lon">
              </datalist>
            </div>

            <div class="form-group">
              <label class="form-label" for="published_at">Sana *</label>
              <input type="date" id="published_at" name="published_at" class="form-control" value="<?= e($record['published_at']) ?>" required>
            </div>

            <div class="form-group">
              <label class="form-label" for="author_name">Muallif</label>
              <input type="text" id="author_name" name="author_name" class="form-control" value="<?= e($record['author_name']) ?>">
            </div>

            <div class="form-group">
              <label class="form-label" for="status">Holat</label>
              <select id="status" name="status" class="form-control">
                <option value="published" <?= $record['status'] === 'published' ? 'selected' : '' ?>>Chop etilgan</option>
                <option value="draft" <?= $record['status'] === 'draft' ? 'selected' : '' ?>>Qoralama</option>
              </select>
            </div>

            <div class="form-group form-group--full">
              <label class="form-label" for="summary">Qisqa tavsif *</label>
              <textarea id="summary" name="summary" rows="2" class="form-control" required><?= e($record['summary']) ?></textarea>
            </div>

            <div class="form-group form-group--full">
              <label class="form-label" for="content">Maqola matni * (HTML: &lt;p&gt;, &lt;strong&gt;, &lt;ul&gt; qo'llab-quvvatlanadi)</label>
              <textarea id="content" name="content" rows="7" class="form-control" required><?= e($record['content']) ?></textarea>
            </div>

            <div class="form-group">
              <label class="form-label" for="image_file">Rasm yuklash (JPG, PNG, WEBP — max 5MB)</label>
              <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*" data-preview="newsPreview">
            </div>

            <div class="form-group">
              <label class="form-label" for="image_url">Yoki rasm URL manzili</label>
              <input type="text" id="image_url" name="image_url" class="form-control" value="<?= e($record['image_url']) ?>" placeholder="https://...">
            </div>

            <div class="form-group form-group--full">
              <img id="newsPreview" src="<?= e($record['image_url'] !== '' ? resolveImageUrl($record['image_url']) : '') ?>" alt="" style="max-height: 180px; border-radius: 4px; <?= $record['image_url'] === '' ? 'display:none;' : '' ?>">
            </div>

            <div class="form-group form-group--full">
              <label style="display: inline-flex; align-items: center; gap: 8px; cursor: pointer;">
                <input type="checkbox" name="is_featured" value="1" <?= (int)$record['is_featured'] === 1 ? 'checked' : '' ?>>
                <span>Muhim yangilik sifatida belgilash</span>
              </label>
            </div>
          </div>

          <div style="margin-top: 22px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn--primary">Saqlash</button>
            <a href="<?= e(url('admin/news.php')) ?>" class="btn btn--outline">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
    <?php
} else {
    // List Mode with Search, Filter, Pagination
    $q      = trim((string)($_GET['q'] ?? ''));
    $status = trim((string)($_GET['status'] ?? ''));
    $page   = max(1, (int)($_GET['page'] ?? 1));

    $where  = ['1=1'];
    $params = [];
    if ($q !== '') {
        $where[]       = '(title LIKE :q1 OR category LIKE :q2)';
        $params[':q1'] = '%' . $q . '%';
        $params[':q2'] = '%' . $q . '%';
    }
    if (in_array($status, ['published', 'draft'], true)) {
        $where[]           = 'status = :status';
        $params[':status'] = $status;
    }

    $countStmt = db()->prepare('SELECT COUNT(*) FROM news WHERE ' . implode(' AND ', $where));
    $countStmt->execute($params);
    $meta = paginateMeta((int)$countStmt->fetchColumn(), $page, ADMIN_ITEMS_PER_PAGE);

    $sql  = 'SELECT * FROM news WHERE ' . implode(' AND ', $where) . ' ORDER BY published_at DESC, id DESC LIMIT :limit OFFSET :offset';
    $stmt = db()->prepare($sql);
    foreach ($params as $k => $v) {
        $stmt->bindValue($k, $v, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', ADMIN_ITEMS_PER_PAGE, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $meta['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    ?>
    <div class="toolbar">
      <form method="get" class="toolbar__filters">
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Sarlavha bo'yicha qidirish..." style="width: 240px;">
        <select name="status" class="form-control" style="width: 170px;">
          <option value="">Barcha holatlar</option>
          <option value="published" <?= $status === 'published' ? 'selected' : '' ?>>Chop etilgan</option>
          <option value="draft" <?= $status === 'draft' ? 'selected' : '' ?>>Qoralama</option>
        </select>
        <button type="submit" class="btn btn--outline">Saralash</button>
      </form>
      <a href="<?= e(url('admin/news.php?action=create')) ?>" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Yangi yangilik</a>
    </div>

    <div class="panel">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Rasm</th>
              <th>Sarlavha</th>
              <th>Toifa</th>
              <th>Sana</th>
              <th>Holat</th>
              <th>Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="6" style="text-align: center; color: var(--muted);">Ma'lumot topilmadi</td></tr>
            <?php else: ?>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td><img src="<?= e(resolveImageUrl($row['image_url'])) ?>" alt="" class="thumb-img"></td>
                  <td>
                    <strong><?= e(truncateText($row['title'], 55)) ?></strong><br>
                    <small style="color: var(--muted);"><?= e($row['author_name']) ?></small>
                  </td>
                  <td><span class="badge"><?= e($row['category']) ?></span></td>
                  <td><?= e(formatUzDate($row['published_at'])) ?></td>
                  <td>
                    <span class="badge <?= $row['status'] === 'published' ? 'badge--success' : 'badge--warning' ?>">
                      <?= $row['status'] === 'published' ? 'Chop etilgan' : 'Qoralama' ?>
                    </span>
                  </td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <a href="<?= e(url('admin/news.php?action=edit&id=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Tahrirlash</a>
                      <form method="post" data-confirm="Ushbu yangilikni o'chirmoqchimisiz?">
                        <?= csrfField() ?>
                        <input type="hidden" name="form_action" value="delete">
                        <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                        <button type="submit" class="btn btn--sm btn--danger">O'chirish</button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
      <?= renderPagination($meta, url('admin/news.php'), ['q' => $q, 'status' => $status]) ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
