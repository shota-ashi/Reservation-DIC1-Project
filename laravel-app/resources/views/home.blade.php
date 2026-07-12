@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('hero.subtitle'))

@section('content')
  {{-- ================= HERO IMMERSIF ================= --}}
  <section class="hero hero--resort"
           style="background-image: linear-gradient(rgba(8, 20, 30, 0.35), rgba(8, 20, 30, 0.65)),
                  url('https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=1900&q=80');">
    <div class="container hero__content">
      <p class="hero__stars">{{ __('hero.stars') }}</p>
      <h1>{{ __('hero.title') }}</h1>
      <p class="hero__location">{{ __('hero.location') }}</p>
      <p class="hero__subtitle">{{ __('hero.subtitle') }}</p>
      <div class="hero__badges">
        <span class="hero-badge">@include('partials.icon', ['name' => 'utensils']) {{ __('hero.badge.allin') }}</span>
        <span class="hero-badge">@include('partials.icon', ['name' => 'umbrella']) {{ __('hero.badge.beach') }}</span>
        <span class="hero-badge">@include('partials.icon', ['name' => 'users']) {{ __('hero.badge.family') }}</span>
      </div>
      <a href="{{ route('rooms.search') }}" class="btn btn--primary btn--lg">{{ __('hero.cta') }}</a>
    </div>
  </section>

  {{-- ================= BARRE DE RÉSERVATION SEGMENTÉE (style RIU, chevauche le hero) ================= --}}
  <div class="container">
    <form class="booking-bar" method="GET" action="{{ route('rooms.search') }}">
      <div class="booking-segment">
        <label for="h-hotel">{{ __('filters.hotel') }}</label>
        <select id="h-hotel" name="hotel" class="booking-segment__select">
          <option value="">{{ __('filters.hotel.all') }}</option>
          @foreach ($hotels as $hotel)
            <option value="{{ $hotel->id }}">{{ $hotel->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="booking-segment">
        <label for="h-checkin">{{ __('filters.checkIn') }}</label>
        <input type="date" id="h-checkin" name="check_in" min="{{ now()->toDateString() }}" />
      </div>
      <div class="booking-segment">
        <label for="h-checkout">{{ __('filters.checkOut') }}</label>
        <input type="date" id="h-checkout" name="check_out" min="{{ now()->toDateString() }}" />
      </div>
      <div class="booking-segment">
        <label for="h-guests">{{ __('filters.capacity') }}</label>
        <input type="number" id="h-guests" name="capacity" min="1" max="10" placeholder="2" />
      </div>
      <button type="submit" class="btn btn--primary booking-bar__submit">{{ __('filters.search') }}</button>
    </form>
  </div>

  {{-- ================= BARRE D'ANCRES (style RIU) ================= --}}
  <nav class="subnav">
    <div class="container subnav__inner">
      <a href="#hotels">{{ __('subnav.hotels') }}</a>
      <a href="#infos">{{ __('subnav.info') }}</a>
      <a href="#galerie">{{ __('subnav.gallery') }}</a>
      <a href="#services">{{ __('subnav.services') }}</a>
      <a href="#chambres">{{ __('subnav.rooms') }}</a>
      <a href="#avis">{{ __('subnav.reviews') }}</a>
    </div>
  </nav>

  {{-- ================= NOS HÔTELS ================= --}}
  <section class="container" id="hotels">
    <p class="section-label">{{ __('home.hotels.label') }}</p>
    <h2 class="section-title">{{ __('home.hotels.title') }}</h2>
    <div class="hotels-grid">
      @foreach ($hotels as $hotel)
        <article class="hotel-card">
          <a href="{{ route('rooms.search', ['hotel' => $hotel->id]) }}" class="hotel-card__img-link">
            <img src="{{ $hotel->image_url }}" alt="{{ $hotel->name }}" loading="lazy" />
          </a>
          <div class="hotel-card__body">
            <p class="hotel-card__stars">{{ $hotel->stars_label }}</p>
            <h3>{{ $hotel->name }}</h3>
            <p class="hotel-card__city">@include('partials.icon', ['name' => 'map-pin']) {{ $hotel->city }}</p>
            <p class="hotel-card__desc">{{ $hotel->description }}</p>
            <div class="hotel-card__footer">
              <span class="hotel-card__count">@include('partials.icon', ['name' => 'building']) {{ $hotel->rooms_count }} {{ __('hotels.roomsCount') }}</span>
              <a href="{{ route('rooms.search', ['hotel' => $hotel->id]) }}" class="btn btn--primary">{{ __('hotels.view') }}</a>
            </div>
          </div>
        </article>
      @endforeach
    </div>
  </section>

  {{-- ================= INTRO + INFOS PRATIQUES ================= --}}
  <section class="container intro" id="infos">
    <div class="intro__text">
      <p class="section-label">{{ __('home.intro.label') }}</p>
      <h2 class="section-title">{{ __('home.intro.title') }}</h2>
      <p class="intro__desc">{{ __('home.intro.text') }}</p>
    </div>
    <ul class="intro__facts">
      <li>@include('partials.icon', ['name' => 'check-in']) {{ __('home.info.checkin') }}</li>
      <li>@include('partials.icon', ['name' => 'clock']) {{ __('home.info.checkout') }}</li>
      <li>@include('partials.icon', ['name' => 'phone']) {{ __('home.info.phone') }}</li>
      <li>@include('partials.icon', ['name' => 'mail']) <a href="mailto:{{ __('home.info.email') }}">{{ __('home.info.email') }}</a></li>
    </ul>
  </section>

  {{-- ================= GALERIE ================= --}}
  <section class="container" id="galerie">
    <p class="section-label">{{ __('home.gallery.label') }}</p>
    <h2 class="section-title">{{ __('home.gallery.title') }}</h2>
    <div class="gallery-strip">
      <img src="https://images.unsplash.com/photo-1571896349842-33c89424de2d?w=700&q=80" alt="Piscine" loading="lazy" />
      <img src="https://images.unsplash.com/photo-1540541338287-41700207dee6?w=700&q=80" alt="Resort" loading="lazy" />
      <img src="https://images.unsplash.com/photo-1520250497591-112f2f40a3f4?w=700&q=80" alt="Piscine au coucher du soleil" loading="lazy" />
      <img src="https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=700&q=80" alt="Plage" loading="lazy" />
      <img src="https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=700&q=80" alt="Restaurant" loading="lazy" />
    </div>
  </section>

  {{-- ================= SERVICES ================= --}}
  <section class="container" id="services">
    <p class="section-label">{{ __('home.services.label') }}</p>
    <h2 class="section-title">{{ __('home.services.title') }}</h2>
    <div class="services-grid">
      @foreach ([
        'pool' => 'droplets', 'spa' => 'sparkles', 'beach' => 'umbrella', 'restaurant' => 'utensils',
        'wifi' => 'wifi', 'shuttle' => 'bus', 'reception' => 'key', 'kids' => 'palette',
      ] as $service => $icon)
        <div class="service-card">
          <span class="service-card__icon">@include('partials.icon', ['name' => $icon, 'class' => 'icon--lg'])</span>
          <h3>{{ __('service.' . $service) }}</h3>
          <p>{{ __('service.' . $service . '.desc') }}</p>
        </div>
      @endforeach
    </div>
  </section>

  {{-- ================= CHAMBRES ================= --}}
  <main class="container" id="chambres">
    <p class="section-label">{{ __('home.rooms.label') }}</p>
    <h2 class="section-title">{{ __('home.roomsTitle') }}</h2>
    @if ($rooms->isEmpty())
      <p class="rooms-status">{{ __('rooms.none') }}</p>
    @endif
    <div class="rooms-grid">
      @foreach ($rooms as $room)
        @include('partials.room-card', ['room' => $room, 'action' => 'details'])
      @endforeach
    </div>
  </main>

  {{-- ================= AVIS CLIENTS ================= --}}
  <section class="container reviews" id="avis">
    <p class="section-label">{{ __('home.reviews.label') }}</p>
    <h2 class="section-title">{{ __('home.reviews.title') }}</h2>
    <div class="reviews-grid">
      @foreach ([1, 2] as $i)
        <blockquote class="review-card">
          <p class="review-card__stars">★★★★★</p>
          <p class="review-card__text">« {{ __("review.$i.text") }} »</p>
          <footer>
            <strong>{{ __("review.$i.author") }}</strong>
            <span>{{ __("review.$i.origin") }}</span>
          </footer>
        </blockquote>
      @endforeach
    </div>
  </section>
@endsection
