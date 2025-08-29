const colors = require("tailwindcss/colors");

/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./vendor/awcodes/filament-curator/resources/**/*.blade.php",
    ],
    theme: {
        extend: {
            colors: {
                danger: colors.rose,
                primary: {
                    50: "#ebf9ff",
                    100: "#d1f2ff",
                    200: "#aee9ff",
                    300: "#76dfff",
                    400: "#35caff",
                    500: "#07a7ff",
                    600: "#0082ff",
                    700: "#0069ff",
                    800: "#0057d7",
                    900: "#004aa0",
                    950: "#062f65",
                },
                // primary: "#319243",
                secondary: {
                    50: "#fef2f2",
                    100: "#fee2e2",
                    200: "#fecaca",
                    300: "#fca5a5",
                    400: "#f87171",
                    500: "#ef4444",
                    600: "#dc2626",
                    700: "#b91c1c",
                    800: "#991b1b",
                    900: "#7f1d1d",
                },
                // secondary: '',
            },
            keyframes: {
                stuckMoveDown: {
                    "0%": {
                        transform: "translateY(-100%)",
                    },
                    "100%": {
                        transform: "translateY(0)",
                    },
                },
            },
            lineClamp: {
                8: "8",
            },
        },
    },
    plugins: [require("@tailwindcss/typography")],
};
