@extends('layouts.site')

@section('title', __('Beranda').' | ISS')
@section('meta_description', __('PT Interskala Sehat Sejahtera mengimpor dan mendistribusikan alat kesehatan berkualitas ke seluruh Indonesia, dengan fokus pada solusi hemodialisis.'))

@section('content')
    @php
        $hero = \App\Models\CmsSection::content('home.hero');
        $stats = \App\Models\CmsSection::content('home.stats');
        $distribution = \App\Models\CmsSection::content('home.distribution');
        $categories = \App\Models\CmsSection::content('home.categories');
        $categoryCards = collect(\App\Models\CmsSection::categoryCards($categories))->where('status', 'published');
        $newsSection = \App\Models\CmsSection::content('home.news');
        $newsItems = collect(\App\Models\CmsSection::newsItems($newsSection))->where('status', 'published');
        $cta = \App\Models\CmsSection::content('home.cta');

        $heroSlides = collect(\App\Models\CmsSection::heroSlides($hero))
            ->where('status', 'published')
            ->values();

        $resolveUrl = function (?string $url): string {
            $url = trim((string) $url);

            if ($url === '') {
                return '#';
            }

            if (preg_match('/^(https?:\/\/|#|mailto:|tel:)/', $url)) {
                return $url;
            }

            return url($url);
        };

        $heroHeadingLines = trim((string) ($hero['headline'] ?? '')) !== ''
            ? collect(preg_split('/\r\n|\r|\n/', (string) $hero['headline']))->map(fn ($line) => trim($line))->filter()->values()
            : collect([1, 2, 3, 4])
                ->map(fn ($line) => trim((string) ($hero["heading_line_{$line}"] ?? '')))
                ->filter()
                ->values();
        $heroAlignment = in_array($hero['text_alignment'] ?? 'left', ['left', 'center', 'right'], true) ? $hero['text_alignment'] : 'left';
        $heroTextAlignment = ['left' => 'text-left', 'center' => 'text-center', 'right' => 'text-right'][$heroAlignment];
        $heroButtonAlignment = ['left' => 'justify-start', 'center' => 'justify-center', 'right' => 'justify-end'][$heroAlignment];
        $primaryHeroUrl = $resolveUrl($hero['primary_url'] ?? '/produk');
        $secondaryHeroUrl = $resolveUrl($hero['secondary_url'] ?? '#kontak');
    @endphp

    {{-- Hero --}}
    <section id="beranda" class="relative isolate overflow-hidden bg-[#0A303E] text-white" data-hero>
        <div class="hero-slideshow absolute inset-0" data-hero-slideshow aria-hidden="true">
            @foreach ($heroSlides as $index => $slide)
                @php
                    $slidePosition = match ($slide['position'] ?? 'center') {
                        'left' => 'left center',
                        'right' => 'right center',
                        'justify' => 'center center',
                        default => $slide['position'] ?: 'center',
                    };
                @endphp
                <img
                    src="{{ asset($slide['image']) }}"
                    alt=""
                    class="hero-slide {{ $index === 0 ? 'is-active' : '' }}"
                    style="object-position: {{ $slidePosition }};"
                    @if ($index === 0) fetchpriority="high" @else loading="lazy" @endif
                >
            @endforeach
        </div>
        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(10, 48, 62, 0.86) 0%, rgba(10, 48, 62, 0.68) 45%, rgba(10, 48, 62, 0.24) 100%);" aria-hidden="true"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-[#0A303E]/55 via-transparent to-[#0A303E]/10" aria-hidden="true"></div>
        <div class="hero-grid pointer-events-none absolute inset-0 opacity-20" aria-hidden="true"></div>

        <div class="pointer-events-none absolute bottom-0 right-0 h-[42px] w-[28%] bg-gradient-to-r from-[#0B7A53] via-[#1AA8B9] to-[#99E0FF]" style="clip-path: polygon(0 100%, 100% 0, 100% 100%);" aria-hidden="true"></div>

        <div class="relative mx-auto flex min-h-[560px] w-full max-w-[1280px] items-center px-6 py-16 sm:min-h-[620px] sm:px-8 lg:min-h-[720px] lg:px-12 lg:py-20 xl:min-h-[843px]">
            <div class="max-w-[650px] {{ $heroAlignment === 'center' ? 'mx-auto' : ($heroAlignment === 'right' ? 'ml-auto' : '') }} {{ $heroTextAlignment }}">
                <p class="text-[10px] font-semibold uppercase tracking-[0.24em] text-white/70 sm:text-[11px]">
                    {{ $hero['eyebrow'] ?? '' }}
                </p>

                @if ($heroHeadingLines->isNotEmpty())
                    <h1 class="mt-6 font-serif text-[2rem] font-medium leading-[1.1] tracking-[-0.02em] text-white drop-shadow-[0_2px_18px_rgba(0,0,0,0.32)] sm:text-[2.9rem] lg:text-[3.4rem] xl:text-[4.25rem]">
                        @foreach ($heroHeadingLines as $line)
                            <span class="block">{{ $line }}</span>
                        @endforeach
                    </h1>
                @endif

                @if (! empty($hero['description']))
                    <p class="mt-7 max-w-[530px] text-[15px] leading-[1.85] text-white/80 sm:text-base">
                        {{ $hero['description'] }}
                    </p>
                @endif

                <div class="mt-10 flex flex-wrap items-center gap-3.5 {{ $heroButtonAlignment }}">
                    @if (! empty($hero['primary_label']))
                        <a href="{{ $primaryHeroUrl }}" class="inline-flex h-[52px] items-center justify-center gap-3 rounded-[2px] bg-[#99E0FF] px-6 text-sm font-semibold text-[#0A303E] transition hover:bg-[#b8ebff]">
                            <span>{{ $hero['primary_label'] }}</span>
                            <x-icon name="arrow-up-right" class="h-4 w-4" />
                        </a>
                    @endif
                    @if (! empty($hero['secondary_label']))
                        <a href="{{ $secondaryHeroUrl }}" class="inline-flex h-[51px] items-center justify-center rounded-[2px] border border-white/70 px-6 text-sm font-semibold text-white transition hover:bg-white/10">
                            {{ $hero['secondary_label'] }}
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>

    {{-- Stats --}}
    @if (($stats['status'] ?? 'published') === 'published')
        <section class="bg-white pb-[60px] pt-[60px]" aria-label="Pencapaian ISS">
        <div class="mx-auto w-full max-w-[1232px] px-5 sm:px-6">
            <div class="grid grid-cols-2 overflow-hidden rounded-[10px] bg-[#F4F5F5] shadow-[0_22px_60px_-38px_rgba(10,48,62,0.5)] lg:grid-cols-4">
                @foreach ([1, 2, 3, 4] as $index)
                    @php
                        $statValue = $stats["stat_{$index}_value"] ?? '';
                        $statSuffix = $stats["stat_{$index}_suffix"] ?? '';
                        $statLabel = $stats["stat_{$index}_label"] ?? '';
                        $statCell = match ($index) {
                            1 => 'border-b border-r border-[#DCE3E4] px-4 py-8 text-center lg:border-b-0 lg:py-9',
                            2 => 'border-b border-[#DCE3E4] px-4 py-8 text-center lg:border-b-0 lg:border-r lg:py-9',
                            3 => 'border-r border-[#DCE3E4] px-4 py-8 text-center lg:py-9',
                            default => 'px-4 py-8 text-center lg:py-9',
                        };
                    @endphp
                    <div class="{{ $statCell }}">
                        <p
                            class="text-[2.4rem] font-extrabold leading-none tracking-[-0.04em] text-[#0A303E] lg:text-[3.6rem]"
                            data-count="{{ $statValue }}"
                            @if ($statSuffix !== '') data-suffix="{{ $statSuffix }}" @endif
                        >{{ $statValue }}{{ $statSuffix }}</p>
                        <p class="mt-3 text-[13px] font-medium text-[#5B6B70]">{{ $statLabel }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- Distribusi Nasional --}}
    @if (($distribution['status'] ?? 'published') === 'published')
        <section id="tentang" class="scroll-mt-24 bg-white pb-20 pt-10 lg:pb-28 lg:pt-16" aria-labelledby="distribution-title">
        <div class="mx-auto w-full max-w-[1466px] px-5 sm:px-8 lg:px-6">
            <div class="flex items-center gap-3">
                <span class="h-px w-6 bg-[#1B84A3]"></span>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $distribution['eyebrow'] }}</p>
            </div>
            <h2 id="distribution-title" class="mt-6 max-w-[780px] font-serif text-[2.15rem] font-medium leading-[1.08] tracking-[-0.02em] text-[#0A303E] sm:text-[3rem] lg:text-[3.05rem]">
                {{ $distribution['title_line_1'] }}@if (! empty($distribution['title_line_2']))<br class="hidden sm:block"> {{ $distribution['title_line_2'] }}@endif
            </h2>

            <div class="mt-10 grid gap-12 lg:grid-cols-[minmax(0,1.3fr)_minmax(0,1fr)] lg:gap-20">
                <div>
                    <div class="rounded-[16px] bg-gradient-to-br from-[#F2FBFD] to-[#E4F4F8] p-5 sm:p-6">
                        <div class="flex items-center justify-between gap-4 text-[9px] font-bold uppercase tracking-[0.16em] text-[#5B7C86]">
                            <span>{{ __('Peta jangkauan layanan') }}</span>
                            <span>{{ count($distribution['points'] ?? []) }} {{ __('kota ditampilkan') }}</span>
                        </div>

                        <div class="relative mt-3 aspect-[1876/861] w-full">
                            <img
                                src="{{ asset($distribution['map_image']) }}"
                                alt="{{ $distribution['map_alt'] ?? 'Peta Indonesia dengan titik layanan ISS' }}"
                                class="absolute inset-0 h-full w-full object-contain"
                                loading="lazy"
                            >

                            @foreach ($distribution['points'] ?? [] as $point)
                                <button type="button" class="map-dot {{ ! empty($point['active']) ? 'is-active' : '' }}" style="left: {{ $point['left'] }}%; top: {{ $point['top'] }}%" data-city-dot="{{ $point['slug'] }}" aria-label="{{ $point['name'] }}, {{ $point['count'] }} {{ __('lokasi tercatat') }}">
                                    <span class="map-tooltip">
                                        <span class="block text-[10px] font-bold uppercase tracking-[0.12em] text-[#0A303E]">{{ $point['name'] }}</span>
                                        <span class="mt-0.5 block text-[10px] font-medium text-slate-500">{{ $point['count'] }} {{ __('lokasi tercatat') }}</span>
                                    </span>
                                </button>
                            @endforeach
                        </div>

                        <div class="mt-2 flex flex-col gap-1.5 border-t border-[#CFE8EE] pt-3 text-[9px] font-medium text-[#6B8A93] sm:flex-row sm:items-center sm:justify-between">
                            <span class="inline-flex items-center gap-2">
                                <span class="h-2 w-2 rounded-full bg-[#1B84A3]"></span>
                                {{ __('Lokasi layanan yang ditampilkan') }}
                            </span>
                            <span>{{ __('Hover atau klik untuk melihat sorotan wilayah') }}</span>
                        </div>
                    </div>

                    <div class="mt-7">
                        <div class="flex flex-col gap-1 sm:flex-row sm:items-center sm:justify-between">
                            <p class="text-[12px] font-bold text-[#0A303E]">{{ __('Pilih lokasi') }}</p>
                            <p class="text-[10px] text-[#8CA2AA]">{{ __('Hover atau klik untuk melihat sorotan wilayah') }}</p>
                        </div>

                        <div class="mt-3 flex flex-wrap gap-2">
                            @foreach ($distribution['points'] ?? [] as $point)
                                <button type="button" class="city-chip {{ ! empty($point['active']) ? 'is-active' : '' }}" data-city-chip="{{ $point['slug'] }}" aria-pressed="{{ ! empty($point['active']) ? 'true' : 'false' }}">{{ $point['name'] }} <span>{{ $point['count'] }}</span></button>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="lg:pt-0">
                    <div class="grid grid-cols-2 gap-x-8 gap-y-10 sm:gap-x-14">
                        @foreach ([1, 2, 3, 4] as $index)
                            @php
                                $distributionValue = $distribution["stat_{$index}_value"] ?? '';
                                $distributionSuffix = $distribution["stat_{$index}_suffix"] ?? '';
                                $distributionLabel = $distribution["stat_{$index}_label"] ?? '';
                            @endphp
                            <div>
                                <p class="font-serif text-[2.7rem] leading-none text-[#0A5A70] sm:text-[3.3rem]" data-count="{{ $distributionValue }}" @if ($distributionSuffix !== '') data-suffix="{{ $distributionSuffix }}" @endif>{{ $distributionValue }}{{ $distributionSuffix }}</p>
                                <p class="mt-3 text-sm text-[#5B6B70]">{{ $distributionLabel }}</p>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-10 font-serif text-[17px] leading-[1.75] text-[#0A303E] sm:text-[19px]">
                        {{ $distribution['paragraph'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>
    @endif

    {{-- Kategori Produk --}}
    @if (($categories['status'] ?? 'published') === 'published' && $categoryCards->isNotEmpty())
        <section id="produk" class="scroll-mt-24 bg-[#F4F5F5] py-20 lg:py-24" aria-labelledby="products-title">
            <div class="mx-auto w-full max-w-[1120px] px-5 sm:px-6">
                <div class="max-w-2xl">
                    <div class="flex items-center gap-3">
                        <span class="h-px w-6 bg-[#1B84A3]"></span>
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $categories['eyebrow'] }}</p>
                    </div>
                    <h2 id="products-title" class="mt-5 font-serif text-[2.15rem] font-medium leading-[1.1] text-[#0A303E] sm:text-[2.6rem]">
                        {{ $categories['title'] }}
                    </h2>
                    <p class="mt-2 text-sm text-[#5B6B70]">
                        {{ $categories['subtitle'] }}
                    </p>
                </div>

                <div class="mt-12 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categoryCards as $card)
                        <article class="flex min-h-[345px] flex-col rounded-[4px] bg-white p-8 shadow-[0_12px_40px_-30px_rgba(10,48,62,0.35)]">
                            <div class="grid h-[52px] w-[52px] place-items-center overflow-hidden rounded-[12px] bg-[#E6F7FA] text-[#0A7B8C]">
                                @if (! empty($card['image']))
                                    <img src="{{ asset($card['image']) }}" alt="{{ $card['title'] ?? '' }}" class="h-full w-full object-cover">
                                @else
                                    <x-icon :name="$card['icon'] ?? 'image'" class="h-6 w-6" />
                                @endif
                            </div>
                            <h3 class="mt-14 text-base font-extrabold text-[#0A303E]">{{ $card['title'] ?? '' }}</h3>
                            <p class="mt-3 text-sm leading-7 text-[#5B6B70]">
                                {{ $card['description'] ?? '' }}
                            </p>
                            <a href="{{ $resolveUrl($categories['link_url'] ?? '/produk') }}" class="mt-auto inline-flex items-center gap-2 pt-7 text-xs font-bold text-[#1B84A3] transition hover:text-[#0A303E]">
                                {{ $categories['link_label'] ?? __('Lihat Produk') }}
                                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                            </a>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Berita --}}
    @if (($newsSection['status'] ?? 'published') === 'published' && $newsItems->isNotEmpty())
        <section id="berita" class="scroll-mt-24 bg-white py-20 lg:py-24" aria-labelledby="news-title">
            <div class="mx-auto w-full max-w-[1160px] px-5 sm:px-6">
                <div class="flex items-center justify-between gap-5">
                    <h2 id="news-title" class="font-serif text-[2.15rem] font-medium leading-none text-[#0A303E] sm:text-[2.6rem]">
                        {{ $newsSection['title'] }}
                    </h2>
                    <a href="{{ $resolveUrl($newsSection['link_url'] ?? '/berita') }}" class="inline-flex items-center gap-2 text-xs font-bold text-[#1B84A3] transition hover:text-[#0A303E]">
                        {{ $newsSection['link_label'] ?? __('Semua Berita') }}
                        <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="mt-10 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($newsItems as $newsItem)
                        <article class="overflow-hidden rounded-[4px] border border-slate-200 bg-white shadow-[0_12px_40px_-30px_rgba(10,48,62,0.3)]">
                            <a href="{{ $resolveUrl($newsItem['url'] ?? '/berita') }}" class="block aspect-[16/9] overflow-hidden">
                                @if (! empty($newsItem['image']))
                                    <img
                                        src="{{ asset($newsItem['image']) }}"
                                        alt="{{ $newsItem['title'] }}"
                                        class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]"
                                        loading="lazy"
                                    >
                                @else
                                    <span class="grid h-full w-full place-items-center bg-[#F4F5F5] text-[#8C9BA2]">
                                        <x-icon name="newspaper" class="h-8 w-8" />
                                    </span>
                                @endif
                            </a>
                            <div class="p-5">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]">
                                    {{ $newsItem['tag'] ?: ($newsItem['category'] ?? __('Berita')) }}
                                    @if (! empty($newsItem['date']))
                                        <span class="mx-1 text-[#8CA2AA]">&middot;</span>
                                        <span class="font-medium text-[#5B7C86]">[{{ $newsItem['date'] }}]</span>
                                    @endif
                                </p>
                                <h3 class="mt-3 font-serif text-[18px] font-medium leading-[1.35] text-[#0A303E] sm:text-[19px]">
                                    <a href="{{ $resolveUrl($newsItem['url'] ?? '/berita') }}" class="transition hover:text-[#1B84A3]">{{ $newsItem['title'] }}</a>
                                </h3>
                            </div>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    @if (($cta['status'] ?? 'published') === 'published')
        <section class="bg-[#004961] text-white" aria-labelledby="cta-title">
            <div class="mx-auto flex w-full max-w-[1160px] flex-col gap-8 px-5 py-16 sm:px-6 lg:min-h-[317px] lg:flex-row lg:items-center lg:justify-between lg:py-20">
                <h2 id="cta-title" class="max-w-[620px] font-serif text-[2.15rem] font-medium leading-[1.15] sm:text-[2.6rem]">
                    {{ $cta['heading_line_1'] }}
                    @if (! empty($cta['heading_line_2']))
                        <br class="hidden sm:block"> {{ $cta['heading_line_2'] }}
                    @endif
                    @if (! empty($cta['heading_line_3']))
                        <br class="hidden sm:block"> {{ $cta['heading_line_3'] }}
                    @endif
                </h2>

                <div class="flex shrink-0 flex-wrap gap-3">
                    @if (! empty($cta['whatsapp_label']))
                        <a href="{{ $resolveUrl($cta['whatsapp_url'] ?? 'https://wa.me/6281113910912') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-[52px] items-center justify-center gap-2 rounded-[2px] bg-[#99E0FF] px-6 text-sm font-semibold text-[#0A303E] transition hover:bg-[#b8ebff]">
                            <x-icon name="whatsapp" class="h-4 w-4" />
                            {{ $cta['whatsapp_label'] }}
                        </a>
                    @endif
                    @if (! empty($cta['contact_label']))
                        <a href="{{ $resolveUrl($cta['contact_url'] ?? '#kontak') }}" class="inline-flex h-[52px] items-center justify-center rounded-[2px] border border-white/70 px-7 text-sm font-semibold text-white transition hover:bg-white/10">
                            {{ $cta['contact_label'] }}
                        </a>
                    @endif
                </div>
            </div>
        </section>
    @endif
@endsection
