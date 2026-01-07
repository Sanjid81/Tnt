/** @type {import('tailwindcss').Config} */
module.exports = {
    content: [
        "./**/*.php",
        "./**/*.html",
        "./src/**/*.js"
    ],
    safelist: [
        'max-h-[calc(100vh-103px)]'
    ],
    theme: {
        extend: {
            fontFamily: {
                body: ['"Geist"', 'sans-serif'],
            },
            spacing: {
                'container-px': '120px',
                'container-lg': '40px',
                'container-md': '25px',
                'container-sm': '25px',
            },
            maxWidth: {
                'container-3xl': '1680px',
                'container-xxl': '1440px',
                'container-xl': '1200px',
                'container-lg': '1024px',
                'container-sm': '680px',
            },
            screens: {
                'sm': '640px',
                'md': '768px',
                'lg': '1024px',
                'xl': '1280px',
                'xxl': '1440px',
            }
        },
    },
    plugins: [
        function ({ addComponents, theme }) {
            addComponents({
                '.container': {
                    marginLeft: 'auto',
                    marginRight: 'auto',
                    width: '100%',
                    paddingLeft: theme('spacing.container-px'),
                    paddingRight: theme('spacing.container-px'),
                    maxWidth: theme('maxWidth.container-3xl'),

                    '@screen xxl': {
                        maxWidth: theme('maxWidth.container-xxl'),
                        paddingLeft: theme('spacing.container-lg'),
                        paddingRight: theme('spacing.container-lg'),
                    },
                    '@screen xl': {
                        maxWidth: theme('maxWidth.container-xl'),
                        paddingLeft: theme('spacing.container-lg'),
                        paddingRight: theme('spacing.container-lg'),
                    },
                    '@screen lg': {
                        maxWidth: theme('maxWidth.container-lg'),
                        paddingLeft: theme('spacing.container-lg'),
                        paddingRight: theme('spacing.container-lg'),
                    },
                    '@screen md': {
                        paddingLeft: theme('spacing.container-md'),
                        paddingRight: theme('spacing.container-md'),
                    },
                    '@screen sm': {
                        maxWidth: theme('maxWidth.container-sm'),
                        paddingLeft: theme('spacing.container-sm'),
                        paddingRight: theme('spacing.container-sm'),
                    },
                },
            });
        },
    ],
}