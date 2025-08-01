/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/views/**/*.blade.php",
        "./vendor/masmerise/livewire-toaster/resources/views/*.blade.php",
    ],

    theme: {
        extend: {
            colors: {
                dark: "#161C24",
                light: "#F9FAFB",
                white: "#FFFFFF",
                success: "#0b963e",
                error: "#EE5252",
                danger: "#EE5252",
                warning: "#F5CC3C",
                info: "#47C5DF",
            },
            fontFamily: {
                sans: ["Nunito", "sans-serif", ],
                poppins: ["Poppins", "sans-serif", ],
                roboto: ["Roboto", "sans-serif", ],
                default: ["Poppins", "sans-serif", ],
            },
        },
    },
    daisyui: { themes: ["light"] },
    plugins: [require("daisyui")],
    darkMode: "media",
};
