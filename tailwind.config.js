import defaultTheme from 'tailwindcss/defaultTheme'
import forms from '@tailwindcss/forms'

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
      colors: {
        navy: { DEFAULT: '#1A1A1A', 700: '#2B2B2B', 900: '#0F0F0F' },
        teal: { DEFAULT: '#17605E', deep: '#0F4C4A' },
        blue: { DEFAULT: '#8B6508', bright: '#B8860B', sky: '#FBF6EA' },
        gold: '#B8860B',
        ink: '#1A1A1A',
        canvas: '#FAFAF8',
        muted: '#6B6B6B',
        line: '#E8E4DF',
        success: '#2E6B4F',
        warning: '#7A5A0C',
        danger: '#9B2C2C',
        // Secondary text: Tailwind's slate-400 is 2.6:1 on white, below WCAG AA. #737373 is 4.7:1.
        slate: { 400: '#737373' },
        // Keep orange for CRM
        orange: { DEFAULT: '#FF8C00', 600: '#E67E00' },
      },
      fontFamily: {
        sans: ['"Source Sans 3"', ...defaultTheme.fontFamily.sans],
        mono: ['"IBM Plex Mono"', ...defaultTheme.fontFamily.mono],
        display: ['"Playfair Display"', 'Georgia', 'serif'],
      },
      borderRadius: { DEFAULT: '12px', xl: '12px', '2xl': '16px' },
      boxShadow: {
        glass: '0 8px 32px rgba(11,31,58,.08)',
        card: '0 1px 3px rgba(11,31,58,.06), 0 8px 24px rgba(11,31,58,.04)',
        'card-hover': '0 4px 12px rgba(11,31,58,.08), 0 16px 40px rgba(11,31,58,.08)',
      },
      transitionTimingFunction: { rise: 'cubic-bezier(.16,1,.3,1)' },
      keyframes: {
        'fade-up': {
          '0%': { opacity: '0', transform: 'translateY(24px)' },
          '100%': { opacity: '1', transform: 'translateY(0)' },
        },
        float: { '0%, 100%': { transform: 'translateY(0)' }, '50%': { transform: 'translateY(-10px)' } },
        'pulse-slow': { '0%, 100%': { opacity: '1' }, '50%': { opacity: '.5' } },
      },
      animation: {
        'fade-up': 'fade-up .7s cubic-bezier(.16,1,.3,1) both',
        float: 'float 4s ease-in-out infinite',
        'pulse-slow': 'pulse-slow 6s ease-in-out infinite',
      },
    },
  },
  plugins: [forms],
}
