/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./**/*.php', './assets/js/**/*.js', '!./node_modules/**', '!./app/**'],
  theme: {
    container: { center: true, screens: { '2xl': '1440px' } },
    extend: {
      colors: {
        ink: { DEFAULT: '#14181C', 900: '#0E1114', 800: '#1B2026', 700: '#252B32', 600: '#323941' },
        dusk: { DEFAULT: '#46535E', 300: '#9AA7B1', 400: '#7A8994', 500: '#5B6B78', 600: '#46535E' },
        paper: { DEFAULT: '#F2EFEA', 2: '#E9E4DC', 3: '#DDD6CB' },
        gold: { DEFAULT: '#D6B15B', 300: '#E6CB8C', 400: '#DDBD70', 600: '#B8913C', 700: '#94732B' },
        glow: '#F1A400',
      },
      fontFamily: {
        sans: ['Geist', 'ui-sans-serif', 'system-ui', 'Segoe UI', 'Roboto', 'sans-serif'],
        mono: ['"Geist Mono"', 'ui-monospace', 'SFMono-Regular', 'Menlo', 'monospace'],
      },
      fontSize: {
        'display': ['clamp(2.6rem, 6.2vw, 6.25rem)', { lineHeight: '0.98', letterSpacing: '-0.035em' }],
        'h2': ['clamp(2rem, 4.2vw, 4rem)', { lineHeight: '1.04', letterSpacing: '-0.03em' }],
        'h3': ['clamp(1.4rem, 2.2vw, 2rem)', { lineHeight: '1.12', letterSpacing: '-0.02em' }],
        'label': ['0.6875rem', { lineHeight: '1.2', letterSpacing: '0.14em' }],
      },
      transitionTimingFunction: { 'expo': 'cubic-bezier(0.16, 1, 0.3, 1)' },
      maxWidth: { '8xl': '1440px' },
    },
  },
  plugins: [],
};
