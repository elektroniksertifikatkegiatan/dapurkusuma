/** @type {import('tailwindcss').Config} */
module.exports = {
  content: [
    "./public/**/*.{html,php,js}",
    "./admin/**/*.{html,php,js}",
    "./src/**/*.{html,js}"
  ],
  theme: {
    extend: {
      colors: {
        // Menambahkan warna khusus brand Dapur Kusuma jika nanti diperlukan
        'kusuma-red': '#DC2626',
        'kusuma-yellow': '#FACC15',
      },
      fontFamily: {
        sans: ['Inter', 'sans-serif'],
      },
    },
  },
  plugins: [],
}