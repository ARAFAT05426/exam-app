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
            screens: {
                xs: '360px',
                sm: '480px',
                md: '640px',
                lg: '820px',
                xl: '1080px',
                '2xl': '1280px',
                '3xl': '1600px',
                '4xl': '1920px',
            },

            container: {
                center: true,
                padding: {
                    DEFAULT: '1rem',
                    sm: '1.5rem',
                    md: '2rem',
                    lg: '3rem',
                    xl: '3.5rem',
                    '2xl': '4rem',
                    '3xl': '5rem',
                    '4xl': '6rem',
                },
                screens: {
                    xs: '100%',
                    sm: '480px',
                    md: '640px',
                    lg: '820px',
                    xl: '1080px',
                    '2xl': '1280px',
                    '3xl': '1440px',
                    '4xl': '1680px',
                },
            },
            fontSize: {
                xsm: ['0.5rem', { lineHeight: '0.5rem' }],
                xxs: ['0.625rem', { lineHeight: '0.75rem' }],
            },
            colors: {
                // Core Brand Colors
                primary: 'rgb(var(--primary) / <alpha-value>)',
                primary_dark: 'rgb(var(--primary_dark) / <alpha-value>)',
                primary_hover: 'rgb(var(--primary_hover) / <alpha-value>)',

                secondary: 'rgb(var(--secondary) / <alpha-value>)',
                secondary_dark: 'rgb(var(--secondary_dark) / <alpha-value>)',
                secondary_hover: 'rgb(var(--secondary_hover) / <alpha-value>)',

                accent: 'rgb(var(--accent) / <alpha-value>)',
                accent_dark: 'rgb(var(--accent_dark) / <alpha-value>)',
                accent_hover: 'rgb(var(--accent_hover) / <alpha-value>)',

                neutral: 'rgb(var(--neutral) / <alpha-value>)',
                neutral_dark: 'rgb(var(--neutral_dark) / <alpha-value>)',
                neutral_hover: 'rgb(var(--neutral_hover) / <alpha-value>)',

                card: 'rgb(var(--card) / <alpha-value>)',
                card_dark: 'rgb(var(--card_dark) / <alpha-value>)',
                card_hover: 'rgb(var(--card_hover) / <alpha-value>)',

                // Backgrounds
                background: 'rgb(var(--background) / <alpha-value>)',
                surface: 'rgb(var(--surface) / <alpha-value>)',
                surface_alt: 'rgb(var(--surface_alt) / <alpha-value>)',
                overlay: 'rgb(var(--overlay) / <alpha-value>)',

                // Text Colors
                text_primary: 'rgb(var(--text_primary) / <alpha-value>)',
                text_primary_dark: 'rgb(var(--text_primary_dark) / <alpha-value>)',
                text_secondary: 'rgb(var(--text_secondary) / <alpha-value>)',
                text_secondary_dark: 'rgb(var(--text_secondary_dark) / <alpha-value>)',

                // Borders
                border: 'rgb(var(--border) / <alpha-value>)',
                border_dark: 'rgb(var(--border_dark) / <alpha-value>)',
                border_hover: 'rgb(var(--border_hover) / <alpha-value>)',
            },

            borderWidth: {
                '0.25': '0.25px',
                '0.5': '0.5px',
                '0.7': '0.7px',
                '1.5': '1.5px',
                '2.5': '2.5px',
                '3': '3px',
                '3.5': '3.5px',
            },
            // Border Radius
            borderRadius: {
                'xs': '1',
            },

            boxShadow: {
                '3d': "5px 7.5px 0 0 rgb(var(--primary)/0.5)",
                '3d-secondary': "5px 7.5px 0 0 rgb(var(--secondary)/0.5)"
            },

            aspectRatio: {
                '4/3': '4 / 3',
                '3/2': '3 / 2',
                '2/3': '2 / 3',
                '9/16': '9 / 16',
                '16/8': '16 / 8',
                '16/10': '16 / 10'
            },

            zIndex: {
                '1': '1',
                '2': '2',
                '2.5': '2.5',
                '3': '3',
                '3.5': '3.5',
                '4': '4',
                '5': '5',
                '8': '8',
                '10': '10',
                '9999': '9999',
            },

            keyframes: {
                'fade-in-up': {
                    from: { transform: 'translateY(12.5%)', opacity: '0' },
                    to: { transform: 'translateY(0)', opacity: '1' },
                },
                'fade-in-down': {
                    from: { transform: 'translateY(-12.5%)', opacity: '0' },
                    to: { transform: 'translateY(0)', opacity: '1' },
                },
                'fade-in': { from: { opacity: '0' }, to: { opacity: '1' } },
                'zoom-in': {
                    from: { transform: 'scale(0.5)', opacity: '0' },
                    to: { transform: 'scale(1)', opacity: '1' },
                },
                'zoom-in-slow': {
                    from: { transform: 'scale(1)' },
                    to: { transform: 'scale(1.125)' },
                },
                'zoom-out': {
                    from: { transform: 'scale(1)', opacity: '1' },
                    to: { transform: 'scale(0.5)', opacity: '0' },
                },
            },
            animation: {
                'fade-in': 'fade-in 0.5s ease-in forwards',
                'fade-in-up': 'fade-in-up 0.35s ease-in forwards',
                'fade-in-down': 'fade-in-down 0.35s ease-in forwards',
                'zoom-in': 'zoom-in 0.25s ease-out forwards',
                'zoom-in-slow': 'zoom-in-slow 12.5s ease-out forwards',
                'zoom-out': 'zoom-out 0.25s ease-out forwards',
            },
        },
    },

    plugins: [forms],
};
