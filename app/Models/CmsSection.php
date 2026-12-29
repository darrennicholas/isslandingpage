<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class CmsSection extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = ['key', 'data'];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'data' => 'array',
        ];
    }

    /**
     * Get a section's content merged with its configured defaults.
     *
     * @return array<string, mixed>
     */
    public static function content(string $key): array
    {
        return static::contentFor($key, app()->getLocale() === 'en' ? 'en' : 'id');
    }

    /**
     * Get a section's content for a specific locale.
     *
     * @return array<string, mixed>
     */
    public static function contentFor(string $key, string $locale = 'id'): array
    {
        $sections = config('cms.sections', []);
        $defaults = $sections[$key]['defaults'] ?? [];

        if ($locale === 'en') {
            $defaults = static::translateDefaults($defaults);
        }

        $stored = static::query()->where('key', static::storageKey($key, $locale))->first()?->data ?? [];
        $content = array_replace($defaults, $stored);

        if ($key === 'home.hero' && trim((string) ($content['headline'] ?? '')) === '') {
            $content['headline'] = collect([1, 2, 3, 4])
                ->map(fn (int $line): string => trim((string) ($content["heading_line_{$line}"] ?? '')))
                ->filter()
                ->implode("\n");
        }

        if (isset($content['points']) && is_array($content['points'])) {
            $usedSlugs = [];

            $content['points'] = collect($content['points'])
                ->values()
                ->map(function (array $point, int $index) use (&$usedSlugs): array {
                    $baseSlug = $point['slug'] ?? (Str::slug($point['name'] ?? '') ?: 'city-'.$index);
                    $slug = $baseSlug;
                    $suffix = 2;

                    while (in_array($slug, $usedSlugs, true)) {
                        $slug = $baseSlug.'-'.$suffix++;
                    }

                    $usedSlugs[] = $slug;

                    return [...$point, 'slug' => $slug];
                })
                ->all();
        }

        if ($locale === 'en') {
            $sharedContent = static::query()->where('key', $key)->first()?->data ?? [];
            $content = static::syncSharedFields($content, $sharedContent);
        }

        if ($key === 'home.distribution' && array_key_exists('title_line_2', $content)) {
            $secondLine = trim((string) $content['title_line_2']);
            $firstLine = trim((string) ($content['title_line_1'] ?? ''));

            if ($secondLine !== '') {
                $content['title_line_1'] = $firstLine === ''
                    ? $secondLine
                    : (str_contains($firstLine, $secondLine) ? $firstLine : $firstLine.' '.$secondLine);
            }

            unset($content['title_line_2']);
        }

        if ($key === 'home.categories' && ! array_key_exists('cards', $stored) && isset($stored['card_1_title'])) {
            $content['cards'] = collect([1, 2, 3])
                ->map(fn (int $index): array => [
                    'id' => $index,
                    'title' => $stored["card_{$index}_title"] ?? $defaults['cards'][$index - 1]['title'] ?? '',
                    'icon' => $stored["card_{$index}_icon"] ?? $defaults['cards'][$index - 1]['icon'] ?? 'flask',
                    'description' => $stored["card_{$index}_description"] ?? $defaults['cards'][$index - 1]['description'] ?? '',
                    'status' => $stored["card_{$index}_status"] ?? 'published',
                ])
                ->all();
        }

        return $content;
    }

    /**
     * Copy shared, non-localized fields from the Indonesian content.
     *
     * @param  array<string, mixed>  $localized
     * @param  array<string, mixed>  $shared
     * @return array<string, mixed>
     */
    public static function syncSharedFields(array $localized, array $shared): array
    {
        foreach ($localized as $key => $value) {
            if (static::isSharedFieldKey((string) $key)) {
                if (array_key_exists($key, $shared)) {
                    $localized[$key] = $shared[$key];
                }

                continue;
            }

            if (! is_array($value) || ! is_array($shared[$key] ?? null)) {
                continue;
            }

            if (array_is_list($value) && array_is_list($shared[$key])) {
                $localizedItems = collect($value);
                $sharedItems = collect($shared[$key]);

                if ($sharedItems->every(fn ($item): bool => is_array($item))
                    && $localizedItems->every(fn ($item): bool => is_array($item))) {
                    $localized[$key] = $sharedItems
                        ->values()
                        ->map(function (array $sharedItem, int $index) use ($value): array {
                            $localizedItem = static::matchingSharedItem($sharedItem, $value, $index);

                            return $localizedItem !== null
                                ? static::syncSharedFields($localizedItem, $sharedItem)
                                : $sharedItem;
                        })
                        ->all();
                }

                continue;
            }

            $localized[$key] = static::syncSharedFields($value, $shared[$key]);
        }

        foreach ($shared as $key => $value) {
            if (! array_key_exists($key, $localized)) {
                $localized[$key] = $value;
            }
        }

        return $localized;
    }

    /**
     * Find the matching shared item by ID or slug, falling back to its list position.
     *
     * @param  array<string, mixed>  $item
     * @param  list<mixed>  $items
     * @return array<string, mixed>|null
     */
    private static function matchingSharedItem(array $item, array $items, int $index): ?array
    {
        $hasIdentity = false;

        foreach (['id', 'slug'] as $identityKey) {
            if (! array_key_exists($identityKey, $item)) {
                continue;
            }

            $hasIdentity = true;

            foreach ($items as $candidate) {
                if (is_array($candidate) && ($candidate[$identityKey] ?? null) === $item[$identityKey]) {
                    return $candidate;
                }
            }
        }

        if ($hasIdentity) {
            return null;
        }

        return is_array($items[$index] ?? null) ? $items[$index] : null;
    }

    private static function isSharedFieldKey(string $key): bool
    {
        return preg_match('/(?:^|_)image(?:_\d+)?$/', $key) === 1
            || str_ends_with($key, '_logo')
            || $key === 'panel_icon'
            || in_array($key, ['active', 'canonical_url', 'count', 'email', 'event_date', 'hidden_config_slugs', 'icon', 'id', 'left', 'page', 'phone', 'phone_number', 'position', 'robots_index', 'slug', 'sort_order', 'status', 'text_alignment', 'top', 'type', 'value', 'whatsapp', 'year'], true)
            || str_ends_with($key, '_position')
            || str_ends_with($key, '_slug')
            || str_ends_with($key, '_url')
            || str_ends_with($key, '_value')
            || str_ends_with($key, '_suffix')
            || str_starts_with($key, 'discover_product_');
    }

    /**
     * Get the storage key for a section locale.
     */
    public static function storageKey(string $key, string $locale = 'id'): string
    {
        return $locale === 'en' ? $key.'.en' : $key;
    }

    /**
     * Translate stored section data using the configured locale dictionary.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    public static function translateData(array $values, string $locale = 'en'): array
    {
        return $locale === 'en' ? static::translateDefaults($values) : $values;
    }

    /**
     * Translate configured default strings into English where translations exist.
     *
     * @param  array<string, mixed>  $values
     * @return array<string, mixed>
     */
    private static function translateDefaults(array $values): array
    {
        foreach ($values as $key => $value) {
            if (is_array($value)) {
                $values[$key] = static::translateDefaults($value);

                continue;
            }

            if (is_string($value) && $value !== '') {
                $translated = __($value, [], 'en');
                $values[$key] = $translated !== $value ? $translated : $value;
            }
        }

        return $values;
    }

    /**
     * Get category cards with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function categoryCards(array $data): array
    {
        return collect($data['cards'] ?? [])
            ->filter(fn ($card): bool => is_array($card))
            ->values()
            ->map(fn (array $card, int $index): array => [
                ...$card,
                'id' => (int) ($card['id'] ?? $index + 1),
                'image' => $card['image'] ?? '',
                'status' => $card['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get news items with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function newsItems(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'image' => $item['image'] ?? '',
                'status' => $item['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get mission items with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function missionItems(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'icon' => $item['icon'] ?? 'lightbulb',
                'image' => $item['image'] ?? '',
                'status' => $item['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get SEO metadata entries.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function seoMetas(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                'page' => $item['page'] ?? 'page-'.($index + 1),
                'label' => $item['label'] ?? '',
                'path' => $item['path'] ?? '/',
                'meta_title' => $item['meta_title'] ?? '',
                'meta_description' => $item['meta_description'] ?? '',
                'canonical_url' => $item['canonical_url'] ?? '',
                'robots_index' => (string) ($item['robots_index'] ?? '1'),
            ])
            ->all();
    }

    /**
     * Get product categories with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function productCategories(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'name' => $item['name'] ?? '',
                'slug' => $item['slug'] ?? '',
                'description' => $item['description'] ?? '',
                'icon' => $item['icon'] ?? 'grid',
                'status' => $item['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get catalog products with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function catalogProducts(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'name' => $item['name'] ?? '',
                'slug' => $item['slug'] ?? '',
                'category' => $item['category'] ?? '',
                'brand' => $item['brand'] ?? 'MKCELLS',
                'description' => $item['description'] ?? '',
                'image' => $item['image'] ?? '',
                'status' => $item['status'] ?? 'draft',
            ])
            ->all();
    }

    /**
     * Get per-product detail overrides managed from Detail Portofolio Produk.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, array<string, mixed>>
     */
    public static function productDetailOverrides(array $data): array
    {
        $overrides = [];

        foreach (($data['products'] ?? []) as $item) {
            if (! is_array($item)) {
                continue;
            }

            $slug = trim((string) ($item['slug'] ?? ''));

            if ($slug === '') {
                continue;
            }

            $overrides[$slug] = [
                'slug' => $slug,
                'type' => (string) ($item['type'] ?? ''),
                'specs' => is_array($item['specs'] ?? null) ? array_values(array_map('strval', $item['specs'])) : [],
                'about' => is_array($item['about'] ?? null) ? array_values(array_map('strval', $item['about'])) : [],
                'related_products' => (string) ($item['related_products'] ?? ''),
                'status' => in_array($item['status'] ?? 'published', ['published', 'draft'], true) ? (string) $item['status'] : 'published',
            ];
        }

        return $overrides;
    }

    /**
     * Build all portfolio product detail records from config, catalog, and CMS overrides.
     *
     * @param  array<string, mixed>  $detailData
     * @param  array<string, mixed>  $catalogData
     * @param  array<string, mixed>  $categoriesData
     * @return array<string, array<string, mixed>>
     */
    public static function productDetailRecords(array $detailData, array $catalogData, array $categoriesData): array
    {
        $records = [];
        $configuredProducts = config('products.details', []);
        $catalogProducts = static::catalogProducts($catalogData);
        $categoryNames = collect(static::productCategories($categoriesData))->pluck('name', 'slug')->all();
        $hiddenConfigSlugs = array_map('strval', (array) ($catalogData['hidden_config_slugs'] ?? []));
        $configOwners = [];

        foreach ($catalogProducts as $catalogIndex => $catalogProduct) {
            $slug = trim((string) ($catalogProduct['slug'] ?? ''));

            if ($slug === '') {
                continue;
            }

            $configKey = trim((string) ($catalogProduct['config_slug'] ?? $slug));

            if ($configKey === '' || ! array_key_exists($configKey, $configuredProducts) || ! is_array($configuredProducts[$configKey])) {
                continue;
            }

            if (! isset($configOwners[$configKey]) || $slug === $configKey) {
                $configOwners[$configKey] = $catalogIndex;
            }
        }

        $claimedConfigSlugs = array_fill_keys(array_keys($configOwners), true);

        $makeConfigRecord = static function (string $slug, array $product): array {
            return [
                'slug' => $slug,
                'name' => (string) ($product['name'] ?? $slug),
                'brand' => (string) ($product['brand'] ?? 'MKCELLS'),
                'category' => (string) ($product['category'] ?? ''),
                'category_slug' => '',
                'type' => (string) ($product['type'] ?? ''),
                'image' => (string) ($product['image'] ?? ''),
                'description' => (string) ($product['description'] ?? ''),
                'specs' => is_array($product['specs'] ?? null) ? array_values($product['specs']) : [],
                'about' => is_array($product['about'] ?? null) ? array_values($product['about']) : [],
                'related_products' => '',
                'status' => 'published',
                'source' => 'config',
            ];
        };

        foreach ($configuredProducts as $slug => $product) {
            if (! is_array($product)) {
                continue;
            }

            $slug = (string) $slug;

            if (isset($claimedConfigSlugs[$slug]) || in_array($slug, $hiddenConfigSlugs, true)) {
                continue;
            }

            $records[$slug] = $makeConfigRecord($slug, $product);
        }

        foreach ($catalogProducts as $catalogIndex => $catalogProduct) {
            $slug = trim((string) ($catalogProduct['slug'] ?? ''));

            if ($slug === '') {
                continue;
            }

            $configKey = trim((string) ($catalogProduct['config_slug'] ?? $slug));
            $configured = $configKey !== '' && ($configOwners[$configKey] ?? null) === $catalogIndex
                ? $configuredProducts[$configKey]
                : null;
            $existing = $configured !== null ? $makeConfigRecord($configKey, $configured) : [];
            $categorySlug = (string) ($catalogProduct['category'] ?? '');
            $categoryName = $categoryNames[$categorySlug] ?? ($existing['category'] ?? $categorySlug);

            $records[$slug] = array_replace([
                'slug' => $slug,
                'name' => '',
                'brand' => 'MKCELLS',
                'category' => '',
                'category_slug' => '',
                'type' => '',
                'image' => '',
                'description' => '',
                'specs' => [],
                'about' => [],
                'related_products' => '',
                'status' => 'published',
                'source' => 'catalog',
            ], $existing, [
                'slug' => $slug,
                'name' => (string) ($catalogProduct['name'] ?: ($existing['name'] ?? $slug)),
                'brand' => (string) ($catalogProduct['brand'] ?: ($existing['brand'] ?? 'MKCELLS')),
                'category' => $categoryName,
                'category_slug' => $categorySlug,
                'image' => (string) ($catalogProduct['image'] ?: ($existing['image'] ?? '')),
                'description' => (string) ($catalogProduct['description'] ?: ($existing['description'] ?? '')),
                'status' => (string) ($catalogProduct['status'] ?? 'draft'),
                'source' => $configured !== null ? 'both' : 'catalog',
            ]);
        }

        foreach (static::productDetailOverrides($detailData) as $slug => $override) {
            if (! isset($records[$slug])) {
                continue;
            }

            $records[$slug] = array_replace($records[$slug], [
                'type' => $override['type'],
                'specs' => $override['specs'],
                'about' => $override['about'],
                'related_products' => $override['related_products'],
                'status' => ($override['status'] ?? 'published') === 'draft'
                    ? 'draft'
                    : ($records[$slug]['status'] ?? 'published'),
            ]);
        }

        return $records;
    }

    /**
     * Resolve related products for one product detail page.
     *
     * @param  array<string, array<string, mixed>>  $records
     * @return array<string, array<string, mixed>>
     */
    public static function productDetailRelated(array $records, string $slug): array
    {
        $current = $records[$slug] ?? null;

        if ($current === null) {
            return [];
        }

        $related = [];
        $rawRelated = trim((string) ($current['related_products'] ?? ''));

        if ($rawRelated !== '') {
            foreach (preg_split('/[,\r\n]+/', $rawRelated) ?: [] as $part) {
                $relatedSlug = trim($part);

                if ($relatedSlug === '' || $relatedSlug === $slug || ! isset($records[$relatedSlug])) {
                    continue;
                }

                if (($records[$relatedSlug]['status'] ?? 'published') !== 'published') {
                    continue;
                }

                $related[$relatedSlug] = $records[$relatedSlug];

                if (count($related) >= 3) {
                    break;
                }
            }
        }

        if ($related === []) {
            foreach ($records as $relatedSlug => $record) {
                if ($relatedSlug === $slug || ($record['status'] ?? 'published') !== 'published') {
                    continue;
                }

                if (mb_strtolower((string) $record['category']) !== mb_strtolower((string) $current['category'])) {
                    continue;
                }

                $related[$relatedSlug] = $record;

                if (count($related) >= 3) {
                    break;
                }
            }
        }

        return $related;
    }

    /**
     * Get product comparison items with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function comparisonItems(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'slug' => $item['slug'] ?? '',
                'name' => $item['name'] ?? '',
                'description' => $item['description'] ?? '',
                'image' => $item['image'] ?? '',
                'url' => $item['url'] ?? '',
                'features' => is_array($item['features'] ?? null) ? array_values($item['features']) : [],
                'specs' => is_array($item['specs'] ?? null) ? $item['specs'] : [],
                'status' => $item['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get news publications with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function publicationItems(array $data): array
    {
        $items = array_key_exists('items', $data)
            ? $data['items']
            : collect(config('news.details', []))
                ->map(fn (array $item, string $slug): array => [
                    ...$item,
                    'slug' => $slug,
                    'type' => mb_strtolower($item['category'] ?? 'Berita') === 'artikel' ? 'artikel' : 'berita',
                ])
                ->values()
                ->all();

        return collect($items)
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'type' => $item['type'] ?? 'berita',
                'category' => $item['category'] ?? (($item['type'] ?? 'berita') === 'artikel' ? 'Artikel' : 'Berita'),
                'tag' => $item['tag'] ?? '',
                'title' => $item['title'] ?? '',
                'slug' => $item['slug'] ?? Str::slug($item['title'] ?? ''),
                'subtitle' => $item['subtitle'] ?? '',
                'excerpt' => $item['excerpt'] ?? '',
                'date' => $item['date'] ?? '',
                'event_date' => $item['event_date'] ?? ($item['date'] ?? ''),
                'location' => $item['location'] ?? '',
                'topic' => $item['topic'] ?? '',
                'image' => $item['image'] ?? '',
                'lead' => $item['lead'] ?? '',
                'body' => is_array($item['body'] ?? null) ? array_values($item['body']) : [],
                'status' => $item['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get news highlights with normalized keys.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function serviceItems(array $data): array
    {
        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(fn (array $item, int $index): array => [
                ...$item,
                'id' => (int) ($item['id'] ?? $index + 1),
                'badge' => $item['badge'] ?? 'Layanan ISS',
                'eyebrow' => $item['eyebrow'] ?? 'INTERSKALA',
                'name' => $item['name'] ?? '',
                'description' => $item['description'] ?? '',
                'image' => $item['image'] ?? '',
                'url' => $item['url'] ?? '/kontak',
                'status' => $item['status'] ?? 'published',
            ])
            ->all();
    }

    /**
     * Get bundling items with normalized IDs and statuses.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    public static function bundleItems(array $data): array
    {
        $defaultFeatures = collect(config('products.details', []))
            ->filter(fn ($product): bool => is_array($product) && ($product['category'] ?? null) === 'Hemodialisa')
            ->flatMap(fn (array $product) => collect($product['specs'] ?? [])
                ->map(fn (string $spec): string => ($product['name'] ?? '').' | '.$spec))
            ->implode("\n");

        return collect($data['items'] ?? [])
            ->filter(fn ($item): bool => is_array($item))
            ->values()
            ->map(function (array $item, int $index) use ($defaultFeatures): array {
                $defaults = [
                    'category' => 'Hemodialisa',
                    'badge' => 'Solusi Hemodialisis',
                    'brand' => 'MKCELLS',
                    'detail_title' => $item['label'] ?? '',
                    'detail_description' => $item['description'] ?? '',
                    'related_products' => 'MK-HD2, MK-HD1, MK-HDF',
                    'product_image_label' => 'Product Image',
                    'primary_button_label' => 'Lihat produk',
                    'primary_button_url' => '/produk/mk-hd2',
                    'secondary_button_label' => 'Contact Sales',
                    'secondary_button_url' => 'https://wa.me/6281113910912',
                    'overview_title' => 'Ringkasan Paket',
                    'overview_text' => $item['description'] ?? '',
                    'overview_note' => 'Informasi di atas berasal dari spesifikasi produk yang tercantum di katalog ISS. Untuk dokumen resmi dan ketersediaan, silakan hubungi tim ISS.',
                    'compare_eyebrow' => 'Perbandingan Produk',
                    'compare_title' => 'Masih Mencari Produk yang Paling Sesuai?',
                    'compare_text' => 'Bandingkan pilihan produk hemodialisis yang tersedia untuk menemukan yang sesuai dengan kebutuhan fasilitas kesehatan Anda.',
                    'compare_button_label' => 'Bandingkan Produk',
                    'compare_button_url' => '/produk#product-comparison',
                    'discover_eyebrow' => 'Produk Lainnya',
                    'discover_title' => 'Produk Hemodialisis Lainnya',
                    'discover_link_label' => 'Jelajahi Semua Produk',
                    'discover_link_url' => '/produk#catalog',
                    'features' => $defaultFeatures,
                ];

                return [
                    ...$item,
                    'id' => (int) ($item['id'] ?? $index + 1),
                    'image' => $item['image'] ?? '',
                    'detail_image' => $item['detail_image'] ?? '',
                    'detail_logo' => $item['detail_logo'] ?? '',
                    'status' => $item['status'] ?? 'published',
                ] + $defaults;
            })
            ->all();
    }

    /**
     * Get hero slides, supporting legacy numbered fields until slides are saved.
     *
     * @param  array<string, mixed>  $data
     * @return list<array{id: int, image: string, alt: string, position: string, status: string}>
     */
    public static function heroSlides(array $data): array
    {
        if (isset($data['slides']) && is_array($data['slides'])) {
            return array_values(array_filter($data['slides'], fn ($slide): bool => is_array($slide)));
        }

        $slides = [];

        foreach ([1, 2, 3] as $number) {
            $image = $data["slide_{$number}_image"] ?? '';

            if ($image === '') {
                continue;
            }

            $slides[] = [
                'id' => $number,
                'image' => $image,
                'alt' => $data["slide_{$number}_alt"] ?? '',
                'position' => $data["slide_{$number}_position"] ?: 'center',
                'status' => 'published',
            ];
        }

        return $slides;
    }
}
