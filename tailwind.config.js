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
        navy: { DEFAULT: '#0B1F3A', 700: '#0E2A4F', 900: '#061325' },
        blue: { DEFAULT: '#1264D8', bright: '#2878F0', sky: '#EAF3FF' },
        gold: '#F4B544',
        ink: '#172338',
        canvas: '#F6F9FE',
        muted: '#64748B',
        line: '#E3EAF4',
        success: '#10B981',
        warning: '#F59E0B',
        danger: '#EF4444',
        // Keep orange for CRM
        orange: { DEFAULT: '#FF8C00', 600: '#E67E00' },
      },
      fontFamily: {
        sans: ['Inter', ...defaultTheme.fontFamily.sans],
        display: ['"Plus Jakarta Sans"', ...defaultTheme.fontFamily.sans],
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
