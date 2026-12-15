<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cameron Fenton's Portfolio</title>
    <meta name="description" content="Portfolio of projects built and maintained by Cameron Fenton — explore work on GitHub.">
    <meta property="og:title" content="Cameron Fenton's Portfolio">
    <meta property="og:description" content="Portfolio of projects built and maintained by Cameron Fenton — explore work on GitHub.">
    <meta property="og:image" content="{{ url('og-image.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Cameron Fenton's Portfolio">
    <meta name="twitter:description" content="Portfolio of projects built and maintained by Cameron Fenton — explore work on GitHub.">
    <meta name="twitter:image" content="{{ url('og-image.png') }}">
    <link rel="preload" href="/fonts/dm-sans-latin-var.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ mix('css/custom.css') }}">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ mix('js/theme-toggle.js') }}" defer></script>
</head>

<body>
    <x-navigation />

    <x-theme-toggle-button />

    <!-- Portfolio Content -->
    <div class="portfolio-container">
        <div class="content-wrapper">
            <div class="typewriter-container">
                <h1 class="typewriter">Cameron Fenton's Portfolio</h1>
            </div>
            <p class="portfolio-subtitle">
                A collection of projects I've built and maintained. Browse my work on
                <a href="https://github.com/cameronfenton" target="_blank" rel="noopener">GitHub</a>.
            </p>
            <div class="button-container">
                <a href="{{ url('projects') }}" class="portfolio-button">View Projects</a>
                <a href="https://www.linkedin.com/in/cameron-fenton/" class="portfolio-button" target="_blank">LinkedIn
                    Profile</a>
            </div>
        </div>
    </div>
</body>

</html>