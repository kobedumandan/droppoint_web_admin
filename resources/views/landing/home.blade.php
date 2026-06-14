<!DOCTYPE html>
<html lang="en" class="landing-root">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>DropPoint — Pure water, near you</title>
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="{{ asset('landing/css/styles.css') }}" />
  </head>
  <body class="page-landing">
    <div class="page-bg" aria-hidden="true">
      <div class="page-bg__panel"></div>
      <div class="page-bg__panel page-bg__panel--2"></div>
      <div class="page-bg__panel page-bg__panel--right"></div>
    </div>

    <p class="backdrop-title backdrop-title--split backdrop-title--landing" aria-hidden="true">
      <span class="drop">DROP</span><span class="point">POINT</span>
    </p>

    <header class="site-header">
      <a class="brand" href="{{ route('landing.home') }}">
        <img class="brand__logo" src="{{ asset('assets/landing//logo.png') }}" alt="" width="44" height="44" />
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
        <a class="nav__link is-active" href="{{ route('landing.home') }}">Home</a>
        <a class="nav__link" href="{{ route('landing.about') }}">About Us</a>
        <a class="nav__link" href="{{ route('login') }}">Sign In</a>
      </nav>
    </header>
    <div class="nav-overlay" aria-hidden="true"></div>

    <main class="landing-hero">
      <div class="landing-hero__visual">
        <img
          class="landing-hero__img"
          src="{{ asset('assets/landing//hero-glass.png') }}"
          alt=""
          width="720"
          height="900"
        />
      </div>
      <div class="landing-hero__aside">
        <p class="landing-slogan1">
          &ldquo;<strong>Pure</strong> and <strong>near</strong>,
        </p>
        <p class="landing-slogan2">
          water made <strong>clear</strong>.&rdquo;
        </p>
        <a class="btn-primary" href="{{ route('login') }}">Get Started</a>
      </div>
    </main>

    <script src="{{ asset('landing/js/app.js') }}"></script>
  </body>
</html>
