@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-medium text-sm text-[#3a261a]']) }}>
    {{ $value ?? $slot }}
</label>
