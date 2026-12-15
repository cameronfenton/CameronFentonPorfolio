@php($hasExperience = app(\App\Services\ExperienceService::class)->hasEntries())

<header>
    <nav aria-label="Main">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-3">
                    <div class="sm:hidden" x-data="{ open: false }">
                        <button @click="open = !open" class="focus:outline-none navbar-text flex items-center p-1"
                            aria-label="Open menu" :aria-expanded="open">
                            <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>

                        <div x-show="open" x-cloak class="absolute navbar-text w-full top-16 left-0 shadow-lg navbar-dropdown">
                            <a href="/projects" class="block px-3 py-2 text-sm font-medium navbar-text">Projects</a>
                            @if ($hasExperience)
                                <a href="{{ url('experience') }}"
                                    class="block px-3 py-2 text-sm font-medium navbar-text">Experience</a>
                            @endif
                            <a href="https://github.com/cameronfenton" target="_blank" rel="noopener"
                                class="block px-3 py-2 text-sm font-medium navbar-text">GitHub</a>
                            <a href="https://www.linkedin.com/in/cameron-fenton/" target="_blank" rel="noopener"
                                class="block px-3 py-2 text-sm font-medium navbar-text">LinkedIn</a>
                        </div>
                    </div>

                    <a href="/" class="nav-brand navbar-text flex items-center leading-none">
                        <span class="nav-mark" aria-hidden="true">CF</span>
                        <span class="nav-name">Cameron Fenton</span>
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-center sm:gap-1">
                    <a href="/projects" class="px-3 py-2 rounded-md text-sm font-medium navbar-text">Projects</a>
                    @if ($hasExperience)
                        <a href="{{ url('experience') }}"
                            class="px-3 py-2 rounded-md text-sm font-medium navbar-text">Experience</a>
                    @endif
                    <a href="https://github.com/cameronfenton" target="_blank" rel="noopener"
                        class="px-3 py-2 rounded-md text-sm font-medium navbar-text">GitHub</a>
                    <a href="https://www.linkedin.com/in/cameron-fenton/" target="_blank" rel="noopener"
                        class="px-3 py-2 rounded-md text-sm font-medium navbar-text">LinkedIn</a>
                </div>
            </div>
        </div>
    </nav>
</header>