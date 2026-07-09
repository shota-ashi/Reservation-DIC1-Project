/**
 * navbar.js — Header partagé par toutes les pages (style Hotels.com) :
 *   [ Logo ]        [ Chambres | Mes réservations ]        [ 🌐 | 🌙 | 🔔 | Bienvenue Prénom | Déconnexion ]
 * Si non connecté : [ Se connecter ] [ S'inscrire ] à droite.
 *
 * S'insère dans <header id="app-header"></header>.
 * Doit être chargé APRÈS api.js et AVANT i18n.js / theme.js.
 */
(function () {
  'use strict';

  const host = document.getElementById('app-header');
  if (!host) return;

  /** Rendu complet du header selon l'état de connexion. */
  function render(user) {
    host.className = 'header';
    host.innerHTML = `
      <div class="container header__inner">
        <a href="index.html" class="header__brand" data-i18n="brand">Hôtel Teranga</a>

        <nav class="header__nav">
          <a href="reservation.html" data-i18n="nav.rooms">Chambres</a>
          <a href="mes-reservations.html" id="nav-bookings" data-i18n="nav.myBookings" ${user ? '' : 'hidden'}>Mes réservations</a>
        </nav>

        <div class="header__actions">
          <select id="lang-select" class="lang-select" aria-label="Language">
            <option value="fr">🇫🇷 FR</option>
            <option value="en">🇬🇧 EN</option>
          </select>

          <button id="theme-toggle" class="btn btn--icon" aria-label="Changer de thème">
            <span class="theme-icon theme-icon--light">☀️</span>
            <span class="theme-icon theme-icon--dark">🌙</span>
          </button>

          ${user ? `
            <a href="mes-reservations.html" id="notif-bell" class="notif-bell" title="Notifications">
              🔔<span id="notif-badge" class="notif-badge" hidden></span>
            </a>
            <span class="user-name"><span data-i18n="nav.welcome">Bienvenue</span> ${escapeHtml(user.firstName)}</span>
            <button class="btn btn--ghost" id="btn-logout" data-i18n="nav.logout">Déconnexion</button>
          ` : `
            <a class="btn btn--ghost" href="login.html?mode=login&redirect=${redirectParam()}" data-i18n="nav.login">Se connecter</a>
            <a class="btn btn--primary" href="login.html?mode=register&redirect=${redirectParam()}" data-i18n="nav.register">S'inscrire</a>
          `}
        </div>
      </div>`;

    bindEvents(user);
    // Re-traduit les nouveaux nœuds si i18n est déjà initialisé
    window.i18n?.apply();
  }

  /** URL courante encodée, pour revenir ici après connexion. */
  function redirectParam() {
    return encodeURIComponent(location.pathname.split('/').pop() + location.search);
  }

  /** Échappe le HTML (le prénom vient de l'utilisateur). */
  function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text ?? '';
    return div.innerHTML;
  }

  function bindEvents(user) {
    // Sélecteur de langue : i18n.js s'y attache s'il n'est pas encore chargé ;
    // s'il l'est déjà (re-rendu), on rebranche nous-mêmes.
    const select = document.getElementById('lang-select');
    if (window.i18n) {
      select.value = window.i18n.getLang();
      select.addEventListener('change', () => window.i18n.setLang(select.value));
    }

    // Toggle de thème (theme.js n'est bindé qu'au premier chargement)
    document.getElementById('theme-toggle').addEventListener('click', () => {
      const root = document.documentElement;
      const next = root.dataset.theme === 'dark' ? 'light' : 'dark';
      root.dataset.theme = next;
      localStorage.setItem('theme', next);
    });

    if (user) {
      document.getElementById('btn-logout').addEventListener('click', async () => {
        await api.auth.logout().catch(() => {});
        location.href = 'index.html';
      });
      loadNotifications();
    }
  }

  /** Badge de notifications : nombre de séjours à venir confirmés. */
  async function loadNotifications() {
    try {
      const { bookings } = await api.get('api/bookings.php?action=mine');
      const today = new Date().toISOString().slice(0, 10);
      const upcoming = bookings.filter((b) => b.status === 'confirmed' && b.check_in >= today).length;
      const badge = document.getElementById('notif-badge');
      if (badge && upcoming > 0) {
        badge.textContent = upcoming;
        badge.hidden = false;
      }
    } catch { /* silencieux : le badge est optionnel */ }
  }

  /* ============ TRANSITIONS DE PAGE (fade) ============ */
  // Fade-out avant navigation : intercepte les clics sur les liens internes,
  // applique .page-leave (opacité 0) puis navigue après la transition.
  const FADE_MS = 180;

  function navigateWithFade(go) {
    document.body.classList.add('page-leave');
    setTimeout(go, FADE_MS);
  }

  // Si la page est restaurée depuis le cache arrière du navigateur (bfcache),
  // elle porte encore .page-leave : on la retire pour la rendre visible.
  window.addEventListener('pageshow', () => {
    document.body.classList.remove('page-leave');
  });

  document.addEventListener('click', (e) => {
    const link = e.target.closest('a[href]');
    if (!link || link.target === '_blank') return;
    if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey || e.defaultPrevented) return;
    const href = link.getAttribute('href');
    // Liens internes uniquement (pas d'ancres ni d'URLs externes)
    if (!href || href.startsWith('#') || /^[a-z]+:/i.test(href)) return;
    e.preventDefault();
    navigateWithFade(() => { location.href = link.href; });
  });

  /* ============ BOUTON RETOUR ============ */
  // Tout lien <a data-back data-back-fallback="page.html"> :
  // revient à la page précédente si l'on vient du site,
  // sinon va vers la page de repli indiquée par son href.
  document.querySelectorAll('a[data-back]').forEach((a) => {
    a.addEventListener('click', (e) => {
      const sameSite = document.referrer.startsWith(location.origin);
      if (sameSite && history.length > 1) {
        e.preventDefault();
        e.stopPropagation(); // court-circuite le gestionnaire de fade générique
        navigateWithFade(() => history.back());
      }
      // sinon : navigation normale vers le href (gérée par le fade générique)
    });
  });

  // 1. Rendu immédiat avec le cache local (pas d'attente réseau)
  render(api.auth.cachedUser());

  // 2. Vérification de la session PHP (source de vérité), re-rendu si différent
  api.auth.me().then((user) => {
    const cached = api.auth.cachedUser();
    // me() a déjà synchronisé le cache ; on re-rend si l'état a changé
    render(user);
    void cached;
  }).catch(() => { /* hors-ligne : on garde l'affichage du cache */ });
})();
