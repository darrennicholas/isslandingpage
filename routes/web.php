<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminContentController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminMediaController;
use App\Http\Controllers\AdminSeoController;
use App\Models\CmsSection;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [AdminAuthController::class, 'create'])
            ->middleware(['guest', 'cache.headers:no_store;no_cache;must_revalidate'])
            ->name('login');
        Route::post('login', [AdminAuthController::class, 'store'])
            ->middleware('throttle:6,1')
            ->name('login.store');
    });

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('language/{locale}', function (string $locale) {
            abort_unless(in_array($locale, ['id', 'en'], true), 404);

            session(['cms_content_locale' => $locale]);

            return redirect()->back();
        })->name('content-language');

        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::get('pengguna', [AdminDashboardController::class, 'users'])->name('users');
        Route::get('media', [AdminMediaController::class, 'index'])->defaults('section', 'media.library')->name('media.index');
        Route::post('media', [AdminMediaController::class, 'store'])->defaults('section', 'media.library')->name('media.store');
        Route::get('content/seo-metas', [AdminSeoController::class, 'index'])->defaults('section', 'seo.metas')->name('seo.index');
        Route::put('content/seo-metas', [AdminSeoController::class, 'update'])->defaults('section', 'seo.metas')->name('seo.update');
        Route::get('konten/product-categories', [AdminContentController::class, 'productCategoryIndex'])->name('content.product-category.index');
        Route::get('konten/product-categories/create', [AdminContentController::class, 'createProductCategory'])->name('content.product-category.create');
        Route::post('konten/product-categories', [AdminContentController::class, 'storeProductCategory'])->name('content.product-category.store');
        Route::get('konten/product-categories/{card}/edit', [AdminContentController::class, 'editProductCategory'])->name('content.product-category.edit');
        Route::put('konten/product-categories/{card}', [AdminContentController::class, 'updateProductCategory'])->name('content.product-category.update');
        Route::delete('konten/product-categories/{card}', [AdminContentController::class, 'deleteProductCategory'])->name('content.product-category.destroy');
        Route::post('konten/product-categories/{card}/move/{direction}', [AdminContentController::class, 'moveProductCategory'])->whereIn('direction', ['up', 'down'])->name('content.product-category.move');
        Route::get('konten/products', [AdminContentController::class, 'productIndex'])->name('content.product.index');
        Route::get('konten/products/create', [AdminContentController::class, 'createProduct'])->name('content.product.create');
        Route::post('konten/products', [AdminContentController::class, 'storeProduct'])->name('content.product.store');
        Route::get('konten/product-details', [AdminContentController::class, 'productDetailIndex'])->name('content.product-detail.index');
        Route::get('konten/product-details/{slug}/edit', [AdminContentController::class, 'editProductDetail'])->where('slug', '[A-Za-z0-9-]+')->name('content.product-detail.edit');
        Route::put('konten/product-details/{slug}', [AdminContentController::class, 'updateProductDetail'])->where('slug', '[A-Za-z0-9-]+')->name('content.product-detail.update');
        Route::get('konten/products/{item}/detail', [AdminContentController::class, 'productDetail'])->whereNumber('item')->name('content.product.show');
        Route::get('konten/products/{item}/edit', [AdminContentController::class, 'editProduct'])->whereNumber('item')->name('content.product.edit');
        Route::put('konten/products/{item}', [AdminContentController::class, 'updateProduct'])->whereNumber('item')->name('content.product.update');
        Route::delete('konten/products/{item}', [AdminContentController::class, 'deleteProduct'])->whereNumber('item')->name('content.product.destroy');
        Route::get('konten/product-services', [AdminContentController::class, 'serviceIndex'])->name('content.service.index');
        Route::get('konten/product-services/create', [AdminContentController::class, 'createService'])->name('content.service.create');
        Route::post('konten/product-services', [AdminContentController::class, 'storeService'])->name('content.service.store');
        Route::get('konten/product-services/{item}/edit', [AdminContentController::class, 'editService'])->name('content.service.edit');
        Route::put('konten/product-services/{item}', [AdminContentController::class, 'updateService'])->name('content.service.update');
        Route::delete('konten/product-services/{item}', [AdminContentController::class, 'deleteService'])->name('content.service.destroy');
        Route::post('konten/product-services/{item}/move/{direction}', [AdminContentController::class, 'moveService'])->whereIn('direction', ['up', 'down'])->name('content.service.move');
        Route::get('konten/product-comparison', [AdminContentController::class, 'comparisonIndex'])->name('content.comparison.index');
        Route::get('konten/product-comparison/create', [AdminContentController::class, 'createComparison'])->name('content.comparison.create');
        Route::post('konten/product-comparison', [AdminContentController::class, 'storeComparison'])->name('content.comparison.store');
        Route::get('konten/product-comparison/{item}/edit', [AdminContentController::class, 'editComparison'])->whereNumber('item')->name('content.comparison.edit');
        Route::put('konten/product-comparison/{item}', [AdminContentController::class, 'updateComparison'])->whereNumber('item')->name('content.comparison.update');
        Route::delete('konten/product-comparison/{item}', [AdminContentController::class, 'deleteComparison'])->whereNumber('item')->name('content.comparison.destroy');
        Route::post('konten/product-comparison/{item}/move/{direction}', [AdminContentController::class, 'moveComparison'])->whereNumber('item')->whereIn('direction', ['up', 'down'])->name('content.comparison.move');
        Route::get('konten/publications', [AdminContentController::class, 'publicationIndex'])->name('content.publication.index');
        Route::get('konten/publications/create', [AdminContentController::class, 'createPublication'])->name('content.publication.create');
        Route::post('konten/publications/image', [AdminContentController::class, 'storePublicationImage'])->name('content.publication.image.store');
        Route::post('konten/publications', [AdminContentController::class, 'storePublication'])->name('content.publication.store');
        Route::get('konten/publications/{item}/edit', [AdminContentController::class, 'editPublication'])->whereNumber('item')->name('content.publication.edit');
        Route::put('konten/publications/{item}', [AdminContentController::class, 'updatePublication'])->whereNumber('item')->name('content.publication.update');
        Route::delete('konten/publications/{item}', [AdminContentController::class, 'deletePublication'])->whereNumber('item')->name('content.publication.destroy');
        Route::get('konten/visi-misi', [AdminContentController::class, 'visionMissions'])->name('content.vision-missions');
        Route::get('konten/{section}', [AdminContentController::class, 'edit'])->name('content.edit');
        Route::put('konten/{section}', [AdminContentController::class, 'update'])->name('content.update');
        Route::get('konten/home.categories/create', [AdminContentController::class, 'createCategory'])->name('content.category.create');
        Route::post('konten/home.categories', [AdminContentController::class, 'storeCategory'])->name('content.category.store');
        Route::get('konten/home.categories/{card}/edit', [AdminContentController::class, 'editCategory'])->name('content.category.edit');
        Route::put('konten/home.categories/{card}', [AdminContentController::class, 'updateCategory'])->name('content.category.update');
        Route::delete('konten/home.categories/{card}', [AdminContentController::class, 'deleteCategory'])->name('content.category.destroy');
        Route::get('konten/home.news/create', [AdminContentController::class, 'createNews'])->name('content.news.create');
        Route::post('konten/home.news', [AdminContentController::class, 'storeNews'])->name('content.news.store');
        Route::get('konten/home.news/{item}/edit', [AdminContentController::class, 'editNews'])->name('content.news.edit');
        Route::put('konten/home.news/{item}', [AdminContentController::class, 'updateNews'])->name('content.news.update');
        Route::delete('konten/home.news/{item}', [AdminContentController::class, 'deleteNews'])->name('content.news.destroy');
        Route::post('konten/about.milestones/deactivate', [AdminContentController::class, 'deactivateMilestones'])->name('content.milestone.deactivate');
        Route::post('konten/about.milestones/activate', [AdminContentController::class, 'activateMilestones'])->name('content.milestone.activate');
        Route::get('konten/about.missions/create', [AdminContentController::class, 'createMission'])->name('content.mission.create');
        Route::post('konten/about.missions', [AdminContentController::class, 'storeMission'])->name('content.mission.store');
        Route::get('konten/about.missions/{item}/edit', [AdminContentController::class, 'editMission'])->name('content.mission.edit');
        Route::put('konten/about.missions/{item}', [AdminContentController::class, 'updateMission'])->name('content.mission.update');
        Route::delete('konten/about.missions/{item}', [AdminContentController::class, 'deleteMission'])->name('content.mission.destroy');
        Route::get('konten/products.bundles/create', [AdminContentController::class, 'createBundle'])->name('content.bundle.create');
        Route::post('konten/products.bundles', [AdminContentController::class, 'storeBundle'])->name('content.bundle.store');
        Route::get('konten/products.bundles/{item}/edit', [AdminContentController::class, 'editBundle'])->name('content.bundle.edit');
        Route::put('konten/products.bundles/{item}', [AdminContentController::class, 'updateBundle'])->name('content.bundle.update');
        Route::delete('konten/products.bundles/{item}', [AdminContentController::class, 'deleteBundle'])->name('content.bundle.destroy');
        Route::get('konten/products.bundles/detail', [AdminContentController::class, 'bundleDetails'])->defaults('section', 'products.bundles.detail')->name('content.bundle.detail.index');
        Route::get('konten/products.bundles/{item}/detail', [AdminContentController::class, 'editBundleDetail'])->whereNumber('item')->defaults('section', 'products.bundles.detail')->name('content.bundle.detail.edit');
        Route::put('konten/products.bundles/{item}/detail', [AdminContentController::class, 'updateBundleDetail'])->whereNumber('item')->defaults('section', 'products.bundles.detail')->name('content.bundle.detail.update');
        Route::get('konten/{section}/slide/create', [AdminContentController::class, 'createSlide'])->name('content.slide.create');
        Route::post('konten/{section}/slide', [AdminContentController::class, 'storeSlide'])->name('content.slide.store');
        Route::get('konten/{section}/slide/{slide}/edit', [AdminContentController::class, 'editSlide'])->whereNumber('slide')->name('content.slide.edit');
        Route::put('konten/{section}/slide/{slide}', [AdminContentController::class, 'updateSlide'])->whereNumber('slide')->name('content.slide.update');
        Route::delete('konten/{section}/slide/{slide}', [AdminContentController::class, 'deleteSlide'])->whereNumber('slide')->name('content.slide.destroy');
        Route::post('logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});

Route::get('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['id', 'en'], true), 404);

    session(['locale' => $locale]);

    return redirect()->back();
})->name('language.switch');

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/kontak', function () {
    $contactPage = CmsSection::content('contact.page');

    return view('contact', compact('contactPage'));
})->name('contact');

