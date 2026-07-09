@extends('layouts.app')

@section('title', __('brand') . ' — ' . __('auth.loginTitle'))

@section('content')
  <main class="container auth-page">
    <div class="auth-page__inner">
      <a href="{{ route('home') }}" class="page-back" data-back>{{ __('nav.back') }}</a>

      <form method="POST" action="{{ route('login.post') }}" class="auth-card">
        @csrf
        <h1>{{ __('auth.loginTitle') }}</h1>

        <div class="field">
          <label for="email">{{ __('auth.email') }}</label>
          <input type="email" id="email" name="email" value="{{ old('email') }}"
                 autocomplete="email" required autofocus />
        </div>
        <div class="field">
          <label for="password">{{ __('auth.password') }}</label>
          <input type="password" id="password" name="password"
                 autocomplete="current-password" required />
        </div>

        <button type="submit" class="btn btn--primary btn--block">{{ __('auth.submitLogin') }}</button>
        <a class="btn btn--link"
           href="{{ route('register', ['redirect' => request('redirect')]) }}">{{ __('auth.noAccount') }}</a>
      </form>
    </div>
  </main>
@endsection
