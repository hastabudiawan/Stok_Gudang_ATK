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
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                brand: {
                    blue: '#4d6bfe',
                    purple: '#a78bfa',
                    coral: '#fb8a67',
                    teal: '#2dd9c4',
                },
                'page-dark': '#161827',
                'panel-dark': '#1f2237',
                'nav-dark': '#1b1d30',
            },
            boxShadow: {
                card: '0 1px 3px rgba(15,23,42,.05), 0 10px 30px rgba(15,23,42,.04)',
            },
        },
    },

    plugins: [forms],
};