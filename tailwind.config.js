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
        brand: {
          50: "#f5efff",
          100: "#e8dbff",
          200: "#d1b8ff",
          300: "#b38cff",
          400: "#965dff",
          500: "#7c3aed", // main purple accent
          600: "#6d28d9",
          700: "#5b21b6",
          800: "#4c1d95",
          900: "#3b176f",
        },
      },
    },
  },
  plugins: [],
};