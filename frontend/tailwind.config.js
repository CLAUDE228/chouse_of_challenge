/** @type {import('tailwindcss').Config} */
export default {
  content: ["./index.html", "./src/**/*.{vue,js,ts,jsx,tsx}"],
  theme: {
    extend: {
      colors: {
        premium: {
          gold: '#D4AF37',
          dark: '#0f172a',
          glass: 'rgba(17, 25, 40, 0.75)',
        }
      }
    },
  },
  plugins: [],
}
