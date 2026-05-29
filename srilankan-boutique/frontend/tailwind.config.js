/** @type {import('tailwindcss').Config} */
module.exports = {
  content: ['./components/**/*.{vue,js,ts}', './layouts/**/*.vue', './pages/**/*.vue', './app.vue'],
  theme: {
    extend: {
      colors: {
        primary: {
          500: '#ec4899',
          600: '#db2777',
          700: '#be185d',
        },
        secondary: {
          500: '#0d9488',
          600: '#0f766e',
        },
      },
      fontFamily: {
        heading: ['Playfair Display', 'serif'],
        body: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [],
}