<?php

namespace Tests\Feature;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LandingCmsFullSyncTest extends TestCase
{
    use RefreshDatabase;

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

        if ($section === 'contact.reach') {
            $contactInfo = CmsSection::contentFor('contact.info', 'id');

            foreach (['address', 'phone_label', 'email_label', 'whatsapp_label', 'whatsapp_url'] as $field) {
                if (! array_key_exists($field, $overrides)) {
                    $payload[$field] = $contactInfo[$field] ?? '';
                }
            }
        }

        return $payload;
    }

    private function putSection(string $section, array $overrides = [], array $extra = []): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put("/admin/konten/{$section}", ['fields' => $this->payload($section, $overrides)] + $extra)
            ->assertSessionHasNoErrors()
            ->assertStatus(302);
    }

    private function assertSees(string $uri, array $markers): void
    {
        $response = $this->withSession(['locale' => 'id'])->get($uri)->assertOk();

        foreach ($markers as $marker) {
            $response->assertSee($marker, false);
        }
    }

    public function test_beranda_children_sync(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->putSection('home.hero', [
            'eyebrow' => 'SYNC-HERO-EYEBROW',
            'headline' => "SYNC-HERO-LINE-1\nSYNC-HERO-LINE-2",
            'description' => 'SYNC-HERO-DESC',
            'primary_label' => 'SYNC-HERO-PRIMARY',
            'primary_url' => '/produk',
            'secondary_label' => 'SYNC-HERO-SECONDARY',
            'secondary_url' => '/kontak',
            'text_alignment' => 'center',
        ]);

        $heroFields = collect($this->payload('home.hero'))
            ->reject(fn ($value, $key) => str_starts_with((string) $key, 'slide_'))
            ->all();
        $heroFields['position'] = 'center';

        $this->actingAs($admin)->post('/admin/konten/home.hero/slide', [
            'fields' => [...$heroFields, 'alt' => 'SYNC-SLIDE-ALT-PUBLISHED'],
            'images' => ['image' => UploadedFile::fake()->image('slide.jpg')],
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->post('/admin/konten/home.hero/slide', [
            'fields' => [...$heroFields, 'status' => 'draft', 'alt' => 'SYNC-SLIDE-ALT-DRAFT'],
            'images' => ['image' => UploadedFile::fake()->image('slide-draft.jpg')],
        ])->assertSessionHasNoErrors();

        $this->assertSees('/', [
            'SYNC-HERO-EYEBROW', 'SYNC-HERO-LINE-1', 'SYNC-HERO-LINE-2', 'SYNC-HERO-DESC', 'SYNC-HERO-PRIMARY', 'SYNC-HERO-SECONDARY',
            'alt="SYNC-SLIDE-ALT-PUBLISHED"',
        ]);
        $this->withSession(['locale' => 'id'])->get('/')->assertDontSee('SYNC-SLIDE-ALT-DRAFT');

        $this->putSection('home.hero', ['status' => 'draft', 'eyebrow' => 'SYNC-HERO-EYEBROW']);
        $this->withSession(['locale' => 'id'])->get('/')->assertDontSee('SYNC-HERO-EYEBROW');

        $this->putSection('home.stats', [
            'stat_1_label' => 'SYNC-STAT-1', 'stat_2_label' => 'SYNC-STAT-2',
            'stat_3_label' => 'SYNC-STAT-3', 'stat_4_label' => 'SYNC-STAT-4',
        ]);
        $this->assertSees('/', ['SYNC-STAT-1', 'SYNC-STAT-2', 'SYNC-STAT-3', 'SYNC-STAT-4']);

        $this->putSection('home.distribution', [
            'eyebrow' => 'SYNC-DIST-EYEBROW',
            'title_line_1' => 'SYNC-DIST-TITLE-1',
            'paragraph' => 'SYNC-DIST-PARAGRAPH',
            'stat_1_label' => 'SYNC-DIST-STAT',
        ], [
            'points' => [['name' => 'SYNC-DIST-CITY', 'count' => 7, 'left' => 50, 'top' => 50]],
        ]);
        $this->assertSees('/', [
            'SYNC-DIST-EYEBROW', 'SYNC-DIST-TITLE-1', 'SYNC-DIST-PARAGRAPH', 'SYNC-DIST-STAT', 'SYNC-DIST-CITY',
        ]);

        $this->actingAs($admin)->put('/admin/konten/home.categories/1', [
            'fields' => $this->payload('home.categories', [
                'status' => 'published',
                'eyebrow' => 'SYNC-CAT-EYEBROW',
                'title' => 'SYNC-CAT-TITLE',
                'subtitle' => 'SYNC-CAT-SUBTITLE',
                'link_label' => 'SYNC-CAT-LINK',
                'link_url' => '/produk',
            ]),
            'card' => [
                'title' => 'SYNC-CARD-TITLE',
                'description' => 'SYNC-CARD-DESC',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/', ['SYNC-CAT-EYEBROW', 'SYNC-CAT-TITLE', 'SYNC-CAT-SUBTITLE', 'SYNC-CAT-LINK', 'SYNC-CARD-TITLE', 'SYNC-CARD-DESC']);

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita', 'tag' => 'SYNC-HOMENEWS-TAG', 'title' => 'SYNC-HOMENEWS-ITEM', 'slug' => 'sync-homenews-item',
                'subtitle' => 'SYNC-HOMENEWS-SUBTITLE', 'excerpt' => 'SYNC-HOMENEWS-EXCERPT', 'date' => '18 Desember 2026',
                'body' => 'SYNC-HOMENEWS-BODY', 'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->put('/admin/konten/home.news', [
            'fields' => $this->payload('home.news', [
                'status' => 'published',
                'title' => 'SYNC-HOMENEWS-TITLE',
                'link_label' => 'SYNC-HOMENEWS-LINK',
                'link_url' => '/berita',
            ]),
            'publication_slugs' => ['sync-homenews-item'],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/', ['SYNC-HOMENEWS-TITLE', 'SYNC-HOMENEWS-LINK', 'SYNC-HOMENEWS-ITEM', 'SYNC-HOMENEWS-TAG']);

        $homePublication = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))
            ->firstWhere('slug', 'sync-homenews-item');
        $this->assertNotNull($homePublication);
        $this->actingAs($admin)->put("/admin/konten/publications/{$homePublication['id']}", [
            'item' => [
                'type' => 'berita', 'tag' => 'SYNC-HOMENEWS-TAG', 'title' => 'SYNC-HOMENEWS-MASTER-UPDATED', 'slug' => 'sync-homenews-item',
                'subtitle' => 'SYNC-HOMENEWS-SUBTITLE', 'excerpt' => 'SYNC-HOMENEWS-EXCERPT', 'date' => '18 Desember 2026',
                'body' => 'SYNC-HOMENEWS-BODY', 'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/', ['SYNC-HOMENEWS-MASTER-UPDATED']);

        $this->putSection('home.cta', [
            'heading_line_1' => 'SYNC-CTA-1',
            'heading_line_2' => 'SYNC-CTA-2',
            'heading_line_3' => 'SYNC-CTA-3',
            'whatsapp_label' => 'SYNC-CTA-WA',
            'whatsapp_url' => 'https://wa.me/628111',
            'contact_label' => 'SYNC-CTA-CONTACT',
            'contact_url' => '/kontak',
        ]);
        $this->assertSees('/', ['SYNC-CTA-1', 'SYNC-CTA-2', 'SYNC-CTA-3', 'SYNC-CTA-WA', 'SYNC-CTA-CONTACT', 'https://wa.me/628111']);
    }

    public function test_tentang_children_sync(): void
    {
        $admin = User::factory()->admin()->create();

        $this->putSection('about.company', ['hero_title' => 'SYNC-ABOUT-HERO', 'hero_breadcrumb' => 'SYNC-ABOUT-CRUMB', 'hero_image_alt' => 'SYNC-ABOUT-ALT']);
        $this->putSection('about.profile', ['eyebrow' => 'SYNC-PROFILE-EB', 'title' => 'SYNC-PROFILE-TITLE', 'paragraph_1' => 'SYNC-PROFILE-P1', 'paragraph_2' => 'SYNC-PROFILE-P2', 'image_alt' => 'SYNC-PROFILE-ALT']);
        $this->putSection('about.milestones', ['eyebrow' => 'SYNC-MILE-EB', 'milestone_1_year' => '2099', 'milestone_1_text' => 'SYNC-MILE-1', 'milestone_4_text' => 'SYNC-MILE-4']);
        $this->putSection('about.mkcells', ['eyebrow' => 'SYNC-MK-EB', 'title' => 'SYNC-MK-TITLE', 'paragraph_1' => 'SYNC-MK-P1', 'paragraph_3' => 'SYNC-MK-P3', 'logo_alt' => 'SYNC-MK-ALT']);

        $this->assertSees('/tentang-kami', [
            'SYNC-ABOUT-HERO', 'SYNC-ABOUT-CRUMB', 'SYNC-ABOUT-ALT',
            'SYNC-PROFILE-EB', 'SYNC-PROFILE-TITLE', 'SYNC-PROFILE-P1', 'SYNC-PROFILE-P2', 'SYNC-PROFILE-ALT',
            'SYNC-MILE-EB', '2099', 'SYNC-MILE-1', 'SYNC-MILE-4',
            'SYNC-MK-EB', 'SYNC-MK-TITLE', 'SYNC-MK-P1', 'SYNC-MK-P3', 'SYNC-MK-ALT',
        ]);

        $this->putSection('about.mkcells', ['status' => 'published', 'title' => 'SYNC-MK-TITLE', 'text_alignment' => 'justify']);
        $this->assertSees('/tentang-kami', ['SYNC-MK-TITLE', 'about-align-justify', 'text-justify']);
        $this->putSection('about.mkcells', ['status' => 'published', 'title' => 'SYNC-MK-TITLE', 'text_alignment' => 'center']);
        $this->assertSees('/tentang-kami', ['about-align-center', 'text-center']);

        $this->putSection('about.vision', ['eyebrow' => 'SYNC-VISION-EB', 'title' => 'SYNC-VISION-TITLE', 'text' => 'SYNC-VISION-TEXT']);
        $this->putSection('about.missions', ['eyebrow' => 'SYNC-MISSION-EB', 'title' => 'SYNC-MISSION-TITLE']);
        $this->assertSees('/tentang-kami', ['SYNC-VISION-EB', 'SYNC-VISION-TEXT', 'SYNC-MISSION-EB', 'SYNC-MISSION-TITLE']);

        $this->actingAs($admin)->get('/admin/konten/visi-misi')
            ->assertOk()
            ->assertSee('Pengaturan Section Misi');

        $this->actingAs($admin)->put('/admin/konten/about.missions/1', [
            'item' => ['text' => 'SYNC-MISSION-ITEM', 'status' => 'published'],
            'fields' => $this->payload('about.missions', ['status' => 'published', 'eyebrow' => 'SYNC-MISSION-EB', 'title' => 'SYNC-MISSION-TITLE']),
        ])->assertSessionHasNoErrors();
        $this->assertSees('/tentang-kami', ['SYNC-MISSION-ITEM']);

        $this->actingAs($admin)->put('/admin/konten/about.missions/1', [
            'item' => ['text' => 'SYNC-MISSION-ITEM', 'status' => 'draft'],
            'fields' => $this->payload('about.missions', ['status' => 'published', 'eyebrow' => 'SYNC-MISSION-EB', 'title' => 'SYNC-MISSION-TITLE']),
        ])->assertSessionHasNoErrors();
        $this->withSession(['locale' => 'id'])->get('/tentang-kami')->assertDontSee('SYNC-MISSION-ITEM');

        $this->putSection('about.vision', ['status' => 'draft', 'text' => 'SYNC-VISION-TEXT']);
        $this->withSession(['locale' => 'id'])->get('/tentang-kami')->assertDontSee('SYNC-VISION-TEXT');
    }

    public function test_produk_children_sync(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->putSection('products.hero', ['hero_title' => 'SYNC-PROD-HERO', 'hero_breadcrumb' => 'SYNC-PROD-CRUMB', 'hero_image_alt' => 'SYNC-PROD-ALT']);
        $this->assertSees('/produk', ['SYNC-PROD-HERO', 'SYNC-PROD-CRUMB', 'SYNC-PROD-ALT']);

        $this->putSection('products.portfolio', [
            'eyebrow' => 'SYNC-PORT-EB', 'title' => 'SYNC-PORT-TITLE', 'description' => 'SYNC-PORT-DESC',
            'note' => 'SYNC-PORT-NOTE', 'panel_title' => 'SYNC-PORT-PANEL-TITLE', 'panel_text' => 'SYNC-PORT-PANEL-TEXT',
            'panel_icon_alt' => 'SYNC-PORT-ICON-ALT',
        ], [
            'images' => ['panel_icon' => UploadedFile::fake()->image('icon.jpg')],
        ]);
        $this->assertSees('/produk', [
            'SYNC-PORT-EB', 'SYNC-PORT-TITLE', 'SYNC-PORT-DESC', 'SYNC-PORT-NOTE',
            'SYNC-PORT-PANEL-TITLE', 'SYNC-PORT-PANEL-TEXT', 'SYNC-PORT-ICON-ALT',
        ]);

        $this->actingAs($admin)->put('/admin/konten/product-categories/1', [
            'item' => ['name' => 'SYNC-CATEGORY-NAME', 'slug' => 'rapid', 'description' => 'SYNC-CATEGORY-DESC', 'status' => 'published'],
        ])->assertSessionHasNoErrors();
        $this->assertSame('flask', collect(CmsSection::productCategories(CmsSection::contentFor('products.categories', 'id')))->firstWhere('slug', 'rapid')['icon']);
        $this->assertSees('/produk', ['SYNC-CATEGORY-NAME']);

        $this->actingAs($admin)->post('/admin/konten/product-categories', [
            'item' => ['name' => 'SYNC-CATEGORY-NEW', 'slug' => 'sync-category-new', 'description' => 'SYNC-CATEGORY-NEW-DESC', 'status' => 'published'],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/produk', ['SYNC-CATEGORY-NEW']);

        $this->actingAs($admin)->put('/admin/konten/products/1', [
            'item' => [
                'name' => 'SYNC-PRODUCT-NAME', 'slug' => 'mk-hd2', 'category' => 'hemodialisa',
                'brand' => 'SYNC-PRODUCT-BRAND', 'description' => 'SYNC-PRODUCT-DESC', 'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/produk', ['SYNC-PRODUCT-NAME', 'SYNC-PRODUCT-BRAND', 'SYNC-PRODUCT-DESC']);
        $this->assertSees('/produk/mk-hd2', ['SYNC-PRODUCT-NAME', 'SYNC-PRODUCT-BRAND', 'SYNC-PRODUCT-DESC']);

        $this->actingAs($admin)->post('/admin/konten/products', [
            'item' => [
                'name' => 'SYNC-PRODUCT-NEW', 'slug' => 'sync-product-new', 'category' => 'rapid',
                'brand' => 'SYNC-NEW-BRAND', 'description' => 'SYNC-NEW-DESC', 'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('product.jpg'),
        ])->assertSessionHasNoErrors();
        $newProduct = collect(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id')))->firstWhere('slug', 'sync-product-new');
        $this->assertNotNull($newProduct);
        $this->assertSees('/produk', ['SYNC-PRODUCT-NEW', 'SYNC-NEW-BRAND', 'SYNC-NEW-DESC']);
        $this->assertSees('/produk/sync-product-new', ['SYNC-PRODUCT-NEW', 'SYNC-NEW-DESC']);

        $this->actingAs($admin)->put("/admin/konten/products/{$newProduct['id']}", [
            'item' => [
                'name' => 'SYNC-PRODUCT-NEW', 'slug' => 'sync-product-new', 'category' => 'rapid',
                'brand' => 'SYNC-NEW-BRAND', 'description' => 'SYNC-NEW-DESC', 'status' => 'draft',
            ],
        ])->assertSessionHasNoErrors();
        $this->withSession(['locale' => 'id'])->get('/produk')->assertDontSee('SYNC-PRODUCT-NEW');
        $this->withSession(['locale' => 'id'])->get('/produk/sync-product-new')->assertNotFound();

        $this->putSection('products.services', [
            'status' => 'published', 'title' => 'SYNC-SVC-TITLE', 'subtitle' => 'SYNC-SVC-SUBTITLE',
        ]);
        $this->actingAs($admin)->put('/admin/konten/product-services/1', [
            'item' => [
                'name' => 'SYNC-SERVICE-NAME', 'badge' => 'SYNC-SERVICE-BADGE', 'eyebrow' => 'SYNC-SERVICE-EB',
                'description' => 'SYNC-SERVICE-DESC', 'url' => '/kontak', 'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/produk', ['SYNC-SVC-TITLE', 'SYNC-SVC-SUBTITLE', 'SYNC-SERVICE-NAME', 'SYNC-SERVICE-BADGE', 'SYNC-SERVICE-EB', 'SYNC-SERVICE-DESC']);

        $this->putSection('products.comparison', [
            'status' => 'published', 'title' => 'SYNC-CMP-TITLE', 'description' => 'SYNC-CMP-DESC', 'note' => 'SYNC-CMP-NOTE',
        ]);
        $this->actingAs($admin)->put('/admin/konten/product-comparison/1', [
            'item' => [
                'slug' => 'typhoid-igg-igm', 'name' => 'SYNC-CMP-NAME', 'description' => 'SYNC-CMP-ITEM-DESC',
                'url' => '/produk/typhoid-igg-igm', 'status' => 'published',
                'features' => [['title' => 'SYNC-CMP-FEATURE', 'text' => 'SYNC-CMP-FEATURE-TEXT']],
                'specs' => [['label' => 'SYNC-CMP-SPEC', 'value' => 'SYNC-CMP-SPEC-VALUE']],
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/produk', [
            'SYNC-CMP-TITLE', 'SYNC-CMP-DESC', 'SYNC-CMP-NOTE', 'SYNC-CMP-NAME', 'SYNC-CMP-ITEM-DESC',
            'SYNC-CMP-FEATURE', 'SYNC-CMP-FEATURE-TEXT', 'SYNC-CMP-SPEC', 'SYNC-CMP-SPEC-VALUE',
        ]);

        $bundleFields = $this->payload('products.bundles', [
            'status' => 'published', 'eyebrow' => 'SYNC-BUNDLE-EB', 'title' => 'SYNC-BUNDLE-TITLE',
            'description' => 'SYNC-BUNDLE-DESC', 'link_label' => 'SYNC-BUNDLE-LINK',
        ]);
        $this->actingAs($admin)->put('/admin/konten/products.bundles/1', [
            'item' => [
                'label' => 'SYNC-BUNDLE-CARD', 'description' => 'SYNC-BUNDLE-CARD-DESC', 'image_alt' => 'SYNC-BUNDLE-ALT',
                'url' => '/kontak', 'status' => 'published',
            ],
            'fields' => $bundleFields,
        ])->assertSessionHasNoErrors();
        $this->assertSees('/produk', [
            'SYNC-BUNDLE-EB', 'SYNC-BUNDLE-TITLE', 'SYNC-BUNDLE-DESC', 'SYNC-BUNDLE-LINK',
            'SYNC-BUNDLE-CARD', 'SYNC-BUNDLE-CARD-DESC', 'SYNC-BUNDLE-ALT', url('/kontak'),
        ]);

        $detailData = [
            'category' => 'SYNC-DETAIL-CAT', 'badge' => 'SYNC-DETAIL-BADGE', 'brand' => 'SYNC-DETAIL-BRAND',
            'detail_title' => 'SYNC-DETAIL-TITLE', 'detail_description' => 'SYNC-DETAIL-DESC',
            'related_products' => 'SYNC-RELATED', 'product_image_label' => 'SYNC-IMG-LABEL',
            'primary_button_label' => 'SYNC-PRIMARY-LABEL', 'primary_button_url' => '/produk/mk-hd2',
            'secondary_button_label' => 'SYNC-SECONDARY-LABEL', 'secondary_button_url' => 'https://wa.me/628111',
            'overview_title' => 'SYNC-OVERVIEW-TITLE', 'overview_text' => 'SYNC-OVERVIEW-TEXT', 'overview_note' => 'SYNC-OVERVIEW-NOTE',
            'compare_eyebrow' => 'SYNC-CMP-EB', 'compare_title' => 'SYNC-CMP-BOX-TITLE', 'compare_text' => 'SYNC-CMP-BOX-TEXT',
            'compare_button_label' => 'SYNC-CMP-BTN', 'compare_button_url' => '/produk#product-comparison',
            'discover_eyebrow' => 'SYNC-DISC-EB', 'discover_title' => 'SYNC-DISC-TITLE',
            'discover_link_label' => 'SYNC-DISC-LINK', 'discover_link_url' => '/produk#catalog',
            'discover_product_1' => 'mk-hd2', 'features' => 'MK-HD2 | SYNC-FEATURE',
        ];
        $this->actingAs($admin)->put('/admin/konten/products.bundles/1/detail', ['item' => $detailData])
            ->assertSessionHasNoErrors();
        $this->assertSees('/bundling/1', array_values(array_filter(
            $detailData,
            fn ($value, $key) => ! in_array($key, ['discover_product_1', 'features'], true),
            ARRAY_FILTER_USE_BOTH,
        )));
        $this->assertSees('/bundling/1', ['SYNC-FEATURE']);
    }

    public function test_dokumentasi_children_sync(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->putSection('news.hero', [
            'status' => 'published', 'breadcrumb' => 'SYNC-NEWS-CRUMB', 'title' => 'SYNC-NEWS-HERO',
            'hero_image_1_alt' => 'SYNC-HERO-ALT-1', 'hero_image_2_alt' => 'SYNC-HERO-ALT-2',
            'hero_image_3_alt' => 'SYNC-HERO-ALT-3', 'hero_image_4_alt' => 'SYNC-HERO-ALT-4',
        ]);
        $this->assertSees('/berita', ['SYNC-NEWS-CRUMB', 'SYNC-NEWS-HERO', 'SYNC-HERO-ALT-1', 'SYNC-HERO-ALT-2', 'SYNC-HERO-ALT-3', 'SYNC-HERO-ALT-4']);

        $this->putSection('news.highlights', [
            'status' => 'published', 'eyebrow' => 'SYNC-HL-EB', 'title' => 'SYNC-HL-TITLE', 'description' => 'SYNC-HL-DESC',
            'link_label' => 'SYNC-HL-LINK', 'featured_meta' => 'SYNC-HL-META', 'featured_title' => 'SYNC-HL-FEATURED',
            'featured_description' => 'SYNC-HL-FDESC',
        ]);
        $this->assertSees('/berita', [
            'SYNC-HL-EB', 'SYNC-HL-TITLE', 'SYNC-HL-DESC', 'SYNC-HL-LINK', 'SYNC-HL-META', 'SYNC-HL-FEATURED', 'SYNC-HL-FDESC',
        ]);

        $this->putSection('news.publications', [
            'status' => 'published', 'eyebrow' => 'SYNC-PUB-EB', 'title' => 'SYNC-PUB-TITLE', 'description' => 'SYNC-PUB-DESC',
        ]);
        $this->assertSees('/berita', ['SYNC-PUB-EB', 'SYNC-PUB-TITLE', 'SYNC-PUB-DESC']);

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita', 'tag' => 'SYNC-PUB-TAG', 'title' => 'SYNC-PUB-ITEM-TITLE', 'slug' => 'sync-pub-item',
                'subtitle' => 'SYNC-PUB-SUBTITLE', 'excerpt' => 'SYNC-PUB-EXCERPT', 'date' => '18 Desember 2026',
                'event_date' => '19 Desember 2026', 'location' => 'SYNC-PUB-LOCATION', 'topic' => 'SYNC-PUB-TOPIC',
                'lead' => 'SYNC-PUB-LEAD', 'image_alt' => 'SYNC-PUB-IMAGE-ALT', 'body' => 'SYNC-PUB-BODY', 'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('news.jpg'),
        ])->assertSessionHasNoErrors();

        $this->assertSees('/berita', ['SYNC-PUB-ITEM-TITLE', 'SYNC-PUB-EXCERPT', 'SYNC-PUB-TAG', 'alt="SYNC-PUB-IMAGE-ALT"']);
        $this->assertSees('/berita/sync-pub-item', [
            'SYNC-PUB-ITEM-TITLE', 'SYNC-PUB-SUBTITLE', 'SYNC-PUB-TAG', 'SYNC-PUB-LEAD', 'SYNC-PUB-BODY',
            'SYNC-PUB-LOCATION', '19 Desember 2026', 'SYNC-PUB-TOPIC', 'alt="SYNC-PUB-IMAGE-ALT"',
        ]);

        $publication = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))->firstWhere('slug', 'sync-pub-item');
        $this->assertNotNull($publication);

        $this->actingAs($admin)->put("/admin/konten/publications/{$publication['id']}", [
            'item' => [
                'type' => 'berita', 'tag' => 'SYNC-PUB-TAG', 'title' => 'SYNC-PUB-ITEM-TITLE', 'slug' => 'sync-pub-item',
                'subtitle' => 'SYNC-PUB-SUBTITLE', 'excerpt' => 'SYNC-PUB-EXCERPT', 'date' => '18 Desember 2026',
                'event_date' => '19 Desember 2026', 'location' => 'SYNC-PUB-LOCATION', 'topic' => 'SYNC-PUB-TOPIC',
                'lead' => 'SYNC-PUB-LEAD', 'body' => 'SYNC-PUB-BODY', 'status' => 'draft',
            ],
        ])->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])->get('/berita')->assertDontSee('SYNC-PUB-ITEM-TITLE');
        $this->withSession(['locale' => 'id'])->get('/berita/sync-pub-item')->assertNotFound();

        $this->putSection('news.hero', ['status' => 'draft', 'title' => 'SYNC-NEWS-HERO']);
        $this->withSession(['locale' => 'id'])->get('/berita')->assertDontSee('SYNC-NEWS-HERO');
    }

    public function test_detail_portofolio_produk_menu_syncs_catalog_and_detail_pages(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/products')
            ->assertOk()
            ->assertSee('Daftar Produk')
            ->assertSee('MK-HD2')
            ->assertSee('MK-HD1')
            ->assertDontSee('MK-HDF')
            ->assertDontSee('MKCELLS Rapid Test')
            ->assertSee('Detail produk')
            ->assertViewHas('items', fn (array $items): bool => count($items) === count(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id'))));

        $this->actingAs($admin)
            ->get('/admin/konten/products/1/edit')
            ->assertOk()
            ->assertSee('Kartu Produk')
            ->assertSee('Detail Halaman')
            ->assertDontSee('Tampilan Header Katalog & Label Kartu')
            ->assertDontSee('Tampilan Halaman Detail Produk (Global)')
            ->assertDontSee('Tampilan Section Temukan Lainnya')
            ->assertDontSee('fields[detail_related_eyebrow]', false)
            ->assertDontSee('fields[detail_related_title_prefix]', false)
            ->assertDontSee('fields[detail_related_link_label]', false)
            ->assertSee('data-related-picker', false)
            ->assertSee('data-content-locale-tabs-slot', false)
            ->assertSee('data-related-checkbox', false)
            ->assertSee(asset('images/products/mk-hd1-product.png'), false)
            ->assertSee('Spesifikasi Produk')
            ->assertSee('Tentang Produk Ini')
            ->assertSee('Produk Terkait')
            ->assertSee('Pratinjau Produk')
            ->assertSee('Status Publikasi');

        $catalogMarkers = [
            'catalog_eyebrow' => 'SYNC-CATALOG-EB',
            'catalog_title' => 'SYNC-CATALOG-TITLE',
            'catalog_description' => 'SYNC-CATALOG-DESC',
            'catalog_count_label' => 'SYNC-COUNT-LABEL',
            'catalog_total_label' => 'SYNC-TOTAL-LABEL',
            'catalog_all_products' => 'SYNC-ALL-PRODUCTS',
            'catalog_all_categories' => 'SYNC-ALL-CATEGORIES',
            'catalog_reset_filter' => 'SYNC-RESET-FILTER',
            'catalog_search_placeholder' => 'SYNC-SEARCH-PLACEHOLDER',
            'catalog_empty_text' => 'SYNC-EMPTY-TEXT',
            'product_card_link_label' => 'SYNC-PRODUCT-LINK',
            'service_card_link_label' => 'SYNC-SERVICE-LINK',
            'comparison_card_link_label' => 'SYNC-COMPARISON-LINK',
        ];
        $detailMarkers = [
            'detail_back_label' => 'SYNC-BACK-LABEL',
            'detail_photo_label' => 'SYNC-PHOTO-LABEL',
            'detail_type_label' => 'SYNC-TYPE-LABEL',
            'detail_category_label' => 'SYNC-CATEGORY-LABEL',
            'detail_brand_label' => 'SYNC-BRAND-LABEL',
            'detail_overview_title' => 'SYNC-OVERVIEW-TITLE',
            'detail_specs_title' => 'SYNC-SPECS-TITLE',
            'detail_about_title' => 'SYNC-ABOUT-TITLE',
            'detail_overview_note' => 'SYNC-OVERVIEW-NOTE',
            'detail_related_eyebrow' => 'SYNC-RELATED-EB',
            'detail_related_title_prefix' => 'SYNC-RELATED-TITLE',
            'detail_related_link_label' => 'SYNC-RELATED-LINK',
            'detail_primary_button_label' => 'SYNC-PRIMARY-BUTTON',
            'detail_primary_button_url' => 'https://wa.me/629999',
            'detail_secondary_button_label' => 'SYNC-SECONDARY-BUTTON',
            'detail_secondary_button_url' => '/produk',
        ];

        $this->actingAs($admin)->put('/admin/konten/products/1', [
            'fields' => [...$catalogMarkers, ...$detailMarkers],
            'item' => [
                'name' => 'MK-HD2',
                'slug' => 'mk-hd2',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD2',
                'type' => 'SYNC-DETAIL-TYPE',
                'specs' => "SYNC-SPEC-ONE\nSYNC-SPEC-TWO",
                'about' => "SYNC-ABOUT-ONE\n\nSYNC-ABOUT-TWO",
                'related_products' => 'mk-hd1, typhoid-igg-igm',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors()->assertRedirect('/admin/konten/products');

        $this->assertSees('/produk', [
            'SYNC-CATALOG-EB', 'SYNC-CATALOG-TITLE', 'SYNC-CATALOG-DESC', 'SYNC-COUNT-LABEL', 'SYNC-TOTAL-LABEL',
            'SYNC-ALL-PRODUCTS', 'SYNC-ALL-CATEGORIES', 'SYNC-RESET-FILTER', 'SYNC-SEARCH-PLACEHOLDER', 'SYNC-EMPTY-TEXT',
            'SYNC-PRODUCT-LINK', 'SYNC-SERVICE-LINK', 'SYNC-COMPARISON-LINK',
        ]);

        $this->assertSees('/produk/mk-hd2', [
            ...[
                'SYNC-DETAIL-TYPE', 'SYNC-SPEC-ONE', 'SYNC-SPEC-TWO', 'SYNC-ABOUT-ONE', 'SYNC-ABOUT-TWO',
                'SYNC-BACK-LABEL', 'SYNC-PHOTO-LABEL', 'SYNC-TYPE-LABEL', 'SYNC-CATEGORY-LABEL', 'SYNC-BRAND-LABEL',
                'SYNC-OVERVIEW-TITLE', 'SYNC-SPECS-TITLE', 'SYNC-ABOUT-TITLE', 'SYNC-OVERVIEW-NOTE', 'SYNC-RELATED-EB',
                'SYNC-RELATED-TITLE', 'SYNC-RELATED-LINK', 'SYNC-PRIMARY-BUTTON', 'SYNC-SECONDARY-BUTTON',
                'https://wa.me/629999', url('/produk'),
            ],
            'MK-HD1', 'Typhoid IgG/IgM',
        ]);

        $this->actingAs($admin)
            ->get('/admin/konten/product-details/mk-hdf/edit')
            ->assertNotFound();

        $this->actingAs($admin)->post('/admin/konten/products', [
            'item' => [
                'name' => 'CMS Only Product', 'slug' => 'cms-only-product', 'category' => 'rapid',
                'brand' => 'SYNC-BRAND', 'description' => 'SYNC-CMS-ONLY-DESC', 'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('cms-only.jpg'),
        ])->assertSessionHasNoErrors();

        $newProduct = collect(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id')))->firstWhere('slug', 'cms-only-product');
        $this->assertNotNull($newProduct);

        $this->actingAs($admin)
            ->get('/admin/konten/products')
            ->assertOk()
            ->assertSee('CMS Only Product');

        $this->actingAs($admin)->put("/admin/konten/products/{$newProduct['id']}", [
            'fields' => [...$catalogMarkers, ...$detailMarkers],
            'item' => [
                'name' => 'CMS Only Product',
                'slug' => 'cms-only-product',
                'category' => 'rapid',
                'brand' => 'SYNC-BRAND',
                'description' => 'SYNC-CMS-ONLY-DESC',
                'type' => 'SYNC-CMS-ONLY-TYPE',
                'specs' => 'SYNC-CMS-ONLY-SPEC',
                'about' => 'SYNC-CMS-ONLY-ABOUT',
                'related_products' => '',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSees('/produk/cms-only-product', [
            'CMS Only Product', 'SYNC-CMS-ONLY-DESC', 'SYNC-CMS-ONLY-TYPE', 'SYNC-CMS-ONLY-SPEC', 'SYNC-CMS-ONLY-ABOUT',
            'SYNC-OVERVIEW-TITLE', 'SYNC-PRIMARY-BUTTON',
        ]);

        $this->actingAs($admin)->put("/admin/konten/products/{$newProduct['id']}", [
            'fields' => [...$catalogMarkers, ...$detailMarkers],
            'item' => [
                'name' => 'CMS Only Product',
                'slug' => 'cms-only-product',
                'category' => 'rapid',
                'brand' => 'SYNC-BRAND',
                'description' => 'SYNC-CMS-ONLY-DESC',
                'type' => 'SYNC-CMS-ONLY-TYPE',
                'specs' => 'SYNC-CMS-ONLY-SPEC',
                'about' => 'SYNC-CMS-ONLY-ABOUT',
                'related_products' => '',
                'status' => 'draft',
            ],
        ])->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])->get('/produk/cms-only-product')->assertNotFound();
        $this->withSession(['locale' => 'id'])->get('/produk')->assertDontSee('CMS Only Product');
    }

    public function test_config_only_products_are_not_exposed_in_admin_catalog_or_landing(): void
    {
        $admin = User::factory()->admin()->create();
        $catalog = CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id'));

        $this->actingAs($admin)
            ->get('/admin/konten/products')
            ->assertOk()
            ->assertViewHas('items', fn (array $items): bool => count($items) === count($catalog))
            ->assertSee('MK-HD2')
            ->assertDontSee('MK-HDF')
            ->assertDontSee('MKCELLS Rapid Test');

        $this->actingAs($admin)
            ->get('/admin/konten/products.bundles/1/edit')
            ->assertOk()
            ->assertSee('value="mk-hd2"', false)
            ->assertDontSee('value="mk-hdf"', false)
            ->assertDontSee('value="mkcells-rapid-test"', false);

        $this->assertSees('/produk', ['MK-HD2', 'MK-HD1']);
        $this->withSession(['locale' => 'id'])->get('/produk')
            ->assertOk()
            ->assertDontSee('MK-HDF')
            ->assertDontSee('MKCELLS Rapid Test');

        $this->withSession(['locale' => 'id'])->get('/produk/mk-hdf')->assertNotFound();
        $this->withSession(['locale' => 'id'])->get('/produk/mkcells-rapid-test')->assertNotFound();
    }

    public function test_bundling_edit_tabs_save_card_and_detail_together(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/products.bundles/1/edit')
            ->assertOk()
            ->assertSee('Kartu Bundling')
            ->assertSee('Detail Halaman')
            ->assertSee('Bagian Atas Detail')
            ->assertSee('Pratinjau Bundling')
            ->assertSee('Status Publikasi');

        $this->actingAs($admin)
            ->get('/admin/konten/products.bundles/create')
            ->assertOk()
            ->assertSee('Kartu Bundling')
            ->assertSee('Detail Halaman');

        $this->actingAs($admin)->put('/admin/konten/products.bundles/1', [
            'fields' => $this->payload('products.bundles', [
                'status' => 'published',
                'eyebrow' => 'SYNC-B-EB',
                'title' => 'SYNC-B-TITLE',
                'description' => 'SYNC-B-DESC',
                'link_label' => 'SYNC-B-LINK',
            ]),
            'item' => [
                'label' => 'SYNC-B-CARD',
                'description' => 'SYNC-B-CARD-DESC',
                'image_alt' => 'SYNC-B-ALT',
                'url' => '/kontak',
                'status' => 'published',
                'category' => 'SYNC-B-CAT',
                'badge' => 'SYNC-B-BADGE',
                'brand' => 'SYNC-B-BRAND',
                'detail_title' => 'SYNC-B-DETAIL-TITLE',
                'detail_description' => 'SYNC-B-DETAIL-DESC',
                'related_products' => 'SYNC-B-RELATED',
                'product_image_label' => 'SYNC-B-IMG-LABEL',
                'primary_button_label' => 'SYNC-B-PRIMARY',
                'primary_button_url' => '/produk/mk-hd2',
                'secondary_button_label' => 'SYNC-B-SECONDARY',
                'secondary_button_url' => 'https://wa.me/628111',
                'overview_title' => 'SYNC-B-OV-TITLE',
                'overview_text' => 'SYNC-B-OV-TEXT',
                'overview_note' => 'SYNC-B-OV-NOTE',
                'compare_eyebrow' => 'SYNC-B-CMP-EB',
                'compare_title' => 'SYNC-B-CMP-TITLE',
                'compare_text' => 'SYNC-B-CMP-TEXT',
                'compare_button_label' => 'SYNC-B-CMP-BTN',
                'compare_button_url' => '/produk#product-comparison',
                'discover_eyebrow' => 'SYNC-B-DISC-EB',
                'discover_title' => 'SYNC-B-DISC-TITLE',
                'discover_link_label' => 'SYNC-B-DISC-LINK',
                'discover_link_url' => '/produk#catalog',
                'discover_product_1' => 'mk-hd2',
                'discover_product_2' => '',
                'discover_product_3' => '',
                'features' => 'MK-HD2 | SYNC-B-FEATURE',
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSees('/produk', ['SYNC-B-EB', 'SYNC-B-TITLE', 'SYNC-B-CARD', 'SYNC-B-CARD-DESC', 'SYNC-B-LINK']);
        $this->assertSees('/bundling/1', [
            'SYNC-B-DETAIL-TITLE', 'SYNC-B-BADGE', 'SYNC-B-CAT', 'SYNC-B-BRAND', 'SYNC-B-RELATED',
            'SYNC-B-OV-TITLE', 'SYNC-B-OV-TEXT', 'SYNC-B-CMP-TITLE', 'SYNC-B-DISC-TITLE', 'SYNC-B-FEATURE',
        ]);
    }

    public function test_product_slug_change_uses_new_slug_and_old_slug_is_reusable(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/konten/products/1', [
            'item' => [
                'name' => 'MK-HD2',
                'slug' => 'mk-hd2-baru',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD2',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSees('/produk/mk-hd2-baru', ['MK-HD2', 'Layar sentuh berwarna']);
        $this->withSession(['locale' => 'id'])->get('/produk/mk-hd2')->assertNotFound();

        $comparisonSlugs = collect(CmsSection::comparisonItems(CmsSection::contentFor('products.comparison', 'id')))->pluck('slug')->all();
        $this->assertContains('mk-hd2-baru', $comparisonSlugs);
        $this->assertNotContains('mk-hd2', $comparisonSlugs);

        $this->actingAs($admin)->put('/admin/konten/products/2', [
            'item' => [
                'name' => 'MK-HD1',
                'slug' => 'mk-hd2-baru',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD1',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.slug');

        $this->actingAs($admin)->put('/admin/konten/products/1', [
            'item' => [
                'name' => 'MK-HD2',
                'slug' => 'mk-hd2',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD2',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSees('/produk/mk-hd2', ['MK-HD2', 'Layar sentuh berwarna']);
        $this->withSession(['locale' => 'id'])->get('/produk/mk-hd2-baru')->assertNotFound();
    }

    public function test_category_slug_change_cascades_products_and_old_slug_is_reusable(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/konten/product-categories/1', [
            'item' => [
                'name' => 'Rapid Test',
                'slug' => 'rapid-baru',
                'description' => 'Rapid Test',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $catalog = CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id'));
        $this->assertGreaterThanOrEqual(3, collect($catalog)->where('category', 'rapid-baru')->count());
        $this->assertSame(0, collect($catalog)->where('category', 'rapid')->count());
        $this->withSession(['locale' => 'id'])->get('/produk')
            ->assertOk()
            ->assertSee('data-product-filter="rapid-baru"', false)
            ->assertDontSee('data-product-filter="rapid"', false);

        $this->actingAs($admin)->put('/admin/konten/product-categories/2', [
            'item' => [
                'name' => 'Hemodialisa',
                'slug' => 'rapid-baru',
                'description' => 'Hemodialisa',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.slug');

        $this->actingAs($admin)->put('/admin/konten/product-categories/1', [
            'item' => [
                'name' => 'Rapid Test',
                'slug' => 'rapid',
                'description' => 'Rapid Test',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $catalog = CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id'));
        $this->assertGreaterThanOrEqual(3, collect($catalog)->where('category', 'rapid')->count());
        $this->withSession(['locale' => 'id'])->get('/produk')
            ->assertOk()
            ->assertSee('data-product-filter="rapid"', false)
            ->assertDontSee('data-product-filter="rapid-baru"', false);
    }

    public function test_publication_rich_text_and_embedded_image_are_sanitized_and_rendered(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $uploadResponse = $this->actingAs($admin)->postJson('/admin/konten/publications/image', [
            'image' => UploadedFile::fake()->image('inline.jpg'),
        ]);

        $uploadResponse->assertOk()->assertJsonStructure(['url']);
        $imageUrl = (string) $uploadResponse->json('url');
        $this->assertStringStartsWith('/storage/cms/', $imageUrl);
        Storage::disk('public')->assertExists(substr($imageUrl, strlen('/storage/')));

        $body = '<h2>Subjudul Artikel</h2>'
            .'<p>Teks <strong>tebal</strong> dan <em>miring</em>.</p>'
            .'<p><span style="font-size: 12px;">Ukuran dua belas</span></p>'
            .'<p><img src="'.$imageUrl.'" alt="Gambar Isi"></p>'
            .'<script>alert(1)</script>'
            .'<p><a href="javascript:alert(1)">link</a></p>';

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'artikel',
                'title' => 'Rich Article',
                'slug' => 'rich-article',
                'tag' => 'Artikel',
                'date' => '18 Desember 2026',
                'image_alt' => 'ALT-RICH-COVER',
                'body' => $body,
                'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('cover.jpg'),
        ])->assertSessionHasNoErrors();

        $publication = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))
            ->firstWhere('slug', 'rich-article');
        $this->assertNotNull($publication);
        $this->assertStringContainsString('<h2>Subjudul Artikel</h2>', $publication['body']);
        $this->assertStringNotContainsString('alert(1)', $publication['body']);

        $this->assertSees('/berita/rich-article', [
            'Subjudul Artikel', 'Teks', 'tebal', 'miring', 'Ukuran dua belas', 'font-size: 12px',
            'alt="ALT-RICH-COVER"', 'alt="Gambar Isi"', 'src="'.$imageUrl.'"', 'article-content',
        ]);
        $this->withSession(['locale' => 'id'])->get('/berita/rich-article')
            ->assertOk()
            ->assertDontSee('alert(1)', false)
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('javascript:alert(1)', false);

        $this->actingAs($admin)
            ->get("/admin/konten/publications/{$publication['id']}/edit")
            ->assertOk()
            ->assertSee('Alt Text Gambar Sampul')
            ->assertSee('item[image_alt]', false)
            ->assertSee('publication-body-editor', false)
            ->assertSee('publication-body-toolbar', false)
            ->assertSee('data-quill-size', false)
            ->assertSee('data-quill-align', false)
            ->assertSee('data-quill-image', false)
            ->assertSee('quill.snow.css', false)
            ->assertSee('quill.js', false);

        $this->actingAs($admin)
            ->get('/admin/konten/publications/create')
            ->assertOk()
            ->assertSee('item[image_alt]', false)
            ->assertSee('publication-body-editor', false)
            ->assertSee('publication-body-toolbar', false);
    }

    public function test_publication_slug_change_removes_old_slug_and_old_slug_is_reusable(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita',
                'title' => 'Publikasi Lama',
                'slug' => 'slug-lama',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'excerpt' => 'Ringkasan',
                'body' => 'Isi publikasi',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $created = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))->firstWhere('slug', 'slug-lama');
        $this->assertNotNull($created);

        $this->putSection('news.highlights', [
            'status' => 'published',
            'title' => 'Sorotan',
            'featured_title' => 'Judul Sorotan',
            'highlight_1_slug' => 'slug-lama',
            'highlight_2_slug' => '',
        ]);

        $this->actingAs($admin)->put("/admin/konten/publications/{$created['id']}", [
            'item' => [
                'type' => 'berita',
                'title' => 'Publikasi Lama',
                'slug' => 'slug-baru',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'excerpt' => 'Ringkasan',
                'body' => 'Isi publikasi',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])->get('/berita/slug-lama')->assertNotFound();
        $this->assertSees('/berita/slug-baru', ['Publikasi Lama']);
        $this->assertSame('slug-baru', CmsSection::contentFor('news.highlights', 'id')['highlight_1_slug']);

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita',
                'title' => 'Duplikat',
                'slug' => 'slug-baru',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.slug');

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita',
                'title' => 'Publikasi Pengganti',
                'slug' => 'slug-lama',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/berita/slug-lama', ['Publikasi Pengganti']);

        $this->actingAs($admin)->put('/admin/konten/publications/1', [
            'item' => [
                'type' => 'berita',
                'title' => 'Berita Config Baru',
                'slug' => 'berita-config-baru',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])->get('/berita/perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo')->assertNotFound();
        $this->assertSees('/berita/berita-config-baru', ['Berita Config Baru']);

        $this->actingAs($admin)->put('/admin/konten/publications/1', [
            'item' => [
                'type' => 'berita',
                'title' => 'Berita Config Kembali',
                'slug' => 'perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();
        $this->assertSees('/berita/perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo', ['Berita Config Kembali']);
        $this->withSession(['locale' => 'id'])->get('/berita/berita-config-baru')->assertNotFound();
    }

    public function test_kontak_dan_footer_children_sync(): void
    {
        $admin = User::factory()->admin()->create();

        $this->putSection('contact.page', ['status' => 'published', 'banner_alt' => 'SYNC-CONTACT-BANNER']);
        $this->assertSees('/kontak', ['alt="SYNC-CONTACT-BANNER"']);

        $this->putSection('contact.reach', [
            'status' => 'published', 'eyebrow' => 'SYNC-REACH-EB', 'title' => 'SYNC-REACH-TITLE', 'description' => 'SYNC-REACH-DESC',
            'info_eyebrow' => 'SYNC-REACH-INFO-EB', 'info_title' => 'SYNC-REACH-INFO-TITLE', 'info_description' => 'SYNC-REACH-INFO-DESC',
            'address_title' => 'SYNC-ADDR-TITLE', 'email_title' => 'SYNC-EMAIL-TITLE', 'phone_title' => 'SYNC-PHONE-TITLE',
            'whatsapp_title' => 'SYNC-WA-TITLE', 'form_eyebrow' => 'SYNC-FORM-EB', 'form_title' => 'SYNC-FORM-TITLE',
            'form_description' => 'SYNC-FORM-DESC', 'form_submit_label' => 'SYNC-FORM-SUBMIT',
        ]);
        $this->assertSees('/kontak', [
            'SYNC-REACH-EB', 'SYNC-REACH-TITLE', 'SYNC-REACH-DESC', 'SYNC-REACH-INFO-EB', 'SYNC-REACH-INFO-TITLE',
            'SYNC-REACH-INFO-DESC', 'SYNC-ADDR-TITLE', 'SYNC-EMAIL-TITLE', 'SYNC-PHONE-TITLE', 'SYNC-WA-TITLE',
            'SYNC-FORM-EB', 'SYNC-FORM-TITLE', 'SYNC-FORM-DESC', 'SYNC-FORM-SUBMIT',
        ]);
        $this->withSession(['locale' => 'id'])->get('/kontak')
            ->assertOk()
            ->assertDontSee('Formulir ini membuka aplikasi email');

        $this->putSection('contact.location', [
            'status' => 'published', 'eyebrow' => 'SYNC-LOC-EB', 'title' => 'SYNC-LOC-TITLE',
            'description' => 'SYNC-LOC-DESC', 'latitude' => '-6.2', 'longitude' => '106.8',
            'maps_url' => 'https://maps.google.com/?q=sync-location', 'map_image_alt' => 'SYNC-LOCATION-MAP-ALT',
        ]);
        $this->assertSees('/kontak', [
            'SYNC-LOC-EB', 'SYNC-LOC-TITLE', 'SYNC-LOC-DESC', 'title="SYNC-LOCATION-MAP-ALT"', 'q=-6.2%2C106.8',
        ]);
        $this->assertSees('/', [
            'title="SYNC-LOCATION-MAP-ALT"', 'href="https://maps.google.com/?q=sync-location"',
        ]);

        $this->putSection('contact.info', [
            'status' => 'published', 'address' => 'SYNC-INFO-ADDRESS', 'phone_label' => 'SYNC-INFO-PHONE 021-555-0100',
            'email_label' => 'sync-info@example.com', 'whatsapp_label' => 'SYNC-INFO-WA',
            'whatsapp_url' => 'https://wa.me/628111',
        ]);
        $this->assertSees('/kontak', [
            'SYNC-INFO-ADDRESS', 'SYNC-INFO-PHONE', 'sync-info@example.com', 'SYNC-INFO-WA',
            'href="https://wa.me/628111"',
        ]);
        $this->assertSees('/', ['SYNC-INFO-ADDRESS', 'SYNC-INFO-PHONE', 'sync-info@example.com', 'SYNC-INFO-WA']);

        $this->putSection('home.cta', [
            'status' => 'published', 'heading_line_1' => 'SYNC-CTA-1', 'heading_line_2' => 'SYNC-CTA-2',
            'heading_line_3' => 'SYNC-CTA-3', 'whatsapp_label' => 'SYNC-CTA-WA', 'whatsapp_url' => 'https://wa.me/628222',
            'contact_label' => 'SYNC-CTA-CONTACT', 'contact_url' => '/kontak',
        ]);
        $this->assertSees('/', ['SYNC-CTA-1', 'SYNC-CTA-2', 'SYNC-CTA-3', 'SYNC-CTA-WA', 'SYNC-CTA-CONTACT', 'https://wa.me/628222']);
        $this->putSection('home.cta', ['status' => 'draft', 'heading_line_1' => 'SYNC-CTA-1']);
        $this->withSession(['locale' => 'id'])->get('/')->assertDontSee('SYNC-CTA-1');

        $this->putSection('contact.social', [
            'status' => 'published', 'tagline' => 'SYNC-SOCIAL-TAGLINE', 'member_text' => 'SYNC-SOCIAL-MEMBER',
            'copyright_text' => 'SYNC-SOCIAL-COPY', 'privacy_label' => 'SYNC-SOCIAL-PRIVACY',
            'privacy_url' => 'https://example.com/privacy', 'iss_logo_alt' => 'SYNC-ISS-ALT', 'group_logo_alt' => 'SYNC-GROUP-ALT',
            'instagram_url' => 'https://instagram.com/sync', 'facebook_url' => 'https://facebook.com/sync',
            'quick_1_label' => 'SYNC-QUICK-1', 'quick_1_url' => '/sync-quick', 'quick_6_label' => 'SYNC-QUICK-6',
            'product_1_label' => 'SYNC-PRODUCT-LINK-1', 'product_7_label' => 'SYNC-PRODUCT-LINK-7',
        ]);
        $this->assertSees('/', [
            'SYNC-SOCIAL-TAGLINE', 'SYNC-SOCIAL-MEMBER', 'SYNC-SOCIAL-COPY', 'SYNC-SOCIAL-PRIVACY',
            'https://example.com/privacy', 'SYNC-ISS-ALT', 'SYNC-GROUP-ALT', 'https://instagram.com/sync',
            'https://facebook.com/sync', 'SYNC-QUICK-1', 'SYNC-QUICK-6', 'SYNC-PRODUCT-LINK-1', 'SYNC-PRODUCT-LINK-7',
            'href="https://maps.google.com/?q=sync-location"',
        ]);

        $this->putSection('contact.social', ['status' => 'draft', 'tagline' => 'SYNC-SOCIAL-TAGLINE']);
        $this->withSession(['locale' => 'id'])->get('/')
            ->assertOk()
            ->assertDontSee('SYNC-SOCIAL-TAGLINE')
            ->assertDontSee('id="site-footer"', false);
    }

    public function test_reused_product_slug_releases_stale_config_slug_claim(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/konten/products/1', [
            'item' => [
                'name' => 'MK-HD2',
                'slug' => 'mk-hd2-baru',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD2',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $catalog = collect(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id')));
        $renamed = $catalog->firstWhere('id', 1);
        $this->assertSame('mk-hd2', $renamed['config_slug'] ?? null);
        $this->assertSees('/produk/mk-hd2-baru', ['MK-HD2', 'Layar sentuh berwarna']);

        $this->actingAs($admin)->post('/admin/konten/products', [
            'item' => [
                'name' => 'Produk Baru MK-HD2',
                'slug' => 'mk-hd2',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk baru',
                'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('new-product.jpg'),
        ])->assertSessionHasNoErrors();

        $catalog = collect(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', 'id')));
        $renamed = $catalog->firstWhere('id', 1);
        $newProduct = $catalog->firstWhere('slug', 'mk-hd2');
        $this->assertNotNull($newProduct);
        $this->assertArrayNotHasKey('config_slug', $renamed);

        $configSlugs = $catalog->pluck('config_slug')->filter()->values()->all();
        $this->assertSame(array_values(array_unique($configSlugs)), $configSlugs);

        $records = CmsSection::productDetailRecords(
            CmsSection::contentFor('products.detail', 'id'),
            CmsSection::contentFor('products.catalog', 'id'),
            CmsSection::contentFor('products.categories', 'id'),
        );
        $this->assertSame('both', $records['mk-hd2']['source'] ?? null);
        $this->assertSame('catalog', $records['mk-hd2-baru']['source'] ?? null);
        $this->assertSees('/produk/mk-hd2', ['Produk Baru MK-HD2', 'Layar sentuh berwarna']);
        $this->assertSees('/produk/mk-hd2-baru', ['MK-HD2']);
    }

    public function test_deleted_product_with_config_slug_does_not_resurrect_config_fallback(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/admin/konten/products/1')->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])->get('/produk/mk-hd2')->assertNotFound();
        $this->withSession(['locale' => 'en'])->get('/produk/mk-hd2')->assertNotFound();

        $catalogData = CmsSection::contentFor('products.catalog', 'id');
        $this->assertContains('mk-hd2', $catalogData['hidden_config_slugs'] ?? []);

        $this->actingAs($admin)->post('/admin/konten/products', [
            'item' => [
                'name' => 'MK-HD2 Reborn',
                'slug' => 'mk-hd2',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk reborn',
                'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('reborn.jpg'),
        ])->assertSessionHasNoErrors();

        $this->assertSees('/produk/mk-hd2', ['MK-HD2 Reborn']);
    }

    public function test_deleted_publication_with_config_slug_does_not_resurrect_config_fallback(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->delete('/admin/konten/publications/1')->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])->get('/berita/perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo')->assertNotFound();
        $this->withSession(['locale' => 'en'])->get('/berita/perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo')->assertNotFound();
        $this->assertSees('/berita/interskala-hadir-di-jnhc-2026-shangri-la-jakarta', ['Interskala Hadir di JNHC 2026']);

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita',
                'title' => 'Publikasi Config Pengganti',
                'slug' => 'perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'excerpt' => 'Ringkasan',
                'body' => 'Isi publikasi',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->assertSees('/berita/perkuat-layanan-kesehatan-bersama-rsjpd-oputa-yi-koo', ['Publikasi Config Pengganti']);
    }

    public function test_english_locale_product_slug_change_syncs_both_locales(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->put('/admin/konten/products/1', [
            'item' => [
                'name' => 'MK-HD2',
                'slug' => 'mk-hd2',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD2',
                'status' => 'published',
                'type' => 'Hemodialysis',
                'specs' => 'SPEC-LAMA',
                'about' => 'ABOUT-LAMA',
                'related_products' => 'mk-hd1, typhoid-igg-igm',
            ],
        ])->assertSessionHasNoErrors();

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->put('/admin/konten/products/1', [
            'item' => [
                'name' => 'MK-HD2',
                'slug' => 'mk-hd2-en-baru',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD2',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        foreach (['id', 'en'] as $locale) {
            $catalog = collect(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', $locale)));
            $this->assertSame('mk-hd2-en-baru', $catalog->firstWhere('id', 1)['slug'] ?? null);
            $this->assertNotContains('mk-hd2', $catalog->pluck('slug')->all());

            $comparison = collect(CmsSection::comparisonItems(CmsSection::contentFor('products.comparison', $locale)));
            $comparisonItem = $comparison->firstWhere('slug', 'mk-hd2-en-baru');
            $this->assertNotNull($comparisonItem);
            $this->assertSame('/produk/mk-hd2-en-baru', $comparisonItem['url'] ?? null);

            $detail = CmsSection::contentFor('products.detail', $locale);
            $override = collect(CmsSection::productDetailOverrides($detail))->get('mk-hd2-en-baru');
            $this->assertNotNull($override);
            $this->assertSame(['SPEC-LAMA'], $override['specs']);
            $this->assertSame('mk-hd1, typhoid-igg-igm', $override['related_products']);
        }

        $this->assertSees('/produk/mk-hd2-en-baru', ['MK-HD2', 'SPEC-LAMA']);
        $this->withSession(['locale' => 'en'])->get('/produk/mk-hd2-en-baru')->assertOk()->assertSee('MK-HD2', false);
        $this->withSession(['locale' => 'id'])->get('/produk/mk-hd2')->assertNotFound();
        $this->withSession(['locale' => 'en'])->get('/produk/mk-hd2')->assertNotFound();

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->put('/admin/konten/products/2', [
            'item' => [
                'name' => 'MK-HD1',
                'slug' => 'mk-hd2-en-baru',
                'category' => 'hemodialisa',
                'brand' => 'MK Cells',
                'description' => 'Deskripsi produk MK-HD1',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.slug');
    }

    public function test_english_locale_category_slug_change_cascades_to_both_catalogs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->put('/admin/konten/product-categories/1', [
            'item' => [
                'name' => 'Rapid Test',
                'slug' => 'rapid-en-baru',
                'description' => 'Rapid Test',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        foreach (['id', 'en'] as $locale) {
            $categories = collect(CmsSection::productCategories(CmsSection::contentFor('products.categories', $locale)));
            $this->assertSame('rapid-en-baru', $categories->firstWhere('id', 1)['slug'] ?? null);

            $catalog = collect(CmsSection::catalogProducts(CmsSection::contentFor('products.catalog', $locale)));
            $this->assertGreaterThanOrEqual(3, $catalog->where('category', 'rapid-en-baru')->count());
            $this->assertSame(0, $catalog->where('category', 'rapid')->count());
        }

        $this->withSession(['locale' => 'id'])->get('/produk')
            ->assertOk()
            ->assertSee('data-product-filter="rapid-en-baru"', false)
            ->assertDontSee('data-product-filter="rapid"', false);
        $this->withSession(['locale' => 'en'])->get('/produk')
            ->assertOk()
            ->assertSee('data-product-filter="rapid-en-baru"', false)
            ->assertDontSee('data-product-filter="rapid"', false);

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->put('/admin/konten/product-categories/2', [
            'item' => [
                'name' => 'Hemodialisa',
                'slug' => 'rapid-en-baru',
                'description' => 'Hemodialisa',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.slug');
    }

    public function test_english_locale_publication_slug_change_updates_highlights_and_both_locales(): void
    {
        $admin = User::factory()->admin()->create();

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita',
                'title' => 'Publikasi English',
                'slug' => 'publikasi-en-lama',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'excerpt' => 'Ringkasan',
                'body' => 'Isi publikasi',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $publicationId = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))
            ->firstWhere('slug', 'publikasi-en-lama')['id'] ?? null;
        $this->assertNotNull($publicationId);

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->put('/admin/konten/news.highlights', [
            'fields' => $this->payload('news.highlights', [
                'status' => 'published',
                'title' => 'Sorotan',
                'featured_title' => 'Judul Sorotan',
                'highlight_1_slug' => 'publikasi-en-lama',
                'highlight_2_slug' => '',
            ]),
        ])->assertSessionHasNoErrors();

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->put("/admin/konten/publications/{$publicationId}", [
            'item' => [
                'type' => 'berita',
                'title' => 'Publikasi English Baru',
                'slug' => 'publikasi-en-baru',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'excerpt' => 'Ringkasan',
                'body' => 'Isi publikasi',
                'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        foreach (['id', 'en'] as $locale) {
            $this->assertSame('publikasi-en-baru', CmsSection::contentFor('news.highlights', $locale)['highlight_1_slug'] ?? null);

            $slugs = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', $locale)))->pluck('slug')->all();
            $this->assertContains('publikasi-en-baru', $slugs);
            $this->assertNotContains('publikasi-en-lama', $slugs);
        }

        $this->withSession(['locale' => 'id'])->get('/berita/publikasi-en-lama')->assertNotFound();
        $this->withSession(['locale' => 'en'])->get('/berita/publikasi-en-lama')->assertNotFound();
        $this->withSession(['locale' => 'id'])->get('/berita/publikasi-en-baru')->assertOk();
        $this->withSession(['locale' => 'en'])->get('/berita/publikasi-en-baru')->assertOk()->assertSee('Publikasi English Baru');

        $this->withSession(['cms_content_locale' => 'en'])->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita',
                'title' => 'Duplikat',
                'slug' => 'publikasi-en-baru',
                'tag' => 'Berita',
                'date' => '18 Desember 2026',
                'status' => 'published',
            ],
        ])->assertSessionHasErrors('item.slug');
    }
}
