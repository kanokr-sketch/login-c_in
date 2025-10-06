import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';
import typography from '@tailwindcss/typography';

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.vue",
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
            colors: {
                'primary': '#FF9900',        // สีส้ม
                'secondary': '#EBF5EE',       // สีเขียวอ่อนมากๆ (สำหรับพื้นหลัง)
                'secondary-border': '#A8D8B9', // สีเขียว (สำหรับเส้นขอบ)
            }
        },
    },
    plugins: [
        forms,
        typography,
    ],
}