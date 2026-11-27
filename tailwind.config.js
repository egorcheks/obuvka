/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {
      colors: {
        dark: '#09090b',
        card: '#18181b',
        border: '#27272a',
        muted: '#a1a1aa'
      }
    }
  },
  plugins: [],
}