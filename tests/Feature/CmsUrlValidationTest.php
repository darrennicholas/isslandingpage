<?php

namespace Tests\Feature;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsUrlValidationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Build a valid section field payload with optional overrides.
     *
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function payload(string $section, array $overrides = []): array
    {
        $config = config('cms.sections')[$section];
        $content = CmsSection::contentFor($section, 'id');
        $payload = [];

        foreach ($config['fields'] as $field) {
            if ($field['type'] === 'image') {
                continue;
            }

            $name = $field['name'];
            $payload[$name] = array_key_exists($name, $overrides)
                ? $overrides[$name]
                : ($content[$name] ?? '');
        }

        return $payload;
    }

    public function test_configurable_url_fields_accept_safe_urls_and_reject_unsafe_schemes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/konten/home.cta', [
            'fields' => $this->payload('home.cta', [
                'status' => 'published',
                'whatsapp_url' => 'tel:+6281113910912',
                'contact_url' => 'mailto:sales@example.com',
            ]),
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->put('/admin/konten/home.hero', [
            'fields' => $this->payload('home.hero', [
                'primary_url' => '/produk#catalog',
                'secondary_url' => '#kontak',
            ]),
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->put('/admin/konten/contact.location', [
            'fields' => $this->payload('contact.location', [
                'maps_url' => 'https://maps.google.com/?q=-6.1528,106.7068',
            ]),
        ])->assertSessionHasNoErrors();

        $invalidCases = [
            ['home.cta', 'whatsapp_url', 'javascript:alert(1)'],
            ['home.hero', 'primary_url', 'data:text/html,<script>alert(1)</script>'],
            ['contact.location', 'maps_url', 'ftp://example.com/map'],
            ['contact.location', 'maps_url', 'javascript:alert(1)'],
            ['contact.social', 'quick_1_url', '//evil.example.com/path'],
        ];

        foreach ($invalidCases as [$section, $field, $url]) {
            $this->actingAs($admin)->put("/admin/konten/{$section}", [
                'fields' => $this->payload($section, [$field => $url]),
            ])->assertSessionHasErrors("fields.{$field}");
        }
    }

    public function test_item_detail_and_seo_url_fields_reject_unsafe_schemes(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/konten/home.news/1', [
            'fields' => $this->payload('home.news'),
            'item' => [
                'title' => 'Berita',
                'tag' => 'Berita',
                'category' => 'Berita',
                'date' => '18 Desember 2026',
                'url' => 'javascript:alert(1)',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.url');

        $this->actingAs($admin)->post('/admin/konten/product-services', [
            'item' => [
                'name' => 'Layanan',
                'url' => 'data:text/html,<script>alert(1)</script>',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.url');

        $this->actingAs($admin)->put('/admin/konten/product-comparison/1', [
            'item' => [
                'slug' => 'typhoid-igg-igm',
                'name' => 'Typhoid IgG/IgM',
                'url' => 'javascript:alert(1)',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.url');

        $this->actingAs($admin)->put('/admin/konten/products.bundles/1', [
            'fields' => $this->payload('products.bundles'),
            'item' => [
                'label' => 'Bundling',
                'url' => '//evil.example.com',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.url');

        $this->actingAs($admin)->put('/admin/konten/products.bundles/1/detail', [
            'item' => [
                'primary_button_url' => 'javascript:alert(1)',
                'secondary_button_url' => 'data:text/html,<script>alert(1)</script>',
                'compare_button_url' => '//evil.example.com',
                'discover_link_url' => 'vbscript:msgbox(1)',
            ],
        ])->assertSessionHasErrors([
            'item.primary_button_url',
            'item.secondary_button_url',
            'item.compare_button_url',
            'item.discover_link_url',
        ]);

        $this->actingAs($admin)->put('/admin/content/seo-metas', [
            'page' => 'home',
            'meta_title' => 'Beranda',
            'meta_description' => 'Deskripsi',
            'canonical_url' => 'javascript:alert(1)',
            'robots_index' => '1',
        ])->assertSessionHasErrors('canonical_url');

        $this->actingAs($admin)->put('/admin/konten/product-details/mk-hd2', [
            'item' => [
                'status' => 'published',
            ],
            'fields' => [
                'detail_primary_button_url' => 'javascript:alert(1)',
            ],
        ])->assertSessionHasErrors('fields.detail_primary_button_url');
    }
}
