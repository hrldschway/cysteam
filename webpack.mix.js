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

// Main application build - keep this separate from the React chat component
mix.js('resources/js/app.js', 'public/js')
   .js('resources/js/cart.js', 'public/js')
   .sass('resources/sass/app.scss', 'public/css')
   .sass('resources/sass/main.scss', 'public/css');

// Completely separate build for the chat to avoid conflicts
mix.js('resources/js/chat.js', 'public/js')
   .sass('resources/sass/chat.scss', 'public/css') // New dedicated CSS file for chat
   .babelConfig({
     presets: ['@babel/preset-env', '@babel/preset-react']
   })
   .webpackConfig({
     output: {
       // Use a different chunk name to avoid conflicts
       chunkFilename: 'js/chat-chunks/[name].js',
     }
   });

if (mix.inProduction()) {
    mix.version();
}
