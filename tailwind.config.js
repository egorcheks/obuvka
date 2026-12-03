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
        main: '#FFFFFF',     // Основной фон
        second: '#D2F6E7',   // Дополнительный фон
        accent: '#70B2AF',   // Акцент (кнопки)
        alert: '#FF8080',    // Красный (для остатков <= 3)
        dark: '#000000'      // Текст
      },
      fontFamily: {
        sans: ['Calibri', 'sans-serif'], // Шрифт по ТЗ
      }
    }
  },
  plugins: [],
}