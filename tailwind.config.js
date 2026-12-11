import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Heebo', ...defaultTheme.fontFamily.sans],
                serif: ['"Libre Caslon Text"', ...defaultTheme.fontFamily.serif],
                mono: ['"Fira Code"', ...defaultTheme.fontFamily.mono],
            },
            colors: {
                paper: '#EBEADB',
                'paper-alt': '#DFDCC9',
                rag: '#F7F6EE',
                'rag-deep': '#F1EFE4',
                carbon: '#0C0C0B',
                'ink-body': '#1F1F1D',
                'ink-muted': '#4A4942',
                vermilion: {
                    DEFAULT: '#C73827',
                    hover: '#A92D1F',
                    dark: '#E05240',
                },
                brass: {
                    DEFAULT: '#D8780D',
                    mid: '#E7A95C',
                    border: '#853E0D',
                },
                desk: {
                    DEFAULT: '#141412',
                    card: '#1C1B18',
                    elevated: '#24231E',
                    rule: '#35332C',
                },
                hairline: '#CBC8BA',
            },
        },
    },

    plugins: [forms],
};
