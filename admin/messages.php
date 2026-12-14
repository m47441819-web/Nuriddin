<?php
/**
 * Admin: Contact Messages Management
 */

declare(strict_types=1);

$adminPage  = 'messages';
$adminTitle = 'Kelib tushgan murojaatlar';

require_once __DIR__ . '/includes/admin-header.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    requireCsrf();
    $action = (string)($_POST['form_action'] ?? '');
    $msgId  = (int)($_POST['id'] ?? 0);

    if ($action === 'status' && $msgId > 0) {
        $newStatus = in_array($_POST['status'] ?? '', ['new', 'read', 'replied'], true) ? $_POST['status'] : 'read';
        db()->prepare('UPDATE contact_messages SET status = :status WHERE id = :id')->execute([
            ':status' => $newStatus,
            ':id'     => $msgId,
        ]);
        setFlash('success', 'Murojaat holati yangilandi.');
    } elseif ($action === 'delete' && $msgId > 0) {
        db()->prepare('DELETE FROM contact_messages WHERE id = :id')->execute([':id' => $msgId]);
        setFlash('success', 'Murojaat o\'chirildi.');
    }
    redirect('admin/messages.php');
}

$viewId = (int)($_GET['view'] ?? 0);
if ($viewId > 0) {
    $stmt = db()->prepare('SELECT * FROM contact_messages WHERE id = :id');
    $stmt->execute([':id' => $viewId]);
    $msg = $stmt->fetch();
    if ($msg) {
        if ($msg['status'] === 'new') {
            db()->prepare('UPDATE contact_messages SET status = "read" WHERE id = :id')->execute([':id' => $viewId]);
            $msg['status'] = 'read';
        }
        ?>
        <div class="panel">
          <div class="panel__head">
            <h2 class="panel__title">Murojaat tafsiloti #<?= (int)$msg['id'] ?></h2>
            <a href="<?= e(url('admin/messages.php')) ?>" class="btn btn--sm btn--outline">&larr; Ro'yxatga qaytish</a>
          </div>
          <div class="panel__body">
            <p><strong>Yuboruvchi:</strong> <?= e($msg['full_name']) ?></p>
            <p><strong>Telefon:</strong> <?= e($msg['phone']) ?></p>
            <p><strong>Email:</strong> <?= e($msg['email']) ?></p>
            <p><strong>Mavzu:</strong> <?= e($msg['subject']) ?></p>
            <p><strong>Sana:</strong> <?= e($msg['created_at']) ?></p>
            <hr style="border: 0; border-top: 1px solid var(--border); margin: 18px 0;">
            <p style="white-space: pre-line; line-height: 1.75;"><?= e($msg['message']) ?></p>

            <form method="post" style="margin-top: 24px; display: flex; gap: 10px; align-items: center;">
              <?= csrfField() ?>
              <input type="hidden" name="form_action" value="status">
              <input type="hidden" name="id" value="<?= (int)$msg['id'] ?>">
              <select name="status" class="form-control" style="width: 200px;">
                <option value="new" <?= $msg['status'] === 'new' ? 'selected' : '' ?>>Yangi</option>
                <option value="read" <?= $msg['status'] === 'read' ? 'selected' : '' ?>>O'qilgan</option>
                <option value="replied" <?= $msg['status'] === 'replied' ? 'selected' : '' ?>>Javob berilgan</option>
              </select>
              <button type="submit" class="btn btn--primary">Holatni saqlash</button>
            </form>
          </div>
        </div>
        <?php
    }
}

$q      = trim((string)($_GET['q'] ?? ''));
$status = trim((string)($_GET['status'] ?? ''));
$page   = max(1, (int)($_GET['page'] ?? 1));

$where  = ['1=1'];
$params = [];
if ($q !== '') {
    $where[]       = '(full_name LIKE :q1 OR subject LIKE :q2 OR email LIKE :q3)';
    $params[':q1'] = '%' . $q . '%';
    $params[':q2'] = '%' . $q . '%';
    $params[':q3'] = '%' . $q . '%';
}
if (in_array($status, ['new', 'read', 'replied'], true)) {
    $where[]           = 'status = :status';
    $params[':status'] = $status;
}

$countStmt = db()->prepare('SELECT COUNT(*) FROM contact_messages WHERE ' . implode(' AND ', $where));
$countStmt->execute($params);
$meta = paginateMeta((int)$countStmt->fetchColumn(), $page, ADMIN_ITEMS_PER_PAGE);

$stmt = db()->prepare('SELECT * FROM contact_messages WHERE ' . implode(' AND ', $where) . ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset');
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
    <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Ism, mavzu yoki email..." style="width: 240px;">
    <select name="status" class="form-control" style="width: 180px;">
      <option value="">Barcha holatlar</option>
      <option value="new" <?= $status === 'new' ? 'selected' : '' ?>>Yangi</option>
      <option value="read" <?= $status === 'read' ? 'selected' : '' ?>>O'qilgan</option>
      <option value="replied" <?= $status === 'replied' ? 'selected' : '' ?>>Javob berilgan</option>
    </select>
    <button type="submit" class="btn btn--outline">Saralash</button>
  </form>
</div>

<div class="panel">
  <div class="table-wrap">
    <table class="admin-table">
      <thead>
        <tr>
          <th>Yuboruvchi</th>
          <th>Aloqa</th>
          <th>Mavzu</th>
          <th>Holat</th>
          <th>Sana</th>
          <th>Amallar</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($rows)): ?>
          <tr><td colspan="6" style="text-align: center; color: var(--muted);">Murojaatlar topilmadi</td></tr>
        <?php else: ?>
          <?php foreach ($rows as $row): ?>
            <tr>
              <td><strong><?= e($row['full_name']) ?></strong></td>
              <td><?= e($row['phone']) ?><br><small style="color: var(--muted);"><?= e($row['email']) ?></small></td>
              <td><?= e(truncateText($row['subject'], 48)) ?></td>
              <td>
                <?php if ($row['status'] === 'new'): ?>
                  <span class="badge badge--warning">Yangi</span>
                <?php elseif ($row['status'] === 'replied'): ?>
                  <span class="badge badge--success">Javob berilgan</span>
                <?php else: ?>
                  <span class="badge badge--info">O'qilgan</span>
                <?php endif; ?>
              </td>
              <td><small><?= e(date('d.m.Y H:i', strtotime($row['created_at']))) ?></small></td>
              <td>
                <div style="display: flex; gap: 6px;">
                  <a href="<?= e(url('admin/messages.php?view=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Ko'rish</a>
                  <form method="post" data-confirm="Ushbu murojaatni o'chirmoqchimisiz?">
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
  <?= renderPagination($meta, url('admin/messages.php'), ['q' => $q, 'status' => $status]) ?>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
