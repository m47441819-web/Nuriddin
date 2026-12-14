<?php
/**
 * Shared Public Header Component
 */

declare(strict_types=1);

require_once __DIR__ . '/functions.php';

$settings    = getSettings();
$schoolName  = $settings['school_name'] ?? 'Umumiy O\'rta Ta\'lim Maktabi';
$shortName   = $settings['school_short_name'] ?? '1-IDUM Maktab';
$currentPage = $currentPage ?? basename($_SERVER['PHP_SELF'] ?? 'index.php', '.php');
$isHeroPage  = $isHeroPage ?? ($currentPage === 'index');
$pageTitle   = isset($pageTitle) ? ($pageTitle . ' — ' . $schoolName) : $schoolName;
$pageDesc    = $pageDesc ?? ($settings['school_tagline'] ?? '');
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDesc) ?>">
  <meta name="csrf-token" content="<?= e(csrfToken()) ?>">

  <!-- Google Fonts: Inter (matn) & Montserrat (sarlavhalar) -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Font Awesome & Swiper CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">

  <!-- Design System -->
  <link rel="stylesheet" href="<?= e(url('assets/css/main.css')) ?>?v=<?= (int) @filemtime(__DIR__ . '/../assets/css/main.css') ?>">

  <script>
    window.APP_CONFIG = {
      baseUrl: <?= json_encode(BASE_URL, JSON_UNESCAPED_SLASHES) ?>,
      csrfToken: <?= json_encode(csrfToken()) ?>,
      fallbackSchoolImg: <?= json_encode(url('assets/images/placeholder-school.svg'), JSON_UNESCAPED_SLASHES) ?>,
      fallbackPortraitImg: <?= json_encode(url('assets/images/placeholder-portrait.svg'), JSON_UNESCAPED_SLASHES) ?>
    };
  </script>
</head>
<body>

  <!-- Page Loading Transition -->
  <div class="page-loader" id="pageLoader" aria-hidden="true">
    <div class="page-loader__inner">
      <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="" width="44" height="44">
      <div class="page-loader__bar"></div>
    </div>
  </div>

  <!-- Sticky Header -->
  <header class="site-header <?= $isHeroPage ? '' : 'is-solid' ?>" id="siteHeader">
    <div class="container header-inner">
      <a href="<?= e(url('index.php')) ?>" class="brand" aria-label="<?= e($schoolName) ?>">
        <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="<?= e($schoolName) ?>" class="brand__mark">
        <span class="brand__text">
          <span class="brand__name"><?= e($schoolName) ?></span>
          <span class="brand__sub"><?= e($shortName) ?></span>
        </span>
      </a>

      <nav class="primary-nav" aria-label="Asosiy menyu">
        <a href="<?= e(url('index.php')) ?>" class="nav-link <?= $currentPage === 'index' ? 'is-active' : '' ?>">Bosh sahifa</a>
        <a href="<?= e(url('about.php')) ?>" class="nav-link <?= $currentPage === 'about' ? 'is-active' : '' ?>">Maktab haqida</a>
        <a href="<?= e(url('news.php')) ?>" class="nav-link <?= ($currentPage === 'news' || $currentPage === 'news-detail') ? 'is-active' : '' ?>">Yangiliklar</a>
        <a href="<?= e(url('teachers.php')) ?>" class="nav-link <?= $currentPage === 'teachers' ? 'is-active' : '' ?>">O'qituvchilar</a>
        <a href="<?= e(url('students.php')) ?>" class="nav-link <?= $currentPage === 'students' ? 'is-active' : '' ?>">O'quvchilar</a>
        <a href="<?= e(url('gallery.php')) ?>" class="nav-link <?= $currentPage === 'gallery' ? 'is-active' : '' ?>">Galereya</a>
        <a href="<?= e(url('events.php')) ?>" class="nav-link <?= $currentPage === 'events' ? 'is-active' : '' ?>">Tadbirlar</a>
        <a href="<?= e(url('contact.php')) ?>" class="nav-link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Aloqa</a>
      </nav>

      <div class="header-actions">
        <button type="button" class="icon-btn" id="openSearchBtn" aria-label="Saytdan qidirish">
          <i class="fa-solid fa-magnifying-glass"></i>
        </button>
        <button type="button" class="icon-btn mobile-toggle" id="openMobileMenu" aria-label="Mobil menyuni ochish">
          <i class="fa-solid fa-bars"></i>
        </button>
      </div>
    </div>
  </header>

  <!-- Mobile Navigation Drawer -->
  <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
    <div>
      <div class="mobile-drawer__top">
        <span class="brand">
          <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="" class="brand__mark">
          <span class="brand__text">
            <span class="brand__name"><?= e($schoolName) ?></span>
            <span class="brand__sub"><?= e($shortName) ?></span>
          </span>
        </span>
        <button type="button" class="icon-btn" id="closeMobileMenu" aria-label="Menyuni yopish">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>

      <nav class="mobile-drawer__links" aria-label="Mobil navigatsiya">
        <a href="<?= e(url('index.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'index' ? 'is-active' : '' ?>">Bosh sahifa</a>
        <a href="<?= e(url('about.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'about' ? 'is-active' : '' ?>">Maktab haqida</a>
        <a href="<?= e(url('news.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'news' ? 'is-active' : '' ?>">Yangiliklar</a>
        <a href="<?= e(url('teachers.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'teachers' ? 'is-active' : '' ?>">O'qituvchilar</a>
        <a href="<?= e(url('students.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'students' ? 'is-active' : '' ?>">O'quvchilar</a>
        <a href="<?= e(url('gallery.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'gallery' ? 'is-active' : '' ?>">Galereya</a>
        <a href="<?= e(url('events.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'events' ? 'is-active' : '' ?>">Tadbirlar</a>
        <a href="<?= e(url('contact.php')) ?>" class="mobile-drawer__link <?= $currentPage === 'contact' ? 'is-active' : '' ?>">Aloqa</a>
      </nav>
    </div>

    <div class="mobile-drawer__meta">
      <span><i class="fa-solid fa-phone"></i> <?= e($settings['contact_phone'] ?? '') ?></span>
      <span><i class="fa-solid fa-envelope"></i> <?= e($settings['contact_email'] ?? '') ?></span>
    </div>
  </div>

  <!-- Global Search Modal -->
  <div class="search-modal" id="searchModal" role="dialog" aria-modal="true" aria-labelledby="searchModalLabel" aria-hidden="true">
    <div class="search-modal__dialog">
      <div class="search-modal__bar">
        <i class="fa-solid fa-magnifying-glass"></i>
        <label for="globalSearchInput" id="searchModalLabel" class="sr-only">Qidiruv</label>
        <input type="search" id="globalSearchInput" class="search-modal__input" placeholder="Yangilik, o'qituvchi, tadbir yoki yutuq qidiring..." autocomplete="off">
        <button type="button" class="icon-btn" id="closeSearchBtn" style="color: var(--navy); border-color: var(--border);" aria-label="Qidiruvni yopish">
          <i class="fa-solid fa-xmark"></i>
        </button>
      </div>
      <div class="search-modal__results" id="globalSearchResults">
        <div class="search-empty">Kamida 2 ta belgi kiriting — yangiliklar, ustozlar, tadbirlar va yutuqlar bo'yicha tezkor qidiruv.</div>
      </div>
    </div>
  </div>

  <main id="mainContent">
