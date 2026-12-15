<?php

namespace App\Http\Controllers;

use App\Services\GitHubService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    protected $gitHubService;

    /** Server-side sort callables keyed by query-param value (closures can't be class constants). */
    protected static function sorters(): array
    {
        return [
            'updated' => fn ($a, $b) => strcmp(
                $b['pushed_at'] ?? $b['updated_at'] ?? '',
                $a['pushed_at'] ?? $a['updated_at'] ?? ''
            ),
            'stars' => fn ($a, $b) => ($b['stargazers_count'] ?? 0) <=> ($a['stargazers_count'] ?? 0),
            'name' => fn ($a, $b) => strcasecmp($a['name'] ?? '', $b['name'] ?? ''),
        ];
    }

    public function __construct(GitHubService $gitHubService)
    {
        $this->gitHubService = $gitHubService;
    }

    public function index(Request $request)
    {
        $all = $this->gitHubService->getProjects();

        // Distinct languages for the filter chips (computed before filtering)
        $languages = collect($all)
            ->pluck('language')
            ->filter()
            ->unique()
            ->sort()
            ->values();

        // Language filter (exact match, case-insensitive)
        $language = $request->query('lang');
        $projects = $language
            ? array_values(array_filter(
                $all,
                fn ($p) => strcasecmp($p['language'] ?? '', $language) === 0
            ))
            : $all;

        // Free-text search over name, description, and language (?q=)
        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $needle = mb_strtolower($search);
            $projects = array_values(array_filter(
                $projects,
                fn ($p) => str_contains(mb_strtolower($p['name'] ?? ''), $needle)
                    || str_contains(mb_strtolower($p['description'] ?? ''), $needle)
                    || str_contains(mb_strtolower($p['language'] ?? ''), $needle)
            ));
        }

        // Sort (default: most recently pushed)
        $sorters = self::sorters();
        $requested = $request->query('sort', 'updated');
        $sort = is_string($requested) && array_key_exists($requested, $sorters)
            ? $requested
            : 'updated';
        usort($projects, $sorters[$sort]);

        return view('projects.index', compact('projects', 'languages', 'sort', 'language', 'search'));
    }
}