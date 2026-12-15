<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\ProjectController;
use App\Services\ExperienceService;
use App\Services\GitHubService;

Route::get('/', function (GitHubService $gitHubService, ExperienceService $experience) {
    // Stats degrade gracefully — the hero hides the strip if GitHub is unreachable.
    // Experience data is optional until the first `php artisan experience:sync` run.
    return view('index', [
        'stats' => $gitHubService->getStats(),
        'current' => $experience->current(),
        'years' => $experience->yearsExperience(),
    ]);
});

Route::get('projects', [ProjectController::class, 'index']);

Route::get('experience', [ExperienceController::class, 'index']);

// Dynamic sitemap — /experience is only advertised once the file has entries,
// matching the graceful empty state rendered on the page itself.
Route::get('sitemap.xml', function (ExperienceService $experience) {
    $urls = [
        ['loc' => url('/'), 'changefreq' => 'monthly', 'priority' => '1.0'],
        ['loc' => url('projects'), 'changefreq' => 'daily', 'priority' => '0.9'],
    ];

    if ($experience->hasEntries()) {
        $urls[] = ['loc' => url('experience'), 'changefreq' => 'monthly', 'priority' => '0.8'];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    foreach ($urls as $u) {
        $xml .= sprintf(
            "  <url><loc>%s</loc><changefreq>%s</changefreq><priority>%s</priority></url>\n",
            e($u['loc']),
            $u['changefreq'],
            $u['priority']
        );
    }
    $xml .= '</urlset>';

    return response($xml)->header('Content-Type', 'application/xml');
});