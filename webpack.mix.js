const mix = require('laravel-mix');

/*
 |--------------------------------------------------------------------------
 | Mix Asset Management
 |--------------------------------------------------------------------------
 |
 | Mix provides a clean, fluent API for defining some Webpack build steps
 | for your Laravel application. By default, we are compiling the Sass
 | file for the application as well as bundling up all the JS files.
 |
 */

mix.js(['resources/js/app.js', 'resources/js/cart.js'], 'public/js').postCss('resources/css/app.css', 'public/css', [
    require('postcss-import'),
    require('tailwindcss'),
])
.sass('resources/sass/app.scss', 'public/css')
.sass('resources/sass/main.scss', 'public/css');

mix.js('resources/js/chat.js', 'public/js/chat.js')
   .babelConfig({
     presets: ['@babel/preset-env', '@babel/preset-react']
   });
