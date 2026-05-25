/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
        './resources/js/**/*.js',
    ],
    theme: {
        extend: {
            fontFamily: {
                sans: ['Plus Jakarta Sans', 'sans-serif'],
                mono: ['DM Mono', 'monospace'],
            },
            colors: {
                brand: {
                    50:  '#EFF6FF',
                    100: '#DBEAFE',
                    400: '#60A5FA',
                    500: '#3B82F6',
                    600: '#2563EB',
                    700: '#1D4ED8',
                    800: '#1E40AF',
                    900: '#1E3A8A',
                },
            },
            borderRadius: {
                xl:  '12px',
                '2xl': '16px',
                '3xl': '20px',
                '4xl': '24px',
            },
            boxShadow: {
                card: '0 1px 3px rgba(0,0,0,0.08), 0 4px 16px rgba(0,0,0,0.04)',
                'card-hover': '0 8px 30px rgba(0,0,0,0.12)',
                blue: '0 8px 24px rgba(59,130,246,0.3)',
            },
        },
    },
    plugins: [],
};
