import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                montserrat: ["Montserrat", "sans-serif"],
                poppins: ["poppins", "sans-serif"],
            },
            screens: {
                'custom': '1400px',
                'custom2':'650px',
            },
            colors: {
                tab: '#92D79E',
                dot: '#7E869E',
                plantGreen: '#047857',
            },
        },
    },

    plugins: [forms],
};
