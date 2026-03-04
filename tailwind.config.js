import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/views/**/*.blade.php",
        "./resources/js/**/*.js",
        "./resources/**/*.vue",

        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
    ],

    safelist: [
        // Modal
        "flex",
        "hidden",
        "fixed",
        "inset-0",
        "z-50",

        // Animation
        "scale-95",
        "scale-100",
        "opacity-0",
        "opacity-100",
        "transition",
        "duration-200",

        // Size Modal
        "max-w-md",
        "max-w-lg",
        "max-w-xl",
        "max-w-2xl",
        "max-w-4xl",
        "w-full",
        "h-full",

        // Background
        "bg-black/40",
        "backdrop-blur-sm",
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
