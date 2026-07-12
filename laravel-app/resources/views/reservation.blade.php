@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('filters.title'))

@section('content')
  <div class="container">
    <a href="{{ route('home') }}" class="page-back" data-back>{{ __('nav.back') }}</a>
  </div>

  {{-- ================= FORMULAIRE DE RECHERCHE ================= --}}
  <section class="filters container filters--page" aria-labelledby="filters-title">
    <h2 id="filters-title">{{ __('filters.title') }}</h2>
    <form method="GET" action="{{ route('rooms.search') }}" class="filters__form">
      <div class="field">
        <label for="f-hotel">{{ __('filters.hotel') }}</label>
        <select id="f-hotel" name="hotel">
          <option value="">{{ __('filters.hotel.all') }}</option>
          @foreach ($hotels as $hotel)
            <option value="{{ $hotel->id }}" @selected(($filters['hotel'] ?? '') == $hotel->id)>
              {{ $hotel->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="f-checkin">{{ __('filters.checkIn') }}</label>
        <input type="date" id="f-checkin" name="check_in"
               value="{{ $filters['check_in'] ?? '' }}" min="{{ now()->toDateString() }}" />
      </div>
      <div class="field">
        <label for="f-checkout">{{ __('filters.checkOut') }}</label>
        <input type="date" id="f-checkout" name="check_out"
               value="{{ $filters['check_out'] ?? '' }}" min="{{ now()->toDateString() }}" />
      </div>
      <div class="field">
        <label for="f-type">{{ __('filters.type') }}</label>
        <select id="f-type" name="type">
          <option value="">{{ __('filters.type.all') }}</option>
          @foreach (['simple', 'double', 'suite'] as $type)
            <option value="{{ $type }}" @selected(($filters['type'] ?? '') === $type)>
              {{ __('filters.type.' . $type) }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="field">
        <label for="f-capacity">{{ __('filters.capacity') }}</label>
        <input type="number" id="f-capacity" name="capacity" min="1" max="10"
               value="{{ $filters['capacity'] ?? '' }}" placeholder="2" />
      </div>
      <div class="field">
        <label for="f-maxprice">{{ __('filters.maxPrice') }}</label>
        <input type="number" id="f-maxprice" name="max_price" min="0" step="1000"
               value="{{ $filters['max_price'] ?? '' }}" placeholder="100000" />
      </div>
      <div class="filters__buttons">
        <button type="submit" class="btn btn--primary">{{ __('filters.search') }}</button>
        <a href="{{ route('rooms.search') }}" class="btn btn--ghost">{{ __('filters.reset') }}</a>
      </div>
    </form>
  </section>

  {{-- ================= RÉSULTATS ================= --}}
  <main class="container">
    <h2>{{ __('filters.results') }} ({{ $rooms->count() }})</h2>
    @if ($rooms->isEmpty())
      <p class="rooms-status">{{ __('rooms.none') }}</p>
    @endif
    <div class="rooms-grid">
      @foreach ($rooms as $room)
        @include('partials.room-card', ['room' => $room, 'action' => 'book', 'dates' => $filters])
      @endforeach
    </div>
  </main>
@endsection
