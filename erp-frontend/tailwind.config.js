/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./index.html",
    "./src/**/*.{js,ts,jsx,tsx}",
  ],
  theme: {
    extend: {
      colors: {
        'erp-purple': '#412780',
        'erp-purple-light': '#523a8d',
        'erp-purple-dark': '#351a63',
        'erp-blue': '#1fa8f5',
        'erp-green': '#45b369',
        'erp-red': '#e74c3c',
        'erp-sidebar': '#3f5287',
        'erp-sidebar-hover': '#2c3e6b',
        'erp-header': '#412780',
        primary: {
          50: '#f0f0ff', 100: '#e0e0ff', 200: '#c4c4ff', 300: '#a0a0ff',
          400: '#7b7bff', 500: '#6050c0', 600: '#412780', 700: '#351a63',
          800: '#2a1250', 900: '#1f0e3d',
        },
        sidebar: '#3f5287',
        sidebarHover: '#2c3e6b',
      },
    },
  },
  plugins: [],
};
