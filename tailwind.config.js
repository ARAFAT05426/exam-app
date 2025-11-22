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
                'primary': 'rgb(var(--primary) / <alpha-value>)',
                'primary-dark': 'rgb(var(--primary-dark) / <alpha-value>)',
                'primary-hover': 'rgb(var(--primary-hover) / <alpha-value>)',
                'primary-hover-dark': 'rgb(var(--primary-hover-dark) / <alpha-value>)',
                'secondary': 'rgb(var(--secondary) / <alpha-value>)',
                'secondary-dark': 'rgb(var(--secondary-dark) / <alpha-value>)',
                'secondary-hover': 'rgb(var(--secondary-hover) / <alpha-value>)',
                'secondary-hover-dark': 'rgb(var(--secondary-hover-dark) / <alpha-value>)',
                'accent': 'rgb(var(--accent) / <alpha-value>)',
                'accent-dark': 'rgb(var(--accent-dark) / <alpha-value>)',

                'bg-primary': 'rgb(var(--bg-primary) / <alpha-value>)',
                'bg-secondary': 'rgb(var(--bg-secondary) / <alpha-value>)',
                'bg-primary-dark': 'rgb(var(--bg-primary-dark) / <alpha-value>)',
                'bg-secondary-dark': 'rgb(var(--bg-secondary-dark) / <alpha-value>)',
                'bg-overlay': 'rgb(var(--bg-overlay) / <alpha-value>)',
                'bg-card': 'rgb(var(--bg-card) / <alpha-value>)',
                'bg-card-dark': 'rgb(var(--bg-card-dark) / <alpha-value>)',
                'bg-hover': 'rgb(var(--bg-hover) / <alpha-value>)',
                'bg-hover-dark': 'rgb(var(--bg-hover-dark) / <alpha-value>)',

                'text-primary': 'rgb(var(--text-primary) / <alpha-value>)',
                'text-primary-hover': 'rgb(var(--text-primary-hover) / <alpha-value>)',
                'text-primary-hover-dark': 'rgb(var(--text-primary-hover-dark) / <alpha-value>)',
                'text-secondary': 'rgb(var(--text-secondary) / <alpha-value>)',
                'text-primary-dark': 'rgb(var(--text-primary-dark) / <alpha-value>)',
                'text-secondary-dark': 'rgb(var(--text-secondary-dark) / <alpha-value>)',
                'text-disabled': 'rgb(var(--text-disabled) / <alpha-value>)',

                'border-primary': 'rgb(var(--border-primary) / <alpha-value>)',
                'border-secondary': 'rgb(var(--border-secondary) / <alpha-value>)',
                'border-primary-dark': 'rgb(var(--border-primary-dark) / <alpha-value>)',
                'border-secondary-dark': 'rgb(var(--border-secondary-dark) / <alpha-value>)',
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
