@extends('layouts.app')

@section('title', __('brand') . ' — ' . $room->name)

@section('content')
  <main class="container details">
    <a href="{{ route('rooms.search') }}" class="page-back" data-back>{{ __('nav.back') }}</a>

    <div class="details__layout">

      {{-- ============ GALERIE / CAROUSEL ============ --}}
      <section class="carousel" aria-label="Photos"
               data-images='@json($room->images->pluck('url'))'>
        <img id="carousel-img" class="carousel__img carousel__img--zoomable"
             src="{{ $room->images->first()->url ?? $room->image_url }}" alt="{{ $room->name }}"
             title="Cliquer pour agrandir" />
        <button type="button" id="carousel-prev" class="carousel__btn carousel__btn--prev" aria-label="Précédente">‹</button>
        <button type="button" id="carousel-next" class="carousel__btn carousel__btn--next" aria-label="Suivante">›</button>
        <div id="carousel-dots" class="carousel__dots"></div>
      </section>

      {{-- ============ INFOS + RÉSERVATION ============ --}}
      <section class="details__info">
        <div class="room-card__top">
          <h1 class="details__title">{{ $room->name }}</h1>
          <span class="badge">{{ __('filters.type.' . $room->type) }}</span>
        </div>
        <p class="details__meta">
          @include('partials.icon', ['name' => 'map-pin']) {{ $room->hotel->name }} — {{ $room->hotel->city }}
        </p>
        <p class="details__meta">@include('partials.icon', ['name' => 'users']) {{ $room->capacity }} {{ __('rooms.capacity') }} · N° {{ $room->room_number }}</p>
        <p class="details__desc">{{ $room->description }}</p>

        <h2>{{ __('details.amenities') }}</h2>
        <ul class="amenities">
          @foreach ($room->amenity_list as $amenity)
            <li>{{ __('amenity.' . $amenity) }}</li>
          @endforeach
        </ul>

        {{-- Encadré de réservation : le devis est calculé côté serveur --}}
        <div class="booking-box">
          <h2>{{ __('details.bookingTitle') }}</h2>
          <p class="booking-box__price">
            {{ number_format($room->base_price, 0, ',', ' ') }} FCFA
            <small>{{ __('rooms.perNight') }}</small>
          </p>

          {{-- 1. Vérifier la disponibilité (GET sur la même page) --}}
          <form method="GET" action="{{ route('rooms.show', $room) }}" class="booking-box__form">
            <div class="field">
              <label for="b-checkin">{{ __('filters.checkIn') }}</label>
              <input type="date" id="b-checkin" name="check_in" required
                     value="{{ $dates['check_in'] ?? '' }}" min="{{ now()->toDateString() }}" />
            </div>
            <div class="field">
              <label for="b-checkout">{{ __('filters.checkOut') }}</label>
              <input type="date" id="b-checkout" name="check_out" required
                     value="{{ $dates['check_out'] ?? '' }}" min="{{ now()->toDateString() }}" />
            </div>
            <div class="field">
              <label for="b-guests">{{ __('details.guests') }}</label>
              <input type="number" id="b-guests" name="guests" min="1" max="{{ $room->capacity }}"
                     value="{{ $dates['guests'] ?? 1 }}" required />
            </div>
            <button type="submit" class="btn btn--ghost btn--block">{{ __('details.checkAvailability') }}</button>
          </form>

          {{-- 2. Devis saisonnier + confirmation --}}
          @if ($quote !== null)
            <div class="quote">
              <p class="quote__availability {{ $available ? 'quote__availability--ok' : 'quote__availability--ko' }}">
                {{ __($available ? 'details.available' : 'details.unavailable') }}
              </p>
              <ul class="quote__breakdown">
                @foreach ($quote['breakdown'] as $part)
                  <li>{{ $part['season'] }} : {{ $part['nights'] }} × {{ number_format($room->base_price * $part['multiplier'], 0, ',', ' ') }} FCFA</li>
                @endforeach
              </ul>
              <p class="quote__total">
                {{ __('quote.total') }} :
                <strong>{{ number_format($quote['totalPrice'], 0, ',', ' ') }} FCFA ({{ $quote['nights'] }} {{ __('quote.nights') }})</strong>
              </p>

              @auth
                <form method="POST" action="{{ route('bookings.store') }}">
                  @csrf
                  <input type="hidden" name="room_id" value="{{ $room->id }}" />
                  <input type="hidden" name="check_in" value="{{ $dates['check_in'] }}" />
                  <input type="hidden" name="check_out" value="{{ $dates['check_out'] }}" />
                  <input type="hidden" name="guests" value="{{ $dates['guests'] ?? 1 }}" />
                  <button type="submit" class="btn btn--primary btn--block" @disabled(!$available)>
                    {{ __('quote.confirm') }}
                  </button>
                </form>
              @else
                {{-- Non connecté : direction login, retour ici avec les dates conservées --}}
                <a class="btn btn--primary btn--block"
                   href="{{ route('login', ['redirect' => request()->getRequestUri()]) }}">
                  {{ __('quote.loginToBook') }}
                </a>
              @endauth
            </div>
          @endif
        </div>
      </section>
    </div>
  </main>
@endsection
