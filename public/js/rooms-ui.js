/**
 * rooms-ui.js — Rendu partagé des cartes de chambres
 * (utilisé par la page d'accueil et la page de réservation).
 *
 * Expose window.roomsUI = { createRoomCard(room, options) }
 */
(function () {
  'use strict';

  const t = (key) => window.i18n.t(key);

  /**
   * Crée une carte de chambre.
   * @param {object} room
   * @param {object} options
   *   options.action : 'details' (Voir les détails) | 'book' (Réserver)
   *   options.dates  : { checkIn, checkOut, guests } propagés vers la page détails
   */
  function createRoomCard(room, options = {}) {
    const { action = 'details', dates = {} } = options;

    // Lien vers la page détails, avec les dates choisies en query string
    const params = new URLSearchParams({ id: room.id });
    if (dates.checkIn) params.set('checkIn', dates.checkIn);
    if (dates.checkOut) params.set('checkOut', dates.checkOut);
    if (dates.guests) params.set('guests', dates.guests);
    const detailsUrl = `chambre-details.html?${params}`;

    const card = document.createElement('article');
    card.className = 'room-card';

    // Contenu inséré via textContent / attributs => pas d'injection HTML
    const img = document.createElement('img');
    img.className = 'room-card__img';
    img.src = room.image_url || '';
    img.alt = room.name;
    img.loading = 'lazy';

    const body = document.createElement('div');
    body.className = 'room-card__body';

    const top = document.createElement('div');
    top.className = 'room-card__top';
    const title = document.createElement('h3');
    title.className = 'room-card__title';
    title.textContent = room.name;
    const badge = document.createElement('span');
    badge.className = 'badge';
    badge.textContent = t(`filters.type.${room.type}`);
    top.append(title, badge);

    const meta = document.createElement('div');
    meta.className = 'room-card__meta';
    const capacity = document.createElement('span');
    capacity.textContent = `👥 ${room.capacity} ${t('rooms.capacity')}`;
    const price = document.createElement('span');
    price.className = 'room-card__price';
    const formatter = new Intl.NumberFormat(window.i18n.getLang() === 'fr' ? 'fr-FR' : 'en-US');
    price.innerHTML = `${formatter.format(room.base_price)} FCFA <small>${t('rooms.perNight')}</small>`;
    meta.append(capacity, price);

    const btn = document.createElement('a');
    btn.href = detailsUrl;
    btn.className = action === 'book' ? 'btn btn--primary' : 'btn btn--ghost btn--block';
    btn.textContent = t(action === 'book' ? 'rooms.book' : 'rooms.details');

    body.append(top, meta, btn);
    card.append(img, body);
    return card;
  }

  window.roomsUI = { createRoomCard };
})();
