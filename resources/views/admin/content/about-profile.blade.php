@extends('admin.layouts.app')

@section('title', 'Profil Perusahaan')

@section('content')
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Tentang / Profil Perusahaan</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Profil Perusahaan</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/tentang-kami') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="eye" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Pratinjau Halaman') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
            <button type="button" data-info-toggle class="flex w-full items-center gap-3 px-4 py-3.5 text-left" aria-expanded="false">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700">
                    <x-icon name="eye" class="h-4 w-4" />
                </span>
                <span class="min-w-0">
                    <span class="block text-[12px] font-bold text-forest-950">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[10px] text-[#8C9B94]">{{ __('Pratinjau konten yang sudah terbit') }}</span>
                </span>
                <x-icon name="chevron-down" class="ml-auto h-4 w-4 shrink-0 text-[#8C9B94] transition-transform" data-info-chevron />
            </button>
            <div data-info-panel class="hidden border-t border-[#EEF3F0] px-4 py-3 text-[11px] leading-5 text-[#6B7F77]">
                <p>{{ __('Section Profil Perusahaan tampil di bawah hero halaman Tentang Kami.') }}</p>
                <a href="{{ url('/tentang-kami') }}#profile-title" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">
                    {{ __('Buka profil perusahaan') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <form id="about-profile-form" method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
            @csrf
            @method('PUT')

            <section class="min-w-0 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Profil Perusahaan') }}</h2>
                        <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur teks dan foto profil perusahaan di halaman Tentang Kami.') }}</p>
                    </div>
                    <label class="shrink-0">
                        <span class="sr-only">{{ __('Status publikasi') }}</span>
                        <select name="fields[status]" class="h-8 rounded-full border border-[#DDE7E1] bg-white px-3 text-[10px] font-bold text-forest-700 focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            <option value="published" @selected(($data['status'] ?? 'published') === 'published')>{{ __('Published') }}</option>
                            <option value="draft" @selected(($data['status'] ?? 'published') === 'draft')>{{ __('Draft') }}</option>
                        </select>
                    </label>
                </div>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="field-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks kecil di atas judul') }}</label>
                        <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" data-preview-target="eyebrow" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Profil Perusahaan') }} <span class="text-red-500">*</span></label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" data-preview-target="title" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="field-paragraph-1" class="block text-[12px] font-bold text-[#21362D]">{{ __('Paragraf 1') }}</label>
                        <textarea id="field-paragraph-1" name="fields[paragraph_1]" rows="4" data-preview-target="paragraph_1" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.paragraph_1', $data['paragraph_1'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label for="field-paragraph-2" class="block text-[12px] font-bold text-[#21362D]">{{ __('Paragraf 2') }}</label>
                        <textarea id="field-paragraph-2" name="fields[paragraph_2]" rows="4" data-preview-target="paragraph_2" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.paragraph_2', $data['paragraph_2'] ?? '') }}</textarea>
                    </div>

                    <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                        <h3 class="text-[11px] font-extrabold text-forest-950">{{ __('Gambar Utama / Foto Profil Perusahaan') }}</h3>
                        <div class="mt-3 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="block h-28 w-44 shrink-0 overflow-hidden rounded-[8px] border border-[#E1E8E3] bg-white" style="height: 7rem; width: 11rem; overflow: hidden;">
                                @if (! empty($data['image']))
                                    <img src="{{ asset($data['image']) }}" alt="{{ $data['image_alt'] ?? '' }}" class="block h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-about-profile-preview-image>
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="field-image" name="images[image]" accept="image/jpeg,image/png,image/webp" data-about-profile-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB.') }}</p>
                                @error('images.image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                <div class="mt-2">
                                    <label for="field-image-alt" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Alt text foto') }}</label>
                                    <input id="field-image-alt" type="text" name="fields[image_alt]" value="{{ old('fields.image_alt', $data['image_alt'] ?? '') }}" class="mt-1 h-9 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-[#EEF3F0] pt-5">
                    <a href="{{ route('admin.dashboard') }}" class="inline-flex h-10 items-center rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#5F7068] transition hover:bg-[#F5F8F6]">{{ __('Batal') }}</a>
                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ __('Simpan Perubahan') }}
                    </button>
                </div>
            </section>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Profil Perusahaan') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>
                            {{ __('Live Sync') }}
                        </span>
                    </div>

                    <div class="mt-4 rounded-[10px] border border-[#E1E8E3] bg-white p-4" data-preview-surface>
                        <div class="flex items-center gap-2">
                            <span class="h-px w-4 bg-[#1B84A3]"></span>
                            <p class="text-[8px] font-bold uppercase tracking-[0.12em] text-[#1B84A3]" data-preview-output="eyebrow">{{ $data['eyebrow'] ?? '' }}</p>
                        </div>
                        <p class="mt-2 font-serif text-[19px] font-medium leading-tight text-[#0A303E]" data-preview-output="title">{{ $data['title'] ?? '' }}</p>
                        <p class="mt-3 text-[10px] leading-5 text-[#5B6B70]" data-preview-output="paragraph_1">{{ $data['paragraph_1'] ?? '' }}</p>
                        <p class="mt-2 text-[10px] leading-5 text-[#5B6B70]" data-preview-output="paragraph_2">{{ $data['paragraph_2'] ?? '' }}</p>
                        <div class="mt-4 w-full overflow-hidden rounded-[6px] bg-[#F4F5F5]" style="height: 9rem; overflow: hidden;">
                            @if (! empty($data['image']))
                                <img src="{{ asset($data['image']) }}" alt="{{ $data['image_alt'] ?? '' }}" class="h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-about-profile-preview-image>
                            @endif
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti komponen Profil Perusahaan di halaman Tentang Kami.') }}</p>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Informasi Konten') }}</h3>
                    <dl class="mt-3 divide-y divide-[#EEF3F0] border-y border-[#EEF3F0] text-[11px]">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <dt class="text-[#8C9B94]">{{ __('Status') }}</dt>
                            <dd class="font-semibold text-forest-700">{{ ($data['status'] ?? 'published') === 'published' ? __('Published') : __('Draft') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <dt class="text-[#8C9B94]">{{ __('Pembaruan terakhir') }}</dt>
                            <dd class="text-right font-semibold text-[#21362D]">{{ $record?->updated_at?->translatedFormat('d M Y, H:i') ?? __('Belum pernah') }}</dd>
                        </div>
                    </dl>
                    <a href="{{ url('/tentang-kami') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-[11px] font-bold text-forest-700 transition hover:text-forest-900">
                        {{ __('Lihat halaman publik') }}
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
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
                const key = input.dataset.previewTarget;
                document.querySelectorAll(`[data-preview-output="${key}"]`).forEach((output) => {
                    output.textContent = input.value;
                });
            });
        });

        document.querySelector('[data-about-profile-image-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;

            const previewUrl = URL.createObjectURL(file);
            document.querySelectorAll('[data-about-profile-preview-image]').forEach((image) => {
                image.src = previewUrl;
            });
        });
    </script>
@endsection
