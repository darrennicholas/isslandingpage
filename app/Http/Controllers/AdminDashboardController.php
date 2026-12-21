<?php

namespace App\Http\Controllers;

use App\Models\CmsSection;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(): View
    {
        $productCategories = collect(CmsSection::productCategories(CmsSection::content('products.categories')))
            ->where('status', 'published');
        $categoryNames = $productCategories->pluck('name', 'slug');
        $productDetailOverrides = CmsSection::productDetailOverrides(CmsSection::content('products.detail'));
        $products = collect(CmsSection::catalogProducts(CmsSection::content('products.catalog')))
            ->where('status', 'published')
            ->filter(fn (array $product): bool => $productCategories->contains('slug', $product['category']))
            ->filter(fn (array $product): bool => ($productDetailOverrides[$product['slug']]['status'] ?? 'published') === 'published')
            ->map(fn (array $product): array => [...$product, 'category' => $categoryNames[$product['category']]])
            ->values();
        $news = collect(CmsSection::publicationItems(CmsSection::content('news.publications')))
            ->where('status', 'published');

        $categories = $products->countBy('category');
        $brands = $products->pluck('brand')->filter()->unique()->values();
        $articles = $news->where('category', 'Artikel')->count();
        $publications = $news->where('category', 'Berita')->count();

        $stats = [
            ['label' => 'Total Produk', 'value' => $products->count(), 'meta' => $categories->count().' kategori', 'icon' => 'package'],
            ['label' => 'Total Kategori', 'value' => $categories->count(), 'meta' => $categories->keys()->join(' · '), 'icon' => 'layers'],
            ['label' => 'Berita & Artikel', 'value' => $news->count(), 'meta' => $publications.' Berita · '.$articles.' Artikel', 'icon' => 'newspaper'],
            ['label' => 'Total Pengguna', 'value' => User::count(), 'meta' => User::where('is_admin', true)->count().' admin', 'icon' => 'users'],
            ['label' => 'Brand', 'value' => $brands->count(), 'meta' => $brands->join(' · '), 'icon' => 'shield-check'],
            ['label' => 'Halaman Publik', 'value' => 5, 'meta' => 'Beranda · Tentang · Produk · Berita · Kontak', 'icon' => 'globe'],
        ];

        foreach ($categories as $category => $count) {
            $stats[] = ['label' => $category, 'value' => $count, 'meta' => 'Produk dalam kategori', 'icon' => 'package'];
        }

        return view('admin.dashboard', compact('stats', 'categories', 'products', 'news'));
    }

    /**
     * Show the admin user list.
     */
    public function users(): View
    {
        return view('admin.users', [
            'users' => User::query()->latest()->get(),
        ]);
    }
}
