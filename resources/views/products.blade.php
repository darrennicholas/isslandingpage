@extends('layouts.site')

@section('title', __('Produk Kami').' | ISS')
@section('meta_description', __('Jelajahi produk alat kesehatan PT Interskala Sehat Sejahtera: hemodialisis, rapid test, diagnostik, laboratorium, dan peralatan rumah sakit.'))

@section('content')
    @php
        $productsHero = \App\Models\CmsSection::content('products.hero');
        $productsPortfolio = \App\Models\CmsSection::content('products.portfolio');
        $productsCategoriesSection = \App\Models\CmsSection::content('products.categories');
        $productsServices = \App\Models\CmsSection::content('products.services');
        $services = collect(\App\Models\CmsSection::serviceItems($productsServices))
            ->where('status', 'published');
        $productsComparison = \App\Models\CmsSection::content('products.comparison');
        $comparisonItems = collect(\App\Models\CmsSection::comparisonItems($productsComparison))
            ->where('status', 'published')
            ->values();
        $productsBundles = \App\Models\CmsSection::content('products.bundles');
        $bundles = collect(\App\Models\CmsSection::bundleItems($productsBundles))
            ->where('status', 'published');
        $productCategories = collect(\App\Models\CmsSection::productCategories(\App\Models\CmsSection::content('products.categories')))
            ->where('status', 'published')
            ->values();
        $categoryNames = $productCategories->pluck('name', 'slug');
        $products = collect([
            ['slug' => 'mk-hd2', 'name' => 'MK-HD2', 'filter' => 'hemodialisa', 'image' => 'images/products/mk-hd2-product.png', 'desc' => 'Mesin Hemodialisa'],
            ['slug' => 'mk-hd1', 'name' => 'MK-HD1', 'filter' => 'hemodialisa', 'image' => 'images/products/mk-hd1-product.png', 'desc' => 'Mesin Hemodialisa'],
            ['slug' => 'typhoid-igg-igm', 'name' => 'Typhoid IgG/IgM', 'filter' => 'rapid', 'image' => 'images/products/typhoid.png', 'desc' => 'Rapid Test Typhoid'],
            ['slug' => 'malaria-pvpf', 'name' => 'Malaria P. vivax/P. falciparum', 'filter' => 'rapid', 'image' => 'images/products/malaria-pvpf.png', 'desc' => 'Rapid Test Malaria'],
            ['slug' => 'malaria-pfpan', 'name' => 'Malaria Pf/Pan', 'filter' => 'rapid', 'image' => 'images/products/malaria-pfpan.png', 'desc' => 'Rapid Test Malaria'],
            ['slug' => 'mk-bc01', 'name' => 'MK-BC01', 'filter' => 'patient-care', 'image' => 'images/products/mkcells-bedside-cabinet.png', 'desc' => 'Bedside Cabinet'],
            ['slug' => 'mk-3c', 'name' => 'MK-3C', 'filter' => 'patient-care', 'image' => 'images/products/mkcells-hospital-bed.png', 'desc' => 'Hospital Bed'],
            ['slug' => 'mk-bs25a', 'name' => 'MK-BS25A', 'filter' => 'patient-care', 'image' => 'images/products/mkcells-baby-scale.png', 'desc' => 'Baby Scale'],
            ['slug' => 'mkcells-patient-monitor', 'name' => 'Patient Monitor', 'filter' => 'patient-care', 'image' => 'images/products/mkcells-patient-monitor.png', 'desc' => 'Patient Monitor'],
        ])->filter(fn (array $product): bool => $productCategories->contains('slug', $product['filter']))->values();
    @endphp
    {{-- Hero --}}
    @if (($productsHero['status'] ?? 'published') === 'published')
        <section id="produk-hero" class="relative isolate overflow-hidden bg-[#0A303E] text-white">
            <img
                src="{{ asset($productsHero['hero_image'] ?? 'images/hero-dialysis.jpg') }}"
                alt="{{ $productsHero['hero_image_alt'] ?? 'Mesin hemodialisis di fasilitas kesehatan' }}"
                class="absolute inset-0 h-full w-full object-cover object-[70%_45%] opacity-90"
            >
            <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(10, 48, 62, 0.82) 0%, rgba(10, 48, 62, 0.60) 50%, rgba(10, 48, 62, 0.28) 100%);" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A303E]/35 via-transparent to-[#0A303E]/10" aria-hidden="true"></div>

            <div class="relative mx-auto flex min-h-[420px] w-full max-w-[1342px] flex-col justify-center px-6 py-16 lg:px-8">
                <nav class="text-[11px] font-medium text-white/55" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="transition hover:text-white">{{ __('Beranda') }}</a>
                    <span class="mx-1.5 text-white/35">/</span>
                    <span class="text-white/80">{{ $productsHero['hero_breadcrumb'] ?? __('Produk') }}</span>
                </nav>
                <h1 class="mt-4 font-serif text-[2.6rem] font-medium leading-none tracking-[-0.02em] text-white sm:text-[3.4rem] lg:text-[4.15rem]">
                    {{ $productsHero['hero_title'] ?? __('Produk Kami') }}
                </h1>
            </div>
        </section>
    @endif

    {{-- Portfolio Intro --}}
    @if (($productsPortfolio['status'] ?? 'published') === 'published')
        <section class="bg-white py-14 lg:py-20" aria-labelledby="portfolio-title">
            <div class="mx-auto grid w-full max-w-[1342px] gap-10 px-6 lg:grid-cols-[minmax(0,1fr)_1px_minmax(0,1fr)] lg:gap-14 lg:px-8">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $productsPortfolio['eyebrow'] }}</p>
                    <h2 id="portfolio-title" class="mt-4 max-w-[520px] font-serif text-[2rem] font-medium leading-[1.15] text-[#0A303E] sm:text-[2.5rem]">
                        {{ $productsPortfolio['title'] }}
                    </h2>
                    <p class="mt-5 max-w-[520px] text-sm leading-7 text-[#5B6B70]">
                        {{ $productsPortfolio['description'] }}
                    </p>
                    <p class="mt-4 text-sm font-semibold text-[#0A303E]">
                        {{ $productsPortfolio['note'] }}
                    </p>
                </div>

                <div class="hidden bg-[#E1E8EA] lg:block" aria-hidden="true"></div>

                <div class="lg:pt-8">
                    <div class="grid h-[52px] w-[52px] place-items-center overflow-hidden rounded-[12px] bg-[#E6F7FA] text-[#1B84A3]">
                        @if (! empty($productsPortfolio['panel_icon']))
                            <img src="{{ asset($productsPortfolio['panel_icon']) }}" alt="{{ $productsPortfolio['panel_icon_alt'] ?? '' }}" class="h-full w-full object-contain">
                        @else
                            <x-icon name="layers" class="h-6 w-6" />
                        @endif
                    </div>
                    <h3 class="mt-6 font-serif text-[1.5rem] font-medium text-[#0A303E]">{{ $productsPortfolio['panel_title'] }}</h3>
                    <p class="mt-4 max-w-[470px] text-sm leading-7 text-[#5B6B70]">
                        {{ $productsPortfolio['panel_text'] }}
                    </p>
                </div>
            </div>
        </section>
    @endif

    {{-- Bundling --}}
    @if (($productsBundles['status'] ?? 'published') === 'published' && $bundles->isNotEmpty())
    <section class="bg-white pb-16 lg:pb-20" aria-labelledby="bundling-title">
        <div class="mx-auto w-full max-w-[1342px] px-6 lg:px-8">
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ __($productsBundles['eyebrow'] ?? 'Bundling Paket') }}</p>
            <h2 id="bundling-title" class="mt-3 font-serif text-[2rem] font-medium leading-[1.15] text-[#0A303E] sm:text-[2.5rem]">
                {{ __($productsBundles['title'] ?? 'Satu Paket untuk Beragam Kebutuhan Kesehatan') }}
            </h2>
            <p class="mt-3 max-w-[620px] text-sm leading-7 text-[#5B6B70]">
                {{ __($productsBundles['description'] ?? '') }}
            </p>

            <div class="mt-8 grid gap-6 md:grid-cols-2">
                @foreach ($bundles as $bundle)
                    <article class="grid overflow-hidden rounded-[2px] border border-[#DFE6E8] bg-white sm:grid-cols-[1.15fr_1fr]">
                        <img src="{{ asset($bundle['image']) }}" alt="{{ $bundle['image_alt'] ?? $bundle['label'] }}" class="h-full min-h-[210px] w-full object-cover" loading="lazy">
                        <div class="flex flex-col p-5">
                            <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-[#1B84A3]">{{ __($bundle['label']) }}</p>
                            <p class="mt-3 text-xs leading-6 text-[#5B6B70]">
                                {{ __($bundle['description'] ?? '') }}
                            </p>
                            <a href="{{ route('bundle.show', $bundle['id']) }}" class="mt-auto inline-flex items-center justify-between gap-3 pt-6 text-[11px] font-bold text-[#0A303E]">
                                {{ __($productsBundles['link_label'] ?? 'View product profile') }}
                                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Catalog --}}
    <section id="catalog" class="overflow-hidden rounded-t-[34px] bg-[#F4F5F5]" aria-labelledby="catalog-title">
        <div class="bg-[#D5D6D6]">
            <div class="mx-auto flex w-full max-w-[1466px] px-5 sm:px-6 lg:px-8">
                <button type="button" class="catalog-tab is-active" data-tab-target="products" aria-selected="true">{{ __('Produk Kami') }}</button>
                @if (($productsServices['status'] ?? 'published') === 'published')
                    <button type="button" class="catalog-tab" data-tab-target="services" aria-selected="false">{{ __('Layanan Kami') }}</button>
                @endif
            </div>
        </div>

        <div data-tab-panel="products">
        <div class="mx-auto w-full max-w-[1342px] px-6 py-10 lg:px-8 lg:py-12">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ __('Portfolio Produk') }}</p>
                    <h2 id="catalog-title" class="mt-3 font-serif text-[2rem] font-medium leading-[1.12] text-[#0A303E] sm:text-[2.7rem]">
                        {{ __('Jelajahi Produk Kami.') }}
                    </h2>
                    <p class="mt-2 max-w-[520px] text-sm leading-6 text-[#5B6B70]">
                        {{ __('Temukan produk yang tepat untuk kebutuhan fasilitas kesehatan Anda.') }}
                    </p>
                </div>
                <div class="shrink-0 text-left text-[11px] text-[#5B6B70] lg:text-right">
                    <p><span class="font-bold text-[#0A303E]"><span data-product-count>{{ $products->count() }}</span> {{ __('produk') }}</span></p>
                    <p class="mt-1">{{ __('Total katalog:') }} <span class="font-semibold text-[#0A303E]">{{ $products->count() }} {{ __('produk') }}</span></p>
                </div>
            </div>

            <div class="mt-7 flex max-w-[1100px] flex-wrap gap-2">
                <button type="button" class="product-filter is-active" data-product-filter="all">
                    <x-icon name="grid" class="h-3.5 w-3.5 text-[#1B84A3]" />
                    {{ __('All Products') }}
                </button>
                @foreach ($productCategories as $category)
                    <button type="button" class="product-filter" data-product-filter="{{ $category['slug'] }}">
                        <x-icon :name="$category['icon']" class="h-3.5 w-3.5" />
                        {{ __($category['name']) }}
                    </button>
                @endforeach
                <label class="product-filter"><span class="sr-only">{{ __('Pilih kategori') }}</span><select data-product-category class="bg-transparent text-inherit focus:outline-none"><option value="all">{{ __('All Categories') }}</option>@foreach ($productCategories as $category)<option value="{{ $category['slug'] }}">{{ __($category['name']) }}</option>@endforeach</select></label>
            </div>

            <div class="mt-6 flex flex-col gap-3 border-t border-[#D8E1E3] pt-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-3 text-[11px] text-[#5B6B70]">
                    <span class="inline-flex items-center gap-1.5 font-semibold text-[#0A303E]">
                        <x-icon name="check" class="h-3.5 w-3.5 text-[#1B84A3]" />
                        <span data-product-count>{{ $products->count() }}</span> {{ __('produk') }}
                    </span>
                    <button type="button" data-product-reset class="text-[11px] font-semibold text-[#1B84A3]">{{ __('Hapus filter') }}</button>
                </div>
                <div class="flex flex-col gap-2 sm:flex-row">
                    <label class="relative block">
                        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7C9299]" />
                        <input type="search" data-product-search placeholder="{{ __('Search by product name') }}" class="h-10 w-full rounded-[2px] border border-[#D5DEE0] bg-white pl-9 pr-3 text-[11px] text-[#0A303E] placeholder:text-[#8CA2AA] focus:border-[#1B84A3] focus:outline-none sm:w-[240px]">
                    </label>
                    <button type="button" class="inline-flex h-10 items-center justify-center gap-2 rounded-[2px] border border-[#D5DEE0] bg-white px-4 text-[11px] font-semibold text-[#0A303E]">
                        {{ __('Sort: Featured') }}
                        <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                    </button>
                </div>
            </div>

            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($products as $product)
                    <article data-product-card="{{ $product['filter'] }}" data-product-name="{{ __($product['name']) }} {{ __($product['desc']) }}" class="group overflow-hidden rounded-[5px] border border-[#DFE6E8] bg-white transition duration-300 hover:-translate-y-1 hover:border-[#9DD6DE] hover:shadow-[0_18px_35px_-20px_rgba(10,48,62,0.4)]">
                        <div class="relative aspect-[4/3] overflow-hidden bg-[#EEF3EF]">
                            <span class="absolute left-3 top-3 z-10 rounded-sm bg-white/95 px-2.5 py-1 text-[9px] font-semibold text-[#31544D]">{{ __($categoryNames[$product['filter']] ?? config('products.details.'.$product['slug'].'.category', $product['filter'])) }}</span>
                            <span class="absolute right-3 top-3 z-10 grid h-7 w-7 place-items-center rounded-full bg-white/95 text-[#168C79] transition group-hover:bg-[#168C79] group-hover:text-white"><x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></span>
                            <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="h-full w-full object-cover object-[center_30%] transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                        </div>
                        <div class="p-4">
                            <p class="text-[8px] font-bold uppercase tracking-[0.14em] text-[#1B84A3]">{{ __(config('products.details.'.$product['slug'].'.brand', 'MKCELLS')) }}</p>
                            <h3 class="mt-1 font-serif text-[1.1rem] font-medium leading-tight text-[#0A303E]">{{ __($product['name']) }}</h3>
                            <p class="mt-1 text-[10px] leading-4 text-[#5B6B70]">{{ __($product['desc']) }}</p>
                            <a href="{{ route('product.show', $product['slug']) }}" class="mt-4 flex items-center justify-between gap-3 border-t border-[#ECF0F1] pt-3 text-[10px] font-semibold text-[#1B84A3] transition hover:text-[#0A303E]">
                                {{ __('View product profile') }}
                                <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <p data-product-empty class="hidden py-12 text-center text-sm text-[#5B6B70]">{{ __('Produk tidak ditemukan. Coba kata kunci atau kategori lain.') }}</p>

            <div class="mt-12 grid gap-8 border-t border-[#D8E1E3] pt-8 md:grid-cols-3">
                @foreach ([
                    ['icon' => 'package', 'title' => 'Beragam Kebutuhan Medis', 'text' => 'Pilihan produk untuk berbagai kebutuhan layanan kesehatan.'],
                    ['icon' => 'info', 'title' => 'Informasi Produk', 'text' => 'Detail produk lengkap termasuk ketersediaan dan spesifikasi.'],
                    ['icon' => 'chat', 'title' => 'Konsultasi Pengadaan', 'text' => 'Tim kami siap membantu konsultasi kebutuhan dan pengadaan Anda.'],
                ] as $feature)
                    <div class="flex items-start gap-4">
                        <div class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-white text-[#1B84A3]">
                            <x-icon :name="$feature['icon']" class="h-4 w-4" />
                        </div>
                        <div>
                            <p class="text-[12px] font-bold text-[#0A303E]">{{ __($feature['title']) }}</p>
                            <p class="mt-1 text-[11px] leading-5 text-[#5B6B70]">{{ __($feature['text']) }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        </div>

        <div data-tab-panel="services" class="hidden">
            <div class="mx-auto w-full max-w-[1342px] px-6 py-10 lg:px-8 lg:py-12">
                <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                    <div>
                        <h2 class="font-serif text-[2rem] font-medium leading-[1.12] text-[#0A303E] sm:text-[2.7rem]">
                        {{ $productsServices['title'] }}
                        </h2>
                        <p class="mt-2 max-w-[560px] text-sm leading-6 text-[#5B6B70]">
                        {{ $productsServices['subtitle'] }}
                        </p>
                    </div>
                    <div class="shrink-0 text-left text-[11px] text-[#5B6B70] lg:text-right">
                        <p>{{ __('Show:') }} <span class="font-semibold text-[#0A303E]">{{ $services->count() }} {{ __('Layanan') }}</span></p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col gap-3 border-t border-[#D8E1E3] pt-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-center gap-2 text-[11px] text-[#5B6B70]">
                        <span class="h-2 w-2 rounded-full bg-[#55B948]"></span>
                        <span><span class="font-semibold text-[#0A303E]">{{ $services->count() }}</span> {{ __('services in the portfolio') }}</span>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <label class="relative block">
                            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7C9299]" />
                            <input type="text" placeholder="{{ __('Search by services or brand') }}" class="h-10 w-full rounded-[2px] border border-[#D5DEE0] bg-white pl-9 pr-3 text-[11px] text-[#0A303E] placeholder:text-[#8CA2AA] focus:border-[#1B84A3] focus:outline-none sm:w-[240px]">
                        </label>
                        <button type="button" class="inline-flex h-10 items-center justify-center gap-2 rounded-[2px] border border-[#D5DEE0] bg-white px-4 text-[11px] font-semibold text-[#0A303E]">
                            {{ __('Sort: Featured') }}
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>

                <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $service)
                        <article class="group overflow-hidden rounded-[5px] border border-[#DFE6E8] bg-white transition duration-300 hover:-translate-y-1 hover:border-[#9DD6DE] hover:shadow-[0_18px_35px_-20px_rgba(10,48,62,0.4)]">
                            <div class="relative aspect-[4/3] overflow-hidden bg-[#EEF3EF]">
                                <span class="absolute left-3 top-3 z-10 rounded-[2px] bg-white px-2.5 py-1 text-[9px] font-semibold text-[#0A303E]">{{ $service['badge'] }}</span>
                                <span class="absolute right-3 top-3 z-10 grid h-7 w-7 place-items-center rounded-full bg-white/90 text-[#1B84A3] transition group-hover:bg-[#168C79] group-hover:text-white">
                                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                </span>
                                @if (! empty($service['image']))
                                    <img src="{{ asset($service['image']) }}" alt="{{ $service['name'] }}" class="h-full w-full object-cover object-center transition duration-500 group-hover:scale-[1.05]" loading="lazy">
                                @endif
                            </div>
                            <div class="p-4">
                                <p class="text-[8px] font-bold uppercase tracking-[0.14em] text-[#1B84A3]">{{ $service['eyebrow'] }}</p>
                                <h3 class="mt-1 font-serif text-[1.1rem] font-medium leading-tight text-[#0A303E]">{{ $service['name'] }}</h3>
                                <p class="mt-1 text-[10px] leading-4 text-[#5B6B70]">{{ $service['description'] }}</p>
                                <a href="{{ url($service['url']) }}" class="mt-4 flex items-center justify-between gap-3 border-t border-[#ECF0F1] pt-3 text-[10px] font-semibold text-[#1B84A3] transition hover:text-[#0A303E]">
                                    {{ __('View product profile') }}
                                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="mt-10 grid gap-8 rounded-[2px] border border-[#D8E1E3] bg-white px-6 py-6 md:grid-cols-3">
                    @foreach ([
                        ['icon' => 'package', 'title' => 'Beragam Kebutuhan Medis', 'text' => 'Pilihan solusi untuk fasilitas kesehatan dan laboratorium.'],
                        ['icon' => 'info', 'title' => 'Informasi Produk', 'text' => 'Akses detail produk melalui katalog resmi ISS.'],
                        ['icon' => 'chat', 'title' => 'Konsultasi Pengadaan', 'text' => 'Hubungi tim sales untuk kebutuhan produk dan penawaran.'],
                    ] as $feature)
                        <div class="flex items-start gap-4">
                            <div class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-[#E6F7FA] text-[#1B84A3]">
                                <x-icon :name="$feature['icon']" class="h-4 w-4" />
                            </div>
                            <div>
                            <p class="text-[12px] font-bold text-[#0A303E]">{{ __($feature['title']) }}</p>
                            <p class="mt-1 text-[11px] leading-5 text-[#5B6B70]">{{ __($feature['text']) }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    {{-- Product Comparison --}}
    @if (($productsComparison['status'] ?? 'published') === 'published' && $comparisonItems->isNotEmpty())
    <section id="product-comparison" class="bg-white py-16 lg:py-24" aria-labelledby="compare-title">
        @php
            $compareProducts = [
                'mk-hdf' => [
                    'name' => 'MK-HDF',
                    'image' => 'images/products/mk-hdf-product.png',
                    'description' => 'MKCELLS MK-HDF Online is a modern hemodialysis machine equipped with an integrated system, designed to provide safe, efficient, and user-friendly dialysis care.',
                    'features' => [
                        ['image' => 'images/products/features/feature-screen.png', 'title' => 'User Friendly Operation Design'],
                        ['image' => 'images/products/features/feature-balance-system.png', 'title' => 'Advanced Balance System', 'text' => 'Online Adequacy & Quick Dialysate 100 ml/mnt'],
                        ['image' => 'images/products/features/feature-double-pump.png', 'title' => 'Accurate Double Pump System'],
                        ['image' => 'images/products/features/feature-filter.png', 'title' => 'Double Ultra Filter Endotoxin'],
                    ],
                    'specs' => [
                        'Blood Flow Rate' => '0.30–600 ml/min',
                        'Dialysate Flow Rate' => '100–1000 ml/min',
                        'Display' => '15 inch',
                        'Dimensions (W × D × H)' => '465 × 785 × 1515 mm',
                        'Weight' => '87 kg',
                        'Power Supply' => '50/60 Hz',
                    ],
                ],
                'mk-hd2' => [
                    'name' => 'MK-HD2',
                    'image' => 'images/products/mk-hd2-product.png',
                    'description' => 'MKCELLS MK-HD2 is a modern hemodialysis machine equipped with an integrated system, designed to provide safe, efficient, and user-friendly dialysis care.',
                    'features' => [
                        ['image' => 'images/products/features/feature-screen.png', 'title' => 'User Friendly Touch Screen'],
                        ['image' => 'images/products/features/feature-blood-pump.png', 'title' => 'Accurate Blood Flow Control'],
                        ['image' => 'images/products/features/feature-safety-system.png', 'title' => 'Integrated Safety System'],
                        ['image' => 'images/products/features/feature-balance-system.png', 'title' => 'Advanced Balance System', 'text' => 'Online Adequacy & Quick Dialysate 100 ml/mnt'],
                    ],
                    'specs' => [
                        'Blood Flow Rate' => '0.30–600 ml/min',
                        'Dialysate Flow Rate' => '300–800 ml/min',
                        'Display' => '12 inch',
                        'Dimensions (W × D × H)' => '473 × 700 × 1500 mm',
                        'Weight' => '82 kg',
                        'Power Supply' => '50/60 Hz',
                    ],
                ],
                'mk-hd1' => [
                    'name' => 'MK-HD1',
                    'image' => 'images/products/mk-hd1-product.png',
                    'description' => 'MK-HD1 is an intelligent hemodialysis system featuring advanced safety monitoring, precise control, and automated operation to deliver reliable and efficient dialysis treatment.',
                    'features' => [
                        ['image' => 'images/products/features/feature-screen.png', 'title' => 'User Friendly Touch Screen'],
                        ['image' => 'images/products/features/feature-blood-pump.png', 'title' => 'Accurate Blood Flow Control'],
                        ['image' => 'images/products/features/feature-safety-system.png', 'title' => 'Integrated Safety System'],
                        ['image' => 'images/products/features/feature-balance-system.png', 'title' => 'Advanced Balance System', 'text' => 'Online Adequacy & Quick Dialysate 100 ml/mnt'],
                    ],
                    'specs' => [
                        'Blood Flow Rate' => '0.30–600 ml/min',
                        'Dialysate Flow Rate' => '300–800 ml/min',
                        'Display' => '12 inch',
                        'Dimensions (W × D × H)' => '473 × 700 × 1500 mm',
                        'Weight' => '82 kg',
                        'Power Supply' => '50/60 Hz',
                    ],
                ],
            ];
            $compareDefaults = $comparisonItems->pluck('slug')->all();
        @endphp

        <div class="mx-auto w-full max-w-[1200px] px-6 lg:px-8">
            <div class="mx-auto max-w-[720px] text-center">
                <h2 id="compare-title" class="font-serif text-[2rem] font-medium leading-[1.15] text-[#0A303E] sm:text-[2.6rem]">
                    {{ $productsComparison['title'] }}
                </h2>
                <p class="mt-4 text-sm leading-7 text-[#5B6B70]">
                    {{ $productsComparison['description'] }}
                </p>
            </div>

            <div class="mt-10 grid gap-10 md:grid-cols-3 md:gap-6 lg:mt-14 lg:gap-8">
                @foreach ($comparisonItems as $comparisonItem)
                    @php $default = $comparisonItem['slug']; @endphp
                    <div data-compare-column>
                        <label class="relative block">
                            <span class="sr-only">{{ __('Pilih produk') }}</span>
                            <select data-compare-select class="h-12 w-full appearance-none rounded-[2px] border border-[#D5DEE0] bg-white px-4 pr-10 text-sm font-semibold text-[#0A303E] focus:border-[#1B84A3] focus:outline-none">
                                @foreach ($comparisonItems as $optionItem)
                                    <option value="{{ $optionItem['slug'] }}" @selected($optionItem['slug'] === $default)>{{ __($optionItem['name']) }}</option>
                                @endforeach
                            </select>
                            <x-icon name="chevron-down" class="pointer-events-none absolute right-4 top-1/2 h-4 w-4 -translate-y-1/2 text-[#0A303E]" />
                        </label>

                        @foreach ($comparisonItems as $panelItem)
                            @php
                                $slug = $panelItem['slug'];
                                $compareProduct = $compareProducts[$slug] ?? ['features' => [], 'specs' => []];
                            @endphp
                            <div data-compare-panel="{{ $slug }}" class="{{ $slug === $default ? '' : 'hidden' }}">
                                <div class="mt-6 flex h-[240px] items-center justify-center sm:h-[260px]">
                                    <img src="{{ asset($panelItem['image']) }}" alt="{{ $panelItem['name'] }}" class="max-h-full w-auto max-w-full object-contain" loading="lazy">
                                </div>

                                <p class="mt-5 text-center text-[13px] leading-6 text-[#5B6B70]">{{ __($panelItem['description']) }}</p>

                                <div class="mt-4 flex justify-center">
                                    <a href="{{ url($panelItem['url'] ?: route('product.show', $slug)) }}" class="inline-flex items-center gap-2 text-[11px] font-semibold text-[#0A303E] transition hover:text-[#1B84A3]">
                                        {{ __('View product profile') }}
                                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                    </a>
                                </div>

                                <h3 class="mt-10 pb-2 text-center text-[12px] font-bold uppercase tracking-[0.12em] text-[#0A303E]">{{ __('Key Features') }}</h3>
                                <ul class="mt-6 space-y-6">
                                    @foreach ($compareProduct['features'] as $feature)
                                        <li class="text-center">
                                            <img src="{{ asset($feature['image']) }}" alt="" class="mx-auto h-12 w-auto object-contain" loading="lazy">
                                            <p class="mt-3 text-[12px] font-bold leading-5 text-[#0A303E]">{{ __($feature['title']) }}</p>
                                            @isset($feature['text'])
                                                <p class="mt-0.5 text-[10px] leading-4 text-[#5B6B70]">{{ __($feature['text']) }}</p>
                                            @endisset
                                        </li>
                                    @endforeach
                                </ul>

                                <h3 class="mt-10 pb-2 text-center text-[12px] font-bold uppercase tracking-[0.12em] text-[#0A303E]">{{ __('Spesifikasi') }}</h3>
                                <dl class="mt-2 text-[12px]">
                                    @foreach ($compareProduct['specs'] as $label => $value)
                                        <div class="border-b border-[#E3E9EA] py-2.5 text-center">
                                            <dt class="font-semibold text-[#0A303E]">{{ __($label) }}</dt>
                                            <dd class="mt-0.5 text-[#5B6B70]">{{ $value }}</dd>
                                        </div>
                                    @endforeach
                                </dl>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>

            <p class="mt-10 text-center text-[10px] leading-5 text-[#8CA2AA]">
                {{ $productsComparison['note'] }}
            </p>
        </div>
    </section>
    @endif

    {{-- CTA --}}
    <section class="bg-[#004961] text-white" aria-labelledby="cta-title">
        <div class="mx-auto flex w-full max-w-[1466px] flex-col gap-8 px-5 py-14 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8 lg:py-16">
            <h2 id="cta-title" class="max-w-[620px] font-serif text-[2rem] font-medium leading-[1.15] sm:text-[2.45rem]">
                {{ __('Butuh solusi alat') }}<br class="hidden sm:block">{{ __(' kesehatan untuk fasilitas') }}<br class="hidden sm:block">{{ __(' Anda?') }}
            </h2>
            <div class="flex shrink-0 flex-wrap gap-3">
                <a href="https://wa.me/6281113910912" target="_blank" rel="noopener noreferrer" class="inline-flex h-[52px] items-center justify-center gap-2 rounded-[2px] bg-[#99E0FF] px-6 text-sm font-semibold text-[#0A303E] transition hover:bg-[#b8ebff]">
                    <x-icon name="whatsapp" class="h-4 w-4" />
                    {{ __('WhatsApp') }}
                </a>
                <a href="{{ url('/#kontak') }}" class="inline-flex h-[52px] items-center justify-center rounded-[2px] border border-white/70 px-7 text-sm font-semibold text-white transition hover:bg-white/10">
                    {{ __('Kontak') }}
                </a>
            </div>
        </div>
    </section>
@endsection
