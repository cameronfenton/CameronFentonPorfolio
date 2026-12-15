<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

class ExperienceService
{
    /**
     * Experience entries imported from the LinkedIn data export
     * (`php artisan experience:sync`), newest first. Cached per file
     * revision so re-syncing invalidates automatically.
     */
    public function entries(): array
    {
        $path = $this->path();

        if (! is_file($path)) {
            return [];
        }

        $version = (string) filemtime($path);

        return Cache::remember("experience.entries.{$version}", 3600, function () use ($path) {
            $data = json_decode((string) file_get_contents($path), true);

            return is_array($data) ? array_values($data) : [];
        });
    }

    public function hasEntries(): bool
    {
        return $this->entries() !== [];
    }

    /**
     * The most recent role (title/company), or null when nothing has
     * been synced yet — the homepage hides its "who I am" line then.
     */
    public function current(): ?array
    {
        return $this->entries()[0] ?? null;
    }

    /**
     * Whole years between the earliest role start and today, derived
     * from the same SSOT data. Null when no dated entries exist.
     */
    public function yearsExperience(): ?int
    {
        $earliestYear = 0;
        $earliestMonth = 1;

        foreach ($this->entries() as $entry) {
            $year = (int) ($entry['start_year'] ?? 0);

            if ($year < 1900) {
                continue;
            }

            if ($earliestYear === 0 || $year < $earliestYear) {
                $earliestYear = $year;
                $earliestMonth = max(1, min(12, (int) ($entry['start_month'] ?? 1)));
            }
        }

        if ($earliestYear === 0) {
            return null;
        }

        $start = Carbon::create($earliestYear, $earliestMonth, 1);

        return $start->greaterThan(Carbon::today()) ? null : (int) $start->diffInYears(Carbon::today());
    }

    public function path(): string
    {
        return base_path('data/experience.json');
    }
}