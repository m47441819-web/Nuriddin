<?php
/**
 * Students & Achievements Page — O'quvchilar
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage  = 'students';
$pageTitle    = 'O\'quvchilar va Yutuqlar';

$category     = trim((string)($_GET['category'] ?? ''));
$categories   = SchoolRepository::getAchievementCategories();
$achievements = SchoolRepository::getAchievements(30, $category);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>O'quvchilar</span>
    </nav>
    <span class="eyebrow eyebrow--light">Iqtidor, intilish va natija</span>
    <h1 class="section-title section-title--light">O'quvchilar hayoti, to'garaklar va yutuqlar</h1>
  </div>
</section>

<section class="section section--navy" style="padding-block: 68px;">
  <div class="container">
    <div class="education-grid">
      <article class="edu-card reveal-up">
        <div>
          <div class="edu-card__icon"><i class="fa-solid fa-laptop-code"></i></div>
          <h2 class="edu-card__title">IT va Robototexnika</h2>
          <p class="edu-card__desc">Python, web-dasturlash, algoritmlar va Arduino muhandisligi bo'yicha haftalik amaliy mashg'ulotlar.</p>
        </div>
        <div class="edu-card__meta">7–11-sinflar • STEM markazi</div>
      </article>
      <article class="edu-card reveal-up">
        <div>
          <div class="edu-card__icon"><i class="fa-solid fa-language"></i></div>
          <h2 class="edu-card__title">Debat va IELTS klubi</h2>
          <p class="edu-card__desc">Ingliz tilida erkin so'zlashuv, akademik yozuv va xalqaro til imtihonlariga tizimli tayyorgarlik.</p>
        </div>
        <div class="edu-card__meta">8–11-sinflar • Xorijiy tillar</div>
      </article>
      <article class="edu-card reveal-up">
        <div>
          <div class="edu-card__icon"><i class="fa-solid fa-chess-board"></i></div>
          <h2 class="edu-card__title">Sport va Shashka akademiyasi</h2>
          <p class="edu-card__desc">Intellektual shashka, basketbol, voleybol va yengil atletika seksiyalari orqali jismoniy chiniqish.</p>
        </div>
        <div class="edu-card__meta">1–11-sinflar • Sport majmuasi</div>
      </article>
    </div>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Olimpiada va tanlovlar</span>
        <h2 class="section-title">Faxrli yutuqlarimiz</h2>
      </div>
    </div>

    <div class="filter-bar">
      <a href="<?= e(url('students.php')) ?>" class="filter-btn <?= $category === '' ? 'is-active' : '' ?>">Barchasi</a>
      <?php foreach ($categories as $cat): ?>
        <a href="<?= e(url('students.php?category=' . urlencode($cat))) ?>" class="filter-btn <?= $category === $cat ? 'is-active' : '' ?>"><?= e($cat) ?></a>
      <?php endforeach; ?>
    </div>

    <div class="achievements-grid">
      <?php foreach ($achievements as $ach): ?>
        <article class="achievement-card reveal-up">
          <div class="achievement-card__media">
            <img src="<?= e(resolveImageUrl($ach['image_url'])) ?>" alt="<?= e($ach['title']) ?>" loading="lazy" data-fallback="school">
          </div>
          <div class="achievement-card__body">
            <span class="achievement-card__award"><i class="fa-solid fa-trophy"></i> <?= e($ach['award_level']) ?></span>
            <h3 class="achievement-card__title"><?= e($ach['title']) ?></h3>
            <div class="achievement-card__student">
              <?= e($ach['student_name']) ?> • <?= e($ach['grade']) ?> • <?= e((string)$ach['year']) ?>
            </div>
            <p class="achievement-card__desc"><?= e($ach['description']) ?></p>
            <?php if (!empty($ach['teacher_name'])): ?>
              <p style="margin: 10px 0 0; font-size: 0.82rem; color: var(--muted);">
                Ustoz: <strong style="color: var(--navy);"><?= e($ach['teacher_name']) ?></strong>
              </p>
            <?php endif; ?>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
