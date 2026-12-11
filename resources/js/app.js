import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    const prefersDark =
        localStorage.getItem('theme') === 'dark' ||
        (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches);

    Alpine.store('darkMode', {
        on: prefersDark,
        toggle() {
            this.on = !this.on;
            localStorage.setItem('theme', this.on ? 'dark' : 'light');
            document.documentElement.classList.toggle('dark', this.on);
            window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark: this.on } }));
        },
    });
});

window.toggleDarkMode = function () {
    if (window.Alpine && window.Alpine.store('darkMode')) {
        window.Alpine.store('darkMode').toggle();
        return;
    }

    const isDark = document.documentElement.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    window.dispatchEvent(new CustomEvent('theme-changed', { detail: { isDark } }));
};

window.isDarkMode = function () {
    return document.documentElement.classList.contains('dark');
};

Alpine.start();
