<?php
/**
 * Teachers Directory Page — O'qituvchilar
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage = 'teachers';
$pageTitle   = 'O\'qituvchilar';

$department  = trim((string)($_GET['department'] ?? ''));
$search      = trim((string)($_GET['q'] ?? ''));
$departments = SchoolRepository::getTeacherDepartments();
$teachers    = SchoolRepository::getTeachers(60, 0, $department, $search);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>O'qituvchilar</span>
    </nav>
    <span class="eyebrow eyebrow--light">Pedagogik tarkib</span>
    <h1 class="section-title section-title--light">Maktabimiz ustozlari va kafedralari</h1>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <div class="section-header" style="margin-bottom: 32px;">
      <div class="filter-bar" style="margin-bottom: 0;">
        <a href="<?= e(url('teachers.php')) ?>" class="filter-btn <?= $department === '' ? 'is-active' : '' ?>">Barchasi</a>
        <?php foreach ($departments as $dept): ?>
          <a href="<?= e(url('teachers.php?department=' . urlencode($dept))) ?>" class="filter-btn <?= $department === $dept ? 'is-active' : '' ?>">
            <?= e($dept) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form action="<?= e(url('teachers.php')) ?>" method="get" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <?php if ($department !== ''): ?>
          <input type="hidden" name="department" value="<?= e($department) ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Ism yoki fan bo'yicha qidirish..." style="width: 250px; background: var(--white);">
        <button type="submit" class="btn btn--navy" style="padding: 11px 18px;">Qidirish</button>
      </form>
    </div>

    <?php if (empty($teachers)): ?>
      <div class="contact-form-card" style="text-align: center; padding: 52px 24px;">
        <h3 style="margin: 0 0 8px;">Ustoz topilmadi</h3>
        <p style="margin: 0 0 18px; color: var(--muted);">Qidiruv shartini o'zgartirib qayta urinib ko'ring.</p>
        <a href="<?= e(url('teachers.php')) ?>" class="btn btn--outline-dark">Barcha o'qituvchilar</a>
      </div>
    <?php else: ?>
      <div class="teachers-grid">
        <?php foreach ($teachers as $teacher): ?>
          <article class="teacher-card reveal-up">
            <div class="teacher-card__media">
              <img src="<?= e(resolveImageUrl($teacher['photo_url'], 'assets/images/placeholder-portrait.svg')) ?>" alt="<?= e($teacher['full_name']) ?>" loading="lazy" data-fallback="portrait">
            </div>
            <div class="teacher-card__body">
              <div class="teacher-card__subject"><?= e($teacher['subject']) ?> • <?= e($teacher['department']) ?></div>
              <h2 class="teacher-card__name"><?= e($teacher['full_name']) ?></h2>
              <p class="teacher-card__position"><?= e($teacher['position']) ?></p>
              <?php if (!empty($teacher['bio'])): ?>
                <p style="margin: 12px 0 0; font-size: 0.88rem; color: var(--text-body);"><?= e($teacher['bio']) ?></p>
              <?php endif; ?>
              <div class="teacher-card__foot">
                <span><?= e($teacher['qualification']) ?></span>
                <span><?= (int)$teacher['experience_years'] ?> yil</span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
