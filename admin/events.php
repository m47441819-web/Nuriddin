<?php
/**
 * Admin CRUD: Events Management
 */

declare(strict_types=1);

$adminPage  = 'events';
$adminTitle = 'Tadbirlar boshqaruvi';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$action = (string)($_GET['action'] ?? 'list');
$editId = (int)($_GET['id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    requireCsrf();
    $delId = (int)($_POST['id'] ?? 0);
    $q     = db()->prepare('SELECT image_url FROM events WHERE id = :id');
    $q->execute([':id' => $delId]);
    $item = $q->fetch();
    if ($item) {
        deleteLocalUpload($item['image_url']);
        db()->prepare('DELETE FROM events WHERE id = :id')->execute([':id' => $delId]);
        setFlash('success', 'Tadbir o\'chirildi.');
    }
    redirect('admin/events.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    requireCsrf();
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim((string)($_POST['title'] ?? ''));
    $category    = trim((string)($_POST['category'] ?? 'Akademik tadbir'));
    $description = trim((string)($_POST['description'] ?? ''));
    $eventDate   = trim((string)($_POST['event_date'] ?? date('Y-m-d')));
    $eventTime   = trim((string)($_POST['event_time'] ?? '10:00'));
    $location    = trim((string)($_POST['location'] ?? 'Maktab majlislar zali'));
    $status      = in_array($_POST['status'] ?? '', ['upcoming', 'completed', 'cancelled'], true) ? $_POST['status'] : 'upcoming';

    $existingImg = '';
    if ($id > 0) {
        $q = db()->prepare('SELECT image_url FROM events WHERE id = :id');
        $q->execute([':id' => $id]);
        $existingImg = (string)($q->fetchColumn() ?: '');
    }

    if (mb_strlen($title, 'UTF-8') < 4) {
        $errors[] = 'Tadbir nomini kiriting.';
    }
    $imageUrl = resolveAdminImageInput('image_file', 'image_url', $existingImg, 'events', $errors);
    if ($imageUrl === '') {
        $errors[] = 'Rasm yuklang yoki havola kiriting.';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE events SET title=:title, category=:category, description=:description, event_date=:event_date,
                 event_time=:event_time, location=:location, image_url=:image_url, status=:status WHERE id=:id'
            );
            $stmt->execute([
                ':title'       => $title,
                ':category'    => $category,
                ':description' => $description,
                ':event_date'  => $eventDate,
                ':event_time'  => $eventTime,
                ':location'    => $location,
                ':image_url'   => $imageUrl,
                ':status'      => $status,
                ':id'          => $id,
            ]);
            setFlash('success', 'Tadbir yangilandi.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO events (title, category, description, event_date, event_time, location, image_url, status, created_by)
                 VALUES (:title, :category, :description, :event_date, :event_time, :location, :image_url, :status, :created_by)'
            );
            $stmt->execute([
                ':title'       => $title,
                ':category'    => $category,
                ':description' => $description,
                ':event_date'  => $eventDate,
                ':event_time'  => $eventTime,
                ':location'    => $location,
                ':image_url'   => $imageUrl,
                ':status'      => $status,
                ':created_by'  => $admin['id'],
            ]);
            setFlash('success', 'Yangi tadbir qo\'shildi.');
        }
        redirect('admin/events.php');
    }

    $action = $id > 0 ? 'edit' : 'create';
    $editId = $id;
}

