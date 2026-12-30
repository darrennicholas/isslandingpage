<?php

namespace Tests\Feature;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminContentTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_the_content_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.hero')
            ->assertOk()
            ->assertSee('Hero / Banner');
    }

    public function test_admin_can_view_the_stats_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.stats')
            ->assertOk()
            ->assertSee('Pratinjau Pencapaian');
    }

    public function test_admin_can_view_the_categories_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.categories')
            ->assertOk()
            ->assertSee('Daftar Kategori Produk');
    }

    public function test_admin_can_update_a_category_and_sync_to_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.categories/1', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Kategori Uji',
                    'title' => 'Judul Kategori Uji',
                    'subtitle' => 'Subjudul kategori uji',
                    'link_label' => 'Buka Kategori',
                    'link_url' => '/produk',
                ],
                'card' => [
                    'title' => 'Kartu Satu',
                    'description' => 'Deskripsi kartu satu',
                    'status' => 'published',
                ],
            ])
            ->assertRedirect('/admin/konten/home.categories');

        $this->get('/')
            ->assertOk()
            ->assertSee('Judul Kategori Uji')
            ->assertSee('Kartu Satu')
            ->assertSee('Buka Kategori');
    }

    public function test_draft_category_is_hidden_on_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.categories/1', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Merek & Kategori',
                    'title' => 'Kategori Alat Kesehatan Kami',
                    'subtitle' => 'Satu pintu untuk kebutuhan diagnostik dan perawatan pasien',
                    'link_label' => 'Lihat Produk',
                    'link_url' => '/produk',
                ],
                'card' => [
                    'title' => 'Kartu Draft Uji',
                    'description' => 'Deskripsi',
                    'status' => 'draft',
                ],
            ])
            ->assertRedirect('/admin/konten/home.categories');

        $this->get('/')->assertOk()->assertDontSee('Kartu Draft Uji');
    }

    public function test_admin_can_upload_a_category_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.categories/1', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Merek & Kategori',
                    'title' => 'Kategori Alat Kesehatan Kami',
                    'subtitle' => 'Satu pintu untuk kebutuhan diagnostik dan perawatan pasien',
                    'link_label' => 'Lihat Produk',
                    'link_url' => '/produk',
                ],
                'card' => [
                    'title' => 'Kartu Gambar',
                    'description' => 'Deskripsi',
                    'status' => 'published',
                ],
                'card_image' => UploadedFile::fake()->image('kategori.jpg'),
            ])
            ->assertRedirect('/admin/konten/home.categories');

        $card = collect(CmsSection::categoryCards(CmsSection::content('home.categories')))->firstWhere('id', 1);

        $this->assertNotEmpty($card['image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $card['image']));
        $this->get('/')->assertOk()->assertSee($card['image']);
    }

    public function test_admin_can_view_the_news_list_as_publication_dropdown_cards(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.news')
            ->assertOk()
            ->assertSee('Pilih Berita Terbaru')
            ->assertSee('Tambah Berita')
            ->assertSee('news-row-template', false)
            ->assertSee('data-news-select', false)
            ->assertDontSee('<table', false);
    }

    public function test_admin_can_select_publication_for_homepage_news(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita', 'tag' => 'Kolaborasi', 'title' => 'Berita Uji Coba', 'slug' => 'berita-uji-coba',
                'subtitle' => 'Subjudul', 'excerpt' => 'Ringkasan', 'date' => '19 Juni 2026',
                'body' => 'Isi berita', 'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put('/admin/konten/home.news', [
                'fields' => [
                    'status' => 'published',
                    'title' => 'Berita Terbaru',
                    'link_label' => 'Semua Berita',
                    'link_url' => '/berita',
                ],
                'publication_slugs' => ['berita-uji-coba'],
            ])
            ->assertRedirect('/admin/konten/home.news')
            ->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Uji Coba')
            ->assertSee('Kolaborasi');
    }

    public function test_draft_publication_is_hidden_from_homepage_news(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita', 'tag' => 'Kolaborasi', 'title' => 'Berita Draft Uji', 'slug' => 'berita-draft-uji',
                'date' => '19 Juni 2026', 'body' => 'Isi', 'status' => 'published',
            ],
        ])->assertSessionHasNoErrors();

        $this->actingAs($admin)->put('/admin/konten/home.news', [
            'fields' => [
                'status' => 'published',
                'title' => 'Berita Terbaru',
                'link_label' => 'Semua Berita',
                'link_url' => '/berita',
            ],
            'publication_slugs' => ['berita-draft-uji'],
        ])->assertSessionHasNoErrors();

        $publication = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))
            ->firstWhere('slug', 'berita-draft-uji');
        $this->assertNotNull($publication);

        $this->actingAs($admin)->put("/admin/konten/publications/{$publication['id']}", [
            'item' => [
                'type' => 'berita', 'tag' => 'Kolaborasi', 'title' => 'Berita Draft Uji', 'slug' => 'berita-draft-uji',
                'date' => '19 Juni 2026', 'body' => 'Isi', 'status' => 'draft',
            ],
        ])->assertSessionHasNoErrors();

        $this->get('/')->assertOk()->assertDontSee('Berita Draft Uji');
    }

    public function test_homepage_news_uses_publication_cover_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/konten/publications', [
            'item' => [
                'type' => 'berita', 'tag' => 'Kolaborasi', 'title' => 'Berita Gambar', 'slug' => 'berita-gambar',
                'date' => '19 Juni 2026', 'image_alt' => 'Alt Berita Gambar', 'body' => 'Isi', 'status' => 'published',
            ],
            'item_image' => UploadedFile::fake()->image('berita.jpg'),
        ])->assertSessionHasNoErrors();

        $publication = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))
            ->firstWhere('slug', 'berita-gambar');
        $this->assertNotNull($publication);
        $this->assertNotEmpty($publication['image']);

        $this->actingAs($admin)->put('/admin/konten/home.news', [
            'fields' => [
                'status' => 'published',
                'title' => 'Berita Terbaru',
                'link_label' => 'Semua Berita',
                'link_url' => '/berita',
            ],
            'publication_slugs' => ['berita-gambar'],
        ])->assertSessionHasNoErrors();

        Storage::disk('public')->assertExists(str_replace('storage/', '', $publication['image']));
        $this->get('/')->assertOk()->assertSee($publication['image'])->assertSee('alt="Alt Berita Gambar"', false);
    }

    public function test_news_highlights_can_add_more_than_two_items_from_publications(): void
    {
        $admin = User::factory()->admin()->create();
        $slugs = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))
            ->where('status', 'published')
            ->pluck('slug')
            ->values();
        $this->assertGreaterThanOrEqual(3, $slugs->count());

        $this->actingAs($admin)
            ->get('/admin/konten/news.highlights')
            ->assertOk()
            ->assertSee('Tambah Sorotan')
            ->assertSee('highlight-row-template', false)
            ->assertSee('data-highlight-add', false)
            ->assertDontSee('<table', false);

        $this->actingAs($admin)
            ->put('/admin/konten/news.highlights', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Dalam Sorotan',
                    'title' => 'Sorotan terbaru',
                    'description' => 'Deskripsi sorotan',
                    'link_label' => 'Lihat semua publikasi',
                    'featured_meta' => 'Sorotan Utama',
                    'featured_title' => 'Judul Sorotan Utama',
                    'featured_description' => 'Deskripsi sorotan utama',
                ],
                'highlight_slugs' => $slugs->take(3)->all(),
            ])
            ->assertSessionHasNoErrors();

        $this->assertCount(3, CmsSection::highlightSlugs(CmsSection::contentFor('news.highlights', 'id')));

        foreach ($slugs->take(3) as $slug) {
            $publication = collect(CmsSection::publicationItems(CmsSection::contentFor('news.publications', 'id')))->firstWhere('slug', $slug);
            $this->get('/berita')->assertOk()->assertSee($publication['title']);
        }
    }

    public function test_admin_can_view_the_cta_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.cta')
            ->assertOk()
            ->assertSee('Pratinjau Live CTA');
    }

    public function test_cta_editor_has_single_headline_and_merges_legacy_lines(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.cta')
            ->assertOk()
            ->assertSee('Judul Bagian / Headline')
            ->assertSee('fields[headline]', false)
            ->assertDontSee('fields[heading_line_1]', false)
            ->assertDontSee('fields[heading_line_2]', false)
            ->assertDontSee('fields[heading_line_3]', false)
            ->assertDontSee('Judul Baris 2')
            ->assertDontSee('Judul Baris 3');

        CmsSection::query()->updateOrCreate(
            ['key' => 'home.cta'],
            ['data' => [
                'status' => 'published',
                'heading_line_1' => 'Legacy Satu',
                'heading_line_2' => 'Legacy Dua',
                'heading_line_3' => 'Legacy Tiga',
                'whatsapp_label' => 'WhatsApp',
                'whatsapp_url' => 'https://wa.me/6281113910912',
                'contact_label' => 'Kontak',
                'contact_url' => '/kontak',
            ]],
        );

        $this->assertSame(
            'Legacy Satu Legacy Dua Legacy Tiga',
            CmsSection::contentFor('home.cta', 'id')['headline'],
        );
        $this->assertArrayNotHasKey('heading_line_1', CmsSection::contentFor('home.cta', 'id'));
        $this->withSession(['locale' => 'id'])->get('/')->assertOk()->assertSee('Legacy Satu Legacy Dua Legacy Tiga');
        $this->actingAs($admin)
            ->get('/admin/konten/home.cta')
            ->assertOk()
            ->assertSee('Legacy Satu Legacy Dua Legacy Tiga');
    }

    public function test_cta_content_syncs_to_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.cta', [
                'fields' => [
                    'status' => 'published',
                    'headline' => 'CTA Uji Coba Untuk Fasilitas Anda',
                    'whatsapp_label' => 'WhatsApp Uji',
                    'whatsapp_url' => 'https://wa.me/6281113910912',
                    'contact_label' => 'Kontak Uji',
                    'contact_url' => '#kontak',
                ],
            ])
            ->assertRedirect('/admin/konten/home.cta');

        $this->get('/')
            ->assertOk()
            ->assertSee('CTA Uji Coba')
            ->assertSee('WhatsApp Uji')
            ->assertSee('Kontak Uji');
    }

    public function test_draft_cta_is_hidden_on_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.cta', [
                'fields' => [
                    'status' => 'draft',
                    'headline' => 'CTA Draft Uji Tidak Tampil Di Beranda',
                    'whatsapp_label' => 'WhatsApp',
                    'whatsapp_url' => 'https://wa.me/6281113910912',
                    'contact_label' => 'Kontak',
                    'contact_url' => '#kontak',
                ],
            ])
            ->assertRedirect('/admin/konten/home.cta');

        $this->get('/')->assertOk()->assertDontSee('CTA Draft Uji');
    }

    public function test_admin_can_view_the_about_company_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/about.company')
            ->assertOk()
            ->assertSee('Pratinjau Hero');
    }

    public function test_admin_can_view_the_about_profile_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/about.profile')
            ->assertOk()
            ->assertSee('Pratinjau Profil Perusahaan');
    }

    public function test_about_company_syncs_to_about_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.profile', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Profil Uji',
                    'title' => 'Tentang Perusahaan Uji',
                    'paragraph_1' => 'Paragraf pertama uji.',
                    'paragraph_2' => 'Paragraf kedua uji.',
                    'image_alt' => 'Foto kantor uji',
                ],
            ])
            ->assertRedirect('/admin/konten/about.profile');

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Tentang Perusahaan Uji')
            ->assertSee('Paragraf pertama uji.');
    }

    public function test_draft_about_company_is_hidden(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.profile', [
                'fields' => [
                    'status' => 'draft',
                    'eyebrow' => 'Profil Draft',
                    'title' => 'Profil Draft Uji',
                    'paragraph_1' => 'Tidak tampil.',
                    'paragraph_2' => '',
                    'image_alt' => '',
                ],
            ])
            ->assertRedirect('/admin/konten/about.profile');

        $this->get('/tentang-kami')->assertOk()->assertDontSee('Profil Draft Uji');
    }

    public function test_admin_can_upload_an_about_company_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.profile', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Profil Perusahaan',
                    'title' => 'Tentang Perusahaan',
                    'paragraph_1' => 'Paragraf pertama.',
                    'paragraph_2' => 'Paragraf kedua.',
                    'image_alt' => 'Foto kantor',
                ],
                'images' => [
                    'image' => UploadedFile::fake()->image('kantor.jpg'),
                ],
            ])
            ->assertRedirect('/admin/konten/about.profile');

        $section = CmsSection::content('about.profile');

        $this->assertNotEmpty($section['image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $section['image']));
        $this->get('/tentang-kami')->assertOk()->assertSee($section['image']);
    }

    public function test_about_company_hero_syncs_to_about_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.company', [
                'fields' => [
                    'status' => 'published',
                    'hero_title' => 'Hero Tentang Uji',
                    'hero_breadcrumb' => 'Tentang Uji',
                    'hero_image_alt' => 'Foto hero uji',
                    'eyebrow' => 'Profil Perusahaan',
                    'title' => 'Tentang Perusahaan',
                    'paragraph_1' => 'Paragraf pertama.',
                    'paragraph_2' => 'Paragraf kedua.',
                    'image_alt' => 'Foto kantor',
                ],
            ])
            ->assertRedirect('/admin/konten/about.company');

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Hero Tentang Uji')
            ->assertSee('Tentang Uji');
    }

    public function test_admin_can_upload_about_hero_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.company', [
                'fields' => [
                    'status' => 'published',
                    'hero_title' => 'Tentang Kami',
                    'hero_breadcrumb' => 'Tentang Kami',
                    'hero_image_alt' => 'Foto hero',
                    'eyebrow' => 'Profil Perusahaan',
                    'title' => 'Tentang Perusahaan',
                    'paragraph_1' => 'Paragraf pertama.',
                    'paragraph_2' => 'Paragraf kedua.',
                    'image_alt' => 'Foto kantor',
                ],
                'images' => [
                    'hero_image' => UploadedFile::fake()->image('hero.jpg'),
                ],
            ])
            ->assertRedirect('/admin/konten/about.company');

        $section = CmsSection::content('about.company');

        $this->assertNotEmpty($section['hero_image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $section['hero_image']));
        $this->get('/tentang-kami')->assertOk()->assertSee($section['hero_image']);
    }

    public function test_admin_can_view_the_milestones_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/about.milestones')
            ->assertOk()
            ->assertSee('Pratinjau Tonggak Sejarah');
    }

    public function test_milestones_sync_to_about_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.milestones', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Tonggak Uji',
                    'milestone_1_year' => '2024',
                    'milestone_1_text' => 'Tonggak pertama uji',
                    'milestone_2_year' => '2025',
                    'milestone_2_text' => 'Tonggak kedua uji',
                    'milestone_3_year' => '2026',
                    'milestone_3_text' => 'Tonggak ketiga uji',
                    'milestone_4_year' => '2027',
                    'milestone_4_text' => 'Tonggak keempat uji',
                ],
            ])
            ->assertRedirect('/admin/konten/about.milestones');

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Tonggak pertama uji')
            ->assertSee('2024');
    }

    public function test_milestones_editor_has_deactivate_button_and_right_preview(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/about.milestones')
            ->assertOk()
            ->assertSee('Nonaktifkan')
            ->assertSee('data-cms-deactivate', false)
            ->assertSee('milestone-deactivate-form', false)
            ->assertSee('return confirm(', false)
            ->assertSee('admin/konten/about.milestones/deactivate', false)
            ->assertSee('Pratinjau Halaman')
            ->assertDontSee('border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#5F7068]', false);
    }

    public function test_milestones_can_be_deactivated_and_hidden_from_landing(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.milestones', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Tonggak Aktif',
                    'milestone_1_year' => '2024',
                    'milestone_1_text' => 'Tonggak Nonaktif Uji',
                    'milestone_2_year' => '',
                    'milestone_2_text' => '',
                    'milestone_3_year' => '',
                    'milestone_3_text' => '',
                    'milestone_4_year' => '',
                    'milestone_4_text' => '',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/tentang-kami')->assertOk()->assertSee('Tonggak Nonaktif Uji');

        $this->actingAs($admin)
            ->post('/admin/konten/about.milestones/deactivate')
            ->assertRedirect('/admin/konten/about.milestones')
            ->assertSessionHas('status');

        $this->assertSame('inactive', CmsSection::contentFor('about.milestones', 'id')['status']);
        $this->assertSame('inactive', CmsSection::contentFor('about.milestones', 'en')['status']);

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertDontSee('Tonggak Nonaktif Uji')
            ->assertDontSee('id="milestones-title"', false);

        $this->actingAs($admin)
            ->get('/admin/konten/about.milestones')
            ->assertOk()
            ->assertSee('Nonaktif')
            ->assertSee('Aktifkan Kembali')
            ->assertSee('data-cms-activate', false)
            ->assertSee('milestone-activate-form', false);

        $this->actingAs($admin)
            ->post('/admin/konten/about.milestones/activate')
            ->assertRedirect('/admin/konten/about.milestones')
            ->assertSessionHas('status');

        $this->assertSame('published', CmsSection::contentFor('about.milestones', 'id')['status']);
        $this->assertSame('published', CmsSection::contentFor('about.milestones', 'en')['status']);
        $this->get('/tentang-kami')->assertOk()->assertSee('Tonggak Nonaktif Uji');

        $this->actingAs($admin)
            ->get('/admin/konten/about.milestones')
            ->assertOk()
            ->assertSee('Nonaktifkan')
            ->assertSee('data-cms-deactivate', false);
    }

    public function test_draft_milestones_are_hidden(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.milestones', [
                'fields' => [
                    'status' => 'draft',
                    'eyebrow' => 'Tonggak Draft',
                    'milestone_1_year' => '2024',
                    'milestone_1_text' => 'Tonggak Draft Uji',
                    'milestone_2_year' => '',
                    'milestone_2_text' => '',
                    'milestone_3_year' => '',
                    'milestone_3_text' => '',
                    'milestone_4_year' => '',
                    'milestone_4_text' => '',
                ],
            ])
            ->assertRedirect('/admin/konten/about.milestones');

        $this->get('/tentang-kami')->assertOk()->assertDontSee('Tonggak Draft Uji');
    }

    public function test_admin_can_view_the_mkcells_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/about.mkcells')
            ->assertOk()
            ->assertSee('Pratinjau Profil Produk');
    }

    public function test_mkcells_syncs_to_about_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.mkcells', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Profil Produk Uji',
                    'title' => 'Tentang MKCELLS Uji',
                    'paragraph_1' => 'Paragraf produk pertama uji.',
                    'paragraph_2' => 'Paragraf produk kedua uji.',
                    'paragraph_3' => 'Paragraf produk ketiga uji.',
                    'logo_alt' => 'Logo MKCELLS uji',
                ],
            ])
            ->assertRedirect('/admin/konten/about.mkcells');

        $this->get('/tentang-kami')
            ->assertOk()
            ->assertSee('Tentang MKCELLS Uji')
            ->assertSee('Paragraf produk pertama uji.');
    }

    public function test_draft_mkcells_are_hidden(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.mkcells', [
                'fields' => [
                    'status' => 'draft',
                    'eyebrow' => 'Profil Produk',
                    'title' => 'MKCELLS Draft Uji',
                    'paragraph_1' => 'Tidak tampil.',
                    'paragraph_2' => '',
                    'paragraph_3' => '',
                    'logo_alt' => '',
                ],
            ])
            ->assertRedirect('/admin/konten/about.mkcells');

        $this->get('/tentang-kami')->assertOk()->assertDontSee('MKCELLS Draft Uji');
    }

    public function test_admin_can_upload_a_mkcells_logo(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/about.mkcells', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Profil Produk',
                    'title' => 'Tentang MKCELLS',
                    'paragraph_1' => 'Paragraf pertama.',
                    'paragraph_2' => 'Paragraf kedua.',
                    'paragraph_3' => 'Paragraf ketiga.',
                    'logo_alt' => 'Logo MKCELLS',
                ],
                'images' => [
                    'logo_image' => UploadedFile::fake()->image('mkcells.png'),
                ],
            ])
            ->assertRedirect('/admin/konten/about.mkcells');

        $section = CmsSection::content('about.mkcells');

        $this->assertNotEmpty($section['logo_image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $section['logo_image']));
        $this->get('/tentang-kami')->assertOk()->assertSee($section['logo_image']);
    }

    public function test_admin_can_view_the_products_hero_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/products.hero')
            ->assertOk()
            ->assertSee('Pratinjau Hero');
    }

    public function test_products_hero_syncs_to_products_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.hero', [
                'fields' => [
                    'status' => 'published',
                    'hero_title' => 'Produk Uji Hero',
                    'hero_breadcrumb' => 'Produk Uji',
                    'hero_image_alt' => 'Foto produk uji',
                ],
            ])
            ->assertRedirect('/admin/konten/products.hero');

        $this->get('/produk')
            ->assertOk()
            ->assertSee('Produk Uji Hero')
            ->assertSee('Produk Uji');
    }

    public function test_draft_products_hero_is_hidden(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.hero', [
                'fields' => [
                    'status' => 'draft',
                    'hero_title' => 'Produk Draft Uji',
                    'hero_breadcrumb' => 'Produk Draft',
                    'hero_image_alt' => '',
                ],
            ])
            ->assertRedirect('/admin/konten/products.hero');

        $this->get('/produk')->assertOk()->assertDontSee('Produk Draft Uji');
    }

    public function test_admin_can_upload_a_products_hero_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.hero', [
                'fields' => [
                    'status' => 'published',
                    'hero_title' => 'Produk Kami',
                    'hero_breadcrumb' => 'Produk',
                    'hero_image_alt' => 'Foto produk',
                ],
                'images' => [
                    'hero_image' => UploadedFile::fake()->image('produk.jpg'),
                ],
            ])
            ->assertRedirect('/admin/konten/products.hero');

        $section = CmsSection::content('products.hero');

        $this->assertNotEmpty($section['hero_image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $section['hero_image']));
        $this->get('/produk')->assertOk()->assertSee($section['hero_image']);
    }

    public function test_admin_can_view_the_products_portfolio_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/products.portfolio')
            ->assertOk()
            ->assertSee('Pratinjau Portofolio');
    }

    public function test_products_portfolio_syncs_to_products_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.portfolio', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Portofolio Uji',
                    'title' => 'Judul Portofolio Uji',
                    'description' => 'Deskripsi portofolio uji.',
                    'note' => 'Penutup portofolio uji.',
                    'panel_title' => 'Panel Portofolio Uji',
                    'panel_text' => 'Teks panel portofolio uji.',
                    'panel_icon_alt' => 'Ikon portofolio uji',
                ],
            ])
            ->assertRedirect('/admin/konten/products.portfolio');

        $this->get('/produk')
            ->assertOk()
            ->assertSee('Judul Portofolio Uji')
            ->assertSee('Panel Portofolio Uji');
    }

    public function test_draft_products_portfolio_is_hidden(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.portfolio', [
                'fields' => [
                    'status' => 'draft',
                    'eyebrow' => 'Portofolio Draft',
                    'title' => 'Portofolio Draft Uji',
                    'description' => 'Tidak tampil.',
                    'note' => '',
                    'panel_title' => 'Panel Draft',
                    'panel_text' => '',
                    'panel_icon_alt' => '',
                ],
            ])
            ->assertRedirect('/admin/konten/products.portfolio');

        $this->get('/produk')->assertOk()->assertDontSee('Portofolio Draft Uji');
    }

    public function test_admin_can_upload_a_products_portfolio_icon(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.portfolio', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Portfolio Produk',
                    'title' => 'Solusi yang tepat untuk setiap kebutuhan layanan kesehatan',
                    'description' => 'Deskripsi portofolio.',
                    'note' => 'Catatan portofolio.',
                    'panel_title' => 'Satu mitra, beragam solusi',
                    'panel_text' => 'Teks panel portofolio.',
                    'panel_icon_alt' => 'Ikon panel',
                ],
                'images' => [
                    'panel_icon' => UploadedFile::fake()->image('panel-icon.png'),
                ],
            ])
            ->assertRedirect('/admin/konten/products.portfolio');

        $section = CmsSection::content('products.portfolio');

        $this->assertNotEmpty($section['panel_icon']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $section['panel_icon']));
        $this->get('/produk')->assertOk()->assertSee($section['panel_icon']);
    }

    public function test_stats_content_syncs_to_the_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.stats', [
                'fields' => [
                    'status' => 'published',
                    'stat_1_value' => '99',
                    'stat_1_suffix' => '+',
                    'stat_1_label' => 'provinsi uji',
                    'stat_2_value' => '500',
                    'stat_2_suffix' => '+',
                    'stat_2_label' => 'mitra uji',
                    'stat_3_value' => '12',
                    'stat_3_suffix' => '',
                    'stat_3_label' => 'tahun uji',
                    'stat_4_value' => '8',
                    'stat_4_suffix' => '',
                    'stat_4_label' => 'lini uji',
                ],
            ])
            ->assertRedirect('/admin/konten/home.stats');

        $this->get('/')
            ->assertOk()
            ->assertSee('99+')
            ->assertSee('provinsi uji')
            ->assertSee('mitra uji');
    }

    public function test_admin_can_update_a_content_section(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.hero', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Test',
                    'headline' => "Solusi Baru\nKesehatan\nTerpercaya\nIndonesia",
                    'heading_line_1' => 'Solusi Baru',
                    'heading_line_2' => 'Kesehatan',
                    'heading_line_3' => 'Terpercaya',
                    'heading_line_4' => 'Indonesia',
                    'description' => 'Deskripsi',
                    'primary_label' => 'Produk',
                    'primary_url' => '/produk',
                    'secondary_label' => 'Kontak',
                    'secondary_url' => '#kontak',
                    'text_alignment' => 'left',
                    'slide_1_alt' => 'Alt 1',
                    'slide_1_position' => 'center',
                    'slide_2_alt' => 'Alt 2',
                    'slide_2_position' => 'center',
                    'slide_3_alt' => 'Alt 3',
                    'slide_3_position' => 'center',
                ],
            ])
            ->assertRedirect('/admin/konten/home.hero');

        $this->assertDatabaseHas('cms_sections', ['key' => 'home.hero']);
        $this->assertSame(
            "Solusi Baru\nKesehatan\nTerpercaya\nIndonesia",
            CmsSection::contentFor('home.hero', 'id')['headline'],
        );
    }

    public function test_admin_can_view_bundle_detail_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/products.bundles/detail')
            ->assertOk()
            ->assertSee('Detail Bundling Paket');

        $this->actingAs($admin)
            ->get('/admin/konten/products.bundles/1/detail')
            ->assertOk()
            ->assertSee('Bagian Atas Detail')
            ->assertSee('value="Hemodialisa"', false)
            ->assertSee('value="Ringkasan Paket"', false);
    }

    public function test_bundle_detail_fields_sync_to_public_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.bundles/1/detail', [
                'item' => [
                    'category' => 'Kategori Uji',
                    'badge' => 'Badge Uji',
                    'brand' => 'Merek Uji',
                    'overview_title' => 'Ringkasan Uji',
                    'overview_text' => 'Teks ringkasan uji.',
                    'features' => 'MK-HD2 | Spesifikasi uji',
                ],
            ])
            ->assertRedirect('/admin/konten/products.bundles/1/detail');

        $this->get('/bundling/1')
            ->assertOk()
            ->assertSee('Kategori Uji')
            ->assertSee('Badge Uji')
            ->assertSee('Merek Uji')
            ->assertSee('Ringkasan Uji')
            ->assertSee('Spesifikasi uji');
    }

    public function test_updating_bundle_card_keeps_detail_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/products.bundles/1/detail', [
                'item' => [
                    'category' => 'Kategori Tetap',
                    'badge' => 'Badge Tetap',
                    'brand' => 'Merek Tetap',
                    'overview_title' => 'Ringkasan Tetap',
                    'overview_text' => 'Teks tetap.',
                    'features' => 'MK-HD2 | Spesifikasi tetap',
                ],
            ]);

        $this->actingAs($admin)
            ->put('/admin/konten/products.bundles/1', [
                'item' => [
                    'label' => 'Judul Kartu Baru',
                    'description' => 'Deskripsi kartu baru.',
                    'image_alt' => 'Alt Kartu Baru',
                    'url' => '#catalog',
                    'status' => 'published',
                ],
            ])
            ->assertRedirect('/admin/konten/products.bundles');

        $item = collect(CmsSection::bundleItems(CmsSection::content('products.bundles')))->firstWhere('id', 1);

        $this->assertSame('Judul Kartu Baru', $item['label']);
        $this->assertSame('Alt Kartu Baru', $item['image_alt']);
        $this->assertSame('Ringkasan Tetap', $item['overview_title']);
        $this->assertSame('MK-HD2 | Spesifikasi tetap', $item['features']);
    }

    public function test_contact_sections_have_publication_status_controls(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['contact.page', 'contact.reach', 'contact.location'] as $section) {
            $this->actingAs($admin)
                ->get("/admin/konten/{$section}")
                ->assertOk()
                ->assertSee('Status Publikasi');
        }
    }

    public function test_draft_contact_sections_are_hidden_on_contact_page(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.page', [
                'fields' => ['status' => 'draft'],
            ])
            ->assertRedirect('/admin/konten/contact.page');

        $this->actingAs($admin)
            ->put('/admin/konten/contact.reach', [
                'fields' => [
                    'status' => 'draft',
                    'title' => 'Judul Draft Kontak',
                ],
            ])
            ->assertRedirect('/admin/konten/contact.reach');

        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', [
                'fields' => [
                    'status' => 'draft',
                    'title' => 'Judul Draft Lokasi',
                    'latitude' => '-6.1528',
                    'longitude' => '106.7068',
                ],
            ])
            ->assertRedirect('/admin/konten/contact.location');

        $this->assertSame('draft', CmsSection::content('contact.page')['status']);
        $this->assertSame('draft', CmsSection::content('contact.reach')['status']);
        $this->assertSame('draft', CmsSection::content('contact.location')['status']);

        $this->get('/kontak')
            ->assertOk()
            ->assertDontSee('id="contact-page-title"', false)
            ->assertDontSee('Judul Draft Kontak')
            ->assertDontSee('Judul Draft Lokasi');
    }

    public function test_contact_section_only_appears_on_contact_page(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertDontSee('data-contact-form', false);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('data-contact-form', false);
    }

    public function test_hero_slide_alt_syncs_to_homepage(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/konten/home.hero/slide', [
                'fields' => [
                    'status' => 'published',
                    'headline' => 'Hero Slide Alt Uji',
                    'text_alignment' => 'left',
                    'alt' => 'SYNC-SLIDE-ALT',
                    'position' => 'center',
                ],
                'images' => ['image' => UploadedFile::fake()->image('slide.jpg')],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('alt="SYNC-SLIDE-ALT"', false);

        $this->actingAs($admin)
            ->get('/admin/konten/home.hero')
            ->assertOk()
            ->assertDontSee('Posisi gambar');

        $this->actingAs($admin)
            ->get('/admin/konten/home.hero/slide/1/edit')
            ->assertOk()
            ->assertDontSee('Posisi gambar')
            ->assertDontSee('fields[position]', false);
    }

    public function test_contact_reach_and_info_share_contact_details(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.info', [
                'fields' => [
                    'status' => 'published',
                    'address' => 'INFO ADDRESS',
                    'phone_label' => 'INFO PHONE 021-555-0100',
                    'email_label' => 'info@example.com',
                    'whatsapp_label' => 'INFO WA',
                    'whatsapp_url' => 'https://wa.me/628111',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Lokasi',
                    'title' => 'Lokasi Uji',
                    'description' => 'Deskripsi lokasi',
                    'latitude' => '-6.1528',
                    'longitude' => '106.7068',
                    'maps_url' => 'https://maps.google.com/?q=test',
                    'map_image_alt' => 'INFO MAP ALT',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->get('/admin/konten/contact.info')
            ->assertOk()
            ->assertDontSee('fields[phone_url]', false)
            ->assertDontSee('fields[email_url]', false)
            ->assertDontSee('fields[map_image]', false)
            ->assertDontSee('fields[maps_url]', false)
            ->assertDontSee('fields[map_image_alt]', false);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('INFO WA')
            ->assertSee('href="https://wa.me/628111"', false)
            ->assertSee('title="INFO MAP ALT"', false)
            ->assertSee('href="mailto:info@example.com"', false)
            ->assertSee('href="tel:0215550100"', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://maps.google.com/?q=test"', false);

        $this->actingAs($admin)
            ->get('/admin/konten/contact.reach')
            ->assertOk()
            ->assertSee('INFO ADDRESS')
            ->assertDontSee('fields[phone_url]', false)
            ->assertDontSee('fields[email_url]', false);

        $this->actingAs($admin)
            ->put('/admin/konten/contact.reach', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Hubungi',
                    'title' => 'Hubungi Kami Uji',
                    'description' => 'Deskripsi hubungi',
                    'info_eyebrow' => 'Informasi',
                    'info_title' => 'Judul info',
                    'info_description' => 'Deskripsi info',
                    'address_title' => 'Kantor',
                    'address' => 'REACH ADDRESS',
                    'email_title' => 'Email',
                    'email_label' => 'reach@example.com',
                    'phone_title' => 'Telepon',
                    'phone_label' => 'REACH PHONE 021-555-0100',
                    'whatsapp_title' => 'WhatsApp',
                    'whatsapp_label' => 'REACH WA',
                    'whatsapp_url' => 'https://wa.me/628222',
                    'form_eyebrow' => 'Form',
                    'form_title' => 'Judul form',
                    'form_description' => 'Deskripsi form',
                    'form_submit_label' => 'Kirim',
                ],
            ])
            ->assertSessionHasNoErrors();

        $storedReach = CmsSection::query()->where('key', 'contact.reach')->first();

        $this->assertNotNull($storedReach);
        $this->assertArrayNotHasKey('address', $storedReach->data);
        $this->assertArrayNotHasKey('phone_label', $storedReach->data);
        $this->assertSame('REACH ADDRESS', CmsSection::contentFor('contact.info', 'id')['address']);

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('REACH ADDRESS')
            ->assertSee('REACH PHONE')
            ->assertSee('reach@example.com')
            ->assertSee('REACH WA')
            ->assertSee('href="mailto:reach@example.com"', false)
            ->assertSee('href="tel:0215550100"', false);

        $this->actingAs($admin)
            ->put('/admin/konten/contact.info', [
                'fields' => [
                    'status' => 'published',
                    'address' => 'INFO BARU',
                    'phone_label' => 'INFO PHONE BARU 021-777-0100',
                    'email_label' => 'baru@example.com',
                    'whatsapp_label' => 'INFO WA BARU',
                    'whatsapp_url' => 'https://wa.me/628333',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Lokasi',
                    'title' => 'Lokasi Uji',
                    'description' => 'Deskripsi lokasi',
                    'latitude' => '-6.1528',
                    'longitude' => '106.7068',
                    'maps_url' => 'https://maps.google.com/?q=baru',
                    'map_image_alt' => 'INFO MAP ALT BARU',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('INFO BARU')
            ->assertSee('INFO PHONE BARU')
            ->assertSee('baru@example.com')
            ->assertSee('INFO WA BARU')
            ->assertSee('title="INFO MAP ALT BARU"', false)
            ->assertSee('href="mailto:baru@example.com"', false)
            ->assertSee('href="tel:0217770100"', false)
            ->assertSee('href="https://wa.me/628333"', false);

        $this->actingAs($admin)
            ->get('/admin/konten/contact.reach')
            ->assertOk()
            ->assertSee('INFO BARU');
    }

    public function test_draft_contact_info_hides_contact_details_from_landing(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.info', [
                'fields' => [
                    'status' => 'draft',
                    'address' => 'DRAFT INFO ADDRESS',
                    'phone_label' => 'DRAFT PHONE',
                    'email_label' => 'draft@example.com',
                    'whatsapp_label' => 'DRAFT WA',
                    'whatsapp_url' => 'https://wa.me/628999',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('DRAFT INFO ADDRESS')
            ->assertDontSee('DRAFT PHONE')
            ->assertDontSee('DRAFT WA');

        $this->get('/kontak')
            ->assertOk()
            ->assertDontSee('DRAFT INFO ADDRESS')
            ->assertDontSee('DRAFT PHONE')
            ->assertDontSee('DRAFT WA');
    }

    public function test_contact_location_map_syncs_to_contact_page_and_footer_with_auto_link(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Lokasi',
                    'title' => 'Lokasi Peta Uji',
                    'description' => 'Deskripsi peta uji',
                    'latitude' => '-6.2',
                    'longitude' => '106.8',
                    'maps_url' => '',
                    'map_image_alt' => 'PETA LOKASI UJI',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Lokasi Peta Uji')
            ->assertSee('title="PETA LOKASI UJI"', false)
            ->assertSee('q=-6.2%2C106.8', false);

        $this->get('/')
            ->assertOk()
            ->assertSee('title="PETA LOKASI UJI"', false)
            ->assertSee('href="https://maps.google.com/?q=-6.2%2C106.8"', false);

        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', [
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Lokasi',
                    'title' => 'Lokasi Peta Uji',
                    'description' => 'Deskripsi peta uji',
                    'latitude' => '-6.2',
                    'longitude' => '106.8',
                    'maps_url' => 'https://maps.google.com/?q=custom-map',
                    'map_image_alt' => 'PETA LOKASI UJI',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertSee('href="https://maps.google.com/?q=custom-map"', false);
    }

    public function test_draft_contact_location_hides_map_from_footer(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', [
                'fields' => [
                    'status' => 'draft',
                    'eyebrow' => 'Lokasi',
                    'title' => 'Lokasi Draft Uji',
                    'description' => 'Deskripsi lokasi draft',
                    'latitude' => '-6.2',
                    'longitude' => '106.8',
                    'maps_url' => 'https://maps.google.com/?q=draft-location',
                    'map_image_alt' => 'PETA DRAFT',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('https://maps.google.com/?q=draft-location', false)
            ->assertDontSee('title="PETA DRAFT"', false);

        $this->get('/kontak')
            ->assertOk()
            ->assertDontSee('Lokasi Draft Uji')
            ->assertDontSee('title="PETA DRAFT"', false);
    }

    public function test_invalid_contact_location_coordinates_and_map_url_are_rejected(): void
    {
        $admin = User::factory()->admin()->create();
        $payload = [
            'fields' => [
                'status' => 'published',
                'eyebrow' => 'Lokasi',
                'title' => 'Lokasi Validasi',
                'description' => 'Deskripsi',
                'latitude' => '-6.1528',
                'longitude' => '106.7068',
                'maps_url' => '',
                'map_image_alt' => 'Peta',
            ],
        ];

        $invalidLatitude = $payload;
        $invalidLatitude['fields']['latitude'] = '91';
        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', $invalidLatitude)
            ->assertSessionHasErrors('fields.latitude');

        $invalidLongitude = $payload;
        $invalidLongitude['fields']['longitude'] = '-181';
        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', $invalidLongitude)
            ->assertSessionHasErrors('fields.longitude');

        $invalidMapsUrl = $payload;
        $invalidMapsUrl['fields']['maps_url'] = 'javascript:alert(1)';
        $this->actingAs($admin)
            ->put('/admin/konten/contact.location', $invalidMapsUrl)
            ->assertSessionHasErrors('fields.maps_url');
    }

    public function test_contact_location_editor_has_google_maps_url_import_and_live_preview(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/contact.location')
            ->assertOk()
            ->assertSee('data-map-url-import', false)
            ->assertSee('data-map-url-apply', false)
            ->assertSee('data-live-map-preview', false)
            ->assertSee('data-live-map-link', false)
            ->assertSee('fields[maps_url]', false)
            ->assertSee('fields[map_image_alt]', false);
    }

    public function test_distribution_editor_uses_visual_map_points_without_percentage_inputs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.distribution')
            ->assertOk()
            ->assertSee('data-map-preview', false)
            ->assertSee('data-preview-points', false)
            ->assertSee('name="points[0][left]"', false)
            ->assertSee('name="points[0][top]"', false)
            ->assertSee('type="hidden" name="points[0][left]"', false)
            ->assertSee('type="hidden" name="points[0][top]"', false)
            ->assertDontSee('Posisi Kiri (%)')
            ->assertDontSee('Posisi Atas (%)')
            ->assertDontSee('Jadikan titik aktif');
    }

    public function test_distribution_uses_single_headline_and_merges_legacy_subtitle(): void
    {
        $admin = User::factory()->admin()->create();

        CmsSection::query()->updateOrCreate(
            ['key' => 'home.distribution'],
            ['data' => [
                'status' => 'published',
                'eyebrow' => 'Distribusi Nasional',
                'title_line_1' => 'Menjangkau fasilitas kesehatan',
                'title_line_2' => 'di seluruh nusantara',
                'paragraph' => 'Paragraf distribusi',
                'points' => [['name' => 'Jakarta', 'count' => 42, 'left' => 32, 'top' => 62]],
            ]],
        );

        $this->get('/')
            ->assertOk()
            ->assertSee('Menjangkau fasilitas kesehatan di seluruh nusantara');

        $this->actingAs($admin)
            ->get('/admin/konten/home.distribution')
            ->assertOk()
            ->assertSee('Menjangkau fasilitas kesehatan di seluruh nusantara')
            ->assertDontSee('Subjudul')
            ->assertDontSee('fields[title_line_2]', false);

        $this->actingAs($admin)->put('/admin/konten/home.distribution', [
            'fields' => [
                'status' => 'published',
                'eyebrow' => 'Distribusi Nasional',
                'title_line_1' => 'Headline Tunggal Uji',
                'paragraph' => 'Paragraf distribusi',
                'map_alt' => 'Peta',
                'stat_1_value' => '18',
                'stat_1_suffix' => '',
                'stat_1_label' => 'provinsi terlayani',
                'stat_2_value' => '250',
                'stat_2_suffix' => '+',
                'stat_2_label' => 'fasilitas mitra',
                'stat_3_value' => '98',
                'stat_3_suffix' => '%',
                'stat_3_label' => 'pengiriman tepat waktu',
                'stat_4_value' => '24',
                'stat_4_suffix' => '',
                'stat_4_label' => 'jam respons teknis',
            ],
            'points' => [['name' => 'Jakarta', 'count' => 42, 'left' => 50, 'top' => 50]],
        ])->assertSessionHasNoErrors();

        $stored = CmsSection::contentFor('home.distribution', 'id');
        $this->assertSame('Headline Tunggal Uji', $stored['title_line_1']);
        $this->assertArrayNotHasKey('title_line_2', $stored);
        $this->assertArrayNotHasKey('active', $stored['points'][0]);
    }

    public function test_stats_and_distribution_editors_have_single_locale_switcher(): void
    {
        $admin = User::factory()->admin()->create();

        foreach (['home.stats', 'home.distribution'] as $section) {
            $html = $this->actingAs($admin)
                ->get("/admin/konten/{$section}")
                ->assertOk()
                ->getContent();

            $this->assertSame(1, substr_count($html, 'role="tablist"'));
        }
    }

    public function test_table_menus_hide_locale_switcher(): void
    {
        $admin = User::factory()->admin()->create();

        foreach ([
            '/admin/konten/products',
            '/admin/konten/product-categories',
            '/admin/konten/product-services',
            '/admin/konten/product-comparison',
            '/admin/konten/publications',
            '/admin/konten/products.bundles/detail',
            '/admin/konten/visi-misi',
            '/admin/konten/home.categories',
            '/admin/konten/products.bundles',
            '/admin/konten/about.missions',
            '/admin/konten/home.hero',
        ] as $url) {
            $html = $this->actingAs($admin)->get($url)->assertOk()->getContent();

            $this->assertStringNotContainsString('aria-label="Bahasa konten"', $html, $url);
        }
    }

    public function test_home_news_editor_has_locale_switcher_and_saves_english_content(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.news')
            ->assertOk()
            ->assertSee('data-content-locale-tabs', false)
            ->assertSee('aria-label="Bahasa konten"', false)
            ->assertSee('data-content-locale-tabs-slot', false);

        $this->withSession(['cms_content_locale' => 'en'])
            ->actingAs($admin)
            ->put('/admin/konten/home.news', [
                'fields' => [
                    'status' => 'published',
                    'title' => 'EN Latest News',
                    'link_label' => 'EN All News',
                    'link_url' => '/berita',
                ],
                'publication_slugs' => ['mesin-dialisa-untuk-mendukung-terapi-dialisis-rutin'],
            ])
            ->assertSessionHasNoErrors();

        $this->assertSame('EN Latest News', CmsSection::contentFor('home.news', 'en')['title']);
        $this->assertSame('EN All News', CmsSection::contentFor('home.news', 'en')['link_label']);
        $this->assertSame('Berita Terbaru', CmsSection::contentFor('home.news', 'id')['title']);

        $this->withSession(['locale' => 'en'])->get('/')
            ->assertOk()
            ->assertSee('EN Latest News')
            ->assertSee('EN All News');

        $this->withSession(['locale' => 'id'])->get('/')
            ->assertOk()
            ->assertSee('Berita Terbaru')
            ->assertDontSee('EN Latest News');
    }

    public function test_produk_menu_now_has_seven_items(): void
    {
        $produk = collect(config('admin.nav'))
            ->flatMap(fn (array $group): array => $group['items'])
            ->firstWhere('label', 'Produk');

        $this->assertNotNull($produk);
        $this->assertSame([
            'Produk Kami',
            'Portofolio Produk',
            'Bundling Paket',
            'Kategori Produk',
            'Daftar Produk',
            'Layanan Kami',
            'Komparasi Produk',
        ], array_column($produk['children'], 'label'));
    }

    public function test_ruang_publikasi_menu_is_active_on_publication_list(): void
    {
        $admin = User::factory()->admin()->create();

        $html = $this->actingAs($admin)
            ->get('/admin/konten/publications')
            ->assertOk()
            ->getContent();

        $this->assertMatchesRegularExpression(
            '/href="[^"]*\/admin\/konten\/publications"\s+aria-current="page"/',
            $html,
        );
    }

    public function test_bundling_edit_has_card_and_detail_tabs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/products.bundles/1/edit')
            ->assertOk()
            ->assertSee('Kartu Bundling')
            ->assertSee('Detail Halaman')
            ->assertSee('data-content-locale-tabs-slot', false)
            ->assertSee('Bagian Atas Detail')
            ->assertSee('Pratinjau Bundling')
            ->assertSee('Status Publikasi');
    }

    public function test_guest_cannot_view_the_content_editor(): void
    {
        $this->get('/admin/konten/home.hero')
            ->assertRedirect('/admin/login');
    }

    public function test_replacing_a_cms_image_keeps_the_old_file_if_content_cannot_be_saved(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        Storage::disk('public')->put('cms/original-banner.jpg', 'original image');

        CmsSection::query()->create([
            'key' => 'contact.page',
            'data' => [
                'status' => 'published',
                'banner_image' => 'storage/cms/original-banner.jpg',
                'banner_alt' => 'Banner lama',
            ],
        ]);

        Event::listen('eloquent.saving: '.CmsSection::class, function (CmsSection $section): void {
            if ($section->key === 'contact.page') {
                throw new \RuntimeException('Simulated CMS persistence failure.');
            }
        });

        $this->actingAs($admin)
            ->put('/admin/konten/contact.page', [
                'fields' => [
                    'status' => 'published',
                    'banner_alt' => 'Banner baru',
                ],
                'images' => [
                    'banner_image' => UploadedFile::fake()->image('banner-baru.jpg'),
                ],
            ])
            ->assertServerError();

        Storage::disk('public')->assertExists('cms/original-banner.jpg');
        $this->assertSame(
            'storage/cms/original-banner.jpg',
            CmsSection::query()->where('key', 'contact.page')->firstOrFail()->data['banner_image'],
        );
    }

    public function test_only_about_product_profile_editor_has_text_alignment_control(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/about.mkcells')
            ->assertOk()
            ->assertSee('Perataan Teks')
            ->assertSee('fields[text_alignment]', false)
            ->assertSee('value="justify"', false);

        foreach (['about.company', 'about.profile', 'about.milestones'] as $section) {
            $this->actingAs($admin)
                ->get("/admin/konten/{$section}")
                ->assertOk()
                ->assertDontSee('Perataan Teks')
                ->assertDontSee('fields[text_alignment]', false);
        }

        $this->actingAs($admin)
            ->get('/admin/konten/visi-misi')
            ->assertOk()
            ->assertDontSee('Perataan Teks')
            ->assertDontSee('fields[text_alignment]', false);
    }

    public function test_comparison_edit_uses_centered_contained_feature_images(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/product-comparison/1/edit')
            ->assertOk()
            ->assertSee('Key Features')
            ->assertSee('aspect-[16/10]', false)
            ->assertSee('object-contain object-center', false)
            ->assertDontSee('h-28 place-items-center', false);
    }
}
