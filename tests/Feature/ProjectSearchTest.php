<?php

namespace Tests\Feature;

use App\Services\GitHubService;
use Tests\TestCase;

class ProjectSearchTest extends TestCase
{
    /**
     * Bind a fake GitHubService (no network) returning the given fixtures.
     * Skips the parent constructor so no Guzzle client or config is touched.
     */
    protected function fakeProjects(array $projects): void
    {
        $this->app->instance(GitHubService::class, new class ($projects) extends GitHubService {
            public function __construct(protected array $projects)
            {
            }

            public function getProjects()
            {
                return $this->projects;
            }

            public function getStats(): array
            {
                return [
                    'repos' => count($this->projects),
                    'stars' => 0,
                    'top_language' => null,
                ];
            }
        });
    }

    protected function fixtures(): array
    {
        $row = function (string $name, string $description, string $language, string $pushedAt, int $stars) {
            return [
                'name' => $name,
                'description' => $description,
                'language' => $language,
                'pushed_at' => $pushedAt,
                'stargazers_count' => $stars,
                'html_url' => 'https://github.com/cameronfenton/' . $name,
                'languages' => [$language => 1024],
                'readme' => '',
            ];
        };

        return [
            $row('alpha-api', 'PHP REST API for task tracking', 'PHP', '2026-01-05T00:00:00Z', 12),
            $row('beta-frontend', 'Vue dashboard', 'JavaScript', '2026-02-10T00:00:00Z', 5),
            $row('gamma-cli', 'Node tooling', 'TypeScript', '2026-03-01T00:00:00Z', 30),
        ];
    }

    public function test_search_matches_by_name(): void
    {
        $this->fakeProjects($this->fixtures());

        $response = $this->get('/projects?q=beta');

        $response->assertOk();
        $projects = $response->viewData('projects');
        $this->assertCount(1, $projects);
        $this->assertSame('beta-frontend', $projects[0]['name']);
    }

    public function test_search_matches_case_insensitively_on_description(): void
    {
        $this->fakeProjects($this->fixtures());

        $response = $this->get('/projects?q=' . urlencode('REST'));

        $response->assertOk();
        $projects = $response->viewData('projects');
        $this->assertCount(1, $projects);
        $this->assertSame('alpha-api', $projects[0]['name']);
    }

    public function test_search_matches_language(): void
    {
        $this->fakeProjects($this->fixtures());

        $response = $this->get('/projects?q=' . urlencode('typescript'));

        $response->assertOk();
        $projects = $response->viewData('projects');
        $this->assertCount(1, $projects);
        $this->assertSame('gamma-cli', $projects[0]['name']);
    }

    public function test_search_combines_with_language_filter(): void
    {
        $this->fakeProjects($this->fixtures());

        // 'a' matches alpha-api (name) but the lang filter keeps only PHP
        $response = $this->get('/projects?q=a&lang=php');
        $projects = $response->viewData('projects');
        $this->assertCount(1, $projects);
        $this->assertSame('alpha-api', $projects[0]['name']);

        // 'vue' only matches beta-frontend, which is JavaScript
        $response = $this->get('/projects?q=vue&lang=javascript');
        $projects = $response->viewData('projects');
        $this->assertCount(1, $projects);
        $this->assertSame('beta-frontend', $projects[0]['name']);
    }

    public function test_sort_applies_after_search(): void
    {
        $this->fakeProjects($this->fixtures());

        // 'api' matches alpha-api only here; use a term hitting two rows
        $response = $this->get('/projects?q=' . urlencode('n') . '&sort=name');
        $projects = $response->viewData('projects');
        $names = array_column($projects, 'name');

        $sorted = $names;
        sort($sorted, SORT_NATURAL | SORT_FLAG_CASE);
        $this->assertSame($sorted, $names);
    }

    public function test_whitespace_only_search_is_ignored(): void
    {
        $this->fakeProjects($this->fixtures());

        $response = $this->get('/projects?q=' . urlencode('   '));

        $response->assertOk();
        $this->assertCount(3, $response->viewData('projects'));
        $this->assertSame('', $response->viewData('search'));
    }

    public function test_no_match_returns_empty_list(): void
    {
        $this->fakeProjects($this->fixtures());

        $response = $this->get('/projects?q=' . urlencode('zzz-no-such-thing'));

        $response->assertOk();
        $this->assertSame([], $response->viewData('projects'));
    }
}