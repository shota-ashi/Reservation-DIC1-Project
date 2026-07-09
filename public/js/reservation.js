/**
 * reservation.js — Page de réservation :
 * formulaire de recherche/filtres + grille de résultats.
 * Le bouton "Réserver" mène à la page détails avec les dates choisies
 * (la confirmation s'y fait, avec redirection login si besoin).
 */
(function () {
  'use strict';

  const t = (key) => window.i18n.t(key);

  const grid = document.getElementById('rooms-grid');
  const status = document.getElementById('rooms-status');
  const form = document.getElementById('filters-form');
  const checkinInput = document.getElementById('f-checkin');
  const checkoutInput = document.getElementById('f-checkout');

  let rooms = [];

  /** Construit la query string à partir des filtres remplis. */
  function buildQuery() {
    const params = new URLSearchParams();
    const fields = {
      checkIn: checkinInput.value,
      checkOut: checkoutInput.value,
      type: document.getElementById('f-type').value,
      capacity: document.getElementById('f-capacity').value,
      maxPrice: document.getElementById('f-maxprice').value,
    };
    for (const [key, value] of Object.entries(fields)) {
      if (value) params.set(key, value);
    }
    return params.toString();
  }

  async function loadRooms() {
    status.textContent = t('rooms.loading');
    grid.innerHTML = '';
    try {
      const query = buildQuery();
      const data = await api.get('api/rooms.php' + (query ? `?${query}` : ''));
      rooms = data.rooms;
      render();
    } catch (err) {
      status.textContent = err.status ? err.message : t('rooms.error');
    }
  }

  function render() {
    grid.innerHTML = '';
    if (rooms.length === 0) {
      status.textContent = t('rooms.none');
      return;
    }
    status.textContent = '';
    const dates = {
      checkIn: checkinInput.value,
      checkOut: checkoutInput.value,
      guests: document.getElementById('f-capacity').value,
    };
    for (const room of rooms) {
      grid.append(roomsUI.createRoomCard(room, { action: 'book', dates }));
    }
  }

  /* ---------- Événements ---------- */
  form.addEventListener('submit', (e) => {
    e.preventDefault();
    loadRooms();
  });
  document.getElementById('filters-reset').addEventListener('click', () => {
    // Laisse le reset natif vider les champs, puis recharge tout
    setTimeout(loadRooms, 0);
  });

  // Empêche de choisir des dates passées (calendrier natif)
  const today = new Date().toISOString().slice(0, 10);
  checkinInput.min = today;
  checkoutInput.min = today;
  checkinInput.addEventListener('change', () => {
    checkoutInput.min = checkinInput.value || today;
  });

  document.addEventListener('langchange', render);

  loadRooms();
})();
