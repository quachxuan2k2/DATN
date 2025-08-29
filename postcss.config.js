export default {
    plugins: {
        // Add this to allow nested css when in dev environment
        'postcss-import': {},
        'tailwindcss/nesting': {},
        tailwindcss: {},
        autoprefixer: {},
    },
}
