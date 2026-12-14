<?php
/**
 * News Detail Page — Yangilik tafsiloti
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$slug = trim((string)($_GET['slug'] ?? ''));
$id   = (int)($_GET['id'] ?? 0);

$article = SchoolRepository::getNewsBySlugOrId($slug, $id);
if (!$article) {
    http_response_code(404);
    $currentPage = 'news';
    $pageTitle   = 'Yangilik topilmadi';
    require_once __DIR__ . '/includes/header.php';
    echo '<section class="page-hero"><div class="container"><h1 class="section-title section-title--light">Maqola topilmadi</h1></div></section>';
    echo '<section class="section section--ivory"><div class="container"><p>Ushbu yangilik o\'chirilgan yoki havola noto\'g\'ri.</p><a href="' . e(url('news.php')) . '" class="btn btn--navy">Yangiliklarga qaytish</a></div></section>';
    require_once __DIR__ . '/includes/footer.php';
    exit;
}

$currentPage = 'news-detail';
$pageTitle   = $article['title'];
$pageDesc    = $article['summary'];
$related     = SchoolRepository::getRelatedNews((int)$article['id'], $article['category'], 3);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <a href="<?= e(url('news.php')) ?>">Yangiliklar</a>
      <span>/</span>
      <span><?= e($article['category']) ?></span>
    </nav>
    <div style="display: flex; flex-wrap: wrap; gap: 14px; align-items: center; margin-bottom: 16px;">
      <span class="tag tag--gold"><?= e($article['category']) ?></span>
      <span style="color: rgba(255,255,255,0.72); font-size: 0.9rem;"><i class="fa-regular fa-calendar"></i> <?= e(formatUzDate($article['published_at'])) ?></span>
      <span style="color: rgba(255,255,255,0.72); font-size: 0.9rem;"><i class="fa-regular fa-eye"></i> <?= (int)$article['views_count'] ?> ko'rish</span>
    </div>
    <h1 class="section-title section-title--light" style="max-width: 24ch;"><?= e($article['title']) ?></h1>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <article class="article-layout">
      <div class="article-cover">
        <img src="<?= e(resolveImageUrl($article['image_url'])) ?>" alt="<?= e($article['title']) ?>" data-fallback="school">
      </div>

      <p style="font-size: 1.2rem; font-weight: 600; color: var(--navy); margin-bottom: 26px; line-height: 1.6;">
        <?= e($article['summary']) ?>
      </p>

      <div class="article-content">
        <?= sanitizeRichHtml($article['content']) ?>
      </div>

      <div style="margin-top: 36px; padding-top: 24px; border-top: 1px solid var(--border); display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px;">
        <span style="color: var(--muted); font-size: 0.92rem;">
          Muallif: <strong style="color: var(--navy);"><?= e($article['author_name']) ?></strong>
        </span>
        <a href="<?= e(url('news.php')) ?>" class="btn btn--outline-dark">
          <i class="fa-solid fa-arrow-left"></i>
          <span>Barcha yangiliklar</span>
        </a>
      </div>
    </article>

    <?php if (!empty($related)): ?>
      <div style="margin-top: 76px;">
        <h2 class="section-title" style="font-size: 2rem; margin-bottom: 30px;">O'xshash yangiliklar</h2>
        <div class="news-grid">
          <?php foreach ($related as $item): ?>
            <article class="news-card">
              <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>" class="news-card__media">
                <img src="<?= e(resolveImageUrl($item['image_url'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy" data-fallback="school">
              </a>
              <div class="news-card__body">
                <div class="news-card__meta">
                  <span class="tag"><?= e($item['category']) ?></span>
                  <time class="news-card__date"><?= e(formatUzDate($item['published_at'])) ?></time>
                </div>
                <h3 class="news-card__title">
                  <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>"><?= e($item['title']) ?></a>
                </h3>
                <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>" class="link-arrow">
                  <span>Batafsil o'qish</span><i class="fa-solid fa-arrow-right"></i>
                </a>
              </div>
            </article>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
