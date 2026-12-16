<?php

namespace Tests\Feature;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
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

    public function test_admin_can_view_the_news_list(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.news')
            ->assertOk()
            ->assertSee('Daftar Berita');
    }

    public function test_admin_can_update_news_and_sync_to_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.news/1', [
                'fields' => [
                    'status' => 'published',
                    'title' => 'Berita Terbaru',
                    'link_label' => 'Semua Berita',
                    'link_url' => '/berita',
                ],
                'item' => [
                    'title' => 'Berita Uji Coba',
                    'tag' => 'Kolaborasi',
                    'category' => 'Berita',
                    'date' => '19 Juni 2026',
                    'url' => '/berita/uji-coba',
                    'status' => 'published',
                ],
            ])
            ->assertRedirect('/admin/konten/home.news');

        $this->get('/')
            ->assertOk()
            ->assertSee('Berita Uji Coba')
            ->assertSee('Kolaborasi');
    }

    public function test_draft_news_is_hidden_on_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.news/1', [
                'fields' => [
                    'status' => 'published',
                    'title' => 'Berita Terbaru',
                    'link_label' => 'Semua Berita',
                    'link_url' => '/berita',
                ],
                'item' => [
                    'title' => 'Berita Draft Uji',
                    'tag' => 'Kolaborasi',
                    'category' => 'Berita',
                    'date' => '19 Juni 2026',
                    'url' => '/berita/draft-uji',
                    'status' => 'draft',
                ],
            ])
            ->assertRedirect('/admin/konten/home.news');

        $this->get('/')->assertOk()->assertDontSee('Berita Draft Uji');
    }

    public function test_admin_can_upload_a_news_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.news/1', [
                'fields' => [
                    'status' => 'published',
                    'title' => 'Berita Terbaru',
                    'link_label' => 'Semua Berita',
                    'link_url' => '/berita',
                ],
                'item' => [
                    'title' => 'Berita Gambar',
                    'tag' => 'Kolaborasi',
                    'category' => 'Berita',
                    'date' => '19 Juni 2026',
                    'url' => '/berita/gambar',
                    'status' => 'published',
                ],
                'item_image' => UploadedFile::fake()->image('berita.jpg'),
            ])
            ->assertRedirect('/admin/konten/home.news');

        $newsItem = collect(CmsSection::newsItems(CmsSection::content('home.news')))->firstWhere('id', 1);

        $this->assertNotEmpty($newsItem['image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $newsItem['image']));
        $this->get('/')->assertOk()->assertSee($newsItem['image']);
    }

    public function test_admin_can_view_the_cta_editor(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/home.cta')
            ->assertOk()
            ->assertSee('Pratinjau Live CTA');
    }

    public function test_cta_content_syncs_to_homepage(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/home.cta', [
                'fields' => [
                    'status' => 'published',
                    'heading_line_1' => 'CTA Uji Coba',
                    'heading_line_2' => 'Untuk Fasilitas',
                    'heading_line_3' => 'Anda',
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
                    'heading_line_1' => 'CTA Draft Uji',
                    'heading_line_2' => 'Tidak Tampil',
                    'heading_line_3' => 'Di Beranda',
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
                    'url' => '#catalog',
                    'status' => 'published',
                ],
                'fields' => [
                    'status' => 'published',
                    'eyebrow' => 'Bundling Paket',
                    'title' => 'Satu Paket untuk Beragam Kebutuhan Kesehatan',
                    'description' => 'Deskripsi section bundling.',
                    'link_label' => 'View product profile',
                ],
            ])
            ->assertRedirect('/admin/konten/products.bundles');

        $item = collect(CmsSection::bundleItems(CmsSection::content('products.bundles')))->firstWhere('id', 1);

        $this->assertSame('Judul Kartu Baru', $item['label']);
        $this->assertSame('Ringkasan Tetap', $item['overview_title']);
        $this->assertSame('MK-HD2 | Spesifikasi tetap', $item['features']);
    }

    public function test_guest_cannot_view_the_content_editor(): void
    {
        $this->get('/admin/konten/home.hero')
            ->assertRedirect('/admin/login');
    }
}
