// tailwind.config.js
import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/**/*.{js,ts,vue,jsx,tsx}", // <— tambah ini
    ],
    safelist: [
        // common spacing utilities that might be added dynamically or used in templates
        /^p[trblxy]?-/,
        /^m[trblxy]?-/,
        /^pt-/,
        /^pb-/,
        /^pt\d?-/,
        /^mt-/,
        /^min-h-/,
        /^min-w-/,
        /^w-/,
        /^h-/,
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
        },
    },
    plugins: [forms],
};
