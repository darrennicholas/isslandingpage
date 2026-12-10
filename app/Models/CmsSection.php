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
        $sections = config('cms.sections', []);
        $defaults = $sections[$key]['defaults'] ?? [];
        $stored = static::query()->where('key', $key)->first()?->data ?? [];
        $content = array_replace($defaults, $stored);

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
                'url' => $item['url'] ?? '/#kontak',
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
