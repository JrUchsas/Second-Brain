@props(['value'])

<label {{ $attributes->merge(['class' => 'block font-mono text-xs uppercase tracking-[0.08em] font-medium text-ink-body dark:text-[#C5C1B4]']) }}>
    {{ $value ?? $slot }}
</label>
