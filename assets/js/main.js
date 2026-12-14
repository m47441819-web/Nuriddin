/**
 * Umumiy O'rta Ta'lim Maktabi — Frontend Interactions & Motion Engine
 * Dependencies: jQuery, GSAP, ScrollTrigger, Swiper
 */

(function ($) {
  'use strict';

  const cfg = window.APP_CONFIG || {
    baseUrl: '',
    csrfToken: '',
    fallbackSchoolImg: 'assets/images/placeholder-school.svg',
    fallbackPortraitImg: 'assets/images/placeholder-portrait.svg',
  };

  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function apiPath(endpoint) {
    const base = (cfg.baseUrl || '').replace(/\/+$/, '');
    return base + '/' + endpoint.replace(/^\/+/, '');
  }

  function escapeHtml(str) {
    return String(str || '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  /* 1. Image Fallback Guard */
  function attachImageFallbacks(scope) {
    $(scope).find('img[data-fallback]').each(function () {
      const $img = $(this);
      if ($img.data('fallbackBound')) return;
      $img.data('fallbackBound', true);

      $img.on('error', function () {
        if ($img.data('fallbackApplied')) return;
        $img.data('fallbackApplied', true);
        const type = $img.attr('data-fallback');
        $img.attr('src', type === 'portrait' ? cfg.fallbackPortraitImg : cfg.fallbackSchoolImg);
      });
    });
  }

  /* 2. Page Loader Transition */
  function hidePageLoader() {
    const $loader = $('#pageLoader');
    if ($loader.length) {
      setTimeout(() => $loader.addClass('is-hidden'), 180);
    }
  }

  /* 3. Sticky Header */
  function initHeader() {
    const $header = $('#siteHeader');
    if (!$header.length) return;

    const updateScroll = () => {
      if (window.scrollY > 36) {
        $header.addClass('is-scrolled');
      } else {
        $header.removeClass('is-scrolled');
      }
    };
    updateScroll();
    $(window).on('scroll', updateScroll);
  }

  /* 4. Mobile Drawer */
  function initMobileDrawer() {
    const $drawer = $('#mobileDrawer');
    if (!$drawer.length) return;

    const open = () => {
      $drawer.addClass('is-open').attr('aria-hidden', 'false');
      $('body').css('overflow', 'hidden');
    };
    const close = () => {
      $drawer.removeClass('is-open').attr('aria-hidden', 'true');
      $('body').css('overflow', '');
    };

    $('#openMobileMenu').on('click', open);
    $('#closeMobileMenu').on('click', close);
    $drawer.find('a').on('click', close);
  }

  /* 5. Global AJAX Search Modal */
  function initSearchModal() {
    const $modal = $('#searchModal');
    const $input = $('#globalSearchInput');
    const $results = $('#globalSearchResults');
    if (!$modal.length) return;

    let timer = null;

    const open = () => {
      $modal.addClass('is-open').attr('aria-hidden', 'false');
      setTimeout(() => $input.trigger('focus'), 80);
    };
    const close = () => {
      $modal.removeClass('is-open').attr('aria-hidden', 'true');
    };

    $('#openSearchBtn').on('click', open);
    $('#closeSearchBtn').on('click', close);
    $modal.on('click', function (e) {
      if (e.target === this) close();
    });

    $(document).on('keydown', function (e) {
      if (e.key === 'Escape') {
        close();
        closeLightbox();
        $('#mobileDrawer').removeClass('is-open').attr('aria-hidden', 'true');
        $('body').css('overflow', '');
      }
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        open();
      }
    });

    $input.on('input', function () {
      const q = $.trim($(this).val());
      clearTimeout(timer);

      if (q.length < 2) {
        $results.html('<div class="search-empty">Kamida 2 ta belgi kiriting — yangiliklar, ustozlar, tadbirlar va yutuqlar bo\'yicha tezkor qidiruv.</div>');
        return;
      }

      $results.html('<div class="search-empty"><i class="fa-solid fa-spinner fa-spin"></i> Qidirilmoqda...</div>');

      timer = setTimeout(() => {
        $.getJSON(apiPath('api/search.php'), { q })
          .done((res) => {
            if (!res.success || !res.results || !res.results.length) {
              $results.html('<div class="search-empty">Ushbu so\'rov bo\'yicha natija topilmadi.</div>');
              return;
            }
            const html = res.results
              .map((item) => `
                <a href="${escapeHtml(item.url)}" class="search-result-item">
                  <div>
                    <div class="search-result-item__title">${escapeHtml(item.title)}</div>
                    <div class="search-result-item__sub">${escapeHtml(item.subtitle)}</div>
                  </div>
                  <span class="search-result-item__badge">${escapeHtml(item.type)}</span>
                </a>
              `)
              .join('');
            $results.html(html);
          })
          .fail(() => {
            $results.html('<div class="search-empty">Qidiruv xizmatiga ulanishda xatolik yuz berdi.</div>');
          });
      }, 260);
    });
  }

  /* 6. GSAP Animations & ScrollTrigger */
  function initAnimations() {
    if (prefersReducedMotion || typeof gsap === 'undefined') {
      // Immediately populate counters without animation when reduced motion is enabled
      $('.counter').each(function () {
        $(this).text($(this).data('target'));
      });
      return;
    }

    if (typeof ScrollTrigger !== 'undefined') {
      gsap.registerPlugin(ScrollTrigger);
    }

    // Hero Entrance
    if ($('.hero').length) {
      const heroTl = gsap.timeline({ defaults: { ease: 'power3.out' } });
      heroTl
        .from('.hero__img', { scale: 1.12, duration: 1.35 })
        .from('.gs-hero-title', { y: 34, opacity: 0, duration: 0.9 }, '-=1.0')
        .from('.gs-hero-fade', { y: 22, opacity: 0, stagger: 0.12, duration: 0.75 }, '-=0.65')
        .from('.gs-hero-card', { y: 26, opacity: 0, duration: 0.8 }, '-=0.55');

      if (typeof ScrollTrigger !== 'undefined') {
        gsap.to('.hero__img', {
          yPercent: 12,
          ease: 'none',
          scrollTrigger: {
            trigger: '.hero',
            start: 'top top',
            end: 'bottom top',
            scrub: true,
          },
        });
      }
    }

    // Scroll Reveals
    if (typeof ScrollTrigger !== 'undefined') {
      gsap.utils.toArray('.reveal-up').forEach((el) => {
        gsap.from(el, {
          y: 28,
          opacity: 0,
          duration: 0.75,
          ease: 'power2.out',
          clearProps: 'transform,opacity',
          scrollTrigger: {
            trigger: el,
            start: 'top 88%',
            once: true,
          },
        });
      });

      // Image Reveal Mask
      gsap.utils.toArray('.image-reveal img').forEach((img) => {
        gsap.from(img, {
          scale: 1.09,
          duration: 1.1,
          ease: 'power3.out',
          scrollTrigger: {
            trigger: img,
            start: 'top 85%',
            once: true,
          },
        });
      });

      // Animated Counters
      gsap.utils.toArray('.counter').forEach((counter) => {
        const target = parseInt(counter.getAttribute('data-target') || '0', 10);
        const obj = { val: 0 };
        gsap.to(obj, {
          val: target,
          duration: 1.8,
          ease: 'power2.out',
          scrollTrigger: {
            trigger: counter,
            start: 'top 90%',
            once: true,
          },
          onUpdate: () => {
            counter.textContent = Math.round(obj.val).toLocaleString('uz-UZ');
          },
        });
      });
    }
  }

  /* 7. Swiper Testimonials */
  function initSwiper() {
    if (typeof Swiper === 'undefined' || !$('#testimonialsSwiper').length) return;

    new Swiper('#testimonialsSwiper', {
      slidesPerView: 1,
      spaceBetween: 24,
      loop: $('.swiper-slide').length > 3,
      speed: prefersReducedMotion ? 0 : 650,
      autoplay: prefersReducedMotion
        ? false
        : { delay: 5500, disableOnInteraction: false },
      navigation: {
        prevEl: '#testimonialPrev',
        nextEl: '#testimonialNext',
      },
      breakpoints: {
        768: { slidesPerView: 2 },
        1100: { slidesPerView: 3 },
      },
    });
  }

  /* 8. Gallery AJAX Filter & Lightbox */
  let lightboxItems = [];
  let lightboxIndex = 0;

  function collectLightboxItems() {
    lightboxItems = [];
    $('[data-lightbox-item]').each(function (idx) {
      const $el = $(this);
      $el.attr('data-lb-index', idx);
      lightboxItems.push({
        src: $el.attr('data-src'),
        title: $el.attr('data-title'),
        caption: $el.attr('data-caption'),
      });
    });
  }

  function openLightbox(index) {
    if (!lightboxItems.length) return;
    lightboxIndex = (index + lightboxItems.length) % lightboxItems.length;
    const item = lightboxItems[lightboxIndex];

    $('#lightboxImg').attr('src', item.src).attr('alt', item.title);
    $('#lightboxTitle').text(item.title || '');
    $('#lightboxDesc').text(item.caption || '');
    $('#galleryLightbox').addClass('is-open').attr('aria-hidden', 'false');
    $('body').css('overflow', 'hidden');

    if (!prefersReducedMotion && typeof gsap !== 'undefined') {
      gsap.fromTo('#lightboxImg', { scale: 0.94, opacity: 0 }, { scale: 1, opacity: 1, duration: 0.3, ease: 'power2.out' });
    }
  }

  function closeLightbox() {
    const $lb = $('#galleryLightbox');
    if (!$lb.hasClass('is-open')) return;
    $lb.removeClass('is-open').attr('aria-hidden', 'true');
    $('body').css('overflow', '');
  }

  function initGalleryAndLightbox() {
    collectLightboxItems();

    $(document).on('click', '[data-lightbox-item]', function () {
      const idx = parseInt($(this).attr('data-lb-index') || '0', 10);
      openLightbox(idx);
    });

    $('#lightboxClose').on('click', closeLightbox);
    $('#lightboxPrev').on('click', () => openLightbox(lightboxIndex - 1));
    $('#lightboxNext').on('click', () => openLightbox(lightboxIndex + 1));
    $('#galleryLightbox').on('click', function (e) {
      if (e.target === this) closeLightbox();
    });

    $(document).on('keydown', function (e) {
      if (!$('#galleryLightbox').hasClass('is-open')) return;
      if (e.key === 'ArrowLeft') openLightbox(lightboxIndex - 1);
      if (e.key === 'ArrowRight') openLightbox(lightboxIndex + 1);
    });

    // AJAX category filter
    const $filterBar = $('[data-gallery-filter="ajax"]');
    const $grid = $('#galleryGrid');
    if (!$filterBar.length || !$grid.length) return;

    $filterBar.on('click', '.filter-btn', function () {
      const $btn = $(this);
      const category = $btn.attr('data-category') || 'Barchasi';
      $filterBar.find('.filter-btn').removeClass('is-active');
      $btn.addClass('is-active');

      $.getJSON(apiPath('api/gallery.php'), {
        category: category === 'Barchasi' ? '' : category,
        limit: $grid.closest('#gallery').length ? 8 : 48,
      }).done((res) => {
        if (!res.success) return;
        if (!res.items.length) {
          $grid.html('<p style="color: var(--muted);">Bu toifada hozircha suratlar mavjud emas.</p>');
          collectLightboxItems();
          return;
        }
        const html = res.items
          .map((item) => `
            <figure class="gallery-item" data-lightbox-item data-src="${escapeHtml(item.image_url)}" data-title="${escapeHtml(item.title)}" data-caption="${escapeHtml(item.caption)}">
              <img src="${escapeHtml(item.image_url)}" alt="${escapeHtml(item.title)}" loading="lazy" data-fallback="school">
              <figcaption class="gallery-item__overlay">
                <span class="gallery-item__cat">${escapeHtml(item.category)}</span>
                <h3 class="gallery-item__title">${escapeHtml(item.title)}</h3>
              </figcaption>
            </figure>
          `)
          .join('');
        $grid.html(html);
        attachImageFallbacks($grid);
        collectLightboxItems();

        if (!prefersReducedMotion && typeof gsap !== 'undefined') {
          gsap.from($grid.find('.gallery-item'), {
            y: 18,
            opacity: 0,
            stagger: 0.05,
            duration: 0.45,
            ease: 'power2.out',
            clearProps: 'transform,opacity',
          });
        }
      });
    });
  }

  /* 9. Contact Form AJAX Submission */
  function initContactForm() {
    const $form = $('#contactForm');
    if (!$form.length) return;

    const $alert = $('#contactFormAlert');
    const $btn = $('#contactSubmitBtn');

    $form.on('submit', function (e) {
      e.preventDefault();
      $form.find('.form-error').text('');
      $alert.removeClass('is-success is-error').hide();

      const originalHtml = $btn.html();
      $btn.prop('disabled', true).html('<i class="fa-solid fa-spinner fa-spin"></i> <span>Yuborilmoqda...</span>');

      $.ajax({
        url: $form.attr('action'),
        method: 'POST',
        data: $form.serialize(),
        dataType: 'json',
        headers: {
          'X-CSRF-Token': cfg.csrfToken || '',
        },
      })
        .done((res) => {
          if (res.success) {
            $alert.addClass('is-success').text(res.message).fadeIn(200);
            $form[0].reset();
          } else {
            $alert.addClass('is-error').text(res.message || 'Xatolik yuz berdi.').fadeIn(200);
          }
        })
        .fail((xhr) => {
          const res = xhr.responseJSON || {};
          if (res.errors) {
            Object.keys(res.errors).forEach((field) => {
              $form.find(`[data-error-for="${field}"]`).text(res.errors[field]);
            });
          }
          $alert
            .addClass('is-error')
            .text(res.message || 'Ma\'lumotlarni tekshirib qayta urinib ko\'ring.')
            .fadeIn(200);
        })
        .always(() => {
          $btn.prop('disabled', false).html(originalHtml);
        });
    });
  }

  /* Initialize All Modules */
  $(document).ready(function () {
    attachImageFallbacks(document);
    hidePageLoader();
    initHeader();
    initMobileDrawer();
    initSearchModal();
    initAnimations();
    initSwiper();
    initGalleryAndLightbox();
    initContactForm();
  });
})(jQuery);
