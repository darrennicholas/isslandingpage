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
            $record = CmsSection::query()->firstOrCreate(
                ['key' => $key],
                ['data' => $section['defaults'] ?? []],
            );

            CmsSection::query()->updateOrCreate(
                ['key' => CmsSection::storageKey($key, 'en')],
                ['data' => CmsSection::translateData($record->data ?? [], 'en')],
            );
        }
    }
}
