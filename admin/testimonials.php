<?php
/**
 * Admin CRUD: Testimonials Management
 */

declare(strict_types=1);

$adminPage  = 'testimonials';
$adminTitle = 'Ota-onalar va o\'quvchilar fikrlari';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$action = (string)($_GET['action'] ?? 'list');
$editId = (int)($_GET['id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    requireCsrf();
    $delId = (int)($_POST['id'] ?? 0);
    $q     = db()->prepare('SELECT avatar_url FROM testimonials WHERE id = :id');
    $q->execute([':id' => $delId]);
    $item = $q->fetch();
    if ($item) {
        deleteLocalUpload($item['avatar_url']);
        db()->prepare('DELETE FROM testimonials WHERE id = :id')->execute([':id' => $delId]);
        setFlash('success', 'Fikr o\'chirildi.');
    }
    redirect('admin/testimonials.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    requireCsrf();
    $id           = (int)($_POST['id'] ?? 0);
    $authorName   = trim((string)($_POST['author_name'] ?? ''));
    $authorRole   = trim((string)($_POST['author_role'] ?? 'Ota-ona'));
    $quote        = trim((string)($_POST['quote'] ?? ''));
    $rating       = max(1, min(5, (int)($_POST['rating'] ?? 5)));
    $status       = in_array($_POST['status'] ?? '', ['published', 'hidden'], true) ? $_POST['status'] : 'published';
    $displayOrder = (int)($_POST['display_order'] ?? 0);

    $existingAvatar = '';
    if ($id > 0) {
        $q = db()->prepare('SELECT avatar_url FROM testimonials WHERE id = :id');
        $q->execute([':id' => $id]);
        $existingAvatar = (string)($q->fetchColumn() ?: '');
    }

    if ($authorName === '' || mb_strlen($quote, 'UTF-8') < 10) {
        $errors[] = 'Muallif ismi va fikr matnini to\'liq kiriting.';
    }
    $avatarUrl = resolveAdminImageInput('avatar_file', 'avatar_url', $existingAvatar, 'testimonials', $errors);
    if ($avatarUrl === '') {
        $avatarUrl = 'assets/images/placeholder-portrait.svg';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE testimonials SET author_name=:name, author_role=:role, quote=:quote, avatar_url=:avatar, rating=:rating, status=:status, display_order=:ord WHERE id=:id'
            );
            $stmt->execute([
                ':name'   => $authorName,
                ':role'   => $authorRole,
                ':quote'  => $quote,
                ':avatar' => $avatarUrl,
                ':rating' => $rating,
                ':status' => $status,
                ':ord'    => $displayOrder,
                ':id'     => $id,
            ]);
            setFlash('success', 'Fikr yangilandi.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO testimonials (author_name, author_role, quote, avatar_url, rating, status, display_order)
                 VALUES (:name, :role, :quote, :avatar, :rating, :status, :ord)'
            );
            $stmt->execute([
                ':name'   => $authorName,
                ':role'   => $authorRole,
                ':quote'  => $quote,
                ':avatar' => $avatarUrl,
                ':rating' => $rating,
                ':status' => $status,
                ':ord'    => $displayOrder,
            ]);
            setFlash('success', 'Yangi fikr qo\'shildi.');
        }
        redirect('admin/testimonials.php');
    }
    $action = $id > 0 ? 'edit' : 'create';
    $editId = $id;
}