Route::get('/tentang-kami', function () {
    return view('about');
})->name('about');

Route::get('/produk', function () {
    return view('products');
})->name('products');

Route::get('/produk/{slug}', function (string $slug) {
    $catalogData = CmsSection::content('products.catalog');
    $catalogProduct = collect(CmsSection::catalogProducts($catalogData))->firstWhere('slug', $slug);

    if ($catalogProduct !== null && ($catalogProduct['status'] ?? 'draft') !== 'published') {
        abort(404);
    }

    $detailData = CmsSection::content('products.detail');
    $records = CmsSection::productDetailRecords(
        $detailData,
        $catalogData,
        CmsSection::content('products.categories'),
    );

    abort_unless(isset($records[$slug]), 404);

    $product = $records[$slug];

    if (($product['status'] ?? 'published') !== 'published') {
        abort(404);
    }

    $relatedProducts = collect(CmsSection::productDetailRelated($records, $slug));
    $detailPage = $detailData;

    return view('product-show', compact('product', 'relatedProducts', 'detailPage'));
})->name('product.show');

Route::get('/layanan/{slug}', function (string $slug) {
    $detailPage = CmsSection::content('products.services');
    abort_if(($detailPage['status'] ?? 'published') !== 'published', 404);

    $services = collect(CmsSection::serviceItems($detailPage));
    $service = $services->firstWhere('slug', $slug);

    abort_if($service === null || ($service['status'] ?? 'published') !== 'published', 404);

    $relatedServices = collect(preg_split('/[,\r\n]+/', (string) ($service['related_services'] ?? '')))
        ->map(fn (string $relatedSlug): string => trim($relatedSlug))
        ->filter(fn (string $relatedSlug): bool => $relatedSlug !== '' && $relatedSlug !== $slug)
        ->unique()
        ->map(fn (string $relatedSlug) => $services->firstWhere('slug', $relatedSlug))
        ->filter(fn ($related): bool => $related !== null && ($related['status'] ?? 'published') === 'published')
        ->take(3)
        ->values();

    if ($relatedServices->isEmpty()) {
        $relatedServices = $services
            ->where('status', 'published')
            ->where('slug', '!=', $slug)
            ->take(3)
            ->values();
    }

    return view('service-show', compact('service', 'relatedServices', 'detailPage'));
})->where('slug', '[a-z0-9-]+')->name('service.show');

