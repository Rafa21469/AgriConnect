import defaultTheme from 'tailwindcss/defaultTheme';
import colors from 'tailwindcss/colors';
import forms from '@tailwindcss/forms';

/** @type {import('tailwindcss').Config} */
export default {
    darkMode: 'class',

    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            fontFamily: {
                sans: ['Inter', ...defaultTheme.fontFamily.sans],
            },
            // Token warna semantik — sumber tunggal untuk peran warna.
            // Pakai di kode baru (mis. bg-brand-600, text-price) agar tidak
            // menyebar hex/hue mentah seperti pada view lama.
            colors: {
                brand: colors.emerald, // warna utama / aksi
                price: colors.amber[600], // aksen harga (nilai barang)
            },
        },
    },

    plugins: [forms],
};
