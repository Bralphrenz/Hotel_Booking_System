<nav x-data="{ open: false }" class="sticky top-0 z-40 bg-white/80 backdrop-blur shadow-soft border-b border-brown/10" role="navigation" aria-label="Main">
    <div class="max-w-screen-xl mx-auto px-8">
        <div class="flex justify-between items-center py-3">
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="flex items-center">
                    <span class="font-serif text-lg text-brown">Hotel</span>
                </a>

                <div class="hidden md:flex items-center space-x-5">
                    <a href="{{ route('home') }}#amenities" class="text-brown/80 hover:text-brown">Amenities</a>
                    <a href="{{ route('home') }}#about" class="text-brown/80 hover:text-brown">About</a>
                    <a href="{{ route('home') }}#contact" class="text-brown/80 hover:text-brown">Contact</a>
                    @auth
                        @if(!request()->is('admin*'))
                            <a href="{{ route('bookings.index') }}" class="{{ request()->routeIs('bookings.index') ? 'text-brown font-medium' : 'text-brown/80 hover:text-brown' }}" aria-current="{{ request()->routeIs('bookings.index') ? 'page' : 'false' }}">My Bookings</a>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="flex items-center space-x-4">
                <form action="{{ route('rooms.index') }}" method="GET" class="hidden sm:block">
                    <input aria-label="Search rooms" name="q" value="{{ request('q') }}" type="search" placeholder="Search rooms..." class="px-3 py-2 border rounded-xl text-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-gold" />
                </form>

                @auth
                    <div class="hidden sm:flex items-center space-x-3">
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'text-brown font-medium' : 'text-brown/80 hover:text-brown' }} text-sm" aria-current="{{ request()->routeIs('admin.*') ? 'page' : 'false' }}">Admin</a>
                        @endif

                        <x-dropdown align="right" width="44">
                            <x-slot name="trigger">
                                <button class="flex items-center space-x-2 px-3 py-2 bg-cream border rounded-xl">
                                    <span class="text-sm text-brown">{{ Auth::user()->name }}</span>
                                    <svg class="h-4 w-4 text-gray-500" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.06 1.06l-4.24 4.24a.75.75 0 01-1.06 0L5.21 8.29a.75.75 0 01.02-1.08z" clip-rule="evenodd"/></svg>
                                </button>
                            </x-slot>
                            <x-slot name="content">
                                <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                                <form method="POST" action="{{ route('logout') }}">@csrf
                                    <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">Log Out</x-dropdown-link>
                                </form>
                            </x-slot>
                        </x-dropdown>
                    </div>
                @else
                    <div class="hidden sm:flex items-center space-x-2">
                        <a href="{{ route('login') }}" class="text-sm text-brown/80 hover:text-brown">Log in</a>
                        <a href="{{ route('register') }}" class="ml-2 inline-flex items-center px-3 py-2 bg-gold text-brown rounded-xl text-sm">Sign up</a>
                    </div>
                @endauth

                <!-- Mobile menu button -->
                <div class="-mr-2 flex sm:hidden">
                    <button @click="open = !open" :aria-expanded="open.toString()" aria-label="Toggle menu" class="inline-flex items-center justify-center p-2 rounded-md text-brown hover:text-brown hover:bg-cream focus-visible:ring-2 focus-visible:ring-gold">
                        <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                            <path :class="{'hidden': open, 'inline-flex': !open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                            <path :class="{'hidden': !open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div :class="{'block': open, 'hidden': !open}" class="hidden sm:hidden">
        <div class="px-2 pt-2 pb-3 space-y-1">
            @auth
                @if(!request()->is('admin*'))
                    <a href="{{ route('rooms.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-brown">Rooms</a>
                    <a href="{{ route('home') }}#amenities" class="block px-3 py-2 rounded-md text-base font-medium text-brown">Amenities</a>
                    <a href="{{ route('home') }}#about" class="block px-3 py-2 rounded-md text-base font-medium text-brown">About</a>
                    <a href="{{ route('home') }}#contact" class="block px-3 py-2 rounded-md text-base font-medium text-brown">Contact</a>
                    <a href="{{ route('bookings.index') }}" class="block px-3 py-2 rounded-md text-base font-medium text-brown">My Bookings</a>
                @endif
                @if(Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-md text-base font-medium text-brown">Admin</a>
                @endif
            @endauth
        </div>

        <div class="pt-4 pb-3 border-t">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-brown">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-brown/70">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 px-2 space-y-1">
                    <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded-md text-base font-medium text-brown">Profile</a>
                    <form method="POST" action="{{ route('logout') }}">@csrf
                        <button type="submit" class="w-full text-left px-3 py-2 rounded-md text-base font-medium text-brown">Log Out</button>
                    </form>
                </div>
            @else
                <div class="px-4">
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-md text-base font-medium text-brown">Log in</a>
                    <a href="{{ route('register') }}" class="mt-2 block px-3 py-2 rounded-md text-base font-medium text-brown bg-gold">Sign up</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
