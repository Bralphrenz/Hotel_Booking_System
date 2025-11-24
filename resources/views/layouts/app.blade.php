<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600&display=swap" rel="stylesheet" />
        <link href="https://fonts.bunny.net/css?family=playfair-display:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-[#f5f2e8] text-[#4a2e1c]">
        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            <!-- Hero / Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Content wrapper -->
            <main class="flex-1">
                @if (request()->is('admin*'))
                    <div class="bg-[#f9f6ef]">
                        <div class="max-w-screen-xl mx-auto px-8 py-8 flex gap-6">
                            @auth
                                @if(Auth::user()->isAdmin())
                                    <aside class="hidden md:flex w-64 flex-col rounded-2xl bg-[#3a261a] text-white/90 p-4 shadow-soft">
                                        <div class="text-sm tracking-wide uppercase text-white/80 mb-3">Admin</div>
                                        <nav class="space-y-1">
                                            <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('admin.dashboard') ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/10' }} transition-all duration-300 ease-in-out">Dashboard</a>
                                            <a href="{{ route('admin.rooms.index') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('admin.rooms.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/10' }} transition-all duration-300 ease-in-out">Rooms</a>
                                            <a href="{{ route('admin.bookings.index') }}" class="block px-3 py-2 rounded-xl {{ request()->routeIs('admin.bookings.*') ? 'bg-white/10 text-white' : 'text-white/80 hover:bg-white/10' }} transition-all duration-300 ease-in-out">Bookings</a>
                                        </nav>
                                    </aside>
                                @endif
                            @endauth
                            <div class="flex-1">
                                <div class="bg-white/80 backdrop-blur rounded-2xl shadow-soft p-4 mb-6 flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <h1 class="font-serif text-2xl text-brown">Admin</h1>
                                    </div>
                                    <div class="flex items-center gap-3">
                                        <form action="{{ route('admin.dashboard') }}" method="GET" class="hidden sm:block">
                                            <input aria-label="Search admin" type="search" name="q" value="{{ request('q') }}" placeholder="Search…" class="px-3 py-2 border rounded-xl text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold" />
                                        </form>
                                        <button class="px-3 py-2 rounded-xl bg-cream text-brown border">🔔</button>
                                    </div>
                                </div>
                                @if(session('success'))
                                    <div class="mb-6 p-4 bg-green-50 text-green-800 rounded">{{ session('success') }}</div>
                                @endif
                                @if(session('error'))
                                    <div class="mb-6 p-4 bg-red-50 text-red-800 rounded">{{ session('error') }}</div>
                                @endif

                                @hasSection('content')
                                    @yield('content')
                                @elseif(isset($slot))
                                    {{ $slot }}
                                @else
                                @endif
                            </div>
                        </div>
                    </div>
                @else
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
                        @if(session('success'))
                            <div class="mb-6 p-4 bg-green-50 text-green-800 rounded">{{ session('success') }}</div>
                        @endif
                        @if(session('error'))
                            <div class="mb-6 p-4 bg-red-50 text-red-800 rounded">{{ session('error') }}</div>
                        @endif

                        @hasSection('content')
                            @yield('content')
                        @elseif(isset($slot))
                            {{ $slot }}
                        @else
                        @endif
                    </div>
                @endif
            </main>

            <!-- Footer -->
            <footer class="bg-white/80 backdrop-blur border-t mt-auto">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 text-sm text-[#4a2e1c]">
                    <div class="flex justify-between items-center">
                        <div>© {{ date('Y') }} World-Class Filipino Hospitality</div>
                        <div class="font-serif tracking-wide">Salamat ♥</div>
                    </div>
                </div>
            </footer>
        </div>
    </body>
</html>
