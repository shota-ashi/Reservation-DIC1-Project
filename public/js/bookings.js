/**
 * bookings.js — Page "Mes réservations" :
 * historique du client connecté + annulation des séjours à venir.
 * Redirige vers la page de connexion si non connecté.
 */
(function () {
  'use strict';

  const t = (key) => window.i18n.t(key);
  const list = document.getElementById('bookings-list');
  const status = document.getElementById('bookings-status');

  let bookings = [];

  const formatter = () =>
    new Intl.NumberFormat(window.i18n.getLang() === 'fr' ? 'fr-FR' : 'en-US');

  async function load() {
    try {
      const data = await api.get('api/bookings.php?action=mine');
      bookings = data.bookings;
      render();
    } catch (err) {
      if (err.status === 401) {
        // Non connecté : direction login, puis retour ici
        api.auth.setCachedUser(null);
        location.href = 'login.html?mode=login&redirect=mes-reservations.html';
        return;
      }
      status.textContent = err.message;
    }
  }

  function render() {
    list.innerHTML = '';
    if (bookings.length === 0) {
      status.innerHTML = '';
      const p = document.createElement('p');
      p.textContent = t('bookings.empty');
      const link = document.createElement('a');
      link.href = 'reservation.html';
      link.className = 'btn btn--primary';
      link.textContent = t('bookings.browse');
      status.append(p, link);
      return;
    }
    status.textContent = '';

    const today = new Date().toISOString().slice(0, 10);

    for (const booking of bookings) {
      const card = document.createElement('article');
      card.className = 'booking-row';

      const img = document.createElement('img');
      img.className = 'booking-row__img';
      img.src = booking.image_url || '';
      img.alt = booking.room_name;
      img.loading = 'lazy';

      const info = document.createElement('div');
      info.className = 'booking-row__info';

      const title = document.createElement('a');
      title.className = 'booking-row__title';
      title.href = `chambre-details.html?id=${booking.room_id}`;
      title.textContent = booking.room_name;

      const dates = document.createElement('p');
      dates.className = 'booking-row__dates';
      dates.textContent = `📅 ${booking.check_in} → ${booking.check_out} · 👥 ${booking.guests} ${t('bookings.guests')}`;

      const price = document.createElement('p');
      price.className = 'booking-row__price';
      price.textContent = `${formatter().format(booking.total_price)} FCFA`;

      info.append(title, dates, price);

      const side = document.createElement('div');
      side.className = 'booking-row__side';

      const badge = document.createElement('span');
      badge.className = `status status--${booking.status}`;
      badge.textContent = t(`bookings.status.${booking.status}`);
      side.append(badge);

      // Annulable : confirmée et pas encore commencée
      if (booking.status === 'confirmed' && booking.check_in > today) {
        const cancelBtn = document.createElement('button');
        cancelBtn.className = 'btn btn--danger';
        cancelBtn.textContent = t('bookings.cancel');
        cancelBtn.addEventListener('click', () => cancelBooking(booking.id));
        side.append(cancelBtn);
      }

      card.append(img, info, side);
      list.append(card);
    }
  }

  async function cancelBooking(id) {
    if (!confirm(t('bookings.cancelConfirm'))) return;
    try {
      await api.post(`api/bookings.php?action=cancel&id=${id}`);
      await load(); // rafraîchit la liste (statut Annulée)
    } catch (err) {
      alert(err.message);
    }
  }

  document.addEventListener('langchange', render);

  load();
})();
