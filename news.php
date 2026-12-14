<?php
/**
 * News Listing Page — Yangiliklar
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage = 'news';
$pageTitle   = 'Yangiliklar';

$category = trim((string)($_GET['category'] ?? ''));
$search   = trim((string)($_GET['q'] ?? ''));
$page     = max(1, (int)($_GET['page'] ?? 1));

$totalItems = SchoolRepository::countPublishedNews($category, $search);
$meta       = paginateMeta($totalItems, $page, ITEMS_PER_PAGE);
$newsList   = SchoolRepository::getPublishedNews(ITEMS_PER_PAGE, $meta['offset'], $category, $search);
$categories = SchoolRepository::getNewsCategories();

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>Yangiliklar</span>
    </nav>
    <span class="eyebrow eyebrow--light">Maktab matbuot xizmati</span>
    <h1 class="section-title section-title--light">Yangiliklar va muhim e'lonlar</h1>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <div class="section-header" style="margin-bottom: 28px;">
      <div class="filter-bar" style="margin-bottom: 0;">
        <a href="<?= e(url('news.php')) ?>" class="filter-btn <?= $category === '' ? 'is-active' : '' ?>">Barchasi</a>
        <?php foreach ($categories as $cat): ?>
          <a href="<?= e(url('news.php?category=' . urlencode($cat))) ?>" class="filter-btn <?= $category === $cat ? 'is-active' : '' ?>">
            <?= e($cat) ?>
          </a>
        <?php endforeach; ?>
      </div>

      <form action="<?= e(url('news.php')) ?>" method="get" style="display: flex; gap: 10px; flex-wrap: wrap;">
        <?php if ($category !== ''): ?>
          <input type="hidden" name="category" value="<?= e($category) ?>">
        <?php endif; ?>
        <input type="search" name="q" value="<?= e($search) ?>" class="form-control" placeholder="Yangilik qidirish..." style="width: 240px; background: var(--white);">
        <button type="submit" class="btn btn--navy" style="padding: 11px 18px;">Qidirish</button>
      </form>
    </div>

    <?php if (empty($newsList)): ?>
      <div class="contact-form-card" style="text-align: center; padding: 56px 24px;">
        <h3 style="margin: 0 0 8px;">Ma'lumot topilmadi</h3>
        <p style="margin: 0 0 20px; color: var(--muted);">Qidiruv shartiga mos yangiliklar mavjud emas.</p>
        <a href="<?= e(url('news.php')) ?>" class="btn btn--outline-dark">Barcha yangiliklarni ko'rish</a>
      </div>
    <?php else: ?>
      <div class="news-grid">
        <?php foreach ($newsList as $item): ?>
          <article class="news-card reveal-up">
            <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>" class="news-card__media">
              <img src="<?= e(resolveImageUrl($item['image_url'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy" data-fallback="school">
            </a>
            <div class="news-card__body">
              <div class="news-card__meta">
                <span class="tag"><?= e($item['category']) ?></span>
                <time class="news-card__date" datetime="<?= e($item['published_at']) ?>"><?= e(formatUzDate($item['published_at'])) ?></time>
              </div>
              <h2 class="news-card__title">
                <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>"><?= e($item['title']) ?></a>
              </h2>
              <p class="news-card__excerpt"><?= e(truncateText($item['summary'], 135)) ?></p>
              <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>" class="link-arrow">
                <span>Batafsil o'qish</span>
                <i class="fa-solid fa-arrow-right"></i>
              </a>
            </div>
          </article>
        <?php endforeach; ?>
      </div>

      <?= renderPagination($meta, url('news.php'), ['category' => $category, 'q' => $search]) ?>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
