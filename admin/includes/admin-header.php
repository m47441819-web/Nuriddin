<?php
/**
 * Shared Admin Dashboard Header & Sidebar
 */

declare(strict_types=1);

require_once __DIR__ . '/../../includes/auth.php';
require_once __DIR__ . '/../../includes/upload.php';

$admin       = requireAdmin();
$adminPage   = $adminPage ?? 'dashboard';
$adminTitle  = $adminTitle ?? 'Boshqaruv paneli';
$settings    = getSettings();
$schoolName  = $settings['school_name'] ?? 'Umumiy O\'rta Ta\'lim Maktabi';
$unreadCount = 0;

try {
    $unreadCount = (int)db()->query('SELECT COUNT(*) FROM contact_messages WHERE status = "new"')->fetchColumn();
} catch (Throwable $e) {
    $unreadCount = 0;
}

$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($adminTitle) ?> — Admin Panel</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
  <link rel="stylesheet" href="<?= e(url('assets/css/admin.css')) ?>">
</head>
<body>
<div class="admin-shell">
  <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

  <aside class="admin-sidebar" id="adminSidebar">
    <div class="admin-sidebar__brand">
      <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="" width="34" height="34">
      <div>
        <div style="font-weight: 700; font-size: 0.92rem; line-height: 1.2;">Admin Panel</div>
        <div style="font-size: 0.72rem; color: rgba(255,255,255,0.6);"><?= e($settings['school_short_name'] ?? 'Maktab') ?></div>
      </div>
    </div>

    <nav class="admin-sidebar__nav" aria-label="Admin navigatsiya">
      <span class="admin-nav-label">Asosiy</span>
      <a href="<?= e(url('admin/index.php')) ?>" class="admin-nav-link <?= $adminPage === 'dashboard' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-gauge-high"></i><span>Boshqaruv paneli</span>
      </a>
      <a href="<?= e(url('admin/messages.php')) ?>" class="admin-nav-link <?= $adminPage === 'messages' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-envelope"></i><span>Murojaatlar</span>
        <?php if ($unreadCount > 0): ?>
          <span class="admin-badge-count"><?= $unreadCount ?></span>
        <?php endif; ?>
      </a>

      <span class="admin-nav-label">Kontent boshqaruvi</span>
      <a href="<?= e(url('admin/news.php')) ?>" class="admin-nav-link <?= $adminPage === 'news' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-newspaper"></i><span>Yangiliklar</span>
      </a>
      <a href="<?= e(url('admin/teachers.php')) ?>" class="admin-nav-link <?= $adminPage === 'teachers' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-chalkboard-user"></i><span>O'qituvchilar</span>
      </a>
      <a href="<?= e(url('admin/gallery.php')) ?>" class="admin-nav-link <?= $adminPage === 'gallery' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-images"></i><span>Galereya</span>
      </a>
      <a href="<?= e(url('admin/events.php')) ?>" class="admin-nav-link <?= $adminPage === 'events' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-calendar-days"></i><span>Tadbirlar</span>
      </a>
      <a href="<?= e(url('admin/achievements.php')) ?>" class="admin-nav-link <?= $adminPage === 'achievements' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-trophy"></i><span>Yutuqlar</span>
      </a>
      <a href="<?= e(url('admin/testimonials.php')) ?>" class="admin-nav-link <?= $adminPage === 'testimonials' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-quote-left"></i><span>Fikrlar</span>
      </a>

      <span class="admin-nav-label">Tizim</span>
      <a href="<?= e(url('admin/settings.php')) ?>" class="admin-nav-link <?= $adminPage === 'settings' ? 'is-active' : '' ?>">
        <i class="fa-solid fa-sliders"></i><span>Maktab sozlamalari</span>
      </a>
      <a href="<?= e(url('index.php')) ?>" target="_blank" class="admin-nav-link">
        <i class="fa-solid fa-arrow-up-right-from-square"></i><span>Saytni ko'rish</span>
      </a>
    </nav>

    <div class="admin-sidebar__foot">
      <a href="<?= e(url('admin/logout.php')) ?>" class="admin-nav-link" style="color: #F9B4AB;">
        <i class="fa-solid fa-right-from-bracket"></i><span>Chiqish</span>
      </a>
    </div>
  </aside>

  <div class="admin-main">
    <header class="admin-topbar">
      <div class="admin-topbar__left">
        <button type="button" class="admin-menu-btn" id="adminMenuToggle" aria-label="Menyu">
          <i class="fa-solid fa-bars"></i>
        </button>
        <h1 class="admin-topbar__title"><?= e($adminTitle) ?></h1>
      </div>
      <div class="admin-topbar__right">
        <span class="admin-user-pill">
          <i class="fa-solid fa-user-shield" style="color: var(--royal);"></i>
          <span><?= e($admin['full_name']) ?></span>
        </span>
      </div>
    </header>

    <main class="admin-content">
      <?php if ($flash): ?>
        <div class="alert alert--<?= e($flash['type']) ?>" role="alert">
          <span><?= e($flash['message']) ?></span>
        </div>
      <?php endif; ?>
