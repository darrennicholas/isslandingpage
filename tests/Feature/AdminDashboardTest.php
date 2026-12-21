<?php

namespace Tests\Feature;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_uses_published_cms_products_and_publications_and_has_no_inactive_date_filter(): void
    {
        $admin = User::factory()->admin()->create();

        $categoriesData = CmsSection::contentFor('products.categories', 'id');
        $categoriesData['items'][] = [
            'id' => 99,
            'name' => 'Diagnostik Baru',
            'slug' => 'diagnostik-baru',
            'status' => 'published',
        ];
        CmsSection::query()->updateOrCreate(['key' => 'products.categories'], ['data' => $categoriesData]);

        $catalogData = CmsSection::contentFor('products.catalog', 'id');
        $catalogData['items'][] = [
            'id' => 99,
            'slug' => 'produk-cms-baru',
            'name' => 'Produk CMS Baru',
            'category' => 'diagnostik-baru',
            'brand' => 'ISS',
            'status' => 'published',
        ];
        $catalogData['items'][] = [
            'id' => 100,
            'slug' => 'produk-cms-draft',
            'name' => 'Produk Draft',
            'category' => 'diagnostik-baru',
            'status' => 'draft',
        ];
        CmsSection::query()->updateOrCreate(['key' => 'products.catalog'], ['data' => $catalogData]);

        $publicationsData = CmsSection::contentFor('news.publications', 'id');
        $publicationsData['items'] = [
            ['id' => 99, 'slug' => 'artikel-cms-baru', 'title' => 'Artikel CMS Baru', 'category' => 'Artikel', 'status' => 'published'],
            ['id' => 100, 'slug' => 'berita-cms-draft', 'title' => 'Berita Draft', 'category' => 'Berita', 'status' => 'draft'],
        ];
        CmsSection::query()->updateOrCreate(['key' => 'news.publications'], ['data' => $publicationsData]);

        $response = $this->actingAs($admin)->get('/admin');

        $response->assertOk()
            ->assertDontSee('name="start_date"', false)
            ->assertDontSee('name="end_date"', false)
            ->assertViewHas('categories', fn ($categories): bool => $categories->get('Diagnostik Baru') === 1)
            ->assertViewHas('news', fn ($news): bool => $news->count() === 1 && $news->first()['slug'] === 'artikel-cms-baru')
            ->assertViewHas('stats', function (array $stats): bool {
                return collect($stats)->contains(fn (array $stat): bool => $stat['label'] === 'Diagnostik Baru' && $stat['value'] === 1)
                    && collect($stats)->contains(fn (array $stat): bool => $stat['label'] === 'Berita & Artikel'
                        && str_contains($stat['meta'], '0 Berita')
                        && str_contains($stat['meta'], '1 Artikel'));
            });
    }
}
