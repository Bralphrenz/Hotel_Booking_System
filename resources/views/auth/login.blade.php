<x-guest-layout>
    <div class="mb-4">
        <h1 class="font-serif text-2xl text-brown">Welcome back</h1>
        <div class="mt-1 text-sm text-brown/70">Sign in to continue your booking.</div>
    </div>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" class="text-[#3a261a]" />
            <x-text-input id="email" class="block mt-1 w-full px-4 py-3 rounded-xl bg-white/95 text-[#3a261a] placeholder-[#8c6a55] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]" type="email" name="email" placeholder="you@example.com" :value="old('email')" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[#3a261a]" />
            <div class="relative">
                <x-text-input id="password" class="block mt-1 w-full px-4 py-3 rounded-xl pr-12 bg-white/95 text-[#3a261a] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]" type="password" name="password" required autocomplete="current-password" />
                <button type="button" id="togglePassword" class="absolute right-3 top-1/2 -translate-y-1/2 text-[#7a5a45] hover:text-[#3a261a] text-sm">Show</button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember + Forgot -->
        <div class="mt-3 flex items-center justify-between">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800" name="remember">
                <span class="ms-2 text-sm text-[#7a5a45]">{{ __('Remember me') }}</span>
            </label>
            @if (Route::has('password.request'))
                <a class="underline text-sm text-[#7a5a45] hover:text-[#3a261a] rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d4a762]" href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a>
            @endif
        </div>

        <div class="mt-6 text-center">
            <x-primary-button class="px-6 py-3 bg-[#d4a762] text-[#3a261a] rounded-xl shadow-soft hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d4a762]">
                {{ __('Log in') }}
            </x-primary-button>
            <div class="mt-3">
                <a href="{{ route('register') }}" class="text-sm text-[#7a5a45] hover:text-[#3a261a]">Create account</a>
            </div>
        </div>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
      const pwd = document.getElementById('password');
      const btn = document.getElementById('togglePassword');
      if (pwd && btn) {
        btn.addEventListener('click', function() {
          const isPwd = pwd.type === 'password';
          pwd.type = isPwd ? 'text' : 'password';
          btn.textContent = isPwd ? 'Hide' : 'Show';
        });
      }
    });
    </script>
</x-guest-layout>
