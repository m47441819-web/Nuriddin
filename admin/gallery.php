<?php
/**
 * Admin CRUD: Gallery Management
 */

declare(strict_types=1);

$adminPage  = 'gallery';
$adminTitle = 'Galereya boshqaruvi';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$action = (string)($_GET['action'] ?? 'list');
$editId = (int)($_GET['id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    requireCsrf();
    $delId = (int)($_POST['id'] ?? 0);
    $q     = db()->prepare('SELECT image_url FROM gallery WHERE id = :id');
    $q->execute([':id' => $delId]);
    $item = $q->fetch();
    if ($item) {
        deleteLocalUpload($item['image_url']);
        db()->prepare('DELETE FROM gallery WHERE id = :id')->execute([':id' => $delId]);
        setFlash('success', 'Surat galereyadan o\'chirildi.');
    }
    redirect('admin/gallery.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    requireCsrf();
    $id           = (int)($_POST['id'] ?? 0);
    $title        = trim((string)($_POST['title'] ?? ''));
    $category     = trim((string)($_POST['category'] ?? 'Maktab hayoti'));
    $caption      = trim((string)($_POST['caption'] ?? ''));
    $aspectRatio  = in_array($_POST['aspect_ratio'] ?? '', ['landscape', 'portrait', 'square'], true) ? $_POST['aspect_ratio'] : 'landscape';
    $displayOrder = (int)($_POST['display_order'] ?? 0);
    $status       = in_array($_POST['status'] ?? '', ['active', 'hidden'], true) ? $_POST['status'] : 'active';

    $existingImg = '';
    if ($id > 0) {
        $q = db()->prepare('SELECT image_url FROM gallery WHERE id = :id');
        $q->execute([':id' => $id]);
        $existingImg = (string)($q->fetchColumn() ?: '');
    }

    if (mb_strlen($title, 'UTF-8') < 2) {
        $errors[] = 'Surat sarlavhasini kiriting.';
    }
    $imageUrl = resolveAdminImageInput('image_file', 'image_url', $existingImg, 'gallery', $errors);
    if ($imageUrl === '') {
        $errors[] = 'Rasm yuklang yoki havola kiriting.';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE gallery SET title=:title, category=:category, caption=:caption, image_url=:image_url, aspect_ratio=:aspect, display_order=:ord, status=:status WHERE id=:id'
            );
            $stmt->execute([
                ':title'     => $title,
                ':category'  => $category,
                ':caption'   => $caption,
                ':image_url' => $imageUrl,
                ':aspect'    => $aspectRatio,
                ':ord'       => $displayOrder,
                ':status'    => $status,
                ':id'        => $id,
            ]);
            setFlash('success', 'Galereya elementi yangilandi.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO gallery (title, category, caption, image_url, aspect_ratio, display_order, status)
                 VALUES (:title, :category, :caption, :image_url, :aspect, :ord, :status)'
            );
            $stmt->execute([
                ':title'     => $title,
                ':category'  => $category,
                ':caption'   => $caption,
                ':image_url' => $imageUrl,
                ':aspect'    => $aspectRatio,
                ':ord'       => $displayOrder,
                ':status'    => $status,
            ]);
            setFlash('success', 'Yangi surat galereyaga qo\'shildi.');
        }
        redirect('admin/gallery.php');
    }

    $action = $id > 0 ? 'edit' : 'create';
    $editId = $id;
}

