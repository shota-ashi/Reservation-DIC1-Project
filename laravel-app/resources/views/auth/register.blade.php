@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('auth.registerTitle'))

@section('content')
  <main class="container auth-page">
    <div class="auth-page__inner">
      <a href="{{ route('home') }}" class="page-back" data-back>{{ __('nav.back') }}</a>

      <form method="POST" action="{{ route('register.post') }}" class="auth-card">
        @csrf
        <h1>{{ __('auth.registerTitle') }}</h1>

        {{-- Nom et Prénom séparés --}}
        <div class="auth-card__names">
          <div class="field">
            <label for="last_name">{{ __('auth.lastName') }}</label>
            <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}"
                   autocomplete="family-name" required autofocus />
          </div>
          <div class="field">
            <label for="first_name">{{ __('auth.firstName') }}</label>
            <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}"
                   autocomplete="given-name" required />
          </div>
        </div>

        <div class="field">
          <label for="email">{{ __('auth.email') }}</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}"
                 autocomplete="email" required />
        </div>
        <div class="field">
          <label for="password">{{ __('auth.password') }}</label>
          <input type="password" id="password" name="password" minlength="8"
                 autocomplete="new-password" required />
        </div>

        <button type="submit" class="btn btn--primary btn--block">{{ __('auth.submitRegister') }}</button>
        <a class="btn btn--link"
           href="{{ route('login', ['redirect' => request('redirect')]) }}">{{ __('auth.hasAccount') }}</a>
      </form>
    </div>
  </main>
@endsection
