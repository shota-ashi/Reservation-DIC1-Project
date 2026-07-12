@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('contact.title'))

@section('content')
  <main class="container contact-page">
    <a href="{{ route('home') }}" class="page-back" data-back>{{ __('nav.back') }}</a>

    <p class="section-label">{{ __('nav.contact') }}</p>
    <h1 class="section-title">{{ __('contact.title') }}</h1>
    <p class="contact-page__subtitle">{{ __('contact.subtitle') }}</p>

    <div class="contact-layout">

      {{-- ============ CARTES D'INFORMATION ============ --}}
      <div class="contact-cards">
        <a href="mailto:{{ __('home.info.email') }}" class="contact-card">
          <span class="contact-card__icon">@include('partials.icon', ['name' => 'mail', 'class' => 'icon--lg'])</span>
          <div>
            <h3>{{ __('contact.email.title') }}</h3>
            <p>{{ __('home.info.email') }}</p>
          </div>
        </a>
        <a href="tel:+221339890989" class="contact-card">
          <span class="contact-card__icon">@include('partials.icon', ['name' => 'phone', 'class' => 'icon--lg'])</span>
          <div>
            <h3>{{ __('contact.phone.title') }}</h3>
            <p>{{ __('home.info.phone') }}</p>
          </div>
        </a>
        <div class="contact-card">
          <span class="contact-card__icon">@include('partials.icon', ['name' => 'map-pin', 'class' => 'icon--lg'])</span>
          <div>
            <h3>{{ __('contact.address.title') }}</h3>
            <p>{{ __('hero.location') }}</p>
          </div>
        </div>
        <div class="contact-card">
          <span class="contact-card__icon">@include('partials.icon', ['name' => 'clock', 'class' => 'icon--lg'])</span>
          <div>
            <h3>{{ __('contact.hours.title') }}</h3>
            <p>{{ __('home.info.checkin') }}<br>{{ __('home.info.checkout') }}</p>
          </div>
        </div>
      </div>

      {{-- ============ FORMULAIRE (ouvre le client mail prérempli) ============ --}}
      <form class="contact-form" id="contact-form" data-email="{{ __('home.info.email') }}">
        <h2>{{ __('contact.form.title') }}</h2>
        <div class="field">
          <label for="c-name">{{ __('contact.form.name') }}</label>
          <input type="text" id="c-name" required />
        </div>
        <div class="field">
          <label for="c-email">{{ __('contact.form.email') }}</label>
          <input type="email" id="c-email" required />
        </div>
        <div class="field">
          <label for="c-message">{{ __('contact.form.message') }}</label>
          <textarea id="c-message" rows="5" required></textarea>
        </div>
        <button type="submit" class="btn btn--primary btn--block">{{ __('contact.form.send') }}</button>
      </form>
    </div>
  </main>
@endsection
