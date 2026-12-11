<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center px-4 py-2 bg-rag dark:bg-desk-card border border-[#9E9B8E] dark:border-desk-rule rounded font-sans font-medium text-sm text-carbon dark:text-[#F4F3EB] hover:bg-rag-deep dark:hover:bg-desk-elevated focus:outline-none focus:ring-2 focus:ring-brass focus:ring-offset-2 dark:focus:ring-offset-desk disabled:opacity-40 transition ease-in-out duration-150']) }}>
    {{ $slot }}
</button>
