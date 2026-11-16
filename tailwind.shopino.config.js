/**
 * Tailwind config for the Shoppino storefront.
 * Build (no Vite needed):
 *   npx tailwindcss -c tailwind.shopino.config.js -i resources/css/shopino.css -o public/css/shopino.css --minify
 */
const defaultTheme = require('tailwindcss/defaultTheme');

module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './Modules/*/Resources/views/**/*.blade.php',
    ],
    // Old pages still rely on the legacy reset, so Tailwind's global preflight is off.
    // New pages are wrapped in `.sp` which receives a scoped reset (see resources/css/shopino.css).
    corePlugins: {preflight: false},
    theme: {
        container: {center: true, padding: {DEFAULT: '1rem', lg: '1.5rem'}, screens: {sm: '640px', md: '768px', lg: '1024px', xl: '1200px', '2xl': '1320px'}},
        extend: {
            fontFamily: {sans: ['Vazirmatn', ...defaultTheme.fontFamily.sans]},
            colors: {
                brand: {
                    50: '#f3f1ff', 100: '#e8e5ff', 200: '#d3cdff', 300: '#b5aaff', 400: '#9482ff',
                    500: '#7a62fb', 600: '#6844f0', 700: '#5a35d6', 800: '#4a2cae', 900: '#3a2488',
                },
                sun: {400: '#ffa05a', 500: '#ff7f2a', 600: '#f2630c'},
                ink: {50: '#f7f8fb', 100: '#eef0f6', 200: '#dfe2ec', 300: '#c4c9d8', 400: '#99a0b5', 500: '#6c7490', 600: '#4d546d', 700: '#363c52', 800: '#232838', 900: '#151826'},
            },
            borderRadius: {xl: '0.875rem', '2xl': '1.25rem', '3xl': '1.75rem'},
            boxShadow: {
                soft: '0 1px 2px rgba(21,24,38,.04), 0 6px 20px -8px rgba(21,24,38,.10)',
                lift: '0 2px 4px rgba(21,24,38,.05), 0 18px 40px -16px rgba(88,60,220,.35)',
            },
        },
    },
};
