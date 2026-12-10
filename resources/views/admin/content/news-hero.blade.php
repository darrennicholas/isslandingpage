@extends('admin.layouts.app')

@section('title', 'Berita & Artikel')

@section('content')
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __('Konten Landing Page / Dokumentasi / Berita & Artikel') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Berita & Artikel') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/berita') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="eye" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Pratinjau Halaman') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
            <button type="button" data-info-toggle class="flex w-full items-center gap-3 px-4 py-3.5 text-left" aria-expanded="false">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700"><x-icon name="newspaper" class="h-4 w-4" /></span>
                <span class="min-w-0">
                    <span class="block text-[12px] font-bold text-forest-950">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[10px] text-[#8C9B94]">{{ __('Pratinjau hero halaman Berita & Artikel') }}</span>
                </span>
                <x-icon name="chevron-down" class="ml-auto h-4 w-4 shrink-0 text-[#8C9B94] transition-transform" data-info-chevron />
            </button>
            <div data-info-panel class="hidden border-t border-[#EEF3F0] px-4 py-3 text-[11px] leading-5 text-[#6B7F77]">
                <p>{{ __('Section hero tampil di bagian paling atas halaman Berita & Artikel.') }}</p>
                <a href="{{ url('/berita') }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">
                    {{ __('Buka halaman Berita & Artikel') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
            @csrf
            @method('PUT')

            <section class="min-w-0 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Hero Berita & Artikel') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur teks dan empat gambar kolase di bagian paling atas halaman Berita & Artikel.') }}</p>

                <div class="mt-5 space-y-5">
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Hero') }} <span class="text-red-500">*</span></label>
                            <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" data-preview-target="title" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="field-breadcrumb" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Breadcrumb') }}</label>
                            <input id="field-breadcrumb" type="text" name="fields[breadcrumb]" value="{{ old('fields.breadcrumb', $data['breadcrumb'] ?? '') }}" data-preview-target="breadcrumb" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        @foreach ([1, 2, 3, 4] as $index)
                            <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-3">
                                <h3 class="text-[11px] font-extrabold text-forest-950">{{ __('Gambar :number', ['number' => $index]) }}</h3>
                                <span class="mt-2 block h-24 w-full overflow-hidden rounded-[7px] border border-[#E1E8E3] bg-white" style="height: 6rem; overflow: hidden;">
                                    <img src="{{ asset($data["hero_image_{$index}"] ?? '') }}" alt="{{ $data["hero_image_{$index}_alt"] ?? '' }}" class="block h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-news-hero-preview="{{ $index }}">
                                </span>
                                <input type="file" id="field-hero-image-{{ $index }}" name="images[hero_image_{{ $index }}]" accept="image/jpeg,image/png,image/webp" data-news-hero-input="{{ $index }}" class="mt-2 block w-full text-xs text-[#7B8A83] file:mr-2 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-2.5 file:py-1.5 file:text-[10px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                @error("images.hero_image_{$index}")<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                <label for="field-hero-alt-{{ $index }}" class="mt-2 block text-[10px] font-bold text-[#4B5B54]">{{ __('Alt text gambar :number', ['number' => $index]) }}</label>
                                <input id="field-hero-alt-{{ $index }}" type="text" name="fields[hero_image_{{ $index }}_alt]" value="{{ old("fields.hero_image_{$index}_alt", $data["hero_image_{$index}_alt"] ?? '') }}" class="mt-1 h-8 w-full rounded-[6px] border border-[#DDE7E1] bg-white px-2.5 text-[11px] text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$data['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/berita')"
                    />
                </div>
            </section>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Hero') }}</h2>
                    <div class="relative mt-4 overflow-hidden rounded-[8px] bg-[#0A303E]" style="height: 11rem; overflow: hidden;">
                        <div class="absolute inset-y-0 right-0 grid w-[68%] grid-cols-2 grid-rows-2 gap-1 p-2 opacity-60">
                            @foreach ([1, 2, 3, 4] as $index)
                                <img src="{{ asset($data["hero_image_{$index}"] ?? '') }}" alt="" class="h-full w-full rounded-[4px] object-cover" data-news-hero-preview="{{ $index }}">
                            @endforeach
                        </div>
                        <div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(10,48,62,0.95) 0%, rgba(10,48,62,0.65) 55%, rgba(10,48,62,0.2) 100%);"></div>
                        <div class="relative p-4 text-white">
                            <p class="text-[8px] font-medium text-white/60">Beranda / <span data-preview-output="breadcrumb">{{ $data['breadcrumb'] ?? '' }}</span></p>
                            <p class="mt-2 font-serif text-[20px] font-medium leading-tight" data-preview-output="title">{{ $data['title'] ?? '' }}</p>
                        </div>
                    </div>
                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti hero halaman Berita & Artikel.') }}</p>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Informasi Konten') }}</h3>
                    <dl class="mt-3 divide-y divide-[#EEF3F0] border-y border-[#EEF3F0] text-[11px]">
                        <div class="flex items-center justify-between gap-3 py-2.5"><dt class="text-[#8C9B94]">{{ __('Status') }}</dt><dd class="font-semibold text-forest-700">{{ ($data['status'] ?? 'published') === 'published' ? __('Published') : __('Draft') }}</dd></div>
                        <div class="flex items-center justify-between gap-3 py-2.5"><dt class="text-[#8C9B94]">{{ __('Pembaruan terakhir') }}</dt><dd class="text-right font-semibold text-[#21362D]">{{ $record?->updated_at?->translatedFormat('d M Y, H:i') ?? __('Belum pernah') }}</dd></div>
                    </dl>
                    <a href="{{ url('/berita') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-[11px] font-bold text-forest-700 transition hover:text-forest-900">{{ __('Lihat halaman publik') }} <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
                </div>
            </aside>
        </form>
    </div>

    <script>
        const infoToggle = document.querySelector('[data-info-toggle]');
        const infoPanel = document.querySelector('[data-info-panel]');
        const infoChevron = document.querySelector('[data-info-chevron]');

        infoToggle?.addEventListener('click', () => {
            const open = infoPanel?.classList.contains('hidden');
            infoPanel?.classList.toggle('hidden', !open);
            infoChevron?.classList.toggle('rotate-180', open);
            infoToggle.setAttribute('aria-expanded', String(open));
        });

        document.querySelectorAll('[data-preview-target]').forEach((input) => {
            input.addEventListener('input', () => {
                document.querySelectorAll(`[data-preview-output="${input.dataset.previewTarget}"]`).forEach((output) => {
                    output.textContent = input.value;
                });
            });
        });

        document.querySelectorAll('[data-news-hero-input]').forEach((input) => {
            input.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const previewUrl = URL.createObjectURL(file);
                document.querySelectorAll(`[data-news-hero-preview="${input.dataset.newsHeroInput}"]`).forEach((image) => {
                    image.src = previewUrl;
                });
            });
        });
    </script>
@endsection
