/**
 * api.js — Client HTTP pour l'API PHP.
 * La session est gérée côté serveur (cookie PHPSESSID envoyé automatiquement
 * en same-origin). On garde une copie de l'utilisateur en localStorage
 * uniquement pour l'affichage instantané de la navbar.
 *
 * Expose window.api = { get, post, put, del, auth: {...} }
 */
(function () {
  'use strict';

  const USER_KEY = 'user';

  /** Requête générique. Lève une Error(message) si le serveur répond en erreur. */
  async function request(method, url, body) {
    const res = await fetch(url, {
      method,
      headers: body ? { 'Content-Type': 'application/json' } : undefined,
      body: body ? JSON.stringify(body) : undefined,
    });

    const data = await res.json().catch(() => ({}));
    if (!res.ok) {
      const err = new Error(data.message || `Erreur HTTP ${res.status}`);
      err.code = data.error;
      err.status = res.status;
      throw err;
    }
    return data;
  }

  window.api = {
    get: (url) => request('GET', url),
    post: (url, body) => request('POST', url, body),
    put: (url, body) => request('PUT', url, body),
    del: (url) => request('DELETE', url),

    /** Gestion de la session côté client (cache d'affichage). */
    auth: {
      /** Cache local de l'utilisateur (affichage navbar sans attendre le réseau). */
      cachedUser() {
        try { return JSON.parse(localStorage.getItem(USER_KEY)); }
        catch { return null; }
      },

      setCachedUser(user) {
        if (user) localStorage.setItem(USER_KEY, JSON.stringify(user));
        else localStorage.removeItem(USER_KEY);
      },

      /** Vérifie la session PHP (source de vérité) et synchronise le cache. */
      async me() {
        const { user } = await request('GET', 'api/auth.php?action=me');
        this.setCachedUser(user);
        return user;
      },

      async login(email, password) {
        const { user } = await request('POST', 'api/auth.php?action=login', { email, password });
        this.setCachedUser(user);
        return user;
      },

      async register(lastName, firstName, email, password) {
        const { user } = await request('POST', 'api/auth.php?action=register', { lastName, firstName, email, password });
        this.setCachedUser(user);
        return user;
      },

      async logout() {
        await request('POST', 'api/auth.php?action=logout');
        this.setCachedUser(null);
      },
    },
  };
})();
