<?php

namespace App\Http\Controllers;

use App\Services\ExperienceService;

class ExperienceController extends Controller
{
    public function index(ExperienceService $experience)
    {
        return view('experience.index', [
            'entries' => $experience->entries(),
        ]);
    }
}