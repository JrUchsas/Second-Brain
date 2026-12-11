@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'border-[#BDBAA9] dark:border-desk-rule bg-[#FCFBF6] dark:bg-desk text-carbon dark:text-[#F4F3EB] placeholder:text-ink-muted dark:placeholder:text-[#9A9688] focus:border-vermilion dark:focus:border-vermilion-dark focus:ring-vermilion/25 rounded shadow-sm font-sans']) }}>
