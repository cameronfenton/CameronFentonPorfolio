<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProjectController;
use App\Services\GitHubService;

Route::get('/', function (GitHubService $gitHubService) {
    // Stats degrade gracefully — the hero hides the strip if GitHub is unreachable.
    return view('index', ['stats' => $gitHubService->getStats()]);
});

Route::get('projects', [ProjectController::class, 'index']);