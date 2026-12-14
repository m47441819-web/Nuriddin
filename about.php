<?php
/**
 * About School Page — Maktab haqida
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage = 'about';
$pageTitle   = 'Maktab haqida';
$settings    = getSettings();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>Maktab haqida</span>
    </nav>
    <span class="eyebrow eyebrow--light">Ta'lim maskani tarixi va qadriyatlari</span>
    <h1 class="section-title section-title--light" style="max-width: 18ch;">Bilim, tarbiya va kelajak mas'uliyati</h1>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <div class="about-grid">
      <div class="about-media reveal-up">
        <div class="image-reveal about-media__frame">
          <img src="<?= e(resolveImageUrl($settings['about_image'] ?? '')) ?>" alt="<?= e($settings['school_name'] ?? '') ?>" data-fallback="school">
        </div>
        <div class="about-media__caption">
          <span>Tashkil topgan yil: <?= e($settings['founded_year'] ?? '1998') ?></span>
          <span><?= e($settings['academic_year'] ?? '') ?></span>
        </div>
      </div>

      <div class="reveal-up">
        <span class="eyebrow">Maktab tarixi</span>
        <h2 class="section-title">Sifatli ta'lim yo'lidagi ishonchli qadamlar</h2>
        <p class="section-lead"><?= e($settings['about_history'] ?? '') ?></p>

        <div class="about-pillars">
          <div class="pillar-card">
            <h3 class="pillar-card__title">Missiyamiz</h3>
            <p class="pillar-card__text"><?= e($settings['about_mission'] ?? '') ?></p>
          </div>
          <div class="pillar-card">
            <h3 class="pillar-card__title">Kelajak tasavvurimiz (Vision)</h3>
            <p class="pillar-card__text"><?= e($settings['about_vision'] ?? '') ?></p>
          </div>
          <div class="pillar-card" style="border-left-color: var(--gold);">
            <h3 class="pillar-card__title">Rahbariyat</h3>
            <p class="pillar-card__text">
              <strong><?= e($settings['director_name'] ?? '') ?></strong> — <?= e($settings['director_title'] ?? '') ?>
            </p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="stats-band">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item reveal-up">
        <div class="stat-item__number"><span class="counter" data-target="<?= (int)($settings['stat_students'] ?? 1480) ?>">0</span><span class="stat-item__plus">+</span></div>
        <div class="stat-item__label">O'quvchilar soni</div>
      </div>
      <div class="stat-item reveal-up">
        <div class="stat-item__number"><span class="counter" data-target="<?= (int)($settings['stat_teachers'] ?? 96) ?>">0</span><span class="stat-item__plus">+</span></div>
        <div class="stat-item__label">O'qituvchilar soni</div>
      </div>
      <div class="stat-item reveal-up">
        <div class="stat-item__number"><span class="counter" data-target="<?= (int)($settings['stat_classrooms'] ?? 54) ?>">0</span></div>
        <div class="stat-item__label">Zamonaviy sinfxonalar</div>
      </div>
      <div class="stat-item reveal-up">
        <div class="stat-item__number"><span class="counter" data-target="<?= (int)($settings['stat_achievements'] ?? 320) ?>">0</span><span class="stat-item__plus">+</span></div>
        <div class="stat-item__label">Olimpiada va tanlov yutuqlari</div>
      </div>
    </div>
  </div>
</section>

<section class="section section--white">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Asosiy tamoyillar</span>
        <h2 class="section-title">Nega aynan bizning maktab?</h2>
      </div>
      <a href="<?= e(url('contact.php')) ?>" class="btn btn--primary"><span>Qabulga yozilish</span><i class="fa-solid fa-arrow-right"></i></a>
    </div>

    <div class="news-grid">
      <article class="pillar-card reveal-up">
        <h3 class="pillar-card__title">Chuqurlashtirilgan fan dasturlari</h3>
        <p class="pillar-card__text">Matematika, fizika, informatika va xorijiy tillar xalqaro metodikalar asosida kichik guruhlarda o'qitiladi.</p>
      </article>
      <article class="pillar-card reveal-up">
        <h3 class="pillar-card__title">Xavfsiz va zamonaviy infratuzilma</h3>
        <p class="pillar-card__text">24/7 kuzatuv tizimi, elektron davomat, STEM laboratoriyalari, keng kutubxona va yopiq sport zali mavjud.</p>
      </article>
      <article class="pillar-card reveal-up">
        <h3 class="pillar-card__title">Ota-onalar bilan ochiq hamkorlik</h3>
        <p class="pillar-card__text">Har bir o'quvchining o'zlashtirish ko'rsatkichlari va psixologik-pedagogik rivojlanishi bo'yicha muntazam hisobot beriladi.</p>
      </article>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
