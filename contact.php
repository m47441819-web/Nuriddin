<?php
/**
 * Contact Page — Aloqa
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage = 'contact';
$pageTitle   = 'Aloqa';

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <nav class="breadcrumbs" aria-label="Yo'l xaritasi">
      <a href="<?= e(url('index.php')) ?>">Bosh sahifa</a>
      <span>/</span>
      <span>Aloqa</span>
    </nav>
    <span class="eyebrow eyebrow--light">Murojaat va qabul</span>
    <h1 class="section-title section-title--light">Maktab ma'muriyati bilan bog'laning</h1>
  </div>
</section>

<?php require_once __DIR__ . '/includes/contact-section.php'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
