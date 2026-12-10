<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(Request $request): View
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ]);

        $startDate = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfMonth();
        $endDate = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfMonth();

        $products = collect(config('products.details'));
        $news = collect(config('news.details'));

        $categories = $products->countBy('category');
        $brands = $products->pluck('brand')->filter()->unique()->values();
        $articles = $news->where('category', 'Artikel')->count();
        $publications = $news->where('category', 'Berita')->count();

        $stats = [
            ['label' => 'Total Produk', 'value' => $products->count(), 'meta' => $categories->count().' kategori', 'icon' => 'package'],
            ['label' => 'Total Kategori', 'value' => $categories->count(), 'meta' => $categories->keys()->join(' · '), 'icon' => 'layers'],
            ['label' => 'Berita & Artikel', 'value' => $news->count(), 'meta' => $publications.' Berita · '.$articles.' Artikel', 'icon' => 'newspaper'],
            ['label' => 'Hemodialisa', 'value' => $products->where('category', 'Hemodialisa')->count(), 'meta' => 'Produk hemodialisa', 'icon' => 'droplet'],
            ['label' => 'Rapid Test', 'value' => $products->where('category', 'Rapid Test')->count(), 'meta' => 'Produk rapid test', 'icon' => 'flask'],
            ['label' => 'Patient Care', 'value' => $products->where('category', 'Patient Care Equipment')->count(), 'meta' => 'Peralatan pasien', 'icon' => 'hospital'],
            ['label' => 'Total Pengguna', 'value' => User::count(), 'meta' => User::where('is_admin', true)->count().' admin', 'icon' => 'users'],
            ['label' => 'Brand', 'value' => $brands->count(), 'meta' => $brands->join(' · '), 'icon' => 'shield-check'],
            ['label' => 'Halaman Publik', 'value' => 5, 'meta' => 'Beranda · Tentang · Produk · Berita · Kontak', 'icon' => 'globe'],
        ];

        return view('admin.dashboard', compact('stats', 'categories', 'products', 'news', 'startDate', 'endDate'));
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
