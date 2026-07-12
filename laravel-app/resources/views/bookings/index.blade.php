@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('bookings.title'))

@section('content')
  <main class="container">
    <a href="{{ route('home') }}" class="page-back" data-back>{{ __('nav.back') }}</a>
    <h1>{{ __('bookings.title') }}</h1>

    @if ($bookings->isEmpty())
      <p class="rooms-status">{{ __('bookings.empty') }}</p>
      <p><a href="{{ route('rooms.search') }}" class="btn btn--primary">{{ __('bookings.browse') }}</a></p>
    @endif

    <div class="bookings-list">
      @foreach ($bookings as $booking)
        <article class="booking-row">
          <img class="booking-row__img" src="{{ $booking->room->image_url }}"
               alt="{{ $booking->room->name }}" loading="lazy" />

          <div class="booking-row__info">
            <a class="booking-row__title" href="{{ route('rooms.show', $booking->room) }}">
              {{ $booking->room->name }}
            </a>
            <p class="booking-row__hotel">{{ $booking->room->hotel->name }}</p>
            <p class="booking-row__dates">
              @include('partials.icon', ['name' => 'calendar']) {{ $booking->check_in }} → {{ $booking->check_out }}
              · @include('partials.icon', ['name' => 'users']) {{ $booking->guests }} {{ __('bookings.guests') }}
            </p>
            <p class="booking-row__price">{{ number_format($booking->total_price, 0, ',', ' ') }} FCFA</p>
          </div>

          <div class="booking-row__side">
            <span class="status status--{{ $booking->status }}">
              {{ __('bookings.status.' . $booking->status) }}
            </span>
            @if ($booking->isCancellable())
              <form method="POST" action="{{ route('bookings.cancel', $booking) }}"
                    onsubmit="return confirm(@js(__('bookings.cancelConfirm')));">
                @csrf
                <button type="submit" class="btn btn--danger">{{ __('bookings.cancel') }}</button>
              </form>
            @endif
          </div>
        </article>
      @endforeach
    </div>
  </main>
@endsection
