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
                sans: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                bg: '#F7F7F5',
                surface: '#FFFFFF',
                line: '#E4E2DD',
                ink: {
                    DEFAULT: '#1C1B19',
                    muted: '#5F5B55',
                },
                primary: {
                    DEFAULT: '#1F3A32',
                    hover: '#2A4D43',
                    soft: '#E8EEEB',
                },
                positive: {
                    DEFAULT: '#3D7A4E',
                    soft: '#E7F1EA',
                },
                negative: {
                    DEFAULT: '#B4532A',
                    soft: '#F8EAE3',
                },
                pending: {
                    bg: '#FBF1D6',
                    ink: '#6B4E0E',
                },
            },
            fontSize: {
                meta: ['13px', { lineHeight: '18px' }],
                body: ['16px', { lineHeight: '24px' }],
                title: ['20px', { lineHeight: '28px' }],
                figure: ['32px', { lineHeight: '40px' }],
            },
            borderRadius: {
                control: '6px',
                card: '10px',
            },
            maxWidth: {
                content: '1120px',
                form: '560px',
            },
        },
    },

    plugins: [forms],
};
