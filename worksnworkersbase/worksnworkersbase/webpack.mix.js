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

mix.js('resources/js/app.js', 'public/js')
    .postCss('resources/css/app.css', 'public/css/tailwind.css', [
        require('tailwindcss'),
        require('autoprefixer'),
    ])
    .sass('resources/sass/app.scss', 'public/css')
    .sass('resources/sass/frontend/style.scss', 'public/frontend/css')
    .copy('resources/fonts', 'public/fonts')
    .copy('node_modules/font-awesome/fonts', 'public/frontend/fonts')
    .copy('node_modules/font-awesome/css/font-awesome.min.css', 'public/frontend/css')
    .js('resources/js/frontend/main.js', 'public/frontend/js')
    // .version(); // Disabled for testing

// Production optimizations
if (mix.inProduction()) {
    mix.options({
        terser: {
            terserOptions: {
                compress: {
                    drop_console: true,
                }
            }
        }
    });
}