Route::get('/bundling/{item}', function (int $item) {
    $bundlesData = CmsSection::content('products.bundles');
    abort_if(($bundlesData['status'] ?? 'published') !== 'published', 404);

    $bundle = collect(CmsSection::bundleItems($bundlesData))
        ->firstWhere('id', $item);

    abort_if($bundle === null || ($bundle['status'] ?? 'published') !== 'published', 404);

    $catalogData = CmsSection::content('products.catalog');
    $catalogProducts = collect(CmsSection::catalogProducts($catalogData));
    $allProducts = collect(CmsSection::productDetailRecords(
        CmsSection::content('products.detail'),
        $catalogData,
        CmsSection::content('products.categories'),
    ))->filter(fn (array $product): bool => ($product['status'] ?? 'published') === 'published');
    $products = $allProducts->filter(fn (array $product): bool => ($product['category'] ?? '') === 'Hemodialisa');
    $featuredCatalogProduct = $catalogProducts->first(
        fn (array $product): bool => ($product['config_slug'] ?? $product['slug']) === 'mk-hd2' && $allProducts->has($product['slug'])
    ) ?? $catalogProducts->first(fn (array $product): bool => $allProducts->has($product['slug']));
    $featuredProduct = $featuredCatalogProduct !== null
        ? $allProducts[$featuredCatalogProduct['slug']]
        : ['image' => 'images/products/mk-hd2-product.png', 'brand' => 'MK Cells'];
    $selectedDiscoverProducts = collect([1, 2, 3])
        ->map(fn (int $index): string => (string) ($bundle["discover_product_{$index}"] ?? ''))
        ->filter(fn (string $slug): bool => $allProducts->has($slug))
        ->unique()
        ->values();
    $discoverProducts = $selectedDiscoverProducts->isNotEmpty()
        ? $selectedDiscoverProducts->mapWithKeys(fn (string $slug): array => [$slug => $allProducts[$slug]])
        : ($products->isNotEmpty() ? $products : $allProducts);

    return view('bundle-show', compact('bundle', 'featuredProduct', 'products', 'discoverProducts'));
})->whereNumber('item')->name('bundle.show');

