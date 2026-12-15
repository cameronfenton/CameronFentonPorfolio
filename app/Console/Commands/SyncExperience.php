<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use ZipArchive;

class SyncExperience extends Command
{
    protected $signature = 'experience:sync
        {path : Path to the LinkedIn data-export ZIP (Settings → Data privacy → Get a copy of your data)}
        {--output= : Destination JSON file (default: data/experience.json)}';

    protected $description = 'Import the Experience section from a LinkedIn data export into the portfolio';

    public function handle(): int
    {
        $zipPath = realpath($this->argument('path'));

        if ($zipPath === false || ! is_file($zipPath)) {
            $this->error("Archive not found: {$this->argument('path')}");

            return self::FAILURE;
        }

        $zip = new ZipArchive;

        if ($zip->open($zipPath) !== true) {
            $zip->close();
            $this->error('Could not open the ZIP archive — is the download complete?');

            return self::FAILURE;
        }

        $entryName = $this->findEntry($zip, 'experience.json');

        if ($entryName === null) {
            $zip->close();
            $this->error('No Experience.json found in the archive. Request the full export ("Data from your accounts") and retry.');

            return self::FAILURE;
        }

        $raw = json_decode((string) $zip->getFromName($entryName), true);
        $zip->close();

        if (! is_array($raw)) {
            $this->error('Experience.json is not valid JSON.');

            return self::FAILURE;
        }

        $entries = [];

        foreach ($raw as $item) {
            if (! is_array($item)) {
                continue;
            }

            $entry = $this->normalize($item);

            if ($entry !== null) {
                $entries[] = $entry;
            }
        }

        if ($entries === []) {
            $this->error('No usable experience entries were found in the archive.');

            return self::FAILURE;
        }

        // Newest first.
        usort($entries, function (array $a, array $b): int {
            return [$b['start_year'], $b['start_month']] <=> [$a['start_year'], $a['start_month']];
        });

        $outputPath = $this->option('output') ?: base_path('data/experience.json');
        $outputDir = dirname($outputPath);

        if (! is_dir($outputDir) && ! mkdir($outputDir, 0755, true) && ! is_dir($outputDir)) {
            $this->error("Cannot create output directory: {$outputDir}");

            return self::FAILURE;
        }

        $json = json_encode($entries, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        if ($json === false || file_put_contents($outputPath, $json) === false) {
            $this->error("Could not write output file: {$outputPath}");

            return self::FAILURE;
        }

        $this->info(sprintf('Imported %d %s from the LinkedIn export → %s', count($entries), count($entries) === 1 ? 'role' : 'roles', $outputPath));
        $this->line('Next: commit data/experience.json and push — the Experience tab and the homepage role line update automatically.');

        return self::SUCCESS;
    }

    /**
     * Locate Experience.json anywhere in the archive (case-insensitive),
     * preferring a top-level match over a nested one.
     */
    private function findEntry(ZipArchive $zip, string $needle): ?string
    {
        $fallback = null;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $name = $zip->getNameIndex($i);

            if ($name === false || substr($name, -1) === '/') {
                continue;
            }

            if (strtolower(basename($name)) !== $needle) {
                continue;
            }

            if (str_contains($name, '/')) {
                $fallback ??= $name;
                continue;
            }

            return $name;
        }

        return $fallback;
    }

    private function normalize(array $item): ?array
    {
        $title = trim((string) ($item['title'] ?? ''));
        $company = trim((string) ($item['company_name'] ?? $item['company'] ?? ''));

        if ($title === '' && $company === '') {
            return null;
        }

        [$startYear, $startMonth, $endYear, $endMonth] = $this->parseRange($item['date_range'] ?? null);

        $description = $this->normalizeDescription((string) ($item['description'] ?? ''));

        return [
            'title' => $title,
            'company' => $company,
            'location' => trim((string) ($item['location'] ?? '')),
            'period' => $this->formatPeriod($startYear, $startMonth, $endYear, $endMonth),
            'start_year' => $startYear ?? 0,
            'start_month' => $startMonth ?? 1,
            'description' => $description,
        ];
    }

    private function parseRange(mixed $range): array
    {
        if (! is_array($range)) {
            return [null, null, null, null];
        }

        $start = $this->parseDate($range[0] ?? null);
        $end = $this->parseDate($range[1] ?? null);

        return [$start[0], $start[1], $end[0], $end[1]];
    }

    private function parseDate(mixed $date): array
    {
        if (! is_array($date)) {
            return [null, null];
        }

        $year = (int) ($date['year'] ?? 0);

        if ($year < 1900 || $year > 2100) {
            return [null, null];
        }

        $month = (int) ($date['month'] ?? 0);

        return [$year, ($month >= 1 && $month <= 12) ? $month : null];
    }

    private function formatPeriod(?int $startYear, ?int $startMonth, ?int $endYear, ?int $endMonth): string
    {
        $format = function (?int $year, ?int $month): string {
            if ($year === null) {
                return '';
            }

            return Carbon::create($year, $month ?? 1, 1)->format($month !== null ? 'M Y' : 'Y');
        };

        $start = $format($startYear, $startMonth);
        // End year of 0/missing means "currently here".
        $end = ($endYear !== null && $endYear > 0) ? $format($endYear, $endMonth) : 'Present';

        if ($start === '') {
            return $end;
        }

        return $end === '' ? $start : $start.' – '.$end;
    }

    private function normalizeDescription(string $description): string
    {
        $description = str_replace(["\r\n", "\r"], "\n", $description);
        $description = preg_replace("/\n{3,}/", "\n\n", $description);

        return trim($description);
    }
}