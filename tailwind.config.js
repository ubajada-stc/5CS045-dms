/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./src/Views/**/*.twig",
    "./src/Views/**/*.php",
    "./public/**/*.html",
    "./public/assets/js/**/*.js",
  ],
  safelist: [
    'notification-item',
    'notification-icon',
    'notification-content',
    'notification-title',
    'notification-message',
    'notification-time',
  ],
  theme: {
    extend: {
      colors: {
        primary: {
          50: '#e6f1ff',
          100: '#b3d7ff',
          200: '#80bdff',
          300: '#4da3ff',
          400: '#1a89ff',
          500: '#007bff', // Main primary color
          600: '#0062cc',
          700: '#004a99',
          800: '#003166',
          900: '#001933',
        },
        success: {
          50: '#e8f5e9',
          100: '#c8e6c9',
          200: '#a5d6a7',
          300: '#81c784',
          400: '#66bb6a',
          500: '#28a745', // Main success color
          600: '#20873a',
          700: '#18672e',
          800: '#104723',
          900: '#082717',
        },
        danger: {
          50: '#ffebee',
          100: '#ffcdd2',
          200: '#ef9a9a',
          300: '#e57373',
          400: '#ef5350',
          500: '#dc3545', // Main danger color
          600: '#c62828',
          700: '#b71c1c',
          800: '#8b0000',
          900: '#5f0000',
        },
        warning: {
          50: '#fff8e1',
          100: '#ffecb3',
          200: '#ffe082',
          300: '#ffd54f',
          400: '#ffca28',
          500: '#ffc107', // Main warning color
          600: '#ffb300',
          700: '#ffa000',
          800: '#ff8f00',
          900: '#ff6f00',
        },
        info: {
          50: '#e1f5fe',
          100: '#b3e5fc',
          200: '#81d4fa',
          300: '#4fc3f7',
          400: '#29b6f6',
          500: '#17a2b8', // Main info color
          600: '#0288d1',
          700: '#0277bd',
          800: '#01579b',
          900: '#01579b',
        },
      },
      fontFamily: {
        sans: ['Inter', 'system-ui', '-apple-system', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'sans-serif'],
      },
      boxShadow: {
        'card': '0 2px 4px rgba(0,0,0,0.1)',
        'card-hover': '0 4px 12px rgba(0,0,0,0.15)',
      },
    },
  },
  plugins: [],
}
