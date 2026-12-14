<?php
/**
 * Gallery Page — Galereya
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage  = 'gallery';
$pageTitle    = 'Galereya';

$category     = trim((string)($_GET['category'] ?? ''));
$categories   = SchoolRepository::getGalleryCategories();
$galleryItems = SchoolRepository::getGallery(48, $category);

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>Galereya</span>
    </nav>
    <span class="eyebrow eyebrow--light">Maktab fotoarxivi</span>
    <h1 class="section-title section-title--light">Maktab hayoti suratlarda</h1>
  </div>
</section>

<section class="section section--ivory">
  <div class="container">
    <div class="filter-bar" data-gallery-filter="ajax">
      <button type="button" class="filter-btn <?= $category === '' ? 'is-active' : '' ?>" data-category="Barchasi">Barchasi</button>
      <?php foreach ($categories as $cat): ?>
        <button type="button" class="filter-btn <?= $category === $cat ? 'is-active' : '' ?>" data-category="<?= e($cat) ?>"><?= e($cat) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-masonry" id="galleryGrid">
      <?php foreach ($galleryItems as $gItem): ?>
        <figure
          class="gallery-item reveal-up"
          data-lightbox-item
          data-src="<?= e(resolveImageUrl($gItem['image_url'])) ?>"
          data-title="<?= e($gItem['title']) ?>"
          data-caption="<?= e($gItem['caption'] ?? '') ?>">
          <img src="<?= e(resolveImageUrl($gItem['image_url'])) ?>" alt="<?= e($gItem['title']) ?>" loading="lazy" data-fallback="school">
          <figcaption class="gallery-item__overlay">
            <span class="gallery-item__cat"><?= e($gItem['category']) ?></span>
            <h2 class="gallery-item__title"><?= e($gItem['title']) ?></h2>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
