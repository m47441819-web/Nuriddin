<?php
/**
 * Shared Public Footer Component
 */

declare(strict_types=1);

$settings   = getSettings();
$schoolName = $settings['school_name'] ?? 'Umumiy O\'rta Ta\'lim Maktabi';
?>
  </main>

  <!-- Gallery Lightbox Modal -->
  <div class="lightbox" id="galleryLightbox" role="dialog" aria-modal="true" aria-hidden="true">
    <button type="button" class="lightbox__close" id="lightboxClose" aria-label="Yopish">
      <i class="fa-solid fa-xmark"></i>
    </button>
    <button type="button" class="lightbox__nav lightbox__nav--prev" id="lightboxPrev" aria-label="Oldingi rasm">
      <i class="fa-solid fa-chevron-left"></i>
    </button>
    <figure class="lightbox__figure">
      <img src="" alt="" class="lightbox__img" id="lightboxImg">
      <figcaption class="lightbox__caption">
        <h4 id="lightboxTitle"></h4>
        <p id="lightboxDesc"></p>
      </figcaption>
    </figure>
    <button type="button" class="lightbox__nav lightbox__nav--next" id="lightboxNext" aria-label="Keyingi rasm">
      <i class="fa-solid fa-chevron-right"></i>
    </button>
  </div>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <a href="<?= e(url('index.php')) ?>" class="brand">
            <img src="<?= e(url('assets/images/logo-mark.svg')) ?>" alt="<?= e($schoolName) ?>" class="brand__mark">
            <span class="brand__text">
              <span class="brand__name"><?= e($schoolName) ?></span>
              <span class="brand__sub"><?= e($settings['school_short_name'] ?? '') ?></span>
            </span>
          </a>
          <p style="margin: 18px 0 0; font-size: 0.93rem; max-width: 38ch; line-height: 1.7;">
            <?= e($settings['school_tagline'] ?? '') ?>
          </p>
          <div class="social-row">
            <?php if (!empty($settings['social_telegram'])): ?>
              <a href="<?= e($settings['social_telegram']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Telegram"><i class="fa-brands fa-telegram"></i></a>
            <?php endif; ?>
            <?php if (!empty($settings['social_instagram'])): ?>
              <a href="<?= e($settings['social_instagram']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
            <?php endif; ?>
            <?php if (!empty($settings['social_youtube'])): ?>
              <a href="<?= e($settings['social_youtube']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
            <?php endif; ?>
            <?php if (!empty($settings['social_facebook'])): ?>
              <a href="<?= e($settings['social_facebook']) ?>" target="_blank" rel="noopener noreferrer" class="social-link" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
            <?php endif; ?>
          </div>
        </div>

        <div>
          <h3 class="footer-heading">Sahifalar</h3>
          <ul class="footer-links">
            <li><a href="<?= e(url('index.php')) ?>">Bosh sahifa</a></li>
            <li><a href="<?= e(url('about.php')) ?>">Maktab haqida</a></li>
            <li><a href="<?= e(url('news.php')) ?>">Yangiliklar</a></li>
            <li><a href="<?= e(url('teachers.php')) ?>">O'qituvchilar</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Ta'lim hayoti</h3>
          <ul class="footer-links">
            <li><a href="<?= e(url('students.php')) ?>">O'quvchilar va Yutuqlar</a></li>
            <li><a href="<?= e(url('gallery.php')) ?>">Fotogalereya</a></li>
            <li><a href="<?= e(url('events.php')) ?>">Tadbirlar taqvimi</a></li>
            <li><a href="<?= e(url('contact.php')) ?>">Aloqa va Qabul</a></li>
            <li><a href="<?= e(url('admin/index.php')) ?>">Admin panel</a></li>
          </ul>
        </div>

        <div>
          <h3 class="footer-heading">Bog'lanish</h3>
          <ul class="footer-links">
            <li><i class="fa-solid fa-location-dot" style="color: var(--gold); margin-right: 8px;"></i><?= e($settings['contact_address'] ?? '') ?></li>
            <li><i class="fa-solid fa-phone" style="color: var(--gold); margin-right: 8px;"></i><?= e($settings['contact_phone'] ?? '') ?></li>
            <li><i class="fa-solid fa-envelope" style="color: var(--gold); margin-right: 8px;"></i><?= e($settings['contact_email'] ?? '') ?></li>
            <li><i class="fa-regular fa-clock" style="color: var(--gold); margin-right: 8px;"></i><?= e($settings['working_hours'] ?? '') ?></li>
          </ul>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?= date('Y') ?> <?= e($schoolName) ?>. Barcha huquqlar himoyalangan.</span>
        <span>O'zbekiston Respublikasi Ta'lim Standartlari asosida</span>
      </div>
    </div>
  </footer>

  <!-- Libraries: jQuery, GSAP + ScrollTrigger, Swiper -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- Main Application JS -->
  <script src="<?= e(url('assets/js/main.js')) ?>"></script>
</body>
</html>
