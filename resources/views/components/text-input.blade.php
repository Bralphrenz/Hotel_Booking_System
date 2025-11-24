@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'block mt-1 w-full px-4 py-3 rounded-xl bg-white/95 text-[#3a261a] placeholder-[#8c6a55] border border-[#3a261a]/20 shadow-sm focus:border-[#d4a762] focus:ring-[#d4a762]']) }}>
