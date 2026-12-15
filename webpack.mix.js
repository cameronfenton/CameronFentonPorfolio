const mix = require('laravel-mix');

mix.js('resources/js/theme-toggle.js', 'public/js') // Theme toggle script
   .postCss('resources/css/app.css', 'public/css', [
       require('tailwindcss'),
   ])
   .postCss('resources/css/custom.css', 'public/css') // Custom styling
   .postCss('resources/css/project.css', 'public/css') // Project-specific styling
   .version(); // Enable versioning for cache busting