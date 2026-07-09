/**
 * auth.js — Page de connexion / inscription.
 *  - Deux modes sur la même page (bascule sans rechargement).
 *  - Champs Nom et Prénom séparés à l'inscription.
 *  - Après succès : redirection vers ?redirect=... (la page d'où l'on venait,
 *    ex : la page détails avec les dates choisies), sinon l'accueil.
 */
(function () {
  'use strict';

  const t = (key) => window.i18n.t(key);
  const params = new URLSearchParams(location.search);

  let mode = params.get('mode') === 'register' ? 'register' : 'login';

  const form = document.getElementById('auth-form');
  const errorEl = document.getElementById('auth-error');

  /** Destination après connexion (jamais une URL externe : chemin relatif imposé). */
  function redirectTarget() {
    const target = params.get('redirect') || 'index.html';
    // Sécurité : refuse les URLs absolues (open redirect)
    return /^(https?:)?\/\//.test(target) ? 'index.html' : target;
  }

  function renderMode() {
    document.getElementById('fields-names').hidden = mode === 'login';
    document.getElementById('auth-title').dataset.i18n =
      mode === 'login' ? 'auth.loginTitle' : 'auth.registerTitle';
    document.getElementById('auth-submit').dataset.i18n =
      mode === 'login' ? 'auth.submitLogin' : 'auth.submitRegister';
    document.getElementById('auth-switch').dataset.i18n =
      mode === 'login' ? 'auth.noAccount' : 'auth.hasAccount';
    document.getElementById('a-password').autocomplete =
      mode === 'login' ? 'current-password' : 'new-password';
    window.i18n?.apply();
  }

  document.getElementById('auth-switch').addEventListener('click', () => {
    mode = mode === 'login' ? 'register' : 'login';
    errorEl.textContent = '';
    renderMode();
  });

  form.addEventListener('submit', async (e) => {
    e.preventDefault();
    errorEl.textContent = '';

    const email = document.getElementById('a-email').value.trim();
    const password = document.getElementById('a-password').value;

    try {
      if (mode === 'login') {
        await api.auth.login(email, password);
      } else {
        const lastName = document.getElementById('a-lastname').value.trim();
        const firstName = document.getElementById('a-firstname').value.trim();
        await api.auth.register(lastName, firstName, email, password);
      }
      // Retour vers la page d'origine (ex: détails chambre avec dates)
      location.href = redirectTarget();
    } catch (err) {
      errorEl.textContent = err.message;
    }
  });

  // Déjà connecté ? Inutile de rester ici.
  api.auth.me().then((user) => {
    if (user) location.href = redirectTarget();
  }).catch(() => {});

  renderMode();
})();