if ($action === 'create' || $action === 'edit') {
    $record = [
        'id'          => 0,
        'title'       => $_POST['title'] ?? '',
        'category'    => $_POST['category'] ?? 'Akademik tadbir',
        'description' => $_POST['description'] ?? '',
        'event_date'  => $_POST['event_date'] ?? date('Y-m-d'),
        'event_time'  => $_POST['event_time'] ?? '10:00 – 13:00',
        'location'    => $_POST['location'] ?? 'Maktab majlislar zali',
        'image_url'   => $_POST['image_url'] ?? '',
        'status'      => $_POST['status'] ?? 'upcoming',
    ];
    if ($action === 'edit' && $editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = db()->prepare('SELECT * FROM events WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $found = $stmt->fetch();
        if (!$found) {
            setFlash('error', 'Tadbir topilmadi.');
            redirect('admin/events.php');
        }
        $record = $found;
    }
    ?>
    <div class="panel">
      <div class="panel__head">
        <h2 class="panel__title"><?= $record['id'] > 0 ? 'Tadbirni tahrirlash' : 'Yangi tadbir qo\'shish' ?></h2>
        <a href="<?= e(url('admin/events.php')) ?>" class="btn btn--sm btn--outline">&larr; Orqaga</a>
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
              <label class="form-label" for="title">Tadbir nomi *</label>
              <input type="text" id="title" name="title" class="form-control" value="<?= e($record['title']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="category">Toifa</label>
              <input type="text" id="category" name="category" class="form-control" value="<?= e($record['category']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="status">Holat</label>
              <select id="status" name="status" class="form-control">
                <option value="upcoming" <?= $record['status'] === 'upcoming' ? 'selected' : '' ?>>Kutilmoqda</option>
                <option value="completed" <?= $record['status'] === 'completed' ? 'selected' : '' ?>>Yakunlangan</option>
                <option value="cancelled" <?= $record['status'] === 'cancelled' ? 'selected' : '' ?>>Bekor qilingan</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="event_date">Sana *</label>
              <input type="date" id="event_date" name="event_date" class="form-control" value="<?= e($record['event_date']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="event_time">Vaqt *</label>
              <input type="text" id="event_time" name="event_time" class="form-control" value="<?= e($record['event_time']) ?>" required>
            </div>
            <div class="form-group form-group--full">
              <label class="form-label" for="location">O'tkazilish joyi *</label>
              <input type="text" id="location" name="location" class="form-control" value="<?= e($record['location']) ?>" required>
            </div>
            <div class="form-group form-group--full">
              <label class="form-label" for="description">Tavsif *</label>
              <textarea id="description" name="description" rows="4" class="form-control" required><?= e($record['description']) ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label" for="image_file">Rasm yuklash</label>
              <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*" data-preview="evPreview">
            </div>
            <div class="form-group">
              <label class="form-label" for="image_url">Yoki rasm URL</label>
              <input type="text" id="image_url" name="image_url" class="form-control" value="<?= e($record['image_url']) ?>">
            </div>
            <div class="form-group form-group--full">
              <img id="evPreview" src="<?= e($record['image_url'] !== '' ? resolveImageUrl($record['image_url']) : '') ?>" alt="" style="max-height: 170px; border-radius: 4px; <?= $record['image_url'] === '' ? 'display:none;' : '' ?>">
            </div>
          </div>
          <div style="margin-top: 22px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn--primary">Saqlash</button>
            <a href="<?= e(url('admin/events.php')) ?>" class="btn btn--outline">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
    <?php
} else {
    $q      = trim((string)($_GET['q'] ?? ''));
    $status = trim((string)($_GET['status'] ?? ''));
    $page   = max(1, (int)($_GET['page'] ?? 1));

    $where  = ['1=1'];
    $params = [];
    if ($q !== '') {
        $where[]       = '(title LIKE :q1 OR location LIKE :q2)';
        $params[':q1'] = '%' . $q . '%';
        $params[':q2'] = '%' . $q . '%';
    }
    if (in_array($status, ['upcoming', 'completed', 'cancelled'], true)) {
        $where[]           = 'status = :status';
        $params[':status'] = $status;
    }

    $countStmt = db()->prepare('SELECT COUNT(*) FROM events WHERE ' . implode(' AND ', $where));
    $countStmt->execute($params);
    $meta = paginateMeta((int)$countStmt->fetchColumn(), $page, ADMIN_ITEMS_PER_PAGE);

    $stmt = db()->prepare('SELECT * FROM events WHERE ' . implode(' AND ', $where) . ' ORDER BY event_date DESC LIMIT :limit OFFSET :offset');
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
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Tadbir nomi..." style="width: 230px;">
        <select name="status" class="form-control" style="width: 170px;">
          <option value="">Barcha holatlar</option>
          <option value="upcoming" <?= $status === 'upcoming' ? 'selected' : '' ?>>Kutilmoqda</option>
          <option value="completed" <?= $status === 'completed' ? 'selected' : '' ?>>Yakunlangan</option>
          <option value="cancelled" <?= $status === 'cancelled' ? 'selected' : '' ?>>Bekor qilingan</option>
        </select>
        <button type="submit" class="btn btn--outline">Saralash</button>
      </form>
      <a href="<?= e(url('admin/events.php?action=create')) ?>" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Yangi tadbir</a>
    </div>

    <div class="panel">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Rasm</th>
              <th>Tadbir</th>
              <th>Sana va Vaqt</th>
              <th>Holat</th>
              <th>Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($rows)): ?>
              <tr><td colspan="5" style="text-align: center; color: var(--muted);">Ma'lumot topilmadi</td></tr>
            <?php else: ?>
              <?php foreach ($rows as $row): ?>
                <tr>
                  <td><img src="<?= e(resolveImageUrl($row['image_url'])) ?>" alt="" class="thumb-img"></td>
                  <td><strong><?= e($row['title']) ?></strong><br><small style="color: var(--muted);"><?= e($row['location']) ?></small></td>
                  <td><?= e(formatUzDate($row['event_date'])) ?><br><small style="color: var(--muted);"><?= e($row['event_time']) ?></small></td>
                  <td>
                    <span class="badge <?= $row['status'] === 'upcoming' ? 'badge--info' : ($row['status'] === 'completed' ? 'badge--success' : 'badge--danger') ?>">
                      <?= $row['status'] === 'upcoming' ? 'Kutilmoqda' : ($row['status'] === 'completed' ? 'Yakunlangan' : 'Bekor qilingan') ?>
                    </span>
                  </td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <a href="<?= e(url('admin/events.php?action=edit&id=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Tahrirlash</a>
                      <form method="post" data-confirm="Ushbu tadbirni o'chirmoqchimisiz?">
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
      <?= renderPagination($meta, url('admin/events.php'), ['q' => $q, 'status' => $status]) ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
