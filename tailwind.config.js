const defaultTheme = require("tailwindcss/defaultTheme");

module.exports = {
    darkMode: "class",
    content: [
        "./vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php",
        "./vendor/atomcms/**/resources/views/*.blade.php",
        "./vendor/atomcms/**/resources/views/**/*.blade.php",
        "./vendor/atomcms/**/resources/views/**/**/*.blade.php",
        "./storage/framework/views/*.php",
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ["Quicksand", "Poppins", ...defaultTheme.fontFamily.sans],
            },
            colors: {
                primary: '#4caf50',
                secondary: '#2fbbfc',
            },
            borderRadius: {
                'button': '8px',
            },
        },
    },

    variants: {
        extend: {
            opacity: ["disabled"],
        },
    },

    plugins: [
        require("@tailwindcss/forms"),
        require("@tailwindcss/typography"),
    ],
};
