/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            colors: {
                ink: {
                    950: '#0E0A16',
                    900: '#150F22',
                    800: '#1E1730',
                    700: '#2A2140',
                },
                violet: {
                    500: '#7C4DFF',
                    400: '#9B72FF',
                    300: '#C2AEFF',
                },
                amber: {
                    400: '#FFB648',
                    500: '#F9A11C',
                },
                rose: {
                    500: '#FF4D7D',
                },
                paper: {
                    100: '#F3EFE6',
                    200: '#E8E1D2',
                },
            },
            fontFamily: {
                display: ['"Bebas Neue"', 'sans-serif'],
                body: ['"Inter"', 'sans-serif'],
                mono: ['"JetBrains Mono"', 'monospace'],
            },
            animation: {
                marquee: 'marquee 28s linear infinite',
            },
            keyframes: {
                marquee: {
                    '0%': { transform: 'translateX(0%)' },
                    '100%': { transform: 'translateX(-50%)' },
                },
            },
        },
    },
    plugins: [],
};
