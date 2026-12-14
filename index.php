<?php
/**
 * Homepage — Umumiy O'rta Ta'lim Maktabi
 */

declare(strict_types=1);

require_once __DIR__ . '/includes/models/SchoolRepository.php';

$currentPage = 'index';
$isHeroPage  = true;
$settings    = getSettings();

$latestNews   = SchoolRepository::getPublishedNews(3);
$teachers     = SchoolRepository::getTeachers(6, 0, '', '', true);
$galleryItems = SchoolRepository::getGallery(8);
$galleryCats  = SchoolRepository::getGalleryCategories();
$events       = SchoolRepository::getEvents(4, 'upcoming');
if (empty($events)) {
    $events = SchoolRepository::getEvents(4, 'all');
}
$achievements = SchoolRepository::getAchievements(4);
$testimonials = SchoolRepository::getTestimonials(8);

$educationPrograms = [
    [
        'icon'  => 'fa-solid fa-seedling',
        'title' => 'Boshlang\'ich ta\'lim',
        'desc'  => '1–4-sinflarda savodxonlik, mantiqiy tafakkur, nutq madaniyati va ijodiy ko\'nikmalarni mehr bilan shakllantirish dasturi.',
        'meta'  => '1–4-sinflar • Kengaytirilgan metodika',
        'wide'  => true,
    ],
    [
        'icon'  => 'fa-solid fa-book-open-reader',
        'title' => 'Umumiy o\'rta ta\'lim',
        'desc'  => '5–11-sinflar uchun davlat ta\'lim standartlariga asoslangan aniq, tabiiy, gumanitar fanlar va xorijiy tillarni chuqur o\'rganish.',
        'meta'  => '5–11-sinflar • Akademik yo\'nalish',
        'wide'  => true,
    ],
    [
        'icon'  => 'fa-solid fa-microchip',
        'title' => 'Fan to\'garaklari',
        'desc'  => 'Matematika, dasturlash, robototexnika, kimyo laboratoriyasi va IELTS tayyorlov bo\'yicha amaliy to\'garaklar.',
        'meta'  => '14+ faol to\'garak',
        'wide'  => false,
    ],
    [
        'icon'  => 'fa-solid fa-award',
        'title' => 'Iqtidorli o\'quvchilar',
        'desc'  => 'Fan olimpiadalari, ilmiy loyihalar va xalqaro tanlovlarga maqsadli tayyorlov hamda individual ustoz-shogird tizimi.',
        'meta'  => 'Olimpiada zaxira jamoasi',
        'wide'  => false,
    ],
    [
        'icon'  => 'fa-solid fa-basketball',
        'title' => 'Sport va madaniyat',
        'desc'  => 'Shashka, basketbol, voleybol, teatr studiyasi, tasviriy san\'at va notiqlik klublari orqali sog\'lom barkamollik.',
        'meta'  => 'Zamonaviy sport majmuasi',
        'wide'  => false,
    ],
];

require_once __DIR__ . '/includes/header.php';
?>

<!-- 1. HERO SECTION -->
<section class="hero" id="hero">
  <div class="hero__media">
    <img
      src="<?= e(resolveImageUrl($settings['hero_image'] ?? '')) ?>"
      alt="<?= e($settings['school_name'] ?? 'Maktab binosi') ?>"
      class="hero__img"
      data-fallback="school">
    <div class="hero__scrim"></div>
  </div>

  <div class="container hero__content">
    <div>
      <span class="hero__kicker gs-hero-fade">
        <i class="fa-solid fa-graduation-cap"></i>
        <?= e($settings['academic_year'] ?? '2026–2027 o\'quv yili') ?>
      </span>
      <h1 class="hero__title gs-hero-title">Kelajak bilimdan boshlanadi.</h1>
      <p class="hero__subtitle gs-hero-fade">
        Bilimli avlod, yuksak kelajak va mustahkam qadriyatlar sari birgalikda.
      </p>
      <div class="hero__actions gs-hero-fade">
        <a href="<?= e(url('about.php')) ?>" class="btn btn--primary">
          <span>Maktab haqida</span>
          <i class="fa-solid fa-arrow-right"></i>
        </a>
        <a href="<?= e(url('contact.php')) ?>" class="btn btn--outline-light">
          <span>Bog'lanish va Qabul</span>
        </a>
      </div>
    </div>

    <aside class="hero__floating-card gs-hero-card" aria-label="Qabul ma'lumoti">
      <div class="hero__floating-label">Rasmiy e'lon</div>
      <h2 class="hero__floating-title"><?= e($settings['admission_status'] ?? 'Qabul ochiq') ?></h2>
      <p class="hero__floating-meta">
        Tashkil etilgan yil: <?= e($settings['founded_year'] ?? '1998') ?> • Zamonaviy STEM va xorijiy tillar dasturi
      </p>
      <a href="<?= e(url('contact.php')) ?>" class="link-arrow">
        <span>Hujjat topshirish tartibi</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </aside>
  </div>

  <a href="#stats" class="hero__scroll" aria-label="Pastga aylantirish">
    <span>Pastga</span>
    <span class="hero__scroll-line"></span>
  </a>
