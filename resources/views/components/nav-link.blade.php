@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center px-1 pt-1 border-b-2 border-brass dark:border-brass-mid text-sm font-bold leading-5 text-carbon dark:text-[#F4F3EB] focus:outline-none transition duration-150 ease-in-out'
            : 'inline-flex items-center px-1 pt-1 border-b-2 border-transparent text-sm font-medium leading-5 text-ink-muted dark:text-[#9A9688] hover:text-carbon dark:hover:text-[#F4F3EB] hover:border-hairline dark:hover:border-desk-rule focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
