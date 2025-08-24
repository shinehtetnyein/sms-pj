import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.vue',
    ],

    theme: {
        extend: {
            animation: {
                glow: 'glow 1.5s ease-in-out infinite',
            },
            keyframes: {
                glow: {
                    '0%, 100%': { filter: 'drop-shadow(0 0 1.5px currentColor)' },
                    '50%': { filter: 'drop-shadow(0 0 3px currentColor)' },
                },
            },

            colors: {
                background: 'var(--color-background)',
                border: 'var(--color-border)',
                lightlabel: 'var(--color-lightlabel)',
                darklabel: 'var(--color-darklabel)',
                primary: 'var(--color-primary)',
                primary_hover: 'var(--color-primary_hover)',
                danger: 'var(--color-danger)',
                danger_hover: 'var(--color-danger_hover)',
                success: 'var(--color-success)',
                success_hover: 'var(--color-success_hover)',
                warning: 'var(--color-warning)',
                warning_hover: 'var(--color-warning_hover)',
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
                arial: ['Arial'],
            },
        },
    },

    plugins: [forms],
};
