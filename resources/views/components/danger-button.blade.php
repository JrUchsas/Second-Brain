<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-[#9E2B1E] hover:bg-[#7D1F15] dark:bg-[#C73827] dark:hover:bg-[#A92D1F] border border-transparent rounded font-sans font-medium text-sm text-[#FAF7F0] focus:outline-none focus:ring-2 focus:ring-vermilion focus:ring-offset-2 dark:focus:ring-offset-desk transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
