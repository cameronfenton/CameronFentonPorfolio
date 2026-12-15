<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page not found — Cameron Fenton</title>
    <meta name="description" content="The page you requested does not exist. Browse Cameron Fenton's projects and experience instead.">
    <meta name="robots" content="noindex">
    <link rel="preload" href="/fonts/dm-sans-latin-var.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ mix('css/custom.css') }}">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ mix('js/theme-toggle.js') }}" defer></script>
</head>

<body>
    <x-navigation />

    <x-theme-toggle-button />

    <main class="error-page">
        <div class="error-inner">
            <p class="error-code" aria-hidden="true">404</p>
            <h1 class="error-title">This page doesn't exist.</h1>
            <p class="error-lead">
                The link may be old or typed wrong. Everything current lives on
                <a href="{{ url('projects') }}">the projects ledger</a> or
                <a href="https://github.com/cameronfenton" target="_blank" rel="noopener">GitHub</a>.
            </p>
            <div class="error-actions">
                <a href="{{ url('/') }}" class="btn btn-primary">Back to homepage</a>
                <a href="{{ url('projects') }}" class="btn btn-ghost">Browse projects</a>
            </div>
        </div>
    </main>

    <x-footer />
</body>

</html>