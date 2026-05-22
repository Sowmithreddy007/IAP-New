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
                serif: ['"Newsreader"', ...defaultTheme.fontFamily.serif],
            },
            colors: {
                claude: {
                    50: '#FAF9F6',  // Solid warm cream (Background)
                    100: '#F1EFE9', // Light cream (Hover/Active states)
                    200: '#E6DFD3', // Thin borders
                    500: '#D48C6B', // Terracotta warm accent
                    600: '#C27655', // Darker accent
                    800: '#5C4E43', // Muted body text
                    900: '#191919', // Main high-contrast charcoal text
                }
            },
            boxShadow: {
                'claude': '0 2px 8px rgba(25, 25, 25, 0.02)',
                'claude-hover': '0 4px 16px rgba(25, 25, 25, 0.04)',
            },
            animation: {
                'fade-in': 'fadeIn 0.6s ease-out forwards',
                'slide-up': 'slideUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards',
                'float': 'float 6s ease-in-out infinite',
                'float-delayed': 'float 6s ease-in-out 3s infinite',
            },
            keyframes: {
                fadeIn: {
                    '0%': { opacity: '0' },
                    '100%': { opacity: '1' },
                },
                slideUp: {
                    '0%': { opacity: '0', transform: 'translateY(30px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                float: {
                    '0%, 100%': { transform: 'translateY(0)' },
                    '50%': { transform: 'translateY(-20px)' },
                }
            }
        },
    },

    plugins: [forms],
};
