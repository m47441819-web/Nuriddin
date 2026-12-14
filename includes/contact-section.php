<?php
/**
 * Shared Contact Section & Configurable Google Maps Partial
 */

declare(strict_types=1);

$settings = getSettings();
$mapLat   = trim($settings['map_lat'] ?? '41.338525');
$mapLng   = trim($settings['map_lng'] ?? '69.284546');
$mapQuery = trim($settings['map_query'] ?? '');
$mapParam = ($mapLat !== '' && $mapLng !== '') ? ($mapLat . ',' . $mapLng) : $mapQuery;
$mapUrl   = 'https://maps.google.com/maps?q=' . urlencode($mapParam) . '&t=&z=15&ie=UTF8&iwloc=&output=embed';
?>
<section class="section section--ivory" id="contact">
  <div class="container">
    <div class="contact-grid">
      <div class="reveal-up">
        <span class="eyebrow">Aloqa markazi</span>
        <h2 class="section-title">Savollaringiz bormi? Biz bilan bog'laning</h2>
        <p class="section-lead">
          Qabul jarayoni, o'quv dasturlari, fan to'garaklari yoki hamkorlik masalalari bo'yicha murojaatingizni qoldiring.
        </p>

        <div class="contact-info-list">
          <div class="contact-info-item">
            <div class="contact-info-item__icon"><i class="fa-solid fa-location-dot"></i></div>
            <div>
              <div class="contact-info-item__label">Manzil</div>
              <div class="contact-info-item__val"><?= e($settings['contact_address'] ?? '') ?></div>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-item__icon"><i class="fa-solid fa-phone"></i></div>
            <div>
              <div class="contact-info-item__label">Telefon raqamlar</div>
              <div class="contact-info-item__val">
                <?= e($settings['contact_phone'] ?? '') ?>
                <?php if (!empty($settings['contact_phone_alt'])): ?>
                  <br><span style="font-weight: 500; color: var(--muted);"><?= e($settings['contact_phone_alt']) ?></span>
                <?php endif; ?>
              </div>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-item__icon"><i class="fa-solid fa-envelope"></i></div>
            <div>
              <div class="contact-info-item__label">Elektron pochta</div>
              <div class="contact-info-item__val"><?= e($settings['contact_email'] ?? '') ?></div>
            </div>
          </div>

          <div class="contact-info-item">
            <div class="contact-info-item__icon"><i class="fa-regular fa-clock"></i></div>
            <div>
              <div class="contact-info-item__label">Ish vaqti</div>
              <div class="contact-info-item__val"><?= e($settings['working_hours'] ?? '') ?></div>
            </div>
          </div>
        </div>
      </div>

      <div class="contact-form-card reveal-up">
        <h3 style="margin: 0 0 6px; font-family: var(--font-display); font-size: 1.6rem;">Murojaat yuborish</h3>
        <p style="margin: 0 0 24px; color: var(--muted); font-size: 0.92rem;">Barcha maydonlarni to'ldiring — xabaringiz ma'muriyatga darhol yetkaziladi.</p>

        <div class="form-alert" id="contactFormAlert" role="alert"></div>

        <form id="contactForm" action="<?= e(url('api/contact.php')) ?>" method="post" novalidate>
          <?= csrfField() ?>
          <div class="form-grid">
            <div class="form-group">
              <label for="contactName" class="form-label">F.I.Sh. *</label>
              <input type="text" id="contactName" name="full_name" class="form-control" placeholder="Masalan: Karimov Aziz" required minlength="3">
              <span class="form-error" data-error-for="full_name"></span>
            </div>

            <div class="form-group">
              <label for="contactPhone" class="form-label">Telefon raqam *</label>
              <input type="tel" id="contactPhone" name="phone" class="form-control" placeholder="+998 90 123-45-67" required>
              <span class="form-error" data-error-for="phone"></span>
            </div>

            <div class="form-group">
              <label for="contactEmail" class="form-label">Elektron pochta *</label>
              <input type="email" id="contactEmail" name="email" class="form-control" placeholder="example@mail.uz" required>
              <span class="form-error" data-error-for="email"></span>
            </div>

            <div class="form-group">
              <label for="contactSubject" class="form-label">Mavzu *</label>
              <input type="text" id="contactSubject" name="subject" class="form-control" placeholder="Qabul yoki umumiy savol" required>
              <span class="form-error" data-error-for="subject"></span>
            </div>

            <div class="form-group form-group--full">
              <label for="contactMessage" class="form-label">Xabar matni *</label>
              <textarea id="contactMessage" name="message" rows="4" class="form-control" placeholder="Murojaatingiz tafsilotlarini yozing..." required minlength="10"></textarea>
              <span class="form-error" data-error-for="message"></span>
            </div>
          </div>

          <div style="margin-top: 20px;">
            <button type="submit" class="btn btn--primary" id="contactSubmitBtn">
              <span>Xabarni yuborish</span>
              <i class="fa-solid fa-arrow-right"></i>
            </button>
          </div>
        </form>
      </div>
    </div>

    <div class="map-frame reveal-up">
      <iframe
        title="Maktab joylashuvi xaritasi"
        src="<?= e($mapUrl) ?>"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        allowfullscreen>
      </iframe>
    </div>
  </div>
</section>
