<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExperienceTest extends TestCase
{
    public function test_experience_page_renders(): void
    {
        $this->get('/experience')->assertOk();
    }

    public function test_homepage_still_renders(): void
    {
        $this->get('/')->assertOk();
    }
}