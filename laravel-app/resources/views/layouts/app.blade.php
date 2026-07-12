<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" data-theme="light">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <title>@yield('title', __('brand'))</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="{{ asset('css/style.css') }}" />
  {{-- Applique le thème AVANT le premier rendu pour éviter le "flash" --}}
  <script>
    document.documentElement.dataset.theme = localStorage.getItem('theme') || 'light';
  </script>
</head>
<body>

  {{-- ================= HEADER (logo | nav centrée | actions à droite) ================= --}}
  <header class="header">
    <div class="container header__inner">
      <a href="{{ route('home') }}" class="header__brand">{{ __('brand') }}</a>

      <nav class="header__nav">
        <a href="{{ route('rooms.search') }}" @class(['is-active' => request()->routeIs('rooms.search')])>{{ __('nav.rooms') }}</a>
        <a href="{{ route('contact') }}" @class(['is-active' => request()->routeIs('contact')])>{{ __('nav.contact') }}</a>
        @auth
          <a href="{{ route('bookings.index') }}" @class(['is-active' => request()->routeIs('bookings.index')])>{{ __('nav.myBookings') }}</a>
        @endauth
      </nav>

      <div class="header__actions">
        {{-- Sélecteur de langue (session Laravel) --}}
        <select id="lang-select" class="lang-select" aria-label="Language"
                data-url="{{ route('lang.switch', ':locale') }}">
          <option value="fr" @selected(app()->getLocale() === 'fr')>FR</option>
          <option value="en" @selected(app()->getLocale() === 'en')>EN</option>
        </select>

        {{-- Toggle Dark / Light mode --}}
        <button id="theme-toggle" class="btn btn--icon" aria-label="Changer de thème">
          <span class="theme-icon theme-icon--light">@include('partials.icon', ['name' => 'sun'])</span>
          <span class="theme-icon theme-icon--dark">@include('partials.icon', ['name' => 'moon'])</span>
        </button>

        <span class="header__divider" aria-hidden="true"></span>

        @auth
          @php $upcoming = auth()->user()->upcomingBookingsCount(); @endphp
          <a href="{{ route('bookings.index') }}" class="notif-bell" title="Notifications">
            @include('partials.icon', ['name' => 'bell'])@if($upcoming > 0)<span class="notif-badge">{{ $upcoming }}</span>@endif
          </a>
          <span class="user-name">{{ __('nav.welcome') }} {{ auth()->user()->first_name }}</span>
          <form method="POST" action="{{ route('logout') }}" class="inline-form">
            @csrf
            <button type="submit" class="btn btn--ghost">{{ __('nav.logout') }}</button>
          </form>
        @else
          <a class="btn btn--ghost" href="{{ route('login', ['redirect' => request()->getRequestUri()]) }}">{{ __('nav.login') }}</a>
          <a class="btn btn--primary" href="{{ route('register', ['redirect' => request()->getRequestUri()]) }}">{{ __('nav.register') }}</a>
        @endauth
      </div>
    </div>
  </header>

  {{-- ================= FLASH MESSAGES ================= --}}
  @if (session('success'))
    <div class="container"><div class="flash flash--success">{{ session('success') }}</div></div>
  @endif
  @if ($errors->any())
    <div class="container">
      <div class="flash flash--error">
        @foreach ($errors->all() as $error)
          <p>{{ $error }}</p>
        @endforeach
      </div>
    </div>
  @endif

  {{-- ================= CONTENU ================= --}}
  @yield('content')

  {{-- ================= FOOTER ================= --}}
  <footer class="footer">
    <div class="container footer__grid">
      <div>
        <p class="footer__brand">{{ __('footer.about') }} <span class="footer__stars">★★★★★</span></p>
        <p class="footer__muted">{{ __('footer.about.text') }}</p>
      </div>
      <div>
        <p class="footer__heading">{{ __('footer.links') }}</p>
        <ul class="footer__list">
          <li><a href="{{ route('home') }}">{{ __('brand') }}</a></li>
          <li><a href="{{ route('rooms.search') }}">{{ __('nav.rooms') }}</a></li>
          @auth
            <li><a href="{{ route('bookings.index') }}">{{ __('nav.myBookings') }}</a></li>
          @else
            <li><a href="{{ route('login') }}">{{ __('nav.login') }}</a></li>
          @endauth
        </ul>
      </div>
      <div>
        <p class="footer__heading">{{ __('footer.contact') }}</p>
        <ul class="footer__list">
          <li>@include('partials.icon', ['name' => 'phone']) {{ __('home.info.phone') }}</li>
          <li>@include('partials.icon', ['name' => 'mail']) <a href="mailto:{{ __('home.info.email') }}">{{ __('home.info.email') }}</a></li>
          <li>@include('partials.icon', ['name' => 'map-pin']) {{ __('hero.location') }}</li>
        </ul>
      </div>
    </div>
    <div class="container footer__bottom">
      <p>{{ __('footer.text') }}</p>
    </div>
  </footer>

  <script src="{{ asset('js/app.js') }}"></script>
  @stack('scripts')
</body>
</html>
