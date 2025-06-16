export default {
  content: [
    "./**/*.php",
    "./**/*.js",
    "./wp-content/plugins/elementor/**/*.php"
  ],
  theme: {
    extend: {
      colors: {
        brand: { DEFAULT: "oklch(56% 0.25 240)" }  // ► v4 OKLCH example
      }
    }
  },
  plugins: []
}