Route::get('/berita', function () {
    return view('news');
})->name('news');

Route::get('/berita/{slug}', function (string $slug) {
    $publicationData = CmsSection::content('news.publications');
    $items = collect(CmsSection::publicationItems($publicationData));
    $currentPublication = $items->first(fn (array $item): bool => ($item['slug'] ?? null) === $slug);
    $claimedConfigSlugs = $items->pluck('config_slug')->filter()->map(fn ($value): string => (string) $value)->all();
    $hiddenConfigSlugs = collect($publicationData['hidden_config_slugs'] ?? [])->map(fn ($value): string => (string) $value)->all();

    if ($currentPublication !== null) {
        abort_if(($currentPublication['status'] ?? 'published') !== 'published', 404);
        $publication = $currentPublication;
    } else {
        abort_if(in_array($slug, $claimedConfigSlugs, true) || in_array($slug, $hiddenConfigSlugs, true), 404);
        $publication = config("news.details.{$slug}");
    }

    abort_if($publication === null, 404);

    $related = $items
        ->where('status', 'published')
        ->where('slug', '!=', $slug)
        ->keyBy('slug')
        ->take(2);

    if ($related->isEmpty()) {
        $related = collect(config('news.details'))
            ->reject(fn ($item, $key): bool => $key === $slug
                || in_array((string) $key, $claimedConfigSlugs, true)
                || in_array((string) $key, $hiddenConfigSlugs, true))
            ->take(2);
    }

    return view('news-show', compact('publication', 'slug', 'related'));
})->name('news.show');
