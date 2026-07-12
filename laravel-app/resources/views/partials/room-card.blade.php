{{--
  Carte de chambre partagée (accueil + page réservation).
  $room    : App\Models\Room
  $action  : 'details' (Voir les détails) | 'book' (Réserver)
  $dates   : (optionnel) ['check_in' => ..., 'check_out' => ..., 'guests' => ...]
--}}
@php
  $params = array_filter([
      'check_in' => $dates['check_in'] ?? null,
      'check_out' => $dates['check_out'] ?? null,
      'guests' => $dates['guests'] ?? null,
  ]);
  $url = route('rooms.show', [$room, ...$params]);
@endphp

<article class="room-card">
  {{-- L'image mène aux détails de la chambre, comme le bouton --}}
  <a href="{{ $url }}" class="room-card__img-link" aria-label="{{ $room->name }}">
    <img class="room-card__img" src="{{ $room->image_url }}" alt="{{ $room->name }}" loading="lazy" />
  </a>
  <div class="room-card__body">
    <div class="room-card__top">
      <h3 class="room-card__title">{{ $room->name }}</h3>
      <span class="badge">{{ __('filters.type.' . $room->type) }}</span>
    </div>
    @if ($room->relationLoaded('hotel') && $room->hotel)
      <p class="room-card__hotel">@include('partials.icon', ['name' => 'map-pin']) {{ $room->hotel->name }}</p>
    @endif
    <div class="room-card__meta">
      <span>@include('partials.icon', ['name' => 'users']) {{ $room->capacity }} {{ __('rooms.capacity') }}</span>
      <span class="room-card__price">
        {{ number_format($room->base_price, 0, ',', ' ') }} FCFA
        <small>{{ __('rooms.perNight') }}</small>
      </span>
    </div>
    <a href="{{ $url }}" class="btn {{ ($action ?? 'details') === 'book' ? 'btn--primary' : 'btn--ghost btn--block' }}">
      {{ __(($action ?? 'details') === 'book' ? 'rooms.book' : 'rooms.details') }}
    </a>
  </div>
</article>
