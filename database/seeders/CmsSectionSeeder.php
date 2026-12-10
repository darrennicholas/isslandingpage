<?php

namespace Database\Seeders;

use App\Models\CmsSection;
use Illuminate\Database\Seeder;

class CmsSectionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (config('cms.sections', []) as $key => $section) {
            CmsSection::query()->firstOrCreate(
                ['key' => $key],
                ['data' => $section['defaults'] ?? []],
            );
        }
    }
}
