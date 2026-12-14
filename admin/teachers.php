<?php
/**
 * Admin CRUD: Teachers Management
 */

declare(strict_types=1);

$adminPage  = 'teachers';
$adminTitle = 'O\'qituvchilar boshqaruvi';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$action = (string)($_GET['action'] ?? 'list');
$editId = (int)($_GET['id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    requireCsrf();
    $delId = (int)($_POST['id'] ?? 0);
    $row   = db()->prepare('SELECT photo_url FROM teachers WHERE id = :id');
    $row->execute([':id' => $delId]);
    $item = $row->fetch();
    if ($item) {
        deleteLocalUpload($item['photo_url']);
        db()->prepare('DELETE FROM teachers WHERE id = :id')->execute([':id' => $delId]);
        setFlash('success', 'O\'qituvchi ma\'lumoti o\'chirildi.');
    }
    redirect('admin/teachers.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    requireCsrf();
    $id            = (int)($_POST['id'] ?? 0);
    $fullName      = trim((string)($_POST['full_name'] ?? ''));
    $subject       = trim((string)($_POST['subject'] ?? ''));
    $position      = trim((string)($_POST['position'] ?? ''));
    $department    = trim((string)($_POST['department'] ?? 'Aniq fanlar'));
    $experience    = max(0, min(60, (int)($_POST['experience_years'] ?? 5)));
    $qualification = trim((string)($_POST['qualification'] ?? 'Oliy toifali o\'qituvchi'));
    $bio           = trim((string)($_POST['bio'] ?? ''));
    $email         = trim((string)($_POST['email'] ?? ''));
    $phone         = trim((string)($_POST['phone'] ?? ''));
    $displayOrder  = (int)($_POST['display_order'] ?? 0);
    $status        = in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active';
    $isFeatured    = isset($_POST['is_featured']) ? 1 : 0;

    $existingPhoto = '';
    if ($id > 0) {
        $q = db()->prepare('SELECT photo_url FROM teachers WHERE id = :id');
        $q->execute([':id' => $id]);
        $existingPhoto = (string)($q->fetchColumn() ?: '');
    }

    if (mb_strlen($fullName, 'UTF-8') < 3) {
        $errors[] = 'F.I.Sh. kamida 3 ta belgidan iborat bo\'lishi kerak.';
    }
    if ($subject === '' || $position === '') {
        $errors[] = 'Fan va lavozim maydonlarini to\'ldiring.';
    }

    $photoUrl = resolveAdminImageInput('photo_file', 'photo_url', $existingPhoto, 'teachers', $errors);
    if ($photoUrl === '') {
        $photoUrl = 'assets/images/placeholder-portrait.svg';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE teachers SET full_name=:full_name, subject=:subject, position=:position, department=:department,
                 experience_years=:experience, qualification=:qualification, bio=:bio, email=:email, phone=:phone,
                 photo_url=:photo_url, is_featured=:is_featured, display_order=:display_order, status=:status WHERE id=:id'
            );
            $stmt->execute([
                ':full_name'     => $fullName,
                ':subject'       => $subject,
                ':position'      => $position,
                ':department'    => $department,
                ':experience'    => $experience,
                ':qualification' => $qualification,
                ':bio'           => $bio,
                ':email'         => $email ?: null,
                ':phone'         => $phone ?: null,
                ':photo_url'     => $photoUrl,
                ':is_featured'   => $isFeatured,
                ':display_order' => $displayOrder,
                ':status'        => $status,
                ':id'            => $id,
            ]);
            setFlash('success', 'O\'qituvchi ma\'lumotlari yangilandi.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO teachers (full_name, subject, position, department, experience_years, qualification, bio, email, phone, photo_url, is_featured, display_order, status)
                 VALUES (:full_name, :subject, :position, :department, :experience, :qualification, :bio, :email, :phone, :photo_url, :is_featured, :display_order, :status)'
            );
            $stmt->execute([
                ':full_name'     => $fullName,
                ':subject'       => $subject,
                ':position'      => $position,
                ':department'    => $department,
                ':experience'    => $experience,
                ':qualification' => $qualification,
                ':bio'           => $bio,
                ':email'         => $email ?: null,
                ':phone'         => $phone ?: null,
                ':photo_url'     => $photoUrl,
                ':is_featured'   => $isFeatured,
                ':display_order' => $displayOrder,
                ':status'        => $status,
            ]);
            setFlash('success', 'Yangi o\'qituvchi qo\'shildi.');
        }
        redirect('admin/teachers.php');
    }

    $action = $id > 0 ? 'edit' : 'create';
    $editId = $id;
}

