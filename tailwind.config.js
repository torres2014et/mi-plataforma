import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
        // Clases que devuelve PHP (p. ej. Pedido::estadoBadgeClass() → badge-blue).
        './app/Models/**/*.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Geist', 'Inter', ...defaultTheme.fontFamily.sans],
                mono: ['"Geist Mono"', ...defaultTheme.fontFamily.mono],
            },
            // Diseño "Noche" (2026-12-21, estilo Linear/Vercel): pesos más contenidos.
            // Las vistas usan mucho font-black/extrabold; aquí se suavizan de una vez.
            fontWeight: {
                semibold:  '500',
                bold:      '600',
                extrabold: '600',
                black:     '650',
            },
            // Esquinas más sobrias en toda la app (las vistas usan rounded-2xl/3xl).
            borderRadius: {
                'xl':  '0.625rem',
                '2xl': '0.75rem',
                '3xl': '1rem',
            },
            // Las vistas usan modificadores como border-white/8 o bg-white/12,
            // que no existen en la escala por defecto de Tailwind 3 (solo
            // múltiplos de 5). Sin esto esas clases no se generaban y los
            // bordes caían al gris claro por defecto.
            opacity: {
                '3':  '0.03',
                '4':  '0.04',
                '6':  '0.06',
                '7':  '0.07',
                '8':  '0.08',
                '12': '0.12',
            },
            colors: {
                // Neutros "Noche": reemplazan zinc y gray en toda la app. Un poco más fríos
                // y profundos que los de Tailwind, con escalones más finos en los oscuros.
                zinc: {
                    50:  '#F7F7F8',
                    100: '#EDEDEF',
                    200: '#D6D6DA',
                    300: '#B4B4BB',
                    400: '#8B8B93',
                    500: '#636369',
                    600: '#45454B',
                    700: '#2C2C31',
                    800: '#1C1C20',
                    900: '#131315',
                    950: '#0A0A0B',
                },
                gray: {
                    50:  '#F7F7F8',
                    100: '#EDEDEF',
                    200: '#D6D6DA',
                    300: '#B4B4BB',
                    400: '#8B8B93',
                    500: '#636369',
                    600: '#45454B',
                    700: '#2C2C31',
                    800: '#1C1C20',
                    900: '#131315',
                    950: '#0A0A0B',
                },
                brand: {
                    50:  '#fff4ee',
                    100: '#ffe8d6',
                    200: '#ffd0b0',
                    300: '#ffa97a',
                    400: '#fd7a42',
                    500: '#f25c2e',
                    600: '#e33f14',
                    700: '#bc2f0f',
                    800: '#952913',
                    900: '#782514',
                    950: '#410f07',
                },
            },
            boxShadow: {
                // Antes eran resplandores naranjas; ahora sombras neutras y discretas.
                'brand':      '0 1px 0 0 rgba(255,255,255,0.12) inset, 0 8px 24px -12px rgba(0,0,0,0.8)',
                'brand-sm':   '0 1px 0 0 rgba(255,255,255,0.12) inset',
                'brand-xs':   'none',
                'card':       '0 1px 2px 0 rgba(0,0,0,0.4)',
                'card-lg':    '0 16px 40px -16px rgba(0,0,0,0.7)',
                'card-dark':  '0 1px 2px 0 rgba(0,0,0,0.4)',
                'inner-sm':   'inset 0 1px 2px 0 rgba(0,0,0,0.3)',
                'glow-brand': 'none',
            },
            animation: {
                'float':       'float 4s ease-in-out infinite',
                'float-slow':  'float 6s ease-in-out infinite',
                'fade-up':     'fadeUp 0.6s ease-out forwards',
                'pulse-glow':  'pulseGlow 2.4s ease-in-out infinite',
                'shimmer':     'shimmer 2.2s infinite',
            },
            keyframes: {
                float: {
                    '0%, 100%': { transform: 'translateY(0px)' },
                    '50%':      { transform: 'translateY(-10px)' },
                },
                fadeUp: {
                    '0%':   { opacity: '0', transform: 'translateY(24px)' },
                    '100%': { opacity: '1', transform: 'translateY(0)' },
                },
                pulseGlow: {
                    '0%, 100%': { boxShadow: '0 0 0 0 rgba(242, 92, 46, 0.3)' },
                    '50%':      { boxShadow: '0 0 0 8px rgba(242, 92, 46, 0)' },
                },
                shimmer: {
                    '0%':   { backgroundPosition: '-1000px 0' },
                    '100%': { backgroundPosition: '1000px 0' },
                },
            },
        },
    },

    plugins: [forms],
};
