import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                blue: {
                    50: '#fffcf6',
                    100: '#fff8ea',
                    200: '#feecce',
                    300: '#fdddac',
                    400: '#fcc782',
                    500: '#F99920',
                    600: '#e68a1d',
                    700: '#c27418',
                    800: '#9b5d13',
                    900: '#7e4c10',
                    950: '#452908',
                },
                indigo: {
                    50: '#fffcf6',
                    100: '#fff8ea',
                    200: '#feecce',
                    300: '#fdddac',
                    400: '#fcc782',
                    500: '#F99920',
                    600: '#e68a1d',
                    700: '#c27418',
                    800: '#9b5d13',
                    900: '#7e4c10',
                    950: '#452908',
                },
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
