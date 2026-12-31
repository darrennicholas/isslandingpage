<?php

namespace Tests\Feature;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ServiceDetailCmsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_layanan_kami_list_has_no_tabs_and_edit_has_detail_tab_fields(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/product-services')
            ->assertOk()
            ->assertSee('Daftar Layanan Kami')
            ->assertDontSee('data-service-admin-tab', false)
            ->assertDontSee('data-service-tab=', false)
            ->assertSee('/layanan/instalasi-dan-pelatihan')
            ->assertSee(route('admin.content.service.edit', ['item' => 1]), false);

        $this->actingAs($admin)
            ->get('/admin/konten/product-services/1/edit?tab=detail')
            ->assertOk()
            ->assertSee('Kartu Layanan')
            ->assertSee('Detail Halaman')
            ->assertSee('data-service-tab="card"', false)
            ->assertSee('data-service-tab="detail"', false)
            ->assertDontSee('Pengaturan Tampilan Halaman Detail')
            ->assertDontSee('fields[detail_overview_title]', false)
            ->assertDontSee('fields[detail_type_label]', false)
            ->assertDontSee('fields[detail_primary_button_url]', false)
            ->assertSee('name="item[detail_title]"', false)
            ->assertSee('name="item[detail_type]"', false)
            ->assertSee('name="item[detail_category]"', false)
            ->assertSee('name="item[detail_provider]"', false)
            ->assertSee('name="related_services_present"', false)
            ->assertSee('data-service-related-picker', false)
            ->assertSee('data-related-toggle', false)
            ->assertSee('data-related-panel', false)
            ->assertSee('data-related-preview', false)
            ->assertSee('data-related-checkbox', false);
    }

    public function test_admin_can_update_service_detail_fields_slug_and_image(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/product-services/1', [
                'item' => [
                    'name' => 'Instalasi Baru',
                    'slug' => 'instalasi-baru',
                    'badge' => 'BADGE-LAYANAN-UJI',
                    'eyebrow' => 'EYEBROW-LAYANAN-UJI',
                    'description' => 'DESKRIPSI-KARTU-LAYANAN-UJI',
                    'detail_title' => 'JUDUL-DETAIL-LAYANAN-UJI',
                    'detail_type' => 'JENIS-DETAIL-LAYANAN-UJI',
                    'detail_category' => 'KATEGORI-DETAIL-LAYANAN-UJI',
                    'detail_provider' => 'PENYEDIA-DETAIL-LAYANAN-UJI',
                    'detail_description' => 'DESKRIPSI-DETAIL-LAYANAN-UJI',
                    'detail_points' => "POIN-SATU-LAYANAN-UJI\nPOIN-DUA-LAYANAN-UJI",
                    'detail_about' => "PARAGRAF-SATU-LAYANAN-UJI\n\nPARAGRAF-DUA-LAYANAN-UJI",
                    'url' => '/kontak',
                    'status' => 'published',
                ],
                'item_detail_image' => UploadedFile::fake()->image('layanan-detail.jpg'),
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/konten/product-services');

        $stored = collect(CmsSection::serviceItems(CmsSection::contentFor('products.services', 'id')))
            ->firstWhere('id', 1);

        $this->assertNotNull($stored);
        $this->assertSame('instalasi-baru', $stored['slug']);
        $this->assertSame('JUDUL-DETAIL-LAYANAN-UJI', $stored['detail_title']);
        $this->assertStringStartsWith('storage/cms/', $stored['detail_image']);
        Storage::disk('public')->assertExists(str_replace('storage/', '', $stored['detail_image']));

        $this->withSession(['locale' => 'id'])
            ->get('/produk')
            ->assertOk()
            ->assertSee('/layanan/instalasi-baru')
            ->assertSee('Instalasi Baru');

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/instalasi-baru')
            ->assertOk()
            ->assertSee('JUDUL-DETAIL-LAYANAN-UJI')
            ->assertSee('JENIS-DETAIL-LAYANAN-UJI')
            ->assertSee('KATEGORI-DETAIL-LAYANAN-UJI')
            ->assertSee('PENYEDIA-DETAIL-LAYANAN-UJI')
            ->assertSee('DESKRIPSI-DETAIL-LAYANAN-UJI')
            ->assertSee('POIN-SATU-LAYANAN-UJI')
            ->assertSee('POIN-DUA-LAYANAN-UJI')
            ->assertSee('PARAGRAF-SATU-LAYANAN-UJI')
            ->assertSee('PARAGRAF-DUA-LAYANAN-UJI')
            ->assertSee($stored['detail_image']);

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/instalasi-dan-pelatihan')
            ->assertNotFound();
    }

    public function test_admin_service_edit_has_card_and_detail_tabs(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin/konten/product-services/1/edit?tab=detail')
            ->assertOk()
            ->assertSee('Kartu Layanan')
            ->assertSee('Detail Halaman')
            ->assertSee('data-service-tab="card"', false)
            ->assertSee('data-service-tab="detail"', false)
            ->assertSee('name="item[slug]"', false)
            ->assertSee('name="item[detail_title]"', false)
            ->assertSee('name="item[detail_type]"', false)
            ->assertSee('name="item[detail_category]"', false)
            ->assertSee('name="item[detail_provider]"', false)
            ->assertSee('name="item[detail_description]"', false)
            ->assertSee('name="item[detail_points]"', false)
            ->assertSee('name="item[detail_about]"', false)
            ->assertSee('name="item_detail_image"', false);
    }

    public function test_service_detail_page_links_from_products_and_keeps_global_cta_and_footer(): void
    {
        $this->withSession(['locale' => 'id'])
            ->get('/produk')
            ->assertOk()
            ->assertSee('/layanan/instalasi-dan-pelatihan')
            ->assertSee('/layanan/layanan-purna-jual');

        $this->withSession(['locale' => 'en'])
            ->get('/layanan/instalasi-dan-pelatihan')
            ->assertOk()
            ->assertSee('Installation and Training');

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/instalasi-dan-pelatihan')
            ->assertOk()
            ->assertSee('Instalasi dan Pelatihan')
            ->assertSee('Instalasi dan pengecekan peralatan di lokasi')
            ->assertSee('Jenis Layanan')
            ->assertSee('Kategori')
            ->assertSee('Penyedia')
            ->assertSee('Kembali ke layanan')
            ->assertSee('/produk#layanan', false)
            ->assertSee('Butuh solusi alat kesehatan untuk fasilitas Anda?')
            ->assertSee('id="site-footer"', false);
    }

    public function test_service_detail_hidden_when_service_or_section_is_draft(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/product-services/1', [
                'item' => [
                    'name' => 'Instalasi dan Pelatihan',
                    'slug' => 'instalasi-dan-pelatihan',
                    'status' => 'draft',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/instalasi-dan-pelatihan')
            ->assertNotFound();

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/layanan-purna-jual')
            ->assertOk();

        $this->actingAs($admin)
            ->put('/admin/konten/products.services', [
                'fields' => [
                    'status' => 'draft',
                    'title' => 'Jelajahi Layanan Kami.',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/layanan-purna-jual')
            ->assertNotFound();

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/tidak-ada')
            ->assertNotFound();
    }

    public function test_service_slug_is_unique_and_service_url_is_safe(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->put('/admin/konten/product-services/1', [
                'item' => [
                    'name' => 'Instalasi dan Pelatihan',
                    'slug' => 'layanan-purna-jual',
                    'status' => 'published',
                ],
            ])
            ->assertSessionHasErrors('item.slug');

        $this->actingAs($admin)
            ->put('/admin/konten/product-services/1', [
                'item' => [
                    'name' => 'Instalasi dan Pelatihan',
                    'slug' => 'instalasi-dan-pelatihan',
                    'url' => 'javascript:alert(1)',
                    'status' => 'published',
                ],
            ])
            ->assertSessionHasErrors('item.url');
    }

    public function test_admin_can_choose_and_display_related_services(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/konten/product-services', [
                'item' => [
                    'name' => 'Konsultasi Teknis',
                    'slug' => 'konsultasi-teknis',
                    'badge' => 'Layanan ISS',
                    'eyebrow' => 'INTERSKALA',
                    'description' => 'Konsultasi teknis',
                    'status' => 'published',
                ],
            ])
            ->assertSessionHasNoErrors();

        $this->actingAs($admin)
            ->put('/admin/konten/product-services/2', [
                'item' => [
                    'name' => 'Layanan Purna Jual',
                    'slug' => 'layanan-purna-jual',
                    'status' => 'published',
                ],
                'related_services_present' => '1',
                'related_services' => ['konsultasi-teknis'],
            ])
            ->assertSessionHasNoErrors();

        $this->withSession(['locale' => 'id'])
            ->get('/layanan/layanan-purna-jual')
            ->assertOk()
            ->assertSee('Konsultasi Teknis')
            ->assertDontSee('Instalasi dan Pelatihan');

        $this->actingAs($admin)
            ->put('/admin/konten/product-services/2', [
                'item' => [
                    'name' => 'Layanan Purna Jual',
                    'slug' => 'layanan-purna-jual',
                    'status' => 'published',
                ],
                'related_services_present' => '1',
                'related_services' => ['slug-tidak-ada'],
            ])
            ->assertSessionHasErrors('related_services.0');
    }

    public function test_new_service_slug_is_generated_and_made_unique_from_name(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post('/admin/konten/product-services', [
                'item' => [
                    'name' => 'Instalasi dan Pelatihan',
                    'badge' => 'Layanan ISS',
                    'eyebrow' => 'INTERSKALA',
                    'description' => 'Layanan baru',
                    'status' => 'published',
                ],
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/admin/konten/product-services');

        $items = CmsSection::serviceItems(CmsSection::contentFor('products.services', 'id'));

        $this->assertCount(3, $items);
        $this->assertSame('instalasi-dan-pelatihan-2', $items[2]['slug']);
    }
}
