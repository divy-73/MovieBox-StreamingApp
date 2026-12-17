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
                sans: ['"Inter Variable"', ...defaultTheme.fontFamily.sans],
                display: ['"Outfit Variable"', '"Inter Variable"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                ink: {
                    950: '#0a0908',
                    900: '#110f0e',
                    800: '#191614',
                    700: '#242019',
                    600: '#322d27',
                },
                brand: {
                    DEFAULT: '#ff4533',
                    soft: '#ff6a4d',
                    deep: '#d92a1c',
                },
                gold: '#f6bd41',
            },
            boxShadow: {
                glow: '0 10px 40px -10px rgba(255, 69, 51, .55)',
                card: '0 18px 40px -18px rgba(0, 0, 0, .9)',
            },
            keyframes: {
                'fade-up': { '0%': { opacity: 0, transform: 'translateY(14px)' }, '100%': { opacity: 1, transform: 'none' } },
                float: { '0%,100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
                shimmer: { '0%': { backgroundPosition: '-200% 0' }, '100%': { backgroundPosition: '200% 0' } },
            },
            animation: {
                'fade-up': 'fade-up .6s cubic-bezier(.2,.7,.2,1) both',
                float: 'float 7s ease-in-out infinite',
                shimmer: 'shimmer 3s linear infinite',
            },
        },
    },

    plugins: [forms],
};
