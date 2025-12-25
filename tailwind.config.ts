import type { Config } from 'tailwindcss'

export default <Config>{
    content: [
        './components/**/*.{js,vue,ts}',
        './layouts/**/*.vue',
        './pages/**/*.vue',
        './plugins/**/*.{js,ts}',
        './app.vue',
        './error.vue'
    ],
    theme: {
        extend: {
            colors: {
                enterprise: {
                    DEFAULT: '#f59e0b', // amber-500
                    500: '#f59e0b',
                    600: '#d97706', // amber-600
                    700: '#b45309', // amber-700
                },
                primary: {
                    DEFAULT: '#6366f1', // indigo-500
                    500: '#6366f1',
                    600: '#4f46e5',
                }
            }
        }
    }
}
