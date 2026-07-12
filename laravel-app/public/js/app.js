/**
 * app.js — Interactivité légère (le rendu est fait côté serveur par Blade) :
 *  - mode sombre / clair persistant (localStorage)
 *  - sélecteur de langue (navigue vers /lang/{locale})
 *  - transitions de page en fondu
 *  - carousel de la page détails
 */
(function () {
  'use strict';

  /* ============ THÈME SOMBRE / CLAIR ============ */
  const themeToggle = document.getElementById('theme-toggle');
  themeToggle?.addEventListener('click', () => {
    const root = document.documentElement;
    const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
    root.dataset.theme = next;
    localStorage.setItem('theme', next);
  });

  /* ============ LANGUE FR / EN ============ */
  const langSelect = document.getElementById('lang-select');
  langSelect?.addEventListener('change', () => {
    // data-url = route('lang.switch', ':locale')
    location.href = langSelect.dataset.url.replace(':locale', langSelect.value);
  });

  /* ============ TRANSITIONS DE PAGE (fade) ============ */
  const FADE_MS = 180;

  function navigateWithFade(go) {
    document.body.classList.add('page-leave');
    setTimeout(go, FADE_MS);
  }

  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href]');
    if (!link || link.target === '_blank') return;
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.defaultPrevented) return;
    const href = link.getAttribute('href');
    if (!href || href.startsWith('#') || /^[a-z]+:/i.test(href) && !href.startsWith(location.origin)) return;
    e.preventDefault();
    navigateWithFade(() => { location.href = link.href; });
  });

  // Bouton retour : revient à la page précédente si l'on vient du site
  document.querySelectorAll('a[data-back]').forEach((a) => {
    a.addEventListener('click', (e) => {
      if (document.referrer.startsWith(location.origin) && history.length > 1) {
        e.preventDefault();
        e.stopPropagation();
        navigateWithFade(() => history.back());
      }
    });
  });

  // Page restaurée depuis le bfcache : retirer l'opacité 0
  window.addEventListener('pageshow', () => {
    document.body.classList.remove('page-leave');
  });

  /* ============ FORMULAIRE DE CONTACT (ouvre le client mail prérempli) ============ */
  const contactForm = document.getElementById('contact-form');
  contactForm?.addEventListener('submit', (e) => {
    e.preventDefault();
    const name = document.getElementById('c-name').value.trim();
    const from = document.getElementById('c-email').value.trim();
    const message = document.getElementById('c-message').value.trim();
    const subject = encodeURIComponent(`[Hôtel Teranga] Message de ${name}`);
    const body = encodeURIComponent(`${message}\n\n— ${name} (${from})`);
    location.href = `mailto:${contactForm.dataset.email}?subject=${subject}&body=${body}`;
  });

  /* ============ CAROUSEL (page détails) ============ */
  const carousel = document.querySelector('.carousel[data-images]');
  if (carousel) {
    const images = JSON.parse(carousel.dataset.images || '[]');
    const img = document.getElementById('carousel-img');
    const dots = document.getElementById('carousel-dots');
    let current = 0;

    function show(index) {
      if (images.length === 0) return;
      current = (index + images.length) % images.length;
      img.src = images[current];
      dots.querySelectorAll('.carousel__dot').forEach((dot, i) => {
        dot.classList.toggle('carousel__dot--active', i === current);
      });
    }

    images.forEach((_, i) => {
      const dot = document.createElement('button');
      dot.type = 'button';
      dot.className = 'carousel__dot' + (i === 0 ? ' carousel__dot--active' : '');
      dot.setAttribute('aria-label', `Photo ${i + 1}`);
      dot.addEventListener('click', () => show(i));
      dots.append(dot);
    });

    document.getElementById('carousel-prev')?.addEventListener('click', () => show(current - 1));
    document.getElementById('carousel-next')?.addEventListener('click', () => show(current + 1));

    /* ============ LIGHTBOX (clic sur la photo → plein écran) ============ */
    const lightbox = document.createElement('div');
    lightbox.className = 'lightbox';
    lightbox.innerHTML = `
      <button type="button" class="lightbox__close" aria-label="Fermer">✕</button>
      <button type="button" class="lightbox__nav lightbox__nav--prev" aria-label="Précédente">‹</button>
      <img class="lightbox__img" alt="" />
      <button type="button" class="lightbox__nav lightbox__nav--next" aria-label="Suivante">›</button>
      <p class="lightbox__counter"></p>`;
    document.body.append(lightbox);

    const lbImg = lightbox.querySelector('.lightbox__img');
    const lbCounter = lightbox.querySelector('.lightbox__counter');
    let lbIndex = 0;

    function lbShow(index) {
      lbIndex = (index + images.length) % images.length;
      lbImg.src = images[lbIndex];
      lbCounter.textContent = `${lbIndex + 1} / ${images.length}`;
      lightbox.querySelectorAll('.lightbox__nav').forEach((b) => {
        b.style.display = images.length > 1 ? '' : 'none';
      });
    }

    function lbOpen(index) {
      lbShow(index);
      lightbox.classList.add('lightbox--open');
      document.body.style.overflow = 'hidden';
    }

    function lbClose() {
      lightbox.classList.remove('lightbox--open');
      document.body.style.overflow = '';
    }

    img.addEventListener('click', () => lbOpen(current));
    lightbox.querySelector('.lightbox__close').addEventListener('click', lbClose);
    lightbox.querySelector('.lightbox__nav--prev').addEventListener('click', () => lbShow(lbIndex - 1));
    lightbox.querySelector('.lightbox__nav--next').addEventListener('click', () => lbShow(lbIndex + 1));
    // Clic sur le fond sombre (pas sur l'image) : fermer
    lightbox.addEventListener('click', (e) => { if (e.target === lightbox) lbClose(); });
    document.addEventListener('keydown', (e) => {
      if (!lightbox.classList.contains('lightbox--open')) return;
      if (e.key === 'Escape') lbClose();
      if (e.key === 'ArrowLeft') lbShow(lbIndex - 1);
      if (e.key === 'ArrowRight') lbShow(lbIndex + 1);
    });
  }
})();
