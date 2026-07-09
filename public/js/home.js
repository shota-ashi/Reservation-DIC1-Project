/**
 * home.js — Page d'accueil : grille des chambres disponibles
 * (sans formulaire : la recherche se fait sur reservation.html).
 */
(function () {
  'use strict';

  const t = (key) => window.i18n.t(key);
  const grid = document.getElementById('rooms-grid');
  const status = document.getElementById('rooms-status');

  let rooms = [];

  async function loadRooms() {
    try {
      const data = await api.get('api/rooms.php');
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
    for (const room of rooms) {
      grid.append(roomsUI.createRoomCard(room, { action: 'details' }));
    }
  }

  // Re-rendre quand la langue change (badges, boutons, prix)
  document.addEventListener('langchange', render);

  loadRooms();
})();
