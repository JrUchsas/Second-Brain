@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full ps-3 pe-4 py-2 border-l-4 border-brass dark:border-brass-mid text-start text-base font-semibold text-carbon dark:text-[#F4F3EB] bg-rag-deep dark:bg-desk-elevated focus:outline-none transition duration-150 ease-in-out'
            : 'block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-ink-body dark:text-[#C5C1B4] hover:text-carbon dark:hover:text-[#F4F3EB] hover:bg-rag-deep dark:hover:bg-desk-elevated focus:outline-none transition duration-150 ease-in-out';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
