// tailwind.config.js
import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./resources/**/*.{js,ts,vue,jsx,tsx}",
    ],

    safelist: [
        // spacing utilities yang mungkin kamu generate/dinamis
        { pattern: /^p[trblxy]?-/ },
        { pattern: /^m[trblxy]?-/ },
        { pattern: /^pt-/ },
        { pattern: /^pb-/ },
        { pattern: /^mt-/ },
        { pattern: /^min-h-/ },
        { pattern: /^min-w-/ },
        { pattern: /^w-/ },
        { pattern: /^h-/ },

        // khusus buat halaman 404 (arbitrary value & efek)
        // text-[70px] sm:text-[90px] md:text-[130px]
        { pattern: /^text-\[/ },

        // gradient & warna yang dipakai di 404
        { pattern: /^bg-gradient-to-/ },
        { pattern: /^(from|via|to)-(green|emerald)-/ },
        { pattern: /^bg-(emerald|green)-/ },

        // blur & rounded untuk card/background
        { pattern: /^blur-/ },
        { pattern: /^rounded-(full|2xl|3xl)/ },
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
