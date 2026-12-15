<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cameron Fenton — Software Developer</title>
    <meta name="description"
        content="Cameron Fenton builds reliable web systems. Portfolio of projects, languages, and repositories on GitHub.">
    <meta property="og:title" content="Cameron Fenton — Software Developer">
    <meta property="og:description"
        content="Cameron Fenton builds reliable web systems. Portfolio of projects, languages, and repositories on GitHub.">
    <meta property="og:image" content="{{ url('og-image.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">
    <link rel="canonical" href="{{ url('/') }}">
    @php
        $personSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Cameron Fenton',
            'url' => url('/'),
            'sameAs' => [
                'https://github.com/cameronfenton',
                'https://www.linkedin.com/in/cameron-fenton/',
            ],
        ];
        if ($current) {
            if (!empty($current['title'])) {
                $personSchema['jobTitle'] = $current['title'];
            }
            if (!empty($current['company'])) {
                $personSchema['worksFor'] = ['@type' => 'Organization', 'name' => $current['company']];
            }
        }
    @endphp
    <script type="application/ld+json">{!! json_encode($personSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Cameron Fenton — Software Developer">
    <meta name="twitter:description"
        content="Cameron Fenton builds reliable web systems. Portfolio of projects, languages, and repositories on GitHub.">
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

    <main class="hero">
        <div class="hero-inner">
            <h1 class="hero-name">Cameron Fenton</h1>

            @if ($current)
                <p class="hero-role">
                    <span class="hero-role-dot" aria-hidden="true"></span>
                    @if (!empty($current['title']) && !empty($current['company']))
                        {{ $current['title'] }} at {{ $current['company'] }}
                    @elseif (!empty($current['title']))
                        {{ $current['title'] }}
                    @else
                        {{ $current['company'] }}
                    @endif
                </p>
            @endif

            <p class="hero-lead">
                I build web systems end to end — typed interfaces, meaningful tests, and
                automated deployments. Everything I maintain is public on
                <a href="https://github.com/cameronfenton" target="_blank" rel="noopener">GitHub</a>.
            </p>

            @if (!empty($stats['repos']))
                <dl class="hero-stats" aria-label="GitHub profile at a glance">
                    <div class="hero-stat">
                        <dt>Public repositories</dt>
                        <dd>{{ $stats['repos'] }}</dd>
                    </div>
                    <div class="hero-stat">
                        <dt>Stars earned</dt>
                        <dd>{{ number_format($stats['stars']) }}</dd>
                    </div>
                    @if (!empty($stats['top_language']))
                        <div class="hero-stat">
                            <dt>Most used language</dt>
                            <dd>{{ $stats['top_language'] }}</dd>
                        </div>
                    @endif
                    @if (!empty($years))
                        <div class="hero-stat">
                            <dt>Years of experience</dt>
                            <dd>{{ $years }}+</dd>
                        </div>
                    @endif
                </dl>
            @endif

            <div class="hero-actions">
                <a href="{{ url('projects') }}" class="btn btn-primary">View my projects</a>
                <a href="https://www.linkedin.com/in/cameron-fenton/" class="btn btn-ghost" target="_blank"
                    rel="noopener">LinkedIn</a>
            </div>
        </div>
    </main>

    <x-footer />
</body>

</html>