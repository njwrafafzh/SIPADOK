import defaultTheme from 'tailwindcss/defaultTheme';
import forms from '@tailwindcss/forms';

const bluePalette = {
    50: '#f7fbff',
    100: '#eaf5fd',
    200: '#c4e2f8',
    300: '#aad3f4',
    400: '#9bc9f1',
    500: '#83b7e7',
    600: '#4d82ad',
    700: '#416e94',
    800: '#395e7e',
    900: '#34556f',
    950: '#283f53',
};

const pinkPalette = {
    50: '#fff8fb',
    100: '#fdeef5',
    200: '#f8d8e8',
    300: '#f2c2db',
    400: '#e9a8ca',
    500: '#dc8eb5',
    600: '#aa6387',
    700: '#914f70',
    800: '#79435f',
    900: '#63374f',
    950: '#523143',
};

const softInk = {
    50: '#f8fbfd',
    100: '#eef4f8',
    200: '#d9e4ec',
    300: '#bdcbd7',
    400: '#91a1af',
    500: '#718293',
    600: '#5d6e7d',
    700: '#4c5c6a',
    800: '#3a4855',
    900: '#2f3b46',
    950: '#24303a',
};

/** @type {import('tailwindcss').Config} */
export default {
    content: [
        './vendor/laravel/framework/src/Illuminate/Pagination/resources/views/*.blade.php',
        './storage/framework/views/*.php',
        './resources/views/**/*.blade.php',
    ],

    theme: {
        extend: {
            colors: {
                sky: bluePalette,
                blue: bluePalette,
                indigo: bluePalette,
                cyan: bluePalette,
                teal: bluePalette,
                emerald: bluePalette,
                green: bluePalette,
                violet: bluePalette,
                purple: bluePalette,
                pink: pinkPalette,
                rose: pinkPalette,
                red: pinkPalette,
                amber: pinkPalette,
                yellow: pinkPalette,
                slate: softInk,
            },
            fontFamily: {
                sans: ['Figtree', ...defaultTheme.fontFamily.sans],
            },
        },
    },

    plugins: [forms],
};
