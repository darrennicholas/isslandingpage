@extends('layouts.site')

@section('title', __('Berita & Artikel').' | ISS')
@section('meta_description', __('Berita perusahaan, kegiatan terbaru, serta artikel edukasi dan wawasan medis dari PT Interskala Sehat Sejahtera.'))

@section('content')
    @php
        $newsHero = \App\Models\CmsSection::content('news.hero');
        $newsHighlights = \App\Models\CmsSection::content('news.highlights');
        $newsPublications = \App\Models\CmsSection::content('news.publications');
        $publications = collect(\App\Models\CmsSection::publicationItems($newsPublications))
            ->where('status', 'published')
            ->values();
        $publicationBeritaCount = $publications->where('type', 'berita')->count();
        $publicationArtikelCount = $publications->where('type', 'artikel')->count();
        $newsHighlightCards = $publications->where('type', 'berita')->take(2)->values();
        if ($newsHighlightCards->count() < 2) {
            $newsHighlightCards = $newsHighlightCards
                ->concat($publications->whereNotIn('id', $newsHighlightCards->pluck('id'))->take(2 - $newsHighlightCards->count()))
                ->values();
        }
    @endphp

    {{-- Hero --}}
    @if (($newsHero['status'] ?? 'published') === 'published')
    <section class="relative isolate overflow-hidden bg-[#0A303E] text-white">
        <img src="{{ asset($newsHero['hero_image_1'] ?? '') }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center opacity-45 md:hidden" aria-hidden="true">
        <div class="absolute inset-y-0 right-0 hidden w-[60%] items-center p-6 md:flex lg:p-8" aria-hidden="true">
            <div class="grid h-[400px] w-full grid-cols-2 grid-rows-2 gap-3">
                @foreach ([1, 2, 3, 4] as $index)
                    <div class="flex items-center justify-center overflow-hidden rounded-[16px] border border-white/10 bg-white/10 p-1.5">
                        <img src="{{ asset($newsHero["hero_image_{$index}"] ?? '') }}" alt="" class="max-h-full max-w-full rounded-[11px] object-contain">
                    </div>
                @endforeach
            </div>
        </div>
        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(10, 48, 62, 0.88) 0%, rgba(10, 48, 62, 0.65) 38%, rgba(10, 48, 62, 0.15) 100%);" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-[#0A303E]/10" aria-hidden="true"></div>

        <div class="relative mx-auto flex min-h-[480px] w-full max-w-[1342px] flex-col justify-center px-6 py-16 lg:px-8">
            <nav class="text-[11px] font-medium text-white/60" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-white">{{ __('Beranda') }}</a>
                <span class="mx-1.5 text-white/40">/</span>
                <span class="text-white/85">{{ $newsHero['breadcrumb'] }}</span>
            </nav>
            <h1 class="mt-4 font-serif text-[2.6rem] font-medium leading-none tracking-[-0.02em] text-white drop-shadow-[0_2px_16px_rgba(0,0,0,0.25)] sm:text-[3.4rem] lg:text-[4.75rem]">
                {{ $newsHero['title'] }}
            </h1>
        </div>
    </section>
    @endif

    {{-- Sorotan --}}
    @if (($newsHighlights['status'] ?? 'published') === 'published')
    <section class="bg-white py-12 lg:py-16" aria-labelledby="featured-title">
        <div class="mx-auto w-full max-w-[1342px] px-6 lg:px-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $newsHighlights['eyebrow'] }}</p>
                    <h2 id="featured-title" class="mt-3 font-serif text-[2rem] font-medium leading-none text-[#0A303E] sm:text-[2.4rem]">
                        {{ $newsHighlights['title'] }}
                    </h2>
                    <p class="mt-3 max-w-[640px] text-sm leading-6 text-[#5B6B70]">
                        {{ $newsHighlights['description'] }}
                    </p>
                </div>
                <a href="#ruang-publikasi" class="inline-flex items-center gap-2 text-[11px] font-bold text-[#1B84A3] transition hover:text-[#0A303E]">
                    {{ $newsHighlights['link_label'] }}
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            <div class="mt-8 grid gap-6 lg:grid-cols-[1.65fr_1fr]">
                <a href="#ruang-publikasi" class="group relative block min-h-[320px] overflow-hidden rounded-[2px] bg-[#0A303E] text-white">
                    <img src="{{ asset($newsHighlights['featured_image'] ?? '') }}" alt="{{ $newsHighlights['featured_title'] ?? '' }}" class="absolute inset-0 h-full w-full object-cover object-top opacity-85 transition duration-500 group-hover:scale-[1.02]">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#062F3A] via-[#0A303E]/45 to-transparent" aria-hidden="true"></div>
                    <div class="relative flex min-h-[320px] flex-col justify-end p-6 sm:p-8">
                        <p class="text-[9px] font-bold uppercase tracking-[0.16em] text-[#99E0FF]">{{ $newsHighlights['featured_meta'] }}</p>
                        <h3 class="mt-3 max-w-[560px] font-serif text-[1.7rem] font-medium leading-[1.2] sm:text-[2rem]">
                            {{ $newsHighlights['featured_title'] }}
                        </h3>
                        <p class="mt-3 max-w-[520px] text-xs leading-6 text-white/70">
                            {{ $newsHighlights['featured_description'] }}
                        </p>
                        <span class="mt-5 inline-flex items-center gap-2 text-[11px] font-bold">
                            {{ __('Baca Cerita') }}
                            <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                        </span>
                    </div>
                </a>

                <div class="grid gap-4">
                    @foreach ($newsHighlightCards as $highlight)
                        <a href="{{ route('news.show', $highlight['slug']) }}" class="group flex flex-col overflow-hidden rounded-[2px] border border-[#DFE6E8] bg-white transition hover:border-[#9DD6DE] hover:shadow-[0_12px_30px_-24px_rgba(10,48,62,0.35)] sm:flex-row">
                            <img src="{{ asset($highlight['image']) }}" alt="{{ $highlight['title'] }}" class="h-[180px] w-full shrink-0 object-cover object-top transition duration-300 group-hover:scale-[1.02] sm:h-[148px] sm:w-[42%]">
                            <div class="flex flex-col justify-center p-4">
                                <p class="text-[8px] font-bold uppercase tracking-[0.12em] text-[#1B84A3]">{{ $highlight['category'] }} &middot; {{ $highlight['tag'] }}</p>
                                <h3 class="mt-2 font-serif text-[15px] font-medium leading-[1.35] text-[#0A303E]">{{ $highlight['title'] }}</h3>
                                <span class="mt-3 inline-flex items-center gap-2 text-[10px] font-semibold text-[#1B84A3]">
                                    {{ __('Baca Selengkapnya') }}
                                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Ruang Publikasi --}}
    @if (($newsPublications['status'] ?? 'published') === 'published')
    <section id="ruang-publikasi" class="bg-white pb-16 pt-4 lg:pb-20" aria-labelledby="publications-title">
        <div class="mx-auto w-full max-w-[1342px] px-6 lg:px-8">
            <div class="border-t border-[#E2E8E9] pt-10">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $newsPublications['eyebrow'] }}</p>
                <h2 id="publications-title" class="mt-3 font-serif text-[2rem] font-medium leading-none text-[#0A303E] sm:text-[2.4rem]">
                    {{ $newsPublications['title'] }}
                </h2>
                <p class="mt-3 max-w-[640px] text-sm leading-6 text-[#5B6B70]">
                    {{ $newsPublications['description'] }}
                </p>

                <div class="mt-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="flex flex-wrap gap-2">
                        <button type="button" class="news-filter is-active" data-news-filter="all">{{ __('Semua') }} <span>{{ str_pad((string) $publications->count(), 2, '0', STR_PAD_LEFT) }}</span></button>
                        <button type="button" class="news-filter" data-news-filter="berita">{{ __('Berita') }} <span>{{ str_pad((string) $publicationBeritaCount, 2, '0', STR_PAD_LEFT) }}</span></button>
                        <button type="button" class="news-filter" data-news-filter="artikel">{{ __('Artikel') }} <span>{{ str_pad((string) $publicationArtikelCount, 2, '0', STR_PAD_LEFT) }}</span></button>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <label class="relative block">
                            <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#7C9299]" />
                            <input type="text" placeholder="{{ __('Cari berita atau artikel...') }}" class="h-10 w-full rounded-[2px] border border-[#D5DEE0] bg-white pl-9 pr-3 text-[11px] text-[#0A303E] placeholder:text-[#8CA2AA] focus:border-[#1B84A3] focus:outline-none sm:w-[230px]">
                        </label>
                        <button type="button" class="inline-flex h-10 items-center justify-center gap-2 rounded-[2px] border border-[#D5DEE0] bg-white px-4 text-[11px] font-semibold text-[#0A303E]">
                            {{ __('Urutkan terbaru') }}
                            <x-icon name="chevron-down" class="h-3.5 w-3.5" />
                        </button>
                    </div>
                </div>

                <p data-news-count class="mt-5 text-[11px] text-[#5B6B70]">{{ $publications->count() }} {{ __('publikasi ditemukan.') }}</p>

                <div class="mt-5 grid gap-5 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($publications as $publication)
                        <article data-news-card="{{ $publication['type'] }}" class="group overflow-hidden rounded-[2px] border border-[#DFE6E8] bg-white transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_35px_-24px_rgba(10,48,62,0.3)]">
                            <div class="relative aspect-[16/9] overflow-hidden">
                                @if (! empty($publication['image']))
                                    <img src="{{ asset($publication['image']) }}" alt="{{ $publication['title'] }}" class="h-full w-full object-cover object-top transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                                @endif
                                <span class="absolute left-3 top-3 rounded-[2px] bg-[#1B84A3] px-2 py-1 text-[8px] font-bold uppercase tracking-[0.1em] text-white">{{ $publication['category'] }}</span>
                                <span class="absolute right-3 top-3 grid h-6 w-6 place-items-center rounded-[2px] bg-white/90 text-[#1B84A3]">
                                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                                </span>
                            </div>
                            <div class="p-4">
                                <p class="text-[9px] font-medium text-[#8CA2AA]">{{ $publication['date'] }} &middot; {{ $publication['tag'] }}</p>
                                <h3 class="mt-2 font-serif text-[1.1rem] font-medium leading-[1.35] text-[#0A303E]">{{ $publication['title'] }}</h3>
                                <p class="mt-2 text-[11px] leading-5 text-[#5B6B70]">{{ $publication['excerpt'] }}</p>
                                <a href="{{ route('news.show', $publication['slug']) }}" class="mt-4 flex items-center justify-between gap-3 border-t border-[#ECF0F1] pt-3 text-[10px] font-semibold text-[#1B84A3] transition hover:text-[#0A303E]">
                                    {{ __('Baca Selengkapnya') }}
                                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                                </a>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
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