if ($action === 'create' || $action === 'edit') {
    $record = [
        'id'            => 0,
        'title'         => $_POST['title'] ?? '',
        'category'      => $_POST['category'] ?? 'Maktab hayoti',
        'caption'       => $_POST['caption'] ?? '',
        'image_url'     => $_POST['image_url'] ?? '',
        'aspect_ratio'  => $_POST['aspect_ratio'] ?? 'landscape',
        'display_order' => $_POST['display_order'] ?? 0,
        'status'        => $_POST['status'] ?? 'active',
    ];
    if ($action === 'edit' && $editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = db()->prepare('SELECT * FROM gallery WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $found = $stmt->fetch();
        if (!$found) {
            setFlash('error', 'Element topilmadi.');
            redirect('admin/gallery.php');
        }
        $record = $found;
    }
    ?>
    <div class="panel">
      <div class="panel__head">
        <h2 class="panel__title"><?= $record['id'] > 0 ? 'Suratni tahrirlash' : 'Galereyaga surat qo\'shish' ?></h2>
        <a href="<?= e(url('admin/gallery.php')) ?>" class="btn btn--sm btn--outline">&larr; Orqaga</a>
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
            <div class="form-group">
              <label class="form-label" for="title">Sarlavha *</label>
              <input type="text" id="title" name="title" class="form-control" value="<?= e($record['title']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="category">Toifa *</label>
              <input type="text" id="category" name="category" class="form-control" value="<?= e($record['category']) ?>" list="galCats" required>
              <datalist id="galCats">
                <option value="Maktab hayoti"><option value="Dars jarayonlari"><option value="Tadbirlar"><option value="Sport">
              </datalist>
            </div>
            <div class="form-group">
              <label class="form-label" for="aspect_ratio">Format</label>
              <select id="aspect_ratio" name="aspect_ratio" class="form-control">
                <option value="landscape" <?= $record['aspect_ratio'] === 'landscape' ? 'selected' : '' ?>>Gorizontal (Landscape)</option>
                <option value="portrait" <?= $record['aspect_ratio'] === 'portrait' ? 'selected' : '' ?>>Vertikal (Portrait)</option>
                <option value="square" <?= $record['aspect_ratio'] === 'square' ? 'selected' : '' ?>>Kvadrat (Square)</option>
              </select>
            </div>
            <div class="form-group">
              <label class="form-label" for="status">Holat</label>
              <select id="status" name="status" class="form-control">
                <option value="active" <?= $record['status'] === 'active' ? 'selected' : '' ?>>Ko'rinadigan</option>
                <option value="hidden" <?= $record['status'] === 'hidden' ? 'selected' : '' ?>>Yashirin</option>
              </select>
            </div>
            <div class="form-group form-group--full">
              <label class="form-label" for="caption">Izoh</label>
              <input type="text" id="caption" name="caption" class="form-control" value="<?= e($record['caption']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="image_file">Rasm yuklash</label>
              <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*" data-preview="galPreview">
            </div>
            <div class="form-group">
              <label class="form-label" for="image_url">Yoki rasm URL</label>
              <input type="text" id="image_url" name="image_url" class="form-control" value="<?= e($record['image_url']) ?>">
            </div>
            <div class="form-group form-group--full">
              <img id="galPreview" src="<?= e($record['image_url'] !== '' ? resolveImageUrl($record['image_url']) : '') ?>" alt="" style="max-height: 180px; border-radius: 4px; <?= $record['image_url'] === '' ? 'display:none;' : '' ?>">
            </div>
          </div>
          <div style="margin-top: 22px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn--primary">Saqlash</button>
            <a href="<?= e(url('admin/gallery.php')) ?>" class="btn btn--outline">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
    <?php
} else {
    $category = trim((string)($_GET['category'] ?? ''));
    $page     = max(1, (int)($_GET['page'] ?? 1));

    $where  = ['1=1'];
    $params = [];
    if ($category !== '') {
        $where[]             = 'category = :category';
        $params[':category'] = $category;
    }

    $countStmt = db()->prepare('SELECT COUNT(*) FROM gallery WHERE ' . implode(' AND ', $where));
    $countStmt->execute($params);
    $meta = paginateMeta((int)$countStmt->fetchColumn(), $page, ADMIN_ITEMS_PER_PAGE);

    $stmt = db()->prepare('SELECT * FROM gallery WHERE ' . implode(' AND ', $where) . ' ORDER BY display_order ASC, id DESC LIMIT :limit OFFSET :offset');
    foreach ($params as $k => $v) {
        $stmt->bindValue($k, $v, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', ADMIN_ITEMS_PER_PAGE, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $meta['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    $cats = db()->query('SELECT DISTINCT category FROM gallery ORDER BY category ASC')->fetchAll(PDO::FETCH_COLUMN);
    ?>
    <div class="toolbar">
      <form method="get" class="toolbar__filters">
        <select name="category" class="form-control" style="width: 210px;">
          <option value="">Barcha toifalar</option>
          <?php foreach ($cats as $c): ?>
            <option value="<?= e($c) ?>" <?= $category === $c ? 'selected' : '' ?>><?= e($c) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn--outline">Saralash</button>
      </form>
      <a href="<?= e(url('admin/gallery.php?action=create')) ?>" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Surat qo'shish</a>
    </div>

    <div class="panel">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Surat</th>
              <th>Sarlavha</th>
              <th>Toifa</th>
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
                  <td><strong><?= e($row['title']) ?></strong><br><small style="color: var(--muted);"><?= e(truncateText((string)$row['caption'], 60)) ?></small></td>
                  <td><span class="badge"><?= e($row['category']) ?></span></td>
                  <td><span class="badge <?= $row['status'] === 'active' ? 'badge--success' : 'badge--warning' ?>"><?= $row['status'] === 'active' ? 'Faol' : 'Yashirin' ?></span></td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <a href="<?= e(url('admin/gallery.php?action=edit&id=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Tahrirlash</a>
                      <form method="post" data-confirm="Ushbu suratni o'chirmoqchimisiz?">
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
      <?= renderPagination($meta, url('admin/gallery.php'), ['category' => $category]) ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
