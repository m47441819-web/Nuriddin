<?php
/**
 * Events Page — Tadbirlar
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage = 'events';
$pageTitle   = 'Tadbirlar';

$status = trim((string)($_GET['status'] ?? 'all'));
if (!in_array($status, ['all', 'upcoming', 'completed'], true)) {
    $status = 'all';
}
$events = SchoolRepository::getEvents(30, $status);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>Tadbirlar</span>
    </nav>
    <span class="eyebrow eyebrow--light">Maktab taqvimi</span>
    <h1 class="section-title section-title--light">Rejalashtirilgan va o'tkazilgan tadbirlar</h1>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <div class="filter-bar">
      <a href="<?= e(url('events.php?status=all')) ?>" class="filter-btn <?= $status === 'all' ? 'is-active' : '' ?>">Barcha tadbirlar</a>
      <a href="<?= e(url('events.php?status=upcoming')) ?>" class="filter-btn <?= $status === 'upcoming' ? 'is-active' : '' ?>">Kutilayotgan</a>
      <a href="<?= e(url('events.php?status=completed')) ?>" class="filter-btn <?= $status === 'completed' ? 'is-active' : '' ?>">Yakunlangan</a>
    </div>

    <?php if (empty($events)): ?>
      <div class="contact-form-card" style="text-align: center; padding: 48px 24px;">
        <h3 style="margin: 0 0 8px;">Tadbirlar topilmadi</h3>
        <p style="margin: 0; color: var(--muted);">Tanlangan bo'lim bo'yicha hozircha tadbirlar kiritilmagan.</p>
      </div>
    <?php else: ?>
      <div class="events-grid">
        <?php foreach ($events as $ev): ?>
          <?php $evTs = strtotime($ev['event_date']); ?>
          <article class="event-card reveal-up">
            <div class="event-card__media">
              <img src="<?= e(resolveImageUrl($ev['image_url'])) ?>" alt="<?= e($ev['title']) ?>" loading="lazy" data-fallback="school">
              <?php if ($evTs !== false): ?>
                <div class="event-date-badge">
                  <span class="event-date-badge__day"><?= date('d', $evTs) ?></span>
                  <span class="event-date-badge__month"><?= e(formatUzMonthShort($ev['event_date'])) ?></span>
                </div>
              <?php endif; ?>
            </div>
            <div class="event-card__body">
              <div>
                <span class="tag tag--gold"><?= e($ev['category']) ?></span>
                <h2 class="event-card__title"><?= e($ev['title']) ?></h2>
                <p class="event-card__desc"><?= e($ev['description']) ?></p>
              </div>
              <div class="event-card__meta">
                <span><i class="fa-regular fa-calendar"></i> <?= e(formatUzDate($ev['event_date'])) ?></span>
                <span><i class="fa-regular fa-clock"></i> <?= e($ev['event_time']) ?></span>
                <span><i class="fa-solid fa-location-dot"></i> <?= e($ev['location']) ?></span>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
