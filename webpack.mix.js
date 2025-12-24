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
    .vue({ version: 2 })
    .extract([
        'lodash', 'vue', 'bootstrap', '@popperjs/core', 'moment', 'moment-timezone', 'jquery', 'axios',
        'vue-router', 'vue-i18n', 'vue-meta', 'vee-validate', 'vue-clipboard2',
        'vue-slick-carousel', 'vue-typeahead-bootstrap',
        'vue-infinite-loading', 'vue-loading-skeleton',
        'js-cookie', 'video.js', 'videojs-errors',
        '@fortawesome/fontawesome-free',
        '@bachdgvn/vue-otp-input', 'qrcode.vue',
        'mobile-device-detect',
        'fastcomments-vue'
    ])
    .sass('resources/sass/app.scss', 'public/css/app.css')
    .sourceMaps()
    .version();
