@extends('layouts.site')

@section('title', __($bundle['label']).' | ISS')
@section('meta_description', __($bundle['description']))

@section('content')
    @php
        $customFeatures = collect(preg_split('/\r\n|\r|\n/', (string) ($bundle['features'] ?? '')))
            ->map(fn (string $line): string => trim($line))
            ->filter()
            ->map(function (string $line): array {
                [$name, $spec] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');

                return ['name' => $name, 'spec' => $spec];
            });

        if ($customFeatures->isEmpty()) {
            $customFeatures = $products->flatMap(fn ($product) => collect($product['specs'])->map(fn ($spec) => ['name' => $product['name'], 'spec' => $spec]));
        }

        $packageFeatures = $customFeatures;
        $detailImage = ($bundle['detail_image'] ?? '') ?: (($bundle['image'] ?? '') ?: $featuredProduct['image']);
        $detailTitle = ($bundle['detail_title'] ?? '') ?: $bundle['label'];
        $detailDescription = ($bundle['detail_description'] ?? '') ?: $bundle['description'];
        $relatedProducts = ($bundle['related_products'] ?? '') ?: $products->pluck('name')->map(fn ($name) => __($name))->join(', ');
        $primaryUrl = ($bundle['primary_button_url'] ?? '') ?: route('product.show', 'mk-hd2');
        $secondaryUrl = ($bundle['secondary_button_url'] ?? '') ?: 'https://wa.me/6281113910912';
    @endphp

    <section class="bg-white py-10 lg:py-16">
        <div class="mx-auto w-full max-w-[1100px] px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-12">
                <div>
                    <a href="{{ route('products') }}#bundling-title" class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-[#1B84A3] hover:text-[#0A303E]">
                        <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                        {{ __('Kembali ke halaman produk') }}
                    </a>
                    <div class="relative grid h-[360px] place-items-center overflow-hidden rounded-[4px] bg-[#EEF6F1] p-8 sm:h-[420px]">
                        <span class="absolute left-4 top-4 rounded-sm bg-white px-3 py-1.5 text-[10px] font-semibold text-[#0A303E]">{{ __($bundle['product_image_label'] ?: 'Product Image') }}</span>
                        <span class="absolute right-4 top-4 grid h-12 w-16 place-items-center rounded-sm bg-white p-2"><img src="{{ asset($bundle['detail_logo'] ?: 'images/mkcells-logo-crop.png') }}" alt="{{ __($bundle['brand'] ?: 'MKCells') }}" class="max-h-full max-w-full object-contain"></span>
                        <img src="{{ asset($detailImage) }}" alt="{{ __($detailTitle) }}" class="max-h-full max-w-full object-contain">
                    </div>
                </div>

                <div class="pt-8 lg:pt-12">
                    <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.16em] text-[#1B9B86]"><span class="h-1.5 w-1.5 rounded-full bg-[#1B9B86]"></span>{{ __($bundle['category'] ?: 'Hemodialisa') }}</p>
                    <h1 class="mt-4 font-serif text-4xl font-semibold leading-tight text-[#0A303E] sm:text-5xl">{{ __($detailTitle) }}</h1>
                    <p class="mt-3 inline-block bg-[#EEF7EF] px-3 py-2 text-xs font-semibold text-[#356B57]">{{ __($bundle['badge'] ?: 'Solusi Hemodialisis') }}</p>
                    <p class="mt-7 text-sm leading-7 text-[#718087]">{{ __($detailDescription) }}</p>

                    <dl class="mt-7 divide-y divide-[#E5EBE9] border-y border-[#E5EBE9] text-xs">
                        <div class="grid grid-cols-[120px_1fr] gap-4 py-4"><dt class="font-semibold text-[#31544D]">{{ __('Merek') }}</dt><dd class="text-[#718087]">{{ __($bundle['brand'] ?: $featuredProduct['brand']) }}</dd></div>
                        <div class="grid grid-cols-[120px_1fr] gap-4 py-4"><dt class="font-semibold text-[#31544D]">{{ __('Produk terkait') }}</dt><dd class="text-[#718087]">{{ $relatedProducts }}</dd></div>
                    </dl>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ url($primaryUrl) }}" class="inline-flex h-11 items-center gap-2 rounded-[2px] bg-[#0A303E] px-5 text-xs font-semibold text-white hover:bg-[#145267]">{{ __($bundle['primary_button_label'] ?: 'Lihat produk') }} <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                        <a href="{{ url($secondaryUrl) }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center rounded-[2px] bg-[#55A8D9] px-5 text-xs font-semibold text-white hover:bg-[#398fc2]">{{ __($bundle['secondary_button_label'] ?: 'Contact Sales') }}</a>
                    </div>
                </div>
            </div>

            <section class="mt-16 lg:mt-24" aria-labelledby="overview-title">
                <h2 id="overview-title" class="border-b border-[#E5EBE9] pb-4 font-serif text-3xl font-semibold text-[#0A303E]">{{ __($bundle['overview_title'] ?: 'Ringkasan Paket') }}</h2>
                <p class="mt-3 text-xs leading-6 text-[#8A9A9B]">{{ __($bundle['overview_text'] ?: $detailDescription) }}</p>
                <ul class="mt-8 grid gap-2 md:grid-cols-2">
                    @foreach ($packageFeatures as $feature)
                        <li class="flex gap-3 bg-[#F0F7F1] px-4 py-3 text-xs leading-5 text-[#718087]"><span class="font-bold text-[#1B9B86]">✓</span><span><strong class="font-semibold text-[#526E68]">{{ __($feature['name']) }}</strong>@if ($feature['spec'] !== '') — {{ __($feature['spec']) }}@endif</span></li>
                    @endforeach
                </ul>
                <p class="mt-6 border-t border-[#E5EBE9] pt-4 text-[10px] leading-5 text-[#98A5A6]">{{ __($bundle['overview_note'] ?: 'Informasi di atas berasal dari spesifikasi produk yang tercantum di katalog ISS. Untuk dokumen resmi dan ketersediaan, silakan hubungi tim ISS.') }}</p>
            </section>
        </div>
    </section>

    <section class="bg-white py-16 lg:py-20" aria-labelledby="compare-title">
        <div class="mx-auto flex w-full max-w-[1100px] flex-col gap-6 px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#1B84A3]">{{ __($bundle['compare_eyebrow'] ?: 'Perbandingan Produk') }}</p>
                <h2 id="compare-title" class="mt-3 font-serif text-3xl font-semibold leading-tight text-[#0A303E] sm:text-4xl">{{ __($bundle['compare_title'] ?: 'Masih Mencari Produk yang Paling Sesuai?') }}</h2>
                <p class="mt-3 max-w-[720px] text-xs leading-6 text-[#5B6B70]">{{ __($bundle['compare_text'] ?: 'Bandingkan pilihan produk hemodialisis yang tersedia untuk menemukan yang sesuai dengan kebutuhan fasilitas kesehatan Anda.') }}</p>
            </div>
            <a href="{{ url($bundle['compare_button_url'] ?: route('products').'#product-comparison') }}" class="inline-flex h-11 shrink-0 items-center justify-center bg-[#00718C] px-5 text-xs font-semibold text-white transition hover:bg-[#00566C]">{{ __($bundle['compare_button_label'] ?: 'Bandingkan Produk') }}</a>
        </div>
    </section>

    @if ($discoverProducts->isNotEmpty())
        <section id="discover-more" class="bg-[#F4F7F4] py-14 lg:py-20" aria-labelledby="discover-title">
            <div class="mx-auto w-full max-w-[1100px] px-6 lg:px-8">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#168C79]">{{ __($bundle['discover_eyebrow'] ?: 'Produk Lainnya') }}</p>
                        <h2 id="discover-title" class="mt-3 font-serif text-3xl font-semibold text-[#0A303E]">{{ __($bundle['discover_title'] ?: 'Produk Hemodialisis Lainnya') }}</h2>
                    </div>
                    <a href="{{ url($bundle['discover_link_url'] ?: route('products').'#catalog') }}" class="shrink-0 text-[10px] font-semibold text-[#168C79] underline underline-offset-4">{{ __($bundle['discover_link_label'] ?: 'Jelajahi Semua Produk') }} ↗</a>
                </div>
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($discoverProducts as $slug => $product)
                        <article class="overflow-hidden rounded-[4px] border border-[#DFE6E8] bg-white">
                            <a href="{{ route('product.show', $slug) }}" class="relative block aspect-[4/3] bg-[#EEF6F1] p-5">
                                <span class="absolute left-3 top-3 rounded-sm bg-white px-2.5 py-1 text-[9px] font-semibold text-[#31544D]">{{ __($product['category']) }}</span>
                                <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="h-full w-full object-contain" loading="lazy">
                            </a>
                            <div class="p-4">
                                <p class="text-[9px] font-bold uppercase tracking-wider text-[#168C79]">{{ __($product['brand']) }}</p>
                                <h3 class="mt-2 font-serif text-lg font-semibold text-[#0A303E]">{{ __($product['name']) }}</h3>
                                <p class="mt-2 line-clamp-2 text-[10px] leading-5 text-[#8A9A9B]">{{ __($product['description']) }}</p>
                                <a href="{{ route('product.show', $slug) }}" class="mt-4 flex items-center justify-between border-t border-[#ECF0F1] pt-3 text-xs font-semibold text-[#168C79]">{{ __('Lihat Profil Produk') }} <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    @include('partials.site-cta')
@endsection
