<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experience — Cameron Fenton</title>
    <meta name="description"
        content="Work experience of Cameron Fenton — roles, companies, and dates, kept in sync with LinkedIn.">
    <meta property="og:title" content="Experience — Cameron Fenton">
    <meta property="og:description"
        content="Work experience of Cameron Fenton — roles, companies, and dates, kept in sync with LinkedIn.">
    <meta property="og:image" content="{{ url('og-image.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('experience') }}">
    <link rel="canonical" href="{{ url('experience') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Experience — Cameron Fenton">
    <meta name="twitter:description"
        content="Work experience of Cameron Fenton — roles, companies, and dates, kept in sync with LinkedIn.">
    <meta name="twitter:image" content="{{ url('og-image.png') }}">
    <link rel="preload" href="/fonts/dm-sans-latin-var.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ mix('css/custom.css') }}">
    <link rel="stylesheet" href="{{ mix('css/project.css') }}">
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="{{ mix('js/theme-toggle.js') }}" defer></script>
</head>

<body>
    <x-navigation />

    <x-theme-toggle-button />

    <main class="projects-page">
        <div class="projects-container">
            <header class="projects-header">
                <h1 class="projects-title">Experience</h1>
                @if (count($entries) > 0)
                    <p class="projects-count">{{ count($entries) }} {{ Str::plural('role', count($entries)) }}</p>
                @endif
            </header>

            @if (count($entries) === 0)
                <div class="ledger-empty">
                    <p>Experience history has not been published yet.</p>
                    <a href="{{ url('projects') }}" class="chip is-active">See my projects instead</a>
                </div>
            @else
                <div class="exp-list">
                    @foreach ($entries as $entry)
                        <article class="exp-row">
                            <p class="exp-period">{{ $entry['period'] ?? '—' }}</p>

                            <div class="exp-main">
                                <h2 class="exp-title">
                                    {{ $entry['title'] !== '' ? $entry['title'] : $entry['company'] }}
                                </h2>

                                @if ($entry['title'] !== '' && $entry['company'] !== '')
                                    <p class="exp-company">{{ $entry['company'] }}</p>
                                @endif

                                @if (!empty($entry['location']))
                                    <p class="exp-location">{{ $entry['location'] }}</p>
                                @endif

                                @if (!empty($entry['description']))
                                    <div class="exp-body">
                                        @foreach (preg_split('/\n{2,}/', trim($entry['description'])) as $paragraph)
                                            @if (trim($paragraph) !== '')
                                                <p>{{ trim($paragraph) }}</p>
                                            @endif
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>

                <p class="exp-source">
                    Imported from my
                    <a href="https://www.linkedin.com/in/cameron-fenton/" target="_blank" rel="noopener">LinkedIn profile</a>
                    — the source of truth for this page.
                </p>
            @endif
        </div>
    </main>

    <x-footer />
</body>

</html>