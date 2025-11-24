<x-guest-layout>
    <div class="mb-4">
        <h1 class="font-serif text-2xl text-brown">Create account</h1>
        <div class="mt-1 text-sm text-brown/70">Join to book and manage your stays.</div>
    </div>
    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Username')" class="text-[#3a261a]" />
            <x-text-input id="name" class="block mt-1 w-full px-4 py-3 rounded-xl bg-white/95 text-[#3a261a] placeholder-[#8c6a55] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" class="text-[#3a261a]" />
            <x-text-input id="email" class="block mt-1 w-full px-4 py-3 rounded-xl bg-white/95 text-[#3a261a] placeholder-[#8c6a55] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" class="text-[#3a261a]" />
            <x-text-input id="password" class="block mt-1 w-full px-4 py-3 rounded-xl bg-white/95 text-[#3a261a] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" class="text-[#3a261a]" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full px-4 py-3 rounded-xl bg-white/95 text-[#3a261a] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="pt-2 text-center">
            <button type="submit" class="w-full rounded-xl bg-[#d4a762] text-[#3a261a] font-semibold px-6 py-3 shadow hover:brightness-95 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#d4a762]">Register</button>
            <div class="mt-3">
                <a class="text-sm text-[#7a5a45] hover:text-[#3a261a]" href="{{ route('login') }}">Already registered?</a>
            </div>
        </div>
    </form>
</x-guest-layout>
