@extends('layouts.site')

@section('title', __($product['name']).' | ISS')
@section('meta_description', __($product['description']))

@section('content')
    @php
        $detailPage = $detailPage ?? \App\Models\CmsSection::content('products.detail');
        $relatedProducts = $relatedProducts ?? collect();
        $resolveDetailUrl = function (?string $url): string {
            $url = trim((string) $url);

            if ($url === '') {
                return '#';
            }

            if ($url === '#kontak' || $url === '/kontak') {
                return route('contact');
            }

            if (preg_match('/^(https?:\/\/|#|mailto:|tel:)/', $url)) {
                return $url;
            }

            return url($url);
        };
        $primaryDetailUrl = $resolveDetailUrl($detailPage['detail_primary_button_url'] ?? 'https://wa.me/6281113910912');
        $secondaryDetailUrl = $resolveDetailUrl($detailPage['detail_secondary_button_url'] ?? '/kontak');
    @endphp

    <section class="bg-white py-10 lg:py-16">
        <div class="mx-auto w-full max-w-[1100px] px-6 lg:px-8">
            <div class="grid gap-10 lg:grid-cols-2 lg:gap-12">
                <div>
                    <a href="{{ route('products') }}#catalog" class="mb-4 inline-flex items-center gap-2 text-xs font-semibold text-[#1B84A3] hover:text-[#0A303E]">
                        <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                        {{ __($detailPage['detail_back_label'] ?: 'Kembali ke halaman produk') }}
                    </a>
                    <div class="relative grid h-[360px] place-items-center overflow-hidden rounded-[4px] bg-[#EEF6F1] p-8 sm:h-[420px]">
                        <span class="absolute left-4 top-4 rounded-sm bg-white px-3 py-1.5 text-[10px] font-semibold text-[#0A303E]">{{ __($detailPage['detail_photo_label'] ?: 'Foto Produk') }}</span>
                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="max-h-full max-w-full object-contain">
                    </div>
                </div>

                <div class="pt-8 lg:pt-12">
                    <p class="flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.16em] text-[#1B9B86]">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#1B9B86]"></span>
                        {{ __($product['category']) }}
                    </p>
                    <h1 class="mt-4 font-serif text-4xl font-semibold leading-tight text-[#0A303E] sm:text-5xl">{{ __($product['name']) }}</h1>
                    @if (! empty($product['type']))
                        <p class="mt-3 inline-block bg-[#EEF7EF] px-3 py-2 text-xs font-semibold text-[#356B57]">{{ __($product['type']) }}</p>
                    @endif
                    <p class="mt-7 text-sm leading-7 text-[#718087]">{{ __($product['description']) }}</p>

                    <dl class="mt-7 divide-y divide-[#E5EBE9] border-y border-[#E5EBE9] text-xs">
                        <div class="grid grid-cols-[120px_1fr] gap-4 py-4"><dt class="font-semibold text-[#31544D]">{{ __($detailPage['detail_type_label'] ?: 'Jenis produk') }}</dt><dd class="text-[#718087]">{{ __($product['type'] ?: '—') }}</dd></div>
                        <div class="grid grid-cols-[120px_1fr] gap-4 py-4"><dt class="font-semibold text-[#31544D]">{{ __($detailPage['detail_category_label'] ?: 'Kategori') }}</dt><dd class="text-[#718087]">{{ __($product['category']) }}</dd></div>
                        <div class="grid grid-cols-[120px_1fr] gap-4 py-4"><dt class="font-semibold text-[#31544D]">{{ __($detailPage['detail_brand_label'] ?: 'Merek') }}</dt><dd class="text-[#718087]">{{ __($product['brand']) }}</dd></div>
                    </dl>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ $primaryDetailUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 items-center gap-2 rounded-[2px] bg-[#0A303E] px-5 text-xs font-semibold text-white hover:bg-[#145267]">{{ __($detailPage['detail_primary_button_label'] ?: 'Tanya produk') }} <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                        <a href="{{ $secondaryDetailUrl }}" class="inline-flex h-11 items-center rounded-[2px] bg-[#55A8D9] px-5 text-xs font-semibold text-white hover:bg-[#398fc2]">{{ __($detailPage['detail_secondary_button_label'] ?: 'Hubungi sales') }}</a>
                    </div>
                </div>
            </div>

            <section class="mt-16 lg:mt-24" aria-labelledby="overview-title">
                <h2 id="overview-title" class="border-b border-[#E5EBE9] pb-4 font-serif text-3xl font-semibold text-[#0A303E]">{{ __($detailPage['detail_overview_title'] ?: 'Product overview') }}</h2>
                <div class="grid gap-10 py-8 md:grid-cols-[1.15fr_1fr]">
                    <div>
                        <h3 class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#168C79]">{{ __($detailPage['detail_specs_title'] ?: 'Spesifikasi produk') }}</h3>
                        <ul class="mt-4 space-y-2">
                            @foreach ($product['specs'] ?? [] as $spec)
                                <li class="flex gap-3 bg-[#F0F7F1] px-4 py-3 text-xs leading-5 text-[#718087]"><span class="font-bold text-[#1B9B86]">✓</span>{{ __($spec) }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <div>
                        <h3 class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#168C79]">{{ __($detailPage['detail_about_title'] ?: 'Tentang produk ini') }}</h3>
                        <div class="mt-3 space-y-3 text-xs leading-6 text-[#718087]">
                            @foreach ($product['about'] ?? [] as $paragraph)
                                <p>{{ __($paragraph) }}</p>
                            @endforeach
                        </div>
                    </div>
                </div>
                <p class="border-t border-[#E5EBE9] pt-4 text-[10px] leading-5 text-[#98A5A6]">{{ __($detailPage['detail_overview_note'] ?: 'Spesifikasi pada halaman ini mengikuti informasi katalog yang tersedia. Untuk lembar teknis resmi dan ketersediaan, silakan hubungi tim ISS.') }}</p>
            </section>
        </div>
    </section>

    @if ($relatedProducts->isNotEmpty())
        <section class="bg-[#F4F7F4] py-14 lg:py-20">
            <div class="mx-auto w-full max-w-[1100px] px-6 lg:px-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#168C79]">{{ __($detailPage['detail_related_eyebrow'] ?: 'Temukan lainnya') }}</p>
                <h2 class="mt-3 font-serif text-3xl font-semibold text-[#0A303E]">{{ __($detailPage['detail_related_title_prefix'] ?: 'Produk lainnya di kategori') }} {{ __($product['category']) }}</h2>
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($relatedProducts as $slug => $related)
                        <article class="overflow-hidden border border-[#DFE6E8] bg-white">
                            <a href="{{ route('product.show', $slug) }}" class="block aspect-[4/3] bg-[#EEF6F1] p-5"><img src="{{ asset($related['image']) }}" alt="{{ $related['name'] }}" class="h-full w-full object-contain" loading="lazy"></a>
                            <div class="p-4"><p class="text-[9px] font-bold uppercase tracking-wider text-[#168C79]">{{ __($related['category']) }}</p><h3 class="mt-2 font-serif text-lg font-semibold text-[#0A303E]">{{ __($related['name']) }}</h3><a href="{{ route('product.show', $slug) }}" class="mt-4 flex items-center justify-between border-t border-[#ECF0F1] pt-3 text-xs font-semibold text-[#1B84A3]">{{ __($detailPage['detail_related_link_label'] ?: 'Lihat detail produk') }} <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a></div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    @include('partials.site-cta')
@endsection
