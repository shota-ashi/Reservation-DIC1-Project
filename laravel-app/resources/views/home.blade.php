@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('hero.title'))

@section('content')
  {{-- ================= HERO ================= --}}
  <section class="hero">
    <div class="container">
      <h1>{{ __('hero.title') }}</h1>
      <p>{{ __('hero.subtitle') }}</p>
      <a href="{{ route('rooms.search') }}" class="btn btn--primary btn--lg">{{ __('hero.cta') }}</a>
    </div>
  </section>

  {{-- ================= GRILLE DES CHAMBRES ================= --}}
  <main class="container">
    <h2>{{ __('home.roomsTitle') }}</h2>
    @if ($rooms->isEmpty())
      <p class="rooms-status">{{ __('rooms.none') }}</p>
    @endif
    <div class="rooms-grid">
      @foreach ($rooms as $room)
        @include('partials.room-card', ['room' => $room, 'action' => 'details'])
      @endforeach
    </div>
  </main>
@endsection
