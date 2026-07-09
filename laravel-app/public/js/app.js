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
  }
})();
