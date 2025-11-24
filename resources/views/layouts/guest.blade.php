<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
            .auth-slider{width:200%;display:flex;transition:transform 0.7s ease;will-change:transform}
            .slide-login{transform:translateX(0%)}
            .slide-register{transform:translateX(-50%)}
            .auth-panel{width:50%;min-height:100vh;position:relative}
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="relative overflow-hidden">
            <div id="authSlider" class="auth-slider {{ Route::currentRouteNamed('register') ? 'slide-register' : 'slide-login' }}">
                <section class="auth-panel flex items-center justify-center overflow-hidden">
                    <img src="{{ Vite::asset('resources/img/bartosz-domiczek-25.jpg') }}" alt="Hotel" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-br from-black/50 via-black/30 to-black/10"></div>
                    <div class="relative z-10 w-full max-w-md mx-6 md:mx-10">
                        @unless (Route::currentRouteNamed('register'))
                        <div id="leftCard" class="rounded-2xl bg-white/90 backdrop-blur-sm shadow-xl ring-1 ring-white/40 p-6 md:p-8">
                            {{ $slot }}
                        </div>
                        @endunless
                        @if (Route::currentRouteNamed('register'))
                        <div id="leftCard" class="rounded-2xl bg-white/90 backdrop-blur-sm shadow-xl ring-1 ring-white/40 p-6 md:p-8"></div>
                        @endif
                    </div>
                </section>
                <section class="auth-panel flex items-center justify-center overflow-hidden md:border-l md:border-gray-100">
                    <img src="{{ Vite::asset('resources/img/cosmin-hrincu-forestshrine.jpg') }}" alt="Hotel" class="absolute inset-0 w-full h-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-br from-black/40 via-black/20 to-black/5"></div>
                    <div class="relative z-10 w-full max-w-md mx-6 md:mx-10">
                        @if (Route::currentRouteNamed('register'))
                        <div id="rightCard" class="rounded-2xl bg-white/90 backdrop-blur-sm shadow-xl ring-1 ring-white/40 p-6 md:p-8">
                            {{ $slot }}
                        </div>
                        @else
                        <div id="rightCard" class="rounded-2xl bg-white/90 backdrop-blur-sm shadow-xl ring-1 ring-white/40 p-6 md:p-8"></div>
                        @endif
                    </div>
                </section>
            </div>
        </div>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
          var slider = document.getElementById('authSlider');
          var leftCard = document.getElementById('leftCard');
          var rightCard = document.getElementById('rightCard');
          var loginUrl = '{{ route("login") }}';
          var registerUrl = '{{ route("register") }}';

          function fetchForm(url, target) {
            return fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' }})
              .then(function (r) { return r.text(); })
              .then(function (html) {
                var doc = new DOMParser().parseFromString(html, 'text/html');
                var form = doc.querySelector('form');
                if (form && target) {
                  target.innerHTML = '';
                  target.appendChild(form);
                }
              });
          }

          function toRegister() {
            if (!rightCard || !slider) return;
            if (!rightCard.querySelector('form')) {
              fetchForm(registerUrl, rightCard).then(function () {
                slider.classList.remove('slide-login');
                slider.classList.add('slide-register');
              });
            } else {
              slider.classList.remove('slide-login');
              slider.classList.add('slide-register');
            }
          }

          function toLogin() {
            if (!leftCard || !slider) return;
            if (!leftCard.querySelector('form')) {
              fetchForm(loginUrl, leftCard).then(function () {
                slider.classList.remove('slide-register');
                slider.classList.add('slide-login');
              });
            } else {
              slider.classList.remove('slide-register');
              slider.classList.add('slide-login');
            }
          }

          document.addEventListener('click', function (e) {
            var a = e.target.closest('a');
            if (!a) return;
            var href = a.getAttribute('href');
            if (href === registerUrl || a.href === registerUrl) {
              e.preventDefault();
              toRegister();
            }
            if (href === loginUrl || a.href === loginUrl) {
              e.preventDefault();
              toLogin();
            }
          });
        });
        </script>
    </body>
</html>
