/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./*.php",
    "./inc/**/*.php",
    "./template-parts/**/*.php",
    "./js/**/*.js",
    "./assets/js/**/*.js"
  ],
  theme: {
    extend: {
      colors: {
        brand: { 
          DEFAULT: "#3B82F6" // Blue color fallback for older browsers
        }
      },
      fontFamily: {
        'urbanist': ['Urbanist', 'sans-serif'],
      },
      fontSize: {
        '7xl': '5rem',
        '8xl': '6rem',
      }
    }
  },
  plugins: []
}