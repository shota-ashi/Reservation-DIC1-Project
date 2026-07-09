/**
 * i18n.js — Internationalisation FR / EN.
 * Les traductions vivent dans /locales/{fr,en}.json.
 * Chaque élément traduisible porte l'attribut data-i18n="clé".
 * La langue choisie est persistée dans localStorage ('lang').
 *
 * Expose window.i18n = { t(key), getLang(), setLang(lang), apply() }
 */
(function () {
  'use strict';

  const STORAGE_KEY = 'lang';
  const SUPPORTED = ['fr', 'en'];
  let currentLang = localStorage.getItem(STORAGE_KEY) || 'fr';
  let translations = {};

  /** Traduit une clé (retourne la clé elle-même si absente : facile à repérer). */
  function t(key) {
    return translations[key] ?? key;
  }

  /** Applique les traductions à tous les éléments [data-i18n] du DOM. */
  function applyTranslations() {
    document.querySelectorAll('[data-i18n]').forEach((el) => {
      el.textContent = t(el.dataset.i18n);
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach((el) => {
      el.placeholder = t(el.dataset.i18nPlaceholder);
    });
    document.documentElement.lang = currentLang;
  }

  /** Charge le fichier JSON de la langue puis rafraîchit la page. */
  async function setLang(lang) {
    if (!SUPPORTED.includes(lang)) lang = 'fr';
    try {
      const res = await fetch(`locales/${lang}.json`);
      translations = await res.json();
      currentLang = lang;
      localStorage.setItem(STORAGE_KEY, lang);
      applyTranslations();
      // Notifie le reste de l'app (ex: re-rendre les listes dynamiques)
      document.dispatchEvent(new CustomEvent('langchange', { detail: { lang } }));
    } catch (err) {
      console.error('i18n: impossible de charger', lang, err);
    }
  }

  // Initialisation : le sélecteur est créé par navbar.js (chargé avant)
  const select = document.getElementById('lang-select');
  if (select) {
    select.value = currentLang;
    select.addEventListener('change', () => setLang(select.value));
  }
  setLang(currentLang);

  window.i18n = { t, setLang, getLang: () => currentLang, apply: applyTranslations };
})();
