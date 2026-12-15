<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects — Cameron Fenton</title>
    <meta name="description"
        content="Every public repository by Cameron Fenton — languages, stars, recent activity, and READMEs, straight from GitHub.">
    <meta property="og:title" content="Projects — Cameron Fenton">
    <meta property="og:description"
        content="Every public repository by Cameron Fenton — languages, stars, recent activity, and READMEs, straight from GitHub.">
    <meta property="og:image" content="{{ url('og-image.png') }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('projects') }}">
    <link rel="canonical" href="{{ url('projects') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Projects — Cameron Fenton">
    <meta name="twitter:description"
        content="Every public repository by Cameron Fenton — languages, stars, recent activity, and READMEs, straight from GitHub.">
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
                <h1 class="projects-title">Projects</h1>
                <p class="projects-count">
                    {{ count($projects) }} {{ Str::plural('repository', count($projects)) }}
                    @if ($language)
                        written in {{ $language }}
                    @endif
                    @if ($search !== '')
                        for “{{ $search }}”
                    @endif
                </p>
            </header>

            <div class="projects-controls">
                <div class="filter-chips" role="group" aria-label="Filter by language">
                    <a href="{{ request()->fullUrlWithQuery(['lang' => null]) }}"
                        class="chip {{ !$language ? 'is-active' : '' }}">All</a>
                    @foreach ($languages as $lang)
                        <a href="{{ request()->fullUrlWithQuery(['lang' => $lang]) }}"
                            class="chip {{ strcasecmp($language ?? '', $lang) === 0 ? 'is-active' : '' }}">{{ $lang }}</a>
                    @endforeach
                </div>

                <form action="{{ url('projects') }}" method="GET" class="search-form" role="search">
                    @if ($sort !== 'updated')
                        <input type="hidden" name="sort" value="{{ $sort }}">
                    @endif
                    @if ($language)
                        <input type="hidden" name="lang" value="{{ $language }}">
                    @endif
                    <label class="search-label" for="project-search">Find a repository</label>
                    <input class="search-input" id="project-search" type="search" name="q"
                        value="{{ $search }}" placeholder="Name, description, or language">
                    <button class="search-submit" type="submit">Search</button>
                </form>

                <div class="sort-control" role="group" aria-label="Sort projects">
                    @foreach (['updated' => 'Recent activity', 'stars' => 'Most stars', 'name' => 'Name'] as $key => $label)
                        <a href="{{ request()->fullUrlWithQuery(['sort' => $key]) }}"
                            class="sort-option {{ $sort === $key ? 'is-active' : '' }}"
                            @if ($sort === $key) aria-current="true" @endif>{{ $label }}</a>
                    @endforeach
                </div>
            </div>

            @if (count($projects) === 0)
                <div class="ledger-empty">
                    <p>No repositories match
                        {{ $search !== '' ? '“' . $search . '”' : 'this filter' }}{{ $language ? ' in ' . $language : '' }}.</p>
                    <a href="{{ url('projects') }}" class="chip is-active">Clear all filters</a>
                </div>
            @else
                <div class="ledger">
                    @foreach ($projects as $project)
                        <article class="ledger-row" x-data="{ showModal: false }">
                            <div class="ledger-main">
                                <div class="ledger-head">
                                    <h2 class="ledger-name">
                                        <a href="{{ $project['html_url'] }}" target="_blank"
                                            rel="noopener">{{ $project['name'] }}</a>
                                    </h2>
                                    @if (!empty($project['language']))
                                        <span class="ledger-lang">
                                            <span class="language-dot" aria-hidden="true"></span>{{ $project['language'] }}
                                        </span>
                                    @endif
                                </div>

                                @if (!empty($project['description']))
                                    <p class="ledger-desc">{{ $project['description'] }}</p>
                                @endif

                                <div class="ledger-meta">
                                    <span class="ledger-stars">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                            stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polygon
                                                points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2" />
                                        </svg>
                                        {{ number_format($project['stargazers_count'] ?? 0) }}
                                    </span>
                                    @if (!empty($project['pushed_at']))
                                        <span class="ledger-pushed">
                                            Pushed {{ \Illuminate\Support\Carbon::parse($project['pushed_at'])->diffForHumans() }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="ledger-actions">
                                <button type="button" @click="showModal = true" class="ledger-details"
                                    :aria-expanded="showModal">Details</button>
                                <a href="{{ $project['html_url'] }}" target="_blank" rel="noopener"
                                    class="ledger-gh">GitHub</a>
                            </div>

                            <!-- Modal -->
                            <div class="modal-backdrop" x-show="showModal" x-cloak
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                                x-transition:leave="transition ease-in duration-150"
                                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                                @click.self="showModal = false" role="dialog" aria-modal="true"
                                aria-label="{{ $project['name'] }} details">
                                <div class="modal-content" @click.stop @keydown.escape.window="showModal = false">
                                    <button type="button" @click="showModal = false" class="modal-close"
                                        aria-label="Close">&times;</button>

                                    <div class="modal-header">
                                        <h2 class="modal-title">{{ $project['name'] }}</h2>
                                        <a href="{{ $project['html_url'] }}" target="_blank" rel="noopener"
                                            class="modal-gh-link">View on GitHub</a>
                                    </div>

                                    @if (!empty($project['description']))
                                        <p class="modal-description">{{ $project['description'] }}</p>
                                    @endif

                                    <h3 class="modal-section-title">Language breakdown</h3>
                                    @if (!empty($project['languages']))
                                        @php $totalBytes = max(array_sum($project['languages']), 1); @endphp
                                        <div class="language-bars">
                                            @foreach ($project['languages'] as $language => $bytes)
                                                @php $pct = round($bytes / $totalBytes * 100, 1); @endphp
                                                <div class="language-bar">
                                                    <span class="language-fill" style="width: {{ $pct }}%"
                                                        aria-hidden="true"></span>
                                                    <span class="language-name">{{ $language }}</span>
                                                    <span class="language-percentage">{{ $pct }}%</span>
                                                </div>
                                            @endforeach
                                        </div>
                                    @else
                                        <p class="modal-muted">No language statistics available.</p>
                                    @endif

                                    @if (!empty($project['readme']))
                                        <h3 class="modal-section-title">README</h3>
                                        <div class="project-readme">
                                            {!! $project['readme'] !!}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </main>

    <x-footer />
</body>

</html>