<?php
/**
 * Admin Dashboard Overview
 */

declare(strict_types=1);

$adminPage  = 'dashboard';
$adminTitle = 'Boshqaruv paneli';

require_once __DIR__ . '/includes/admin-header.php';

$counts = [
    'news'         => (int)db()->query('SELECT COUNT(*) FROM news')->fetchColumn(),
    'teachers'     => (int)db()->query('SELECT COUNT(*) FROM teachers')->fetchColumn(),
    'events'       => (int)db()->query('SELECT COUNT(*) FROM events')->fetchColumn(),
    'gallery'      => (int)db()->query('SELECT COUNT(*) FROM gallery')->fetchColumn(),
    'achievements' => (int)db()->query('SELECT COUNT(*) FROM achievements')->fetchColumn(),
    'testimonials' => (int)db()->query('SELECT COUNT(*) FROM testimonials')->fetchColumn(),
    'messages_new' => (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE status = "new"')->fetchColumn(),
    'messages_all' => (int)db()->query('SELECT COUNT(*) FROM contact_messages')->fetchColumn(),
];

$recentMessages = db()->query('SELECT * FROM contact_messages ORDER BY created_at DESC LIMIT 5')->fetchAll();
$recentNews     = db()->query('SELECT id, title, category, status, published_at, views_count FROM news ORDER BY id DESC LIMIT 5')->fetchAll();
?>

<div class="stats-cards">
  <div class="kpi-card">
    <div>
      <div class="kpi-card__label">Yangiliklar</div>
      <div class="kpi-card__value"><?= $counts['news'] ?></div>
    </div>
    <div class="kpi-card__icon"><i class="fa-solid fa-newspaper"></i></div>
  </div>
  <div class="kpi-card">
    <div>
      <div class="kpi-card__label">O'qituvchilar</div>
      <div class="kpi-card__value"><?= $counts['teachers'] ?></div>
    </div>
    <div class="kpi-card__icon"><i class="fa-solid fa-chalkboard-user"></i></div>
  </div>
  <div class="kpi-card">
    <div>
      <div class="kpi-card__label">Tadbirlar va Galereya</div>
      <div class="kpi-card__value"><?= $counts['events'] + $counts['gallery'] ?></div>
    </div>
    <div class="kpi-card__icon"><i class="fa-solid fa-calendar-check"></i></div>
  </div>
  <div class="kpi-card">
    <div>
      <div class="kpi-card__label">Yangi murojaatlar</div>
      <div class="kpi-card__value"><?= $counts['messages_new'] ?> <span style="font-size: 0.9rem; color: var(--muted); font-family: inherit;">/ <?= $counts['messages_all'] ?></span></div>
    </div>
    <div class="kpi-card__icon" style="background: rgba(233, 185, 110, 0.22); color: #8A5D14;"><i class="fa-solid fa-envelope"></i></div>
  </div>
</div>

<div class="dashboard-split">
  <section class="panel">
    <div class="panel__head">
      <h2 class="panel__title">So'nggi murojaatlar</h2>
      <a href="<?= e(url('admin/messages.php')) ?>" class="btn btn--sm btn--outline">Barchasi</a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Yuboruvchi</th>
            <th>Mavzu</th>
            <th>Holat</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($recentMessages)): ?>
            <tr><td colspan="3" style="text-align: center; color: var(--muted);">Murojaatlar yo'q</td></tr>
          <?php else: ?>
            <?php foreach ($recentMessages as $m): ?>
              <tr>
                <td>
                  <strong><?= e($m['full_name']) ?></strong><br>
                  <small style="color: var(--muted);"><?= e($m['phone']) ?></small>
                </td>
                <td><?= e(truncateText($m['subject'], 38)) ?></td>
                <td>
                  <?php if ($m['status'] === 'new'): ?>
                    <span class="badge badge--warning">Yangi</span>
                  <?php elseif ($m['status'] === 'replied'): ?>
                    <span class="badge badge--success">Javob berilgan</span>
                  <?php else: ?>
                    <span class="badge badge--info">O'qilgan</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </section>

  <section class="panel">
    <div class="panel__head">
      <h2 class="panel__title">So'nggi yangiliklar</h2>
      <a href="<?= e(url('admin/news.php?action=create')) ?>" class="btn btn--sm btn--primary">+ Yangilik qo'shish</a>
    </div>
    <div class="table-wrap">
      <table class="admin-table">
        <thead>
          <tr>
            <th>Sarlavha</th>
            <th>Toifa</th>
            <th>Holat</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($recentNews as $n): ?>
            <tr>
              <td>
                <strong><?= e(truncateText($n['title'], 44)) ?></strong><br>
                <small style="color: var(--muted);"><?= e(formatUzDate($n['published_at'])) ?> • <?= (int)$n['views_count'] ?> ko'rish</small>
              </td>
              <td><span class="badge"><?= e($n['category']) ?></span></td>
              <td>
                <span class="badge <?= $n['status'] === 'published' ? 'badge--success' : 'badge--warning' ?>">
                  <?= $n['status'] === 'published' ? 'Chop etilgan' : 'Qoralama' ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </section>
</div>

<?php require_once __DIR__ . '/includes/admin-footer.php'; ?>
