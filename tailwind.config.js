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
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
                display: ['Outfit', ...defaultTheme.fontFamily.sans],
                serif: ['Playfair Display', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                // TravelMate brand palette (kept for compatibility)
                primary: {
                    50:  '#eff8ff',
                    100: '#dbeffe',
                    200: '#bee2fd',
                    300: '#91d1fc',
                    400: '#5db8f8',
                    500: '#389cf4',
                    600: '#227ee9',
                    700: '#1a66d6',
                    800: '#1b53ad',
                    900: '#1c4889',
                    950: '#162d53',
                },
                coral: {
                    50:  '#fff5f2',
                    100: '#ffe8e1',
                    200: '#ffd5c8',
                    300: '#ffb8a3',
                    400: '#ff8e6d',
                    500: '#ff6b3d',
                    600: '#f24e1e',
                    700: '#cc3d12',
                    800: '#a63414',
                    900: '#892f16',
                    950: '#4b1507',
                },
                ocean: {
                    50:  '#f0f9ff',
                    100: '#e0f2fe',
                    200: '#bae5fd',
                    300: '#7dd3fc',
                    400: '#38bdf8',
                    500: '#0ea5e9',
                    600: '#0284c7',
                    700: '#036ba1',
                    800: '#075985',
                    900: '#0c4a6e',
                    950: '#082f49',
                },
                gold: {
                    50:  '#fffbeb',
                    100: '#fef3c7',
                    200: '#fde68a',
                    300: '#fcd34d',
                    400: '#fbbf24',
                    500: '#f59e0b',
                    600: '#d97706',
                    700: '#b45309',
                    800: '#92400e',
                    900: '#78350f',
                    950: '#451a03',
                },
                // TRAVO dark theme palette
                travo: {
                    darkest: '#0f1923',
                    darker:  '#15222e',
                    dark:    '#1B2B3A',
                    mid:     '#243546',
                    light:   '#2d4054',
                    muted:   '#3a5068',
                    green:   '#22c55e',
                    'green-dark': '#16a34a',
                },
            },
            backgroundImage: {
                'gradient-radial': 'radial-gradient(var(--tw-gradient-stops))',
                'hero-gradient': 'linear-gradient(135deg, #162d53 0%, #0c4a6e 50%, #075985 100%)',
                'travo-gradient': 'linear-gradient(180deg, #1B2B3A 0%, #15222e 50%, #1B2B3A 100%)',
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-out forwards',
                'fade-in-up': 'fadeInUp 0.6s ease-out forwards',
                'slide-in-right': 'slideInRight 0.4s ease-out forwards',
                'slide-in-left': 'slideInLeft 0.4s ease-out forwards',
                'bounce-gentle': 'bounceGentle 2s ease-in-out infinite',
                'pulse-glow': 'pulseGlow 2s ease-in-out infinite',
                'float': 'float 3s ease-in-out infinite',
                'shimmer': 'shimmer 2s linear infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                fadeInUp: {
                    '0%': { opacity: '0', transform: 'translateY(20px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                slideInRight: {
                    '0%': { opacity: '0', transform: 'translateX(20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                slideInLeft: {
                    '0%': { opacity: '0', transform: 'translateX(-20px)' },
                    '100%': { opacity: '1', transform: 'translateX(0)' },
                },
                bounceGentle: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-5px)' },
                },
                pulseGlow: {
                    '0%, 100%': { boxShadow: '0 0 5px rgba(56, 156, 244, 0.3)' },
                    '50%': { boxShadow: '0 0 20px rgba(56, 156, 244, 0.6)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-10px)' },
                },
                shimmer: {
                    '0%': { backgroundPosition: '-200% 0' },
                    '100%': { backgroundPosition: '200% 0' },
                },
            },
            boxShadow: {
                'card': '0 4px 6px -1px rgba(0, 0, 0, 0.08), 0 2px 4px -2px rgba(0, 0, 0, 0.05)',
                'card-hover': '0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1)',
                'glass': '0 8px 32px 0 rgba(31, 38, 135, 0.15)',
                'glow': '0 0 15px rgba(56, 156, 244, 0.3)',
                'travo': '0 4px 30px rgba(0, 0, 0, 0.3)',
            },
            borderRadius: {
                '2xl': '1rem',
                '3xl': '1.5rem',
            },
        },
    },

    plugins: [forms],
};
