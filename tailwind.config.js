/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/**/*.blade.php',
        './resources/**/*.js',
        './resources/**/*.vue',
    ],
    theme: {
        extend: {
            colors: {
                'amepp-naranja': '#ff9c1a',
                'amepp-turquesa': '#0ba9e4',
                'amepp-rosadofluo': '#dc0c53',
                'amepp-morado': '#8a1066',
                'amepp-lilaclaro': '#734680',
                'amepp-verdepasto': '#a7c416',
                'amepp-dark': '#212529',
                'amepp-light': '#f8f9fa',
                'amepp-gray': '#e9ecef',
            },
            fontFamily: {
                primary: ['"Open Sans"', 'sans-serif'],
                headings: ['"Montserrat"', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
