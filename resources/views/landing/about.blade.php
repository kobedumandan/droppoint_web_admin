<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>About — DropPoint</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('landing/css/styles.css') }}" />
  </head>
  <body>
    <div class="page-bg" aria-hidden="true">
      <div class="page-bg__panel"></div>
      <div class="page-bg__panel page-bg__panel--2"></div>
      <div class="page-bg__panel page-bg__panel--right"></div>
    </div>

    <header class="site-header">
      <a class="brand" href="{{ route('landing.home') }}">
        <img class="brand__logo" src="{{ asset('landing/assets/logo.png') }}" alt="" width="44" height="44" />
        <span>DropPoint</span>
      </a>
      <button
        class="nav-toggle"
        type="button"
        aria-label="Open menu"
        aria-expanded="false"
        aria-controls="site-nav"
      >
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
        <span class="nav-toggle__bar"></span>
      </button>
      <nav class="nav" id="site-nav" aria-label="Main">
        <a class="nav__link" href="{{ route('landing.home') }}">Home</a>
        <a class="nav__link is-active" href="{{ route('landing.about') }}">About Us</a>
        <a class="nav__link" href="{{ route('login') }}">Sign In</a>
      </nav>
    </header>
    <div class="nav-overlay" aria-hidden="true"></div>

    <main class="about-section about-page">
      <h1>About DropPoint</h1>
      <p>
        We connect communities with trusted water refill points—so staying hydrated is simple,
        sustainable, and always close to home.
      </p>
      <p class="about-page__back">
        <a class="about-page__back-link" href="{{ route('landing.home') }}">← Back to home</a>
      </p>
    </main>

    <script src="{{ asset('landing/js/app.js') }}"></script>
  </body>
</html>
