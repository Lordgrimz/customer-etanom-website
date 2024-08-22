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
                'mobile':'484px',
            },
            colors: {
                tab: '#92D79E',
                dot: '#7E869E',
                plantGreen: '#047857',
            },
            keyframes: {
                fadeOut: {
                  '0%': { opacity: 1 },
                  '100%': { opacity: 0 },
                },
                slideDown: {
                    '0%': { height: '0', opacity: '0' },
                    '100%': { height: 'var(--dropdown-height)', opacity: '1' },
                  },
                  slideUp: {
                    '0%': { height: 'var(--dropdown-height)', opacity: '1' },
                    '100%': { height: '0', opacity: '0' },
                  },
              },
            animation: {
                fadeOut: 'fadeOut 1s forwards 4s', // 1s duration, forwards fill mode, 4s delay
                slideDown: 'slideDown 0.4s ease-out forwards',
                slideUp: 'slideUp 0.4s ease-out forwards',
            },
            boxShadow: {
                'custom-shadow': '0 4px 6px rgba(0, 0, 0, 0.1), 0 1px 3px rgba(0, 0, 0, 0.08)',
            },
        },
    },

    plugins: [forms],
};