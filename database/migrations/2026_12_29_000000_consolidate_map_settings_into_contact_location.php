<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Move legacy map settings from contact.info and contact.social into contact.location.
     */
    public function up(): void
    {
        $configuredDefaults = config('cms.sections.contact.location.defaults', []);

        foreach (['', '.en'] as $suffix) {
            $locationKey = 'contact.location'.$suffix;
            $infoKey = 'contact.info'.$suffix;
            $socialKey = 'contact.social'.$suffix;

            $rows = DB::table('cms_sections')
                ->whereIn('key', [$locationKey, $infoKey, $socialKey])
                ->get()
                ->keyBy('key');

            if ($rows->isEmpty()) {
                continue;
            }

            $decode = function (?object $row): array {
                if ($row === null) {
                    return [];
                }

                $data = json_decode((string) $row->data, true);

                return is_array($data) ? $data : [];
            };

            $locationRow = $rows->get($locationKey);
            $infoRow = $rows->get($infoKey);
            $socialRow = $rows->get($socialKey);

            $location = $locationRow !== null ? $decode($locationRow) : $configuredDefaults;
            $info = $decode($infoRow);
            $social = $decode($socialRow);

            $socialLatitude = trim((string) ($social['map_latitude'] ?? ''));
            $socialLongitude = trim((string) ($social['map_longitude'] ?? ''));

            if ($socialLatitude !== '' && $socialLongitude !== '') {
                $location['latitude'] = $socialLatitude;
                $location['longitude'] = $socialLongitude;
            }

            if (trim((string) ($location['maps_url'] ?? '')) === '') {
                $mapsUrl = trim((string) ($info['maps_url'] ?? ''));

                if ($mapsUrl === '') {
                    $mapsUrl = trim((string) ($social['map_link'] ?? ''));
                }

                if ($mapsUrl !== '') {
                    $location['maps_url'] = $mapsUrl;
                }
            }

            if (trim((string) ($location['map_image_alt'] ?? '')) === '') {
                $mapAlt = trim((string) ($info['map_image_alt'] ?? ''));

                if ($mapAlt !== '') {
                    $location['map_image_alt'] = $mapAlt;
                }
            }

            $this->saveRow($locationKey, $location, $locationRow);

            $infoChanged = array_key_exists('maps_url', $info) || array_key_exists('map_image_alt', $info);
            unset($info['maps_url'], $info['map_image_alt']);

            if ($infoChanged) {
                $this->saveRow($infoKey, $info, $infoRow);
            }

            $socialChanged = array_key_exists('map_link', $social)
                || array_key_exists('map_latitude', $social)
                || array_key_exists('map_longitude', $social);
            unset($social['map_link'], $social['map_latitude'], $social['map_longitude']);

            if ($socialChanged) {
                $this->saveRow($socialKey, $social, $socialRow);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Data migration; legacy map fields are intentionally not restored.
    }

    /**
     * Persist a CMS section payload row when it exists or when a new row is needed.
     *
     * @param  array<string, mixed>  $data
     */
    private function saveRow(string $key, array $data, ?object $existingRow): void
    {
        $payload = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        if ($existingRow !== null) {
            DB::table('cms_sections')
                ->where('key', $key)
                ->update(['data' => $payload, 'updated_at' => now()]);

            return;
        }

        DB::table('cms_sections')->insert([
            'key' => $key,
            'data' => $payload,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
};
