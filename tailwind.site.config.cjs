/**
 * Tailwind v3 config for the public site.
 * Replaces the runtime Tailwind CDN script (slow, render-blocking, not for production).
 *
 * Rebuild after changing any Blade view:
 *   npx tailwindcss@3 -c tailwind.site.config.cjs -i resources/css/site.css -o public/assets/css/site.css --minify
 * (or: npm run build:css)
 * The compiled file is committed because the live server does not run a build step.
 */
module.exports = {
    content: [
        './resources/views/**/*.blade.php',
        './app/Support/**/*.php',
        './app/Http/Controllers/**/*.php',
        './public/assets/js/limoschedule.js',
    ],
    theme: {
        extend: {
            colors: {
                limo: { blue: '#3B82F6', black: '#0A0A0A' },
            },
            fontFamily: {
                inter: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
            },
        },
    },
    plugins: [],
};