if ($action === 'create' || $action === 'edit') {
    $record = [
        'id'            => 0,
        'author_name'   => $_POST['author_name'] ?? '',
        'author_role'   => $_POST['author_role'] ?? 'Ota-ona',
        'quote'         => $_POST['quote'] ?? '',
        'avatar_url'    => $_POST['avatar_url'] ?? '',
        'rating'        => $_POST['rating'] ?? 5,
        'status'        => $_POST['status'] ?? 'published',
        'display_order' => $_POST['display_order'] ?? 0,
    ];
    if ($action === 'edit' && $editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = db()->prepare('SELECT * FROM testimonials WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $found = $stmt->fetch();
        if (!$found) {
            redirect('admin/testimonials.php');
        }
        $record = $found;
    }
    ?>
    <div class="panel">
      <div class="panel__head">
        <h2 class="panel__title"><?= $record['id'] > 0 ? 'Fikrni tahrirlash' : 'Yangi fikr qo\'shish' ?></h2>
        <a href="<?= e(url('admin/testimonials.php')) ?>" class="btn btn--sm btn--outline">&larr; Orqaga</a>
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
              <label class="form-label" for="author_name">Muallif F.I.Sh. *</label>
              <input type="text" id="author_name" name="author_name" class="form-control" value="<?= e($record['author_name']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="author_role">Maqomi (Ota-ona / O'quvchi)</label>
              <input type="text" id="author_role" name="author_role" class="form-control" value="<?= e($record['author_role']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="rating">Baho (1–5)</label>
              <input type="number" id="rating" name="rating" min="1" max="5" class="form-control" value="<?= (int)$record['rating'] ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="status">Holat</label>
              <select id="status" name="status" class="form-control">
                <option value="published" <?= $record['status'] === 'published' ? 'selected' : '' ?>>Chop etilgan</option>
                <option value="hidden" <?= $record['status'] === 'hidden' ? 'selected' : '' ?>>Yashirin</option>
              </select>
            </div>
            <div class="form-group form-group--full">
              <label class="form-label" for="quote">Fikr matni *</label>
              <textarea id="quote" name="quote" rows="4" class="form-control" required><?= e($record['quote']) ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label" for="avatar_file">Surat yuklash</label>
              <input type="file" id="avatar_file" name="avatar_file" class="form-control" accept="image/*" data-preview="testPreview">
            </div>
            <div class="form-group">
              <label class="form-label" for="avatar_url">Yoki rasm URL</label>
              <input type="text" id="avatar_url" name="avatar_url" class="form-control" value="<?= e($record['avatar_url']) ?>">
            </div>
            <div class="form-group form-group--full">
              <img id="testPreview" src="<?= e($record['avatar_url'] !== '' ? resolveImageUrl($record['avatar_url'], 'assets/images/placeholder-portrait.svg') : '') ?>" alt="" style="max-height: 120px; border-radius: 50%; <?= $record['avatar_url'] === '' ? 'display:none;' : '' ?>">
            </div>
          </div>
          <div style="margin-top: 22px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn--primary">Saqlash</button>
            <a href="<?= e(url('admin/testimonials.php')) ?>" class="btn btn--outline">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
    <?php
} else {
    $page  = max(1, (int)($_GET['page'] ?? 1));
    $total = (int)db()->query('SELECT COUNT(*) FROM testimonials')->fetchColumn();
    $meta  = paginateMeta($total, $page, ADMIN_ITEMS_PER_PAGE);

    $stmt = db()->prepare('SELECT * FROM testimonials ORDER BY display_order ASC, id DESC LIMIT :limit OFFSET :offset');
    $stmt->bindValue(':limit', ADMIN_ITEMS_PER_PAGE, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $meta['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows = $stmt->fetchAll();
    ?>
    <div class="toolbar">
      <div></div>
      <a href="<?= e(url('admin/testimonials.php?action=create')) ?>" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Yangi fikr</a>
    </div>

    <div class="panel">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Surat</th>
              <th>Muallif</th>
              <th>Fikr</th>
              <th>Holat</th>
              <th>Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><img src="<?= e(resolveImageUrl($row['avatar_url'], 'assets/images/placeholder-portrait.svg')) ?>" alt="" class="thumb-avatar"></td>
                <td><strong><?= e($row['author_name']) ?></strong><br><small style="color: var(--muted);"><?= e($row['author_role']) ?></small></td>
                <td><?= e(truncateText($row['quote'], 75)) ?></td>
                <td><span class="badge <?= $row['status'] === 'published' ? 'badge--success' : 'badge--warning' ?>"><?= $row['status'] === 'published' ? 'Chop etilgan' : 'Yashirin' ?></span></td>
                <td>
                  <div style="display: flex; gap: 6px;">
                    <a href="<?= e(url('admin/testimonials.php?action=edit&id=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Tahrirlash</a>
                    <form method="post" data-confirm="Ushbu fikrni o'chirmoqchimisiz?">
                      <?= csrfField() ?>
                      <input type="hidden" name="form_action" value="delete">
                      <input type="hidden" name="id" value="<?= (int)$row['id'] ?>">
                      <button type="submit" class="btn btn--sm btn--danger">O'chirish</button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <?= renderPagination($meta, url('admin/testimonials.php')) ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
