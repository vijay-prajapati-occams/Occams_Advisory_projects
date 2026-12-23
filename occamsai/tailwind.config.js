/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./**/*.html",
        "./**/*.php",
        "./**/*.js",
    ],
    theme: {
        extend: {
            spacing: {
                "12.5": "3.125rem",
            },
            minHeight: {
                "60": "15rem",
                "70": "17.5rem",
                "80": "20rem",
                "95": "23.75rem",
                "110": "27.5rem",
                "140": "35rem",
            },
        },
    },
    plugins: [],
};