</section>

<!-- 2. STATISTICS SECTION -->
<section class="stats-band" id="stats">
  <div class="container">
    <div class="stats-grid">
      <div class="stat-item reveal-up">
        <div class="stat-item__number">
          <span class="counter" data-target="<?= (int)($settings['stat_students'] ?? 1480) ?>">0</span><span class="stat-item__plus">+</span>
        </div>
        <div class="stat-item__label">O'quvchilar soni</div>
      </div>
      <div class="stat-item reveal-up">
        <div class="stat-item__number">
          <span class="counter" data-target="<?= (int)($settings['stat_teachers'] ?? 96) ?>">0</span><span class="stat-item__plus">+</span>
        </div>
        <div class="stat-item__label">O'qituvchilar soni</div>
      </div>
      <div class="stat-item reveal-up">
        <div class="stat-item__number">
          <span class="counter" data-target="<?= (int)($settings['stat_classrooms'] ?? 54) ?>">0</span>
        </div>
        <div class="stat-item__label">Sinfxonalar soni</div>
      </div>
      <div class="stat-item reveal-up">
        <div class="stat-item__number">
          <span class="counter" data-target="<?= (int)($settings['stat_achievements'] ?? 320) ?>">0</span><span class="stat-item__plus">+</span>
        </div>
        <div class="stat-item__label">Yutuqlar soni</div>
      </div>
    </div>
  </div>
</section>

<!-- 3. ABOUT SCHOOL SECTION -->
<section class="section section--ivory" id="about">
  <div class="container">
    <div class="about-grid">
      <div class="about-media reveal-up">
        <div class="image-reveal about-media__frame">
          <img
            src="<?= e(resolveImageUrl($settings['about_image'] ?? '')) ?>"
            alt="Maktab ta'lim muhiti"
            loading="lazy"
            data-fallback="school">
        </div>
        <div class="about-media__caption">
          <span><?= e($settings['director_name'] ?? '') ?></span>
          <span><?= e($settings['director_title'] ?? '') ?></span>
        </div>
      </div>

      <div class="reveal-up">
        <span class="eyebrow">Maktab haqida</span>
        <h2 class="section-title">An'ana va zamonaviy ta'limning uyg'un maskani</h2>
        <p class="section-lead"><?= e($settings['about_history'] ?? '') ?></p>

        <div class="about-pillars">
          <div class="pillar-card">
            <h3 class="pillar-card__title">Bizning missiyamiz</h3>
            <p class="pillar-card__text"><?= e($settings['about_mission'] ?? '') ?></p>
          </div>
          <div class="pillar-card">
            <h3 class="pillar-card__title">Strategik maqsadimiz</h3>
            <p class="pillar-card__text"><?= e($settings['about_vision'] ?? '') ?></p>
          </div>
        </div>

        <div style="margin-top: 28px;">
          <a href="<?= e(url('about.php')) ?>" class="btn btn--navy">
            <span>Batafsil ma'lumot</span>
            <i class="fa-solid fa-arrow-right"></i>
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. LATEST NEWS SECTION -->
<section class="section section--white" id="news">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Maktab matbuoti</span>
        <h2 class="section-title">So'nggi yangiliklar va e'lonlar</h2>
      </div>
      <a href="<?= e(url('news.php')) ?>" class="link-arrow">
        <span>Barcha yangiliklar</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="news-grid">
      <?php foreach ($latestNews as $item): ?>
        <article class="news-card reveal-up">
          <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>" class="news-card__media">
            <img src="<?= e(resolveImageUrl($item['image_url'])) ?>" alt="<?= e($item['title']) ?>" loading="lazy" data-fallback="school">
          </a>
          <div class="news-card__body">
            <div class="news-card__meta">
              <span class="tag"><?= e($item['category']) ?></span>
              <time class="news-card__date" datetime="<?= e($item['published_at']) ?>"><?= e(formatUzDate($item['published_at'])) ?></time>
            </div>
            <h3 class="news-card__title">
              <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>"><?= e($item['title']) ?></a>
            </h3>
            <p class="news-card__excerpt"><?= e(truncateText($item['summary'], 130)) ?></p>
            <a href="<?= e(url('news-detail.php?slug=' . urlencode($item['slug']))) ?>" class="link-arrow">
              <span>Batafsil o'qish</span>
              <i class="fa-solid fa-arrow-right"></i>
            </a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 5. EDUCATION PROGRAMS SECTION -->
