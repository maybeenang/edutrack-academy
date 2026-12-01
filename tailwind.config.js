import defaultTheme from "tailwindcss/defaultTheme";
import forms from "@tailwindcss/forms";

/** @type {import('tailwindcss').Config} */
export default {
    content: {
        relative: true,
        files: [
            "./resources/views/**/*.blade.php",
            "./node_modules/flowbite/**/*.js",
            "./storage/framework/views/*.php",
            "./vendor/wire-elements/modal/resources/views/*.blade.php",
            "./vendor/masmerise/livewire-toaster/resources/views/*.blade.php",
            "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        ],
    },
    safelist: [
        {
            pattern: /max-w-(sm|md|lg|xl|2xl|3xl|4xl|5xl|6xl|7xl)/,
            variants: ["sm", "md", "lg", "xl", "2xl"],
        },
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Figtree", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: {
                    50: "#f9f2ed",
                    100: "#f2e4da",
                    200: "#e5cbb9",
                    300: "#d5ad93",
                    400: "#c58b6a",
                    500: "#ad6c4c",
                    600: "#8e5237",
                    700: "#72402d",
                    800: "#583428",
                    900: "#402b26",
                    950: "#253b3a",
                },
                secondary: {
                    50: "#f9f9f9",
                    100: "#f3f3f3",
                    200: "#e6e6e6",
                    300: "#d9d9d9",
                    400: "#bfbfbf",
                    500: "#a6a6a6",
                    600: "#8c8c8c",
                    700: "#737373",
                    800: "#595959",
                    900: "#404040",
                },
                positive: "#0EB665",
            },
        },
    },

    plugins: [forms, require("flowbite/plugin")],
};
