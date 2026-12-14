<?php
/**
 * Admin CRUD: Achievements Management
 */

declare(strict_types=1);

$adminPage  = 'achievements';
$adminTitle = 'Yutuqlar boshqaruvi';

require_once __DIR__ . '/includes/admin-header.php';
require_once __DIR__ . '/includes/crud-helpers.php';

$action = (string)($_GET['action'] ?? 'list');
$editId = (int)($_GET['id'] ?? 0);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'delete') {
    requireCsrf();
    $delId = (int)($_POST['id'] ?? 0);
    $q     = db()->prepare('SELECT image_url FROM achievements WHERE id = :id');
    $q->execute([':id' => $delId]);
    $item = $q->fetch();
    if ($item) {
        deleteLocalUpload($item['image_url']);
        db()->prepare('DELETE FROM achievements WHERE id = :id')->execute([':id' => $delId]);
        setFlash('success', 'Yutuq o\'chirildi.');
    }
    redirect('admin/achievements.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['form_action'] ?? '') === 'save') {
    requireCsrf();
    $id          = (int)($_POST['id'] ?? 0);
    $title       = trim((string)($_POST['title'] ?? ''));
    $studentName = trim((string)($_POST['student_name'] ?? ''));
    $grade       = trim((string)($_POST['grade'] ?? '10-sinf'));
    $category    = trim((string)($_POST['category'] ?? 'Fan olimpiadasi'));
    $awardLevel  = trim((string)($_POST['award_level'] ?? '1-o\'rin'));
    $year        = max(1995, min(2035, (int)($_POST['year'] ?? date('Y'))));
    $description = trim((string)($_POST['description'] ?? ''));
    $teacherId   = (int)($_POST['teacher_id'] ?? 0);
    $isFeatured  = isset($_POST['is_featured']) ? 1 : 0;

    $existingImg = '';
    if ($id > 0) {
        $q = db()->prepare('SELECT image_url FROM achievements WHERE id = :id');
        $q->execute([':id' => $id]);
        $existingImg = (string)($q->fetchColumn() ?: '');
    }

    if ($title === '' || $studentName === '') {
        $errors[] = 'Yutuq nomi va o\'quvchi F.I.Sh. majburiy.';
    }
    $imageUrl = resolveAdminImageInput('image_file', 'image_url', $existingImg, 'achievements', $errors);
    if ($imageUrl === '') {
        $imageUrl = 'assets/images/placeholder-school.svg';
    }

    if (empty($errors)) {
        if ($id > 0) {
            $stmt = db()->prepare(
                'UPDATE achievements SET title=:title, student_name=:student, grade=:grade, category=:category,
                 award_level=:award, year=:year, description=:description, image_url=:image_url, teacher_id=:teacher_id, is_featured=:featured WHERE id=:id'
            );
            $stmt->execute([
                ':title'       => $title,
                ':student'     => $studentName,
                ':grade'       => $grade,
                ':category'    => $category,
                ':award'       => $awardLevel,
                ':year'        => $year,
                ':description' => $description,
                ':image_url'   => $imageUrl,
                ':teacher_id'  => $teacherId > 0 ? $teacherId : null,
                ':featured'    => $isFeatured,
                ':id'          => $id,
            ]);
            setFlash('success', 'Yutuq ma\'lumotlari yangilandi.');
        } else {
            $stmt = db()->prepare(
                'INSERT INTO achievements (title, student_name, grade, category, award_level, year, description, image_url, teacher_id, is_featured)
                 VALUES (:title, :student, :grade, :category, :award, :year, :description, :image_url, :teacher_id, :featured)'
            );
            $stmt->execute([
                ':title'       => $title,
                ':student'     => $studentName,
                ':grade'       => $grade,
                ':category'    => $category,
                ':award'       => $awardLevel,
                ':year'        => $year,
                ':description' => $description,
                ':image_url'   => $imageUrl,
                ':teacher_id'  => $teacherId > 0 ? $teacherId : null,
                ':featured'    => $isFeatured,
            ]);
            setFlash('success', 'Yangi yutuq qo\'shildi.');
        }
        redirect('admin/achievements.php');
    }

    $action = $id > 0 ? 'edit' : 'create';
    $editId = $id;
}

if ($action === 'create' || $action === 'edit') {
    $record = [
        'id'           => 0,
        'title'        => $_POST['title'] ?? '',
        'student_name' => $_POST['student_name'] ?? '',
        'grade'        => $_POST['grade'] ?? '10-sinf',
        'category'     => $_POST['category'] ?? 'Fan olimpiadasi',
        'award_level'  => $_POST['award_level'] ?? '1-o\'rin',
        'year'         => $_POST['year'] ?? date('Y'),
        'description'  => $_POST['description'] ?? '',
        'image_url'    => $_POST['image_url'] ?? '',
        'teacher_id'   => $_POST['teacher_id'] ?? 0,
        'is_featured'  => isset($_POST['is_featured']) ? 1 : 1,
    ];
    if ($action === 'edit' && $editId > 0 && $_SERVER['REQUEST_METHOD'] !== 'POST') {
        $stmt = db()->prepare('SELECT * FROM achievements WHERE id = :id');
        $stmt->execute([':id' => $editId]);
        $found = $stmt->fetch();
        if (!$found) {
            setFlash('error', 'Yutuq topilmadi.');
            redirect('admin/achievements.php');
        }
        $record = $found;
    }
    $teachersList = db()->query('SELECT id, full_name, subject FROM teachers ORDER BY full_name ASC')->fetchAll();
    ?>
    <div class="panel">
      <div class="panel__head">
        <h2 class="panel__title"><?= $record['id'] > 0 ? 'Yutuqni tahrirlash' : 'Yangi yutuq qo\'shish' ?></h2>
        <a href="<?= e(url('admin/achievements.php')) ?>" class="btn btn--sm btn--outline">&larr; Orqaga</a>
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
              <label class="form-label" for="title">Musobaqa / Olimpiada nomi *</label>
              <input type="text" id="title" name="title" class="form-control" value="<?= e($record['title']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="student_name">O'quvchi F.I.Sh. *</label>
              <input type="text" id="student_name" name="student_name" class="form-control" value="<?= e($record['student_name']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="grade">Sinfi</label>
              <input type="text" id="grade" name="grade" class="form-control" value="<?= e($record['grade']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="category">Yo'nalish</label>
              <input type="text" id="category" name="category" class="form-control" value="<?= e($record['category']) ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="award_level">Mukofot / O'rin *</label>
              <input type="text" id="award_level" name="award_level" class="form-control" value="<?= e($record['award_level']) ?>" required>
            </div>
            <div class="form-group">
              <label class="form-label" for="year">Yil</label>
              <input type="number" id="year" name="year" class="form-control" value="<?= (int)$record['year'] ?>">
            </div>
            <div class="form-group">
              <label class="form-label" for="teacher_id">Tayyorlagan ustoz</label>
              <select id="teacher_id" name="teacher_id" class="form-control">
                <option value="0">— Tanlanmagan —</option>
                <?php foreach ($teachersList as $t): ?>
                  <option value="<?= (int)$t['id'] ?>" <?= (int)$record['teacher_id'] === (int)$t['id'] ? 'selected' : '' ?>>
                    <?= e($t['full_name']) ?> (<?= e($t['subject']) ?>)
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group form-group--full">
              <label class="form-label" for="description">Tavsif</label>
              <textarea id="description" name="description" rows="3" class="form-control"><?= e($record['description']) ?></textarea>
            </div>
            <div class="form-group">
              <label class="form-label" for="image_file">Sertifikat / Rasm yuklash</label>
              <input type="file" id="image_file" name="image_file" class="form-control" accept="image/*" data-preview="achPreview">
            </div>
            <div class="form-group">
              <label class="form-label" for="image_url">Yoki rasm URL</label>
              <input type="text" id="image_url" name="image_url" class="form-control" value="<?= e($record['image_url']) ?>">
            </div>
            <div class="form-group form-group--full">
              <img id="achPreview" src="<?= e($record['image_url'] !== '' ? resolveImageUrl($record['image_url']) : '') ?>" alt="" style="max-height: 160px; border-radius: 4px; <?= $record['image_url'] === '' ? 'display:none;' : '' ?>">
            </div>
          </div>
          <div style="margin-top: 22px; display: flex; gap: 10px;">
            <button type="submit" class="btn btn--primary">Saqlash</button>
            <a href="<?= e(url('admin/achievements.php')) ?>" class="btn btn--outline">Bekor qilish</a>
          </div>
        </form>
      </div>
    </div>
    <?php
} else {
    $q    = trim((string)($_GET['q'] ?? ''));
    $page = max(1, (int)($_GET['page'] ?? 1));

    $where  = ['1=1'];
    $params = [];
    if ($q !== '') {
        $where[]       = '(title LIKE :q1 OR student_name LIKE :q2)';
        $params[':q1'] = '%' . $q . '%';
        $params[':q2'] = '%' . $q . '%';
    }

    $countStmt = db()->prepare('SELECT COUNT(*) FROM achievements WHERE ' . implode(' AND ', $where));
    $countStmt->execute($params);
    $meta = paginateMeta((int)$countStmt->fetchColumn(), $page, ADMIN_ITEMS_PER_PAGE);

    $stmt = db()->prepare('SELECT * FROM achievements WHERE ' . implode(' AND ', $where) . ' ORDER BY year DESC, id DESC LIMIT :limit OFFSET :offset');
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
        <input type="search" name="q" value="<?= e($q) ?>" class="form-control" placeholder="O'quvchi yoki olimpiada..." style="width: 250px;">
        <button type="submit" class="btn btn--outline">Qidirish</button>
      </form>
      <a href="<?= e(url('admin/achievements.php?action=create')) ?>" class="btn btn--primary"><i class="fa-solid fa-plus"></i> Yangi yutuq</a>
    </div>

    <div class="panel">
      <div class="table-wrap">
        <table class="admin-table">
          <thead>
            <tr>
              <th>Rasm</th>
              <th>Yutuq</th>
              <th>O'quvchi</th>
              <th>Mukofot</th>
              <th>Yil</th>
              <th>Amallar</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($rows as $row): ?>
              <tr>
                <td><img src="<?= e(resolveImageUrl($row['image_url'])) ?>" alt="" class="thumb-img"></td>
                <td><strong><?= e($row['title']) ?></strong><br><small style="color: var(--muted);"><?= e($row['category']) ?></small></td>
                <td><?= e($row['student_name']) ?> <small style="color: var(--muted);">(<?= e($row['grade']) ?>)</small></td>
                <td><span class="badge badge--success"><?= e($row['award_level']) ?></span></td>
                <td><?= e((string)$row['year']) ?></td>
                <td>
                  <div style="display: flex; gap: 6px;">
                    <a href="<?= e(url('admin/achievements.php?action=edit&id=' . (int)$row['id'])) ?>" class="btn btn--sm btn--outline">Tahrirlash</a>
                    <form method="post" data-confirm="Ushbu yutuqni o'chirmoqchimisiz?">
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
      <?= renderPagination($meta, url('admin/achievements.php'), ['q' => $q]) ?>
    </div>
    <?php
}

require_once __DIR__ . '/includes/admin-footer.php';