<section class="section section--navy" id="education">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow eyebrow--light">Ta'lim yo'nalishlari</span>
        <h2 class="section-title section-title--light">Har bir bosqichda mukammal bilim tizimi</h2>
      </div>
      <a href="<?= e(url('students.php')) ?>" class="btn btn--outline-light">
        <span>O'quvchilar hayoti</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="education-grid">
      <?php foreach ($educationPrograms as $program): ?>
        <article class="edu-card <?= $program['wide'] ? 'edu-card--wide' : '' ?> reveal-up">
          <div>
            <div class="edu-card__icon"><i class="<?= e($program['icon']) ?>"></i></div>
            <h3 class="edu-card__title"><?= e($program['title']) ?></h3>
            <p class="edu-card__desc"><?= e($program['desc']) ?></p>
          </div>
          <div class="edu-card__meta"><?= e($program['meta']) ?></div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 6. TEACHERS SECTION -->
<section class="section section--ivory" id="teachers">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Pedagogik jamoa</span>
        <h2 class="section-title">Tajribali va fidoyi ustozlarimiz</h2>
      </div>
      <a href="<?= e(url('teachers.php')) ?>" class="link-arrow">
        <span>Barcha o'qituvchilar</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="teachers-grid">
      <?php foreach ($teachers as $teacher): ?>
        <article class="teacher-card reveal-up">
          <div class="teacher-card__media">
            <img
              src="<?= e(resolveImageUrl($teacher['photo_url'], 'assets/images/placeholder-portrait.svg')) ?>"
              alt="<?= e($teacher['full_name']) ?>"
              loading="lazy"
              data-fallback="portrait">
          </div>
          <div class="teacher-card__body">
            <div class="teacher-card__subject"><?= e($teacher['subject']) ?></div>
            <h3 class="teacher-card__name"><?= e($teacher['full_name']) ?></h3>
            <p class="teacher-card__position"><?= e($teacher['position']) ?></p>
            <div class="teacher-card__foot">
              <span><?= e($teacher['qualification']) ?></span>
              <span><?= (int)$teacher['experience_years'] ?> yil tajriba</span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 7. ACHIEVEMENTS SECTION -->
<section class="section section--white" id="achievements">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Faxrimiz va natijalar</span>
        <h2 class="section-title">O'quvchilar yutuqlari va olimpiada g'alabalari</h2>
      </div>
      <a href="<?= e(url('students.php')) ?>" class="link-arrow">
        <span>Barcha yutuqlar</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="achievements-grid">
      <?php foreach ($achievements as $ach): ?>
        <article class="achievement-card reveal-up">
          <div class="achievement-card__media">
            <img src="<?= e(resolveImageUrl($ach['image_url'])) ?>" alt="<?= e($ach['title']) ?>" loading="lazy" data-fallback="school">
          </div>
          <div class="achievement-card__body">
            <span class="achievement-card__award"><i class="fa-solid fa-trophy"></i> <?= e($ach['award_level']) ?></span>
            <h3 class="achievement-card__title"><?= e($ach['title']) ?></h3>
            <div class="achievement-card__student"><?= e($ach['student_name']) ?> • <?= e($ach['grade']) ?> (<?= e((string)$ach['year']) ?>)</div>
            <p class="achievement-card__desc"><?= e(truncateText($ach['description'], 125)) ?></p>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 8. GALLERY SECTION -->
