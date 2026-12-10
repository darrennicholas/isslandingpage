@extends('layouts.site')

@section('title', __($publication['title']).' | ISS')
@section('meta_description', __($publication['subtitle']))

@section('content')
    @php
        $related = $related ?? collect(config('news.details'))
            ->reject(fn ($item, $key) => $key === $slug)
            ->take(2);
    @endphp

    {{-- Hero --}}
    <header class="relative isolate bg-white">
        <div class="relative h-[300px] w-full overflow-hidden sm:h-[380px] lg:h-[440px]">
            <img src="{{ asset($publication['image']) }}" alt="" class="absolute inset-0 h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-b from-white/0 via-white/10 to-white" aria-hidden="true"></div>
            <div class="pointer-events-none absolute inset-x-0 bottom-0 h-1/2 bg-[radial-gradient(ellipse_60%_100%_at_50%_100%,#fff_0%,rgba(255,255,255,0.6)_50%,transparent_100%)]" aria-hidden="true"></div>
        </div>

        <div class="relative mx-auto w-full max-w-[1100px] px-6 pb-2 pt-6 lg:px-8">
            <a href="{{ route('news') }}#ruang-publikasi" class="inline-flex items-center gap-2 text-[11px] font-semibold text-[#1B84A3] transition hover:text-[#0A303E]">
                <x-icon name="arrow-right" class="h-3 w-3 rotate-180" />
                {{ __('Kembali ke Berita & Artikel') }}
            </a>

            <p class="mt-10 text-[10px] font-bold uppercase tracking-[0.18em] text-[#5B6B70]">
                {{ __($publication['category']) }} / {{ __($publication['tag']) }}
            </p>

            <h1 class="mt-3 max-w-[1100px] font-serif text-[2.1rem] font-medium leading-[1.12] tracking-[-0.015em] text-[#0A303E] sm:text-[2.5rem] lg:text-[2.8rem]">
                {{ __($publication['title']) }}
            </h1>

            <p class="mt-4 max-w-[760px] text-[13px] leading-6 text-[#5B6B70]">{{ __($publication['subtitle']) }}</p>

            <p class="mt-6 text-[11px] text-[#8CA2AA]">{{ __($publication['date']) }} &middot; {{ __($publication['tag']) }}</p>
        </div>
    </header>

    {{-- Isi publikasi --}}
    <section class="bg-white pb-16 pt-8 lg:pb-20 lg:pt-10" aria-labelledby="article-title">
        <div class="mx-auto grid w-full max-w-[1100px] gap-12 px-6 lg:grid-cols-[minmax(0,1fr)_230px] lg:items-start lg:gap-16 lg:px-8">
            <article aria-labelledby="article-title">
                <h2 id="article-title" class="sr-only">{{ __($publication['title']) }}</h2>

                <p class="max-w-[700px] font-serif text-[1.05rem] font-semibold leading-7 text-[#0A303E]">{{ __($publication['lead']) }}</p>

                <div class="mt-5 max-w-[700px] space-y-4 text-[13.5px] leading-[1.9] text-[#5B6B70]">
                    @foreach ($publication['body'] as $paragraph)
                        <p>{!! preg_replace('/\*\*(.+?)\*\*/', '<strong class="font-semibold text-[#0A303E]">$1</strong>', e($paragraph)) !!}</p>
                    @endforeach
                </div>
            </article>

            <aside class="bg-[#F1F5F6] p-6" aria-label="{{ __('Tentang publikasi') }}">
                <p class="text-[12px] font-bold text-[#0A303E]">{{ __('Tentang publikasi') }}</p>

                <dl class="mt-5 space-y-5">
                    <div class="flex items-start gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-[#1B84A3]">
                            <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <dt class="text-[8px] font-semibold uppercase tracking-[0.14em] text-[#8CA2AA]">{{ __('Lokasi') }}</dt>
                            <dd class="mt-1 text-[11px] leading-4 text-[#31544D]">{{ __($publication['location']) }}</dd>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-[#1B84A3]">
                            <x-icon name="clock" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <dt class="text-[8px] font-semibold uppercase tracking-[0.14em] text-[#8CA2AA]">{{ __('Tanggal') }}</dt>
                            <dd class="mt-1 text-[11px] leading-4 text-[#31544D]">{{ __($publication['event_date']) }}</dd>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <span class="grid h-7 w-7 shrink-0 place-items-center rounded-full bg-white text-[#1B84A3]">
                            <x-icon name="layers" class="h-3.5 w-3.5" />
                        </span>
                        <div>
                            <dt class="text-[8px] font-semibold uppercase tracking-[0.14em] text-[#8CA2AA]">{{ __('Topik') }}</dt>
                            <dd class="mt-1 text-[11px] leading-4 text-[#31544D]">{{ __($publication['topic']) }}</dd>
                        </div>
                    </div>
                </dl>
            </aside>
        </div>
    </section>

    {{-- Publikasi lainnya --}}
    <section class="bg-white pb-16 lg:pb-24" aria-labelledby="related-title">
        <div class="mx-auto w-full max-w-[1100px] px-6 lg:px-8">
            <div class="border-t border-[#E2E8E9] pt-12">
                <h2 id="related-title" class="font-serif text-[2rem] font-medium leading-none text-[#0A303E] sm:text-[2.4rem]">
                    {{ __('Jelajahi berita & artikel lainnya') }}
                </h2>
                <p class="mt-3 max-w-[560px] text-sm leading-6 text-[#5B6B70]">
                    {{ __('Temukan kabar perusahaan, kegiatan terbaru, serta artikel edukasi dan wawasan medis.') }}
                </p>
                <p class="mt-5 text-[11px] text-[#8CA2AA]">{{ $related->count() }} {{ __('publikasi ditemukan.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:max-w-[680px]">
                    @foreach ($related as $relatedSlug => $item)
                        <article class="group flex flex-col overflow-hidden rounded-[2px] border border-[#DFE6E8] bg-white transition duration-300 hover:-translate-y-1 hover:shadow-[0_18px_35px_-24px_rgba(10,48,62,0.3)]">
                            <div class="relative aspect-[16/9] overflow-hidden">
                                <img src="{{ asset($item['image']) }}" alt="{{ __($item['title']) }}" class="h-full w-full object-cover object-top transition duration-300 group-hover:scale-[1.02]" loading="lazy">
                                <span class="absolute left-3 top-3 rounded-[2px] bg-white px-2 py-1 text-[8px] font-bold uppercase tracking-[0.1em] text-[#5B6B70] shadow-sm">{{ __($item['category']) }}</span>
                            </div>
                            <div class="flex flex-1 flex-col p-4">
                                <p class="text-[9px] font-medium text-[#8CA2AA]">{{ __($item['date']) }} &middot; {{ __($item['tag']) }}</p>
                                <h3 class="mt-2 font-serif text-[1.05rem] font-medium leading-[1.4] text-[#0A303E]">{{ __($item['title']) }}</h3>
                                <p class="mt-2 text-[11px] leading-5 text-[#5B6B70]">{{ __($item['excerpt']) }}</p>
                                <a href="{{ route('news.show', $relatedSlug) }}" class="mt-auto flex items-center justify-between gap-3 border-t border-[#ECF0F1] pt-3 text-[10px] font-semibold text-[#1B84A3] transition hover:text-[#0A303E]">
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
