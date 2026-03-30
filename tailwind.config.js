import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],

    // Safelist classes that are constructed dynamically in Blade templates
    // (Tailwind JIT can't detect interpolated class names at build time)
    safelist: [
        // Feature card icon backgrounds (home.blade.php Why Ananda section)
        'bg-terracotta-50', 'bg-sage-50', 'bg-gold-50',
        'text-terracotta-500', 'text-sage-500', 'text-gold-500',
        'dark:bg-terracotta-900/20', 'dark:bg-sage-900/20', 'dark:bg-gold-900/20',
        // Reveal delay utilities beyond delay-4
        'reveal-delay-5', 'reveal-delay-6',
    ],

    theme: {
        extend: {
            fontFamily: {
                // Raleway: geometric, airy, art-deco feel — perfect for yoga body text
                sans: ['Raleway', 'Inter', ...defaultTheme.fontFamily.sans],
                // Lora: warm calligraphic serif — more organic than Playfair for wellness
                serif: ['Lora', 'Playfair Display', ...defaultTheme.fontFamily.serif],
                script: ['Caveat', 'cursive'],
            },

            colors: {
                // Primary — Warm Terracotta
                terracotta: {
                    50:  '#FDF5F0',
                    100: '#F9E6D9',
                    200: '#F0C5A8',
                    300: '#E5A07A',
                    400: '#D4854F',
                    500: '#C67A54',
                    600: '#A8613F',
                    700: '#8A4E33',
                    800: '#6B3A25',
                    900: '#4D2918',
                },

                // Secondary — Sage Green
                sage: {
                    50:  '#F4F6F1',
                    100: '#E3E8DC',
                    200: '#C8D1BC',
                    300: '#A8B597',
                    400: '#8FA07E',
                    500: '#7D8B6A',
                    600: '#657157',
                    700: '#4D5843',
                    800: '#363F30',
                    900: '#1E2619',
                },

                // Accent — Muted Gold
                gold: {
                    50:  '#FBF8F0',
                    100: '#F4EDD7',
                    200: '#E8D9B0',
                    300: '#D9C18A',
                    400: '#C9A96E',
                    500: '#B5944F',
                    600: '#9A7D3E',
                    700: '#7A632F',
                    800: '#5C4A23',
                    900: '#3D3117',
                },

                // Warm Neutrals — Background, text, borders
                warm: {
                    50:  '#FAF6F1',
                    100: '#F5F0EB',
                    200: '#E8E0D7',
                    300: '#D1C5B8',
                    400: '#A89888',
                    500: '#7A6B5D',
                    600: '#4D4039',
                    700: '#2C2420',
                    800: '#1C1714',
                    900: '#111111',
                },
            },

            spacing: {
                18: '4.5rem',
                22: '5.5rem',
                88: '22rem',
                112: '28rem',
                128: '32rem',
            },

            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
                '4xl': '2rem',
            },

            boxShadow: {
                'warm-sm': '0 1px 2px 0 rgba(44, 36, 32, 0.05)',
                'warm':    '0 1px 3px 0 rgba(44, 36, 32, 0.1), 0 1px 2px -1px rgba(44, 36, 32, 0.1)',
                'warm-md': '0 4px 6px -1px rgba(44, 36, 32, 0.1), 0 2px 4px -2px rgba(44, 36, 32, 0.1)',
                'warm-lg': '0 10px 15px -3px rgba(44, 36, 32, 0.1), 0 4px 6px -4px rgba(44, 36, 32, 0.1)',
                'warm-xl': '0 20px 25px -5px rgba(44, 36, 32, 0.1), 0 8px 10px -6px rgba(44, 36, 32, 0.1)',
            },

            typography: (theme) => ({
                DEFAULT: {
                    css: {
                        color: theme('colors.warm.700'),
                        h1: { fontFamily: theme('fontFamily.serif').join(', '), color: theme('colors.warm.700') },
                        h2: { fontFamily: theme('fontFamily.serif').join(', '), color: theme('colors.warm.700') },
                        h3: { fontFamily: theme('fontFamily.serif').join(', '), color: theme('colors.warm.700') },
                        h4: { fontFamily: theme('fontFamily.serif').join(', '), color: theme('colors.warm.700') },
                        a: { color: theme('colors.terracotta.500'), '&:hover': { color: theme('colors.terracotta.600') } },
                    },
                },
            }),

            animation: {
                'fade-in': 'fadeIn 0.5s ease-out',
                'slide-up': 'slideUp 0.5s ease-out',
                'slide-down': 'slideDown 0.3s ease-out',
                'pulse-soft': 'pulseSoft 2s cubic-bezier(0.4, 0, 0.6, 1) infinite',
                // Gentle scroll indicator — replaces decorative animate-bounce
                'scroll-cue': 'scrollCue 2s ease-in-out infinite',
                // Shimmer for skeleton loading states
                'shimmer': 'shimmer 1.6s linear infinite',
            },

            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(16px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideDown: {
                    '0%': { opacity: '0', transform: 'translateY(-8px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                pulseSoft: {
                    '0%, 100%': { opacity: '1' },
                    '50%': { opacity: '.7' },
                },
                // Smooth downward cue — conveys meaning (scroll direction), not decoration
                scrollCue: {
                    '0%, 100%': { opacity: '0.6', transform: 'translateY(0)' },
                    '50%': { opacity: '0.2', transform: 'translateY(5px)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
            },

            transitionTimingFunction: {
                'yoga': 'cubic-bezier(0.4, 0, 0.2, 1)',
            },

            aspectRatio: {
                '4/3': '4 / 3',
                '3/2': '3 / 2',
                '16/9': '16 / 9',
            },
        },
    },

    plugins: [
        forms({
            strategy: 'class',
        }),
    ],
};
