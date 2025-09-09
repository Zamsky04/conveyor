import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
        './vendor/filament/**/*.blade.php', // Tambahkan ini untuk Filament
    ],
    theme: {
        extend: {
        fontFamily: {
            sans: ['Inter', 'sans-serif'],
        },
        animation: {
            'conveyor-belt': 'conveyor-belt 10s linear infinite',
        },
        keyframes: {
            'conveyor-belt': {
            '0%': { transform: 'translateX(100%)' },
            '100%': { transform: 'translateX(-100%)' },
            },
        },
        },
    },
    plugins: [],
    };
