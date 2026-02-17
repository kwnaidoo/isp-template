/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        './*.php',
    ],
    theme: {
        extend: {
            colors: {
                primary: {
                    DEFAULT: '#0066cc',
                    dark: '#004999',
                    light: '#3399ff',
                }
            },
            fontFamily: {
                sans: ['Poppins', 'sans-serif'],
            },
        }
    },
    plugins: [],
}