if ($action === 'create' || $action === 'edit') {
    $record = [
        'id'               => 0,
        'full_name'        => $_POST['full_name'] ?? '',
        'subject'          => $_POST['subject'] ?? '',
        'position'         => $_POST['position'] ?? '',
        'department'       => $_POST['department'] ?? 'Aniq fanlar',
        'experience_years' => $_POST['experience_years'] ?? 5,
        'qualification'    => $_POST['qualification'] ?? 'Oliy toifali o\'qituvchi',
        'bio'              => $_POST['bio'] ?? '',
        'email'            => $_POST['email'] ?? '',
        'phone'            => $_POST['phone'] ?? '',
        'photo_url'        => $_POST['photo_url'] ?? '',
        'display_order'    => $_POST['display_order'] ?? 0,
        'status'           => $_POST['status'] ?? 'active',
        'is_featured'      => isset($_POST['is_featured']) ? 1 : 1,
    ];

    if ($action === 'edit' && $editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = db()->prepare('SELECT * FROM teachers WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $found = $stmt->fetch();
        if (!$found) {
            setFlash('error', 'O\'qituvchi topilmadi.');
            redirect('admin/teachers.php');
        }
        $record = $found;
    }
    ?>
    <div class="panel">
      <div class="panel__head">
        <h2 class="panel__title"><?= $record['id'] > 0 ? 'O\'qituvchini tahrirlash' : 'Yangi o\'qituvchi qo\'shish' ?></h2>
        <a href="<?= e(url('admin/teachers.php')) ?>" class="btn btn--sm btn--outline">&larr; Ro'yxatga qaytish</a>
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
              <label class="form-label" for="full_name">F.I.Sh. *</label>
              <input type="text" id="full_name" name="full_name" class="form-control" value="<?= e($record['full_name']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="subject">Fan *</label>
              <input type="text" id="subject" name="subject" class="form-control" value="<?= e($record['subject']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="position">Lavozimi *</label>
              <input type="text" id="position" name="position" class="form-control" value="<?= e($record['position']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="department">Kafedra</label>
              <input type="text" id="department" name="department" class="form-control" value="<?= e($record['department']) ?>" list="deptList">
              <datalist id="deptList">
                <option value="Aniq fanlar"><option value="Xorijiy tillar"><option value="Raqamli texnologiyalar"><option value="Gumanitar fanlar"><option value="Tabiiy fanlar"><option value="Boshlang'ich ta'lim">
              </datalist>
            </div>
            <div class="form-group">
              <label class="form-label" for="qualification">Toifa / Unvon</label>
              <input type="text" id="qualification" name="qualification" class="form-control" value="<?= e($record['qualification']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="experience_years">Tajriba (yil)</label>
              <input type="number" id="experience_years" name="experience_years" class="form-control" value="<?= (int)$record['experience_years'] ?>" min="0" max="60">
            </div>
            <div class="form-group">
              <label class="form-label" for="email">Email</label>
              <input type="email" id="email" name="email" class="form-control" value="<?= e($record['email']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="phone">Telefon</label>
              <input type="text" id="phone" name="phone" class="form-control" value="<?= e($record['phone']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="display_order">Tartib raqami</label>
              <input type="number" id="display_order" name="display_order" class="form-control" value="<?= (int)$record['display_order'] ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="status">Holat</label>
              <select id="status" name="status" class="form-control">
                <option value="active" <?= $record['status'] === 'active' ? 'selected' : '' ?>>Faol</option>
                <option value="inactive" <?= $record['status'] === 'inactive' ? 'selected' : '' ?>>Nofaol</option>
              </select>
            </div>
            <div class="form-group form-group--full">
              <label class="form-label" for="bio">Qisqa biografiya</label>
              <textarea id="bio" name="bio" rows="3" class="form-control"><?= e($record['bio']) ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label" for="photo_file">Portret yuklash</label>
              <input type="file" id="photo_file" name="photo_file" class="form-control" accept="image/*" data-preview="teacherPreview">
            </div>
            <div class="form-group">
              <label class="form-label" for="photo_url">Yoki rasm URL</label>
              <input type="text" id="photo_url" name="photo_url" class="form-control" value="<?= e($record['photo_url']) ?>" placeholder="https://...">
            </div>
            <div class="form-group form-group--full">
              <img id="teacherPreview" src="<?= e($record['photo_url'] !== '' ? resolveImageUrl($record['photo_url'], 'assets/images/placeholder-portrait.svg') : '') ?>" alt="" style="max-height: 150px; border-radius: 4px; <?= $record['photo_url'] === '' ? 'display:none;' : '' ?>">
            </div>
            <div class="form-group form-group--full">
              <label style="display: inline-flex; align-items: center; gap: 8px;">
                <input type="checkbox" name="is_featured" value="1" <?= (int)$record['is_featured'] === 1 ? 'checked' : '' ?>>
                <span>Bosh sahifada ko'rsatish</span>
              </label>
            </div>
          </div>

          <div style="margin-top: 22px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn--primary">Saqlash</button>
            <a href="<?= e(url('admin/teachers.php')) ?>" class="btn btn--outline">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
    <?php
} else {
    $q          = trim((string)($_GET['q'] ?? ''));
    $department = trim((string)($_GET['department'] ?? ''));
    $page       = max(1, (int)($_GET['page'] ?? 1));

    $where  = ['1=1'];
    $params = [];
    if ($q !== '') {
        $where[]       = '(full_name LIKE :q1 OR subject LIKE :q2 OR position LIKE :q3)';
        $params[':q1'] = '%' . $q . '%';
        $params[':q2'] = '%' . $q . '%';
        $params[':q3'] = '%' . $q . '%';
    }
    if ($department !== '') {
        $where[]               = 'department = :department';
        $params[':department'] = $department;
    }

    $countStmt = db()->prepare('SELECT COUNT(*) FROM teachers WHERE ' . implode(' AND ', $where));
    $countStmt->execute($params);
    $meta = paginateMeta((int)$countStmt->fetchColumn(), $page, ADMIN_ITEMS_PER_PAGE);

    $stmt = db()->prepare('SELECT * FROM teachers WHERE ' . implode(' AND ', $where) . ' ORDER BY display_order ASC, id DESC LIMIT :limit OFFSET :offset');
    foreach ($params as $k => $v) {
        $stmt->bindValue($k, $v, PDO::PARAM_STR);
    }
    $stmt->bindValue(':limit', ADMIN_ITEMS_PER_PAGE, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $meta['offset'], PDO::PARAM_INT);
    $stmt->execute();
    $rows  = $stmt->fetchAll();
    $depts = db()->query('SELECT DISTINCT department FROM teachers ORDER BY department ASC')->fetchAll(PDO::FETCH_COLUMN);
    ?>
    <div class="toolbar">
      <form method="get" class="toolbar__filters">
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="Ism yoki fan..." style="width: 230px;">
        <select name="department" class="form-control" style="width: 190px;">
          <option value="">Barcha kafedralar</option>
          <?php foreach ($depts as $d): ?>
            <option value="<?= e($d) ?>" <?= $department === $d ? 'selected' : '' ?>><?= e($d) ?></option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="btn btn--outline">Saralash</button>
      </form>
      <a href="<?= e(url('admin/teachers.php?action=create')) ?>" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Yangi o'qituvchi</a>
    </div>

    <div class="panel">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Surat</th>
              <th>F.I.Sh.</th>
              <th>Fan va Kafedra</th>
              <th>Tajriba</th>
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
                  <td><img src="<?= e(resolveImageUrl($row['photo_url'], 'assets/images/placeholder-portrait.svg')) ?>" alt="" class="thumb-avatar"></td>
                  <td><strong><?= e($row['full_name']) ?></strong><br><small style="color: var(--muted);"><?= e($row['position']) ?></small></td>
                  <td><?= e($row['subject']) ?><br><small style="color: var(--muted);"><?= e($row['department']) ?></small></td>
                  <td><?= (int)$row['experience_years'] ?> yil</td>
                  <td><span class="badge <?= $row['status'] === 'active' ? 'badge--success' : 'badge--warning' ?>"><?= $row['status'] === 'active' ? 'Faol' : 'Nofaol' ?></span></td>
                  <td>
                    <div style="display: flex; gap: 6px;">
                      <a href="<?= e(url('admin/teachers.php?action=edit&id=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Tahrirlash</a>
                      <form method="post" data-confirm="Ushbu o'qituvchini o'chirmoqchimisiz?">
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
      <?= renderPagination($meta, url('admin/teachers.php'), ['q' => $q, 'department' => $department]) ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
