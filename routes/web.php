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