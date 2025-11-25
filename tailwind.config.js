/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './**/*.php',
        './templates/**/*.php',
        './woocommerce/**/*.php',
        './assets/src/**/*.{js,jsx,ts,tsx,html}',
        './inc/**/*.php',
    ],
    theme: {
        extend: {
            // No custom colors, typography, or spacing yet
            // This will be extended later with design tokens
        },
    },
    plugins: [],
    corePlugins: {
        preflight: true,
    },
};

