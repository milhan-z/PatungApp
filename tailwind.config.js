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
                bg: '#F6F5F0',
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
                // Pasangan saldo dipilih supaya tetap beda bagi buta warna merah-hijau
                // (protanopia/deuteranopia), bukan hanya bagi mata normal.
                positive: {
                    DEFAULT: '#0F7A6C',
                    hover: '#0B6559',
                    soft: '#E2F1EE',
                    ink: '#0B5C52',
                },
                negative: {
                    DEFAULT: '#C2410C',
                    hover: '#A3360A',
                    soft: '#FCEBE3',
                    ink: '#9A3412',
                },
                // Emas dari logo, dipakai hemat untuk sorotan (tombol tambah, aksi utama di kartu gelap).
                accent: {
                    DEFAULT: '#D19A35',
                    hover: '#C18A28',
                    soft: '#FBF0DA',
                    ink: '#7A5512',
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
                page: ['26px', { lineHeight: '32px', letterSpacing: '-0.01em' }],
                hero: ['40px', { lineHeight: '48px', letterSpacing: '-0.02em' }],
            },
            borderRadius: {
                control: '12px',
                tile: '14px',
                card: '16px',
            },
            boxShadow: {
                lift: '0 2px 4px rgba(28, 27, 25, 0.05), 0 14px 32px -10px rgba(28, 27, 25, 0.18)',
            },
            maxWidth: {
                content: '1120px',
                form: '560px',
            },
        },
    },

    plugins: [forms],
};
