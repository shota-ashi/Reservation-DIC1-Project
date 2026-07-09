/**
 * details.js — Page détails d'une chambre :
 *  - galerie carousel (photos de room_images)
 *  - description, équipements, prix
 *  - vérification de disponibilité + devis saisonnier
 *  - réservation : redirige vers login.html si non connecté,
 *    en mémorisant la page courante pour y revenir après connexion.
 */
(function () {
  'use strict';

  const t = (key) => window.i18n.t(key);
  const params = new URLSearchParams(location.search);
  const roomId = parseInt(params.get('id'), 10);

  const statusEl = document.getElementById('details-status');
  const content = document.getElementById('details-content');
  const checkinInput = document.getElementById('b-checkin');
  const checkoutInput = document.getElementById('b-checkout');
  const guestsInput = document.getElementById('b-guests');
  const quotePanel = document.getElementById('quote-panel');
  const successPanel = document.getElementById('booking-success');
  const errorEl = document.getElementById('booking-error');

  let room = null;
  let images = [];
  let currentImage = 0;
  let lastQuote = null;

  const formatter = () =>
    new Intl.NumberFormat(window.i18n.getLang() === 'fr' ? 'fr-FR' : 'en-US');

  /* ============ CHARGEMENT ============ */
  async function load() {
    if (!roomId) {
      statusEl.textContent = t('details.notFound');
      return;
    }
    try {
      room = await api.get(`api/rooms.php?id=${roomId}`);
      images = room.images;
      render();
      content.hidden = false;
      statusEl.textContent = '';
    } catch (err) {
      statusEl.textContent = err.status === 404 ? t('details.notFound') : err.message;
    }
  }

  /* ============ RENDU ============ */
  function render() {
    if (!room) return;
    document.title = `Hôtel Teranga — ${room.name}`;
    document.getElementById('room-name').textContent = room.name;
    document.getElementById('room-type').textContent = t(`filters.type.${room.type}`);
    document.getElementById('room-meta').textContent =
      `👥 ${room.capacity} ${t('rooms.capacity')} · N° ${room.room_number}`;
    document.getElementById('room-desc').textContent = room.description || '';
    document.getElementById('room-price').innerHTML =
      `${formatter().format(room.base_price)} FCFA <small>${t('rooms.perNight')}</small>`;

    // Équipements (clés traduites : amenity.wifi, amenity.clim, ...)
    const list = document.getElementById('room-amenities');
    list.innerHTML = '';
    for (const key of room.amenities) {
      const li = document.createElement('li');
      li.textContent = t(`amenity.${key}`);
      list.append(li);
    }

    guestsInput.max = room.capacity;
    renderCarousel();
  }

  /* ============ CAROUSEL ============ */
  function renderCarousel() {
    const img = document.getElementById('carousel-img');
    img.src = images[currentImage] || room.image_url || '';
    img.alt = `${room.name} — photo ${currentImage + 1}/${images.length}`;

    const dots = document.getElementById('carousel-dots');
    dots.innerHTML = '';
    images.forEach((_, i) => {
      const dot = document.createElement('button');
      dot.className = 'carousel__dot' + (i === currentImage ? ' carousel__dot--active' : '');
      dot.setAttribute('aria-label', `Photo ${i + 1}`);
      dot.addEventListener('click', () => showImage(i));
      dots.append(dot);
    });
  }

  function showImage(index) {
    currentImage = (index + images.length) % images.length;
    renderCarousel();
  }

  document.getElementById('carousel-prev').addEventListener('click', () => showImage(currentImage - 1));
  document.getElementById('carousel-next').addEventListener('click', () => showImage(currentImage + 1));

  /* ============ DISPONIBILITÉ + DEVIS ============ */
  document.getElementById('booking-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    errorEl.textContent = '';
    successPanel.hidden = true;
    quotePanel.hidden = true;

    const checkIn = checkinInput.value;
    const checkOut = checkoutInput.value;
    if (!checkIn || !checkOut || checkOut <= checkIn) {
      errorEl.textContent = t('quote.needDates');
      return;
    }

    try {
      lastQuote = await api.get(
        `api/rooms.php?id=${roomId}&action=quote&checkIn=${checkIn}&checkOut=${checkOut}`
      );
      renderQuote();
    } catch (err) {
      errorEl.textContent = err.message;
    }
  });

  function renderQuote() {
    if (!lastQuote) return;
    const availability = document.getElementById('quote-availability');
    availability.textContent = t(lastQuote.available ? 'details.available' : 'details.unavailable');
    availability.className = 'quote__availability ' +
      (lastQuote.available ? 'quote__availability--ok' : 'quote__availability--ko');

    // Détail par saison (prorata)
    const breakdown = document.getElementById('quote-breakdown');
    breakdown.innerHTML = '';
    for (const part of lastQuote.breakdown) {
      const li = document.createElement('li');
      li.textContent = `${part.season} : ${part.nights} × ${formatter().format(room.base_price * part.multiplier)} FCFA`;
      breakdown.append(li);
    }

    document.getElementById('quote-total').textContent =
      `${formatter().format(lastQuote.totalPrice)} FCFA (${lastQuote.nights} ${t('quote.nights')})`;
    document.getElementById('btn-book').disabled = !lastQuote.available;
    quotePanel.hidden = false;
  }

  /* ============ RÉSERVATION ============ */
  document.getElementById('btn-book').addEventListener('click', async () => {
    errorEl.textContent = '';

    // Non connecté ? Direction login, puis retour ici avec les dates conservées
    if (!api.auth.cachedUser()) {
      const back = new URLSearchParams({
        id: roomId,
        checkIn: checkinInput.value,
        checkOut: checkoutInput.value,
        guests: guestsInput.value,
      });
      const redirect = encodeURIComponent(`chambre-details.html?${back}`);
      location.href = `login.html?mode=login&redirect=${redirect}`;
      return;
    }

    try {
      await api.post('api/bookings.php', {
        roomId,
        checkIn: checkinInput.value,
        checkOut: checkoutInput.value,
        guests: parseInt(guestsInput.value, 10) || 1,
      });
      quotePanel.hidden = true;
      successPanel.hidden = false;
    } catch (err) {
      if (err.status === 401) {
        // Session expirée côté serveur
        api.auth.setCachedUser(null);
        location.href = `login.html?mode=login&redirect=${encodeURIComponent(location.pathname.split('/').pop() + location.search)}`;
        return;
      }
      errorEl.textContent = err.message;
    }
  });

  /* ============ INITIALISATION ============ */
  // Pré-remplit les dates venues de la page réservation (query string)
  const today = new Date().toISOString().slice(0, 10);
  checkinInput.min = today;
  checkoutInput.min = today;
  if (params.get('checkIn')) checkinInput.value = params.get('checkIn');
  if (params.get('checkOut')) checkoutInput.value = params.get('checkOut');
  if (params.get('guests')) guestsInput.value = params.get('guests');
  checkinInput.addEventListener('change', () => {
    checkoutInput.min = checkinInput.value || today;
  });

  document.addEventListener('langchange', () => {
    render();
    if (!quotePanel.hidden) renderQuote();
  });

  load().then(() => {
    // Dates déjà présentes (venues de la recherche) : afficher le devis direct
    if (checkinInput.value && checkoutInput.value) {
      document.getElementById('booking-form').requestSubmit();
    }
  });
})();
