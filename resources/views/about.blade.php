@extends('layouts.site')

@section('title', __('Tentang Kami').' | ISS')
@section('meta_description', __('Kenali PT Interskala Sehat Sejahtera: profil perusahaan, tonggak sejarah, visi, misi, dan komitmen kami menghadirkan solusi alat kesehatan terpercaya di Indonesia.'))

@section('content')
    @php
        $aboutHero = \App\Models\CmsSection::content('about.company');
        $aboutProfile = \App\Models\CmsSection::content('about.profile');
        $aboutMilestones = \App\Models\CmsSection::content('about.milestones');
        $aboutMkcells = \App\Models\CmsSection::content('about.mkcells');
        $aboutVision = \App\Models\CmsSection::content('about.vision');
        $aboutMissions = \App\Models\CmsSection::content('about.missions');
        $missionItems = collect(\App\Models\CmsSection::missionItems($aboutMissions))->where('status', 'published');
    @endphp
    {{-- Hero --}}
    @if (($aboutHero['status'] ?? 'published') === 'published')
        <section id="tentang-hero" class="relative isolate overflow-hidden bg-[#0A303E] text-white">
            <img
                src="{{ asset($aboutHero['hero_image'] ?? 'images/about-hero.jpg') }}"
                alt="{{ $aboutHero['hero_image_alt'] ?? 'Ruang kerja PT Interskala Sehat Sejahtera' }}"
                class="absolute inset-0 h-full w-full object-cover object-center opacity-90"
            >
            <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(10, 48, 62, 0.82) 0%, rgba(10, 48, 62, 0.62) 50%, rgba(10, 48, 62, 0.30) 100%);" aria-hidden="true"></div>
            <div class="absolute inset-0 bg-gradient-to-t from-[#0A303E]/35 via-transparent to-[#0A303E]/10" aria-hidden="true"></div>

            <div class="relative mx-auto flex min-h-[420px] w-full max-w-[1342px] flex-col justify-center px-6 py-16 lg:px-8">
                <nav class="text-[11px] font-medium text-white/55" aria-label="Breadcrumb">
                    <a href="{{ route('home') }}" class="transition hover:text-white">{{ __('Beranda') }}</a>
                    <span class="mx-1.5 text-white/35">/</span>
                    <span class="text-white/80">{{ $aboutHero['hero_breadcrumb'] ?? __('Tentang Kami') }}</span>
                </nav>

                <h1 class="mt-4 font-serif text-[2.6rem] font-medium leading-none tracking-[-0.02em] text-white sm:text-[3.4rem] lg:text-[4.15rem]">
                    {{ $aboutHero['hero_title'] ?? __('Tentang Kami') }}
                </h1>
            </div>
        </section>
    @endif

    {{-- Profil Perusahaan --}}
    @if (($aboutProfile['status'] ?? 'published') === 'published')
        <section class="bg-white pb-16 pt-5 lg:pb-20 lg:pt-6" aria-labelledby="profile-title">
            <div class="mx-auto w-full max-w-[1342px] px-6 lg:px-8">
                <div class="grid items-start gap-10 lg:grid-cols-[minmax(0,1fr)_494px] lg:gap-16">
                    <div>
                        <div class="flex items-center gap-3">
                            <span class="h-px w-6 bg-[#1B84A3]"></span>
                            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $aboutProfile['eyebrow'] }}</p>
                        </div>
                        <h2 id="profile-title" class="mt-4 max-w-[580px] font-serif text-[2rem] font-medium leading-[1.15] text-[#0A303E] sm:text-[2.45rem]">
                            {{ $aboutProfile['title'] }}
                        </h2>
                        <div class="mt-5 max-w-[600px] space-y-4 text-sm leading-7 text-[#5B6B70]">
                            @if (! empty($aboutProfile['paragraph_1']))
                                <p>{{ $aboutProfile['paragraph_1'] }}</p>
                            @endif
                            @if (! empty($aboutProfile['paragraph_2']))
                                <p>{{ $aboutProfile['paragraph_2'] }}</p>
                            @endif
                        </div>
                    </div>

                    @if (! empty($aboutProfile['image']))
                        <img
                            src="{{ asset($aboutProfile['image']) }}"
                            alt="{{ $aboutProfile['image_alt'] ?? '' }}"
                            class="aspect-[3/2] w-full rounded-[2px] object-cover"
                            loading="lazy"
                        >
                    @endif
                </div>
            </div>
        </section>
    @endif

    {{-- Tonggak Sejarah --}}
    @if (($aboutMilestones['status'] ?? 'published') === 'published')
        <section class="bg-white pb-20 lg:pb-24" aria-labelledby="milestones-title">
            <div class="mx-auto w-full max-w-[1342px] px-6 lg:px-8">
                <p id="milestones-title" class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $aboutMilestones['eyebrow'] }}</p>

                <div class="mt-8 grid gap-8 sm:grid-cols-2 lg:grid-cols-4 lg:gap-12">
                    @foreach ([1, 2, 3, 4] as $index)
                        @php
                            $yearKey = "milestone_{$index}_year";
                            $textKey = "milestone_{$index}_text";
                        @endphp
                        <div>
                            <p class="font-serif text-[1.9rem] font-medium leading-none text-[#0A5A70]">{{ $aboutMilestones[$yearKey] ?? '' }}</p>
                            <span class="mt-2 block h-[2px] w-20 bg-[#1B84A3]"></span>
                            <p class="mt-3 text-sm leading-6 text-[#5B6B70]">{{ $aboutMilestones[$textKey] ?? '' }}</p>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Tentang MKCELLS --}}
    @if (($aboutMkcells['status'] ?? 'published') === 'published')
        <section class="bg-white py-16 lg:py-20" aria-labelledby="mkcells-title">
            <div class="mx-auto grid w-full max-w-[1342px] items-center gap-10 px-6 sm:grid-cols-[280px_minmax(0,1fr)] lg:gap-16 lg:px-8">
                @if (! empty($aboutMkcells['logo_image']))
                    <img
                        src="{{ asset($aboutMkcells['logo_image']) }}"
                        alt="{{ $aboutMkcells['logo_alt'] ?? 'MKCELLS' }}"
                        class="w-[250px] max-w-full sm:w-[280px]"
                        loading="lazy"
                    >
                @endif

                <div class="ml-auto w-full max-w-[629px]">
                    <p class="text-right text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $aboutMkcells['eyebrow'] }}</p>
                    <h2 id="mkcells-title" class="mt-2 text-right font-serif text-[2rem] font-medium leading-[1.15] text-[#0A303E] sm:text-[2.35rem]">
                        {{ $aboutMkcells['title'] }}
                    </h2>
                    <div class="mt-4 space-y-3 text-sm leading-6 text-[#5B6B70]">
                        @if (! empty($aboutMkcells['paragraph_1']))
                            <p>{{ $aboutMkcells['paragraph_1'] }}</p>
                        @endif
                        @if (! empty($aboutMkcells['paragraph_2']))
                            <p>{{ $aboutMkcells['paragraph_2'] }}</p>
                        @endif
                        @if (! empty($aboutMkcells['paragraph_3']))
                            <p>{{ $aboutMkcells['paragraph_3'] }}</p>
                        @endif
                    </div>
                </div>
            </div>
        </section>
    @endif

    {{-- Visi --}}
    @if (($aboutVision['status'] ?? 'published') === 'published')
        <section class="relative overflow-hidden bg-[#0A303E] py-20 text-white lg:py-28" aria-labelledby="vision-title">
            <div class="pointer-events-none absolute -right-20 -top-24 h-72 w-72 rounded-full bg-[#1B84A3]/20 blur-3xl" aria-hidden="true"></div>
            <div class="relative mx-auto w-full max-w-[1466px] px-6 lg:px-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#7AD8E2]">{{ $aboutVision['eyebrow'] }}</p>
                <h2 id="vision-title" class="sr-only">{{ $aboutVision['title'] }}</h2>
                <blockquote class="relative mt-6 max-w-[1180px] font-serif text-[1.45rem] font-medium italic leading-[1.55] text-white sm:text-[1.8rem] lg:text-[2.05rem]">
                    {{ $aboutVision['text'] }}
                    <span class="pointer-events-none absolute -bottom-10 right-0 font-serif text-[6rem] leading-none text-white/25 sm:text-[8rem]" aria-hidden="true">&rdquo;</span>
                </blockquote>
            </div>
        </section>
    @endif

    {{-- Misi --}}
    @if (($aboutMissions['status'] ?? 'published') === 'published' && $missionItems->isNotEmpty())
        <section class="bg-white py-16 lg:py-20" aria-labelledby="mission-title">
            <div class="mx-auto w-full max-w-[1466px] px-6 lg:px-8">
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#1B84A3]">{{ $aboutMissions['eyebrow'] }}</p>
                <h2 id="mission-title" class="mt-4 font-serif text-[2rem] font-medium leading-[1.12] text-[#0A303E] sm:text-[2.7rem] lg:text-[3rem]">
                    {{ $aboutMissions['title'] }}
                </h2>

                <div class="mt-9 grid gap-8 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($missionItems as $mission)
                        <article class="group rounded-[2px] bg-[#F4F5F5] p-8 transition duration-300 hover:-translate-y-1 hover:bg-[#F0F3F3] hover:shadow-[0_18px_35px_-20px_rgba(10,48,62,0.32)]">
                            <div class="flex items-start justify-between gap-4">
                                <div class="text-[#0A7B8C] transition group-hover:text-[#0A5A70]">
                                    @if (! empty($mission['image']))
                                        <img src="{{ asset($mission['image']) }}" alt="" class="h-8 w-8 object-contain" loading="lazy">
                                    @else
                                        <x-icon :name="$mission['icon'] ?? 'lightbulb'" class="h-7 w-7" />
                                    @endif
                                </div>
                                <span class="font-serif text-[2.2rem] leading-none text-[#0A5A70]">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <p class="mt-7 font-serif text-[15px] leading-[1.65] text-[#0A303E]/75">{{ $mission['text'] }}</p>
                        </article>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- CTA --}}
    <section class="bg-[#004961] text-white" aria-labelledby="cta-title">
        <div class="mx-auto flex w-full max-w-[1466px] flex-col gap-8 px-5 py-16 sm:px-6 lg:min-h-[317px] lg:flex-row lg:items-center lg:justify-between lg:px-8 lg:py-20">
            <h2 id="cta-title" class="max-w-[620px] font-serif text-[2.15rem] font-medium leading-[1.15] sm:text-[2.6rem]">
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
