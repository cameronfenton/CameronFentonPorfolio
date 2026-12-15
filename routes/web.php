<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProjectController;

Route::get('/', function () {
    return view('index');
});

Route::get('projects', [ProjectController::class, 'index']);