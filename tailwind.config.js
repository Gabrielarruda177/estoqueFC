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
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            // AQUI ESTA A NOSSA PALETA DE CORES
            colors: {
                acai: {
                    50: '#fbf7ff',
                    100: '#f3e8ff',
                    200: '#e9d5ff',
                    500: '#a855f7',
                    600: '#9333ea',
                    800: '#6b21a8',
                    900: '#3b0764',
                }
            }
            
        },
    },

    plugins: [forms],
};