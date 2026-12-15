<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;
use ZipArchive;

class SyncExperienceTest extends TestCase
{
    public function test_sync_imports_and_normalizes_experience(): void
    {
        $zipPath = tempnam(sys_get_temp_dir(), 'liexport') . '.zip';
        $output = tempnam(sys_get_temp_dir(), 'expout') . '.json';

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        // Nested on purpose — the export ZIP puts sections in subfolders.
        $zip->addFromString('Share/Experience.json', json_encode([
            [
                'company_name' => 'Acme Corp',
                'title' => 'Senior Developer',
                'location' => 'Toronto, Ontario, Canada',
                'description' => "Built things.\n\n\nThen better things.",
                'date_range' => [['month' => 3, 'year' => 2021], ['month' => 0, 'year' => 0]],
            ],
            [
                'company_name' => 'Old Co',
                'title' => 'Junior Developer',
                'description' => '',
                'date_range' => [['month' => 1, 'year' => 2018], ['month' => 2, 'year' => 2021]],
            ],
            ['title' => '', 'company_name' => ''], // skipped: no content
        ]));
        $zip->close();

        $status = Artisan::call('experience:sync', ['path' => $zipPath, '--output' => $output]);

        $this->assertSame(0, $status, Artisan::output());

        $entries = json_decode(file_get_contents($output), true);
        $this->assertCount(2, $entries);

        // Newest first, regardless of export order.
        $this->assertSame('Acme Corp', $entries[0]['company']);
        $this->assertSame('Senior Developer', $entries[0]['title']);
        $this->assertSame('Mar 2021 – Present', $entries[0]['period']);
        $this->assertSame("Built things.\n\nThen better things.", $entries[0]['description']);
        $this->assertSame('Old Co', $entries[1]['company']);
        $this->assertSame('Jan 2018 – Feb 2021', $entries[1]['period']);

        @unlink($zipPath);
        @unlink($output);
    }

    public function test_sync_fails_on_missing_archive(): void
    {
        $status = Artisan::call('experience:sync', ['path' => sys_get_temp_dir() . '/definitely-not-a-linkedin-export.zip']);

        $this->assertSame(1, $status);
        $this->assertStringContainsString('Archive not found', Artisan::output());
    }

    public function test_sync_fails_without_experience_json(): void
    {
        $zipPath = tempnam(sys_get_temp_dir(), 'liexport') . '.zip';

        $zip = new ZipArchive;
        $zip->open($zipPath, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        $zip->addFromString('Share/Connections.csv', 'name,email');
        $zip->close();

        $status = Artisan::call('experience:sync', ['path' => $zipPath]);

        $this->assertSame(1, $status);
        $this->assertStringContainsString('No Experience.json', Artisan::output());

        @unlink($zipPath);
    }
}