<section class="section section--ivory" id="gallery">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Fotogalereya</span>
        <h2 class="section-title">Maktab hayotidan yorqin lahzalar</h2>
      </div>
      <a href="<?= e(url('gallery.php')) ?>" class="link-arrow">
        <span>To'liq galereya</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

    <div class="filter-bar reveal-up" data-gallery-filter="ajax">
      <button type="button" class="filter-btn is-active" data-category="Barchasi">Barchasi</button>
      <?php foreach ($galleryCats as $cat): ?>
        <button type="button" class="filter-btn" data-category="<?= e($cat) ?>"><?= e($cat) ?></button>
      <?php endforeach; ?>
    </div>

    <div class="gallery-masonry" id="galleryGrid">
      <?php foreach ($galleryItems as $idx => $gItem): ?>
        <figure
          class="gallery-item reveal-up"
          data-lightbox-item
          data-src="<?= e(resolveImageUrl($gItem['image_url'])) ?>"
          data-title="<?= e($gItem['title']) ?>"
          data-caption="<?= e($gItem['caption'] ?? '') ?>">
          <img src="<?= e(resolveImageUrl($gItem['image_url'])) ?>" alt="<?= e($gItem['title']) ?>" loading="lazy" data-fallback="school">
          <figcaption class="gallery-item__overlay">
            <span class="gallery-item__cat"><?= e($gItem['category']) ?></span>
            <h3 class="gallery-item__title"><?= e($gItem['title']) ?></h3>
          </figcaption>
        </figure>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 9. EVENTS SECTION -->
<section class="section section--white" id="events">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Tadbirlar taqvimi</span>
        <h2 class="section-title">Kutilayotgan maktab tadbirlari</h2>
      </div>
      <a href="<?= e(url('events.php')) ?>" class="link-arrow">
        <span>Barcha tadbirlar</span>
        <i class="fa-solid fa-arrow-right"></i>
      </a>
    </div>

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
              <h3 class="event-card__title"><?= e($ev['title']) ?></h3>
              <p class="event-card__desc"><?= e(truncateText($ev['description'], 115)) ?></p>
            </div>
            <div class="event-card__meta">
              <span><i class="fa-regular fa-clock"></i> <?= e($ev['event_time']) ?></span>
              <span><i class="fa-solid fa-location-dot"></i> <?= e($ev['location']) ?></span>
            </div>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- 10. TESTIMONIALS SLIDER SECTION -->
<section class="section section--ivory" id="testimonials" style="border-bottom: 1px solid var(--border);">
  <div class="container">
    <div class="section-header reveal-up">
      <div>
        <span class="eyebrow">Fikrlar va ishonch</span>
        <h2 class="section-title">Ota-onalar va o'quvchilar e'tirofi</h2>
      </div>
      <div class="swiper-controls">
        <button type="button" class="swiper-btn" id="testimonialPrev" aria-label="Oldingi fikr"><i class="fa-solid fa-arrow-left"></i></button>
        <button type="button" class="swiper-btn" id="testimonialNext" aria-label="Keyingi fikr"><i class="fa-solid fa-arrow-right"></i></button>
      </div>
    </div>

    <div class="swiper" id="testimonialsSwiper">
      <div class="swiper-wrapper">
        <?php foreach ($testimonials as $t): ?>
          <div class="swiper-slide testimonial-card">
            <div>
              <div style="color: var(--gold); margin-bottom: 14px; font-size: 0.85rem;">
                <?php for ($s = 0; $s < (int)$t['rating']; $s++): ?>
                  <i class="fa-solid fa-star"></i>
                <?php endfor; ?>
              </div>
              <p class="testimonial-card__quote">&ldquo;<?= e($t['quote']) ?>&rdquo;</p>
            </div>
            <div class="testimonial-card__author">
              <img
                src="<?= e(resolveImageUrl($t['avatar_url'], 'assets/images/placeholder-portrait.svg')) ?>"
                alt="<?= e($t['author_name']) ?>"
                class="testimonial-card__avatar"
                loading="lazy"
                data-fallback="portrait">
              <div>
                <div class="testimonial-card__name"><?= e($t['author_name']) ?></div>
                <div class="testimonial-card__role"><?= e($t['author_role']) ?></div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<!-- 11. CONTACT SECTION -->
<?php require_once __DIR__ . '/includes/contact-section.php'; ?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
