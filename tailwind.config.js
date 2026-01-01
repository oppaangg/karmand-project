// tailwind.config.js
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
                sans: ['Nunito', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    DEFAULT: '#05374E',
                    50: '#E6EEF2',
                    100: '#CCDDE5',
                    200: '#99BBCB',
                    300: '#6699B1',
                    400: '#337797',
                    500: '#05374E',
                    600: '#042C3E',
                    700: '#03212F',
                    800: '#02161F',
                    900: '#010B10',
                },
                secondary: {
                    DEFAULT: '#02CECB',
                    50: '#E6F9F9',
                    100: '#CCF3F3',
                    200: '#99E7E6',
                    300: '#66DBDA',
                    400: '#33CFCD',
                    500: '#02CECB',
                    600: '#02A5A2',
                    700: '#017C7A',
                    800: '#015251',
                    900: '#002929',
                },
            },
        },
    },

    plugins: [
        forms,
        require('@tailwindcss/typography'),
        require('@tailwindcss/line-clamp'),
    ],
};