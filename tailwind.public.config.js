/** Tailwind config for the public site (resources/css/style.css).
 *  Replaces the Tailwind CDN: same defaults, no Flowbite plugin, plus brand colors. */
/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./app/**/*.php",
    ],
    theme: {
        extend: {
            colors: {
                "brand-orange": "#f6911d",
                "brand-black": "#231f20",
            },
        },
    },
};
