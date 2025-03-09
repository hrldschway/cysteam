const mix = require('laravel-mix');

// Regular assets
mix.js(['resources/js/app.js', 'resources/js/cart.js'], 'public/js')
   .postCss('resources/css/app.css', 'public/css', [
       require('postcss-import'),
       require('tailwindcss'),
   ])
   .sass('resources/sass/app.scss', 'public/css')
   .sass('resources/sass/main.scss', 'public/css');

// Replace mix.react() with js() + babel config
mix.js('resources/js/chat.js', 'public/js/chat.js')
   .babelConfig({
     presets: ['@babel/preset-env', '@babel/preset-react']
   });