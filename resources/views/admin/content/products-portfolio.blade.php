@extends('admin.layouts.app')

@section('title', 'Portofolio Produk')

@section('content')
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Produk / Portofolio Produk</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Portofolio Produk</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/produk') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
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
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700"><x-icon name="eye" class="h-4 w-4" /></span>
                <span class="min-w-0">
                    <span class="block text-[12px] font-bold text-forest-950">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[10px] text-[#8C9B94]">{{ __('Pratinjau konten yang sudah terbit') }}</span>
                </span>
                <x-icon name="chevron-down" class="ml-auto h-4 w-4 shrink-0 text-[#8C9B94] transition-transform" data-info-chevron />
            </button>
            <div data-info-panel class="hidden border-t border-[#EEF3F0] px-4 py-3 text-[11px] leading-5 text-[#6B7F77]">
                <p>{{ __('Section Portofolio Produk tampil di halaman Produk Kami.') }}</p>
                <a href="{{ url('/produk') }}#portfolio-title" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">
                    {{ __('Buka portofolio produk') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
            @csrf
            @method('PUT')

            <section class="min-w-0 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Portofolio Produk') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur konten pengantar portofolio produk di halaman Produk Kami.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="field-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks kecil di atas judul') }}</label>
                        <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" data-preview-target="eyebrow" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Portofolio') }} <span class="text-red-500">*</span></label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" data-preview-target="title" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="field-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Portofolio') }}</label>
                        <textarea id="field-description" name="fields[description]" rows="4" data-preview-target="description" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.description', $data['description'] ?? '') }}</textarea>
                    </div>

                    <div>
                        <label for="field-note" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Penutup') }}</label>
                        <input id="field-note" type="text" name="fields[note]" value="{{ old('fields.note', $data['note'] ?? '') }}" data-preview-target="note" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                        <h3 class="text-[11px] font-extrabold text-forest-950">{{ __('Panel Kanan') }}</h3>

                        <div class="mt-3 space-y-3">
                            <div>
                                <label for="field-panel-title" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Judul Panel') }}</label>
                                <input id="field-panel-title" type="text" name="fields[panel_title]" value="{{ old('fields.panel_title', $data['panel_title'] ?? '') }}" data-preview-target="panel_title" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                            <div>
                                <label for="field-panel-text" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Teks Panel') }}</label>
                                <textarea id="field-panel-text" name="fields[panel_text]" rows="4" data-preview-target="panel_text" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.panel_text', $data['panel_text'] ?? '') }}</textarea>
                            </div>

                            <div>
                                <label for="field-panel-icon" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Ikon Panel (upload gambar)') }}</label>
                                <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
                                    <span class="flex h-20 w-20 shrink-0 items-center justify-center overflow-hidden rounded-[10px] border border-[#E1E8E3] bg-white" style="height: 5rem; width: 5rem; overflow: hidden;">
                                        @if (! empty($data['panel_icon']))
                                            <img src="{{ asset($data['panel_icon']) }}" alt="{{ $data['panel_icon_alt'] ?? '' }}" class="h-full w-full object-contain" style="width: 100%; height: 100%; object-fit: contain;" data-products-portfolio-icon>
                                        @else
                                            <x-icon name="layers" class="h-6 w-6 text-[#0A7B8C]" />
                                        @endif
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <input type="file" id="field-panel-icon" name="images[panel_icon]" accept="image/jpeg,image/png,image/webp" data-products-portfolio-icon-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB. Jika kosong, ikon contoh digunakan.') }}</p>
                                        @error('images.panel_icon')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <label for="field-panel-icon-alt" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Alt text ikon') }}</label>
                                    <input id="field-panel-icon-alt" type="text" name="fields[panel_icon_alt]" value="{{ old('fields.panel_icon_alt', $data['panel_icon_alt'] ?? '') }}" class="mt-1 h-9 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$data['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/produk')"
                    />
                </div>
            </section>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Portofolio') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-4 rounded-[10px] border border-[#E1E8E3] bg-white p-4" data-preview-surface>
                        <p class="text-[8px] font-bold uppercase tracking-[0.12em] text-[#1B84A3]" data-preview-output="eyebrow">{{ $data['eyebrow'] ?? '' }}</p>
                        <p class="mt-2 font-serif text-[17px] font-medium leading-tight text-[#0A303E]" data-preview-output="title">{{ $data['title'] ?? '' }}</p>
                        <p class="mt-2 text-[10px] leading-5 text-[#5B6B70]" data-preview-output="description">{{ $data['description'] ?? '' }}</p>
                        <p class="mt-2 text-[9px] font-semibold text-[#0A303E]" data-preview-output="note">{{ $data['note'] ?? '' }}</p>

                        <div class="mt-4 border-t border-[#E1E8E3] pt-4">
                            <div class="flex h-12 w-12 items-center justify-center overflow-hidden rounded-[10px] bg-[#E6F7FA]" style="height: 3rem; width: 3rem; overflow: hidden;">
                                @if (! empty($data['panel_icon']))
                                    <img src="{{ asset($data['panel_icon']) }}" alt="{{ $data['panel_icon_alt'] ?? '' }}" class="h-full w-full object-contain" style="width: 100%; height: 100%; object-fit: contain;" data-products-portfolio-icon>
                                @else
                                    <x-icon name="layers" class="h-5 w-5 text-[#0A7B8C]" />
                                @endif
                            </div>
                            <p class="mt-3 font-serif text-[14px] font-medium text-[#0A303E]" data-preview-output="panel_title">{{ $data['panel_title'] ?? '' }}</p>
                            <p class="mt-2 text-[9px] leading-4 text-[#5B6B70]" data-preview-output="panel_text">{{ $data['panel_text'] ?? '' }}</p>
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti komponen Portofolio Produk di halaman Produk Kami.') }}</p>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Informasi Konten') }}</h3>
                    <dl class="mt-3 divide-y divide-[#EEF3F0] border-y border-[#EEF3F0] text-[11px]">
                        <div class="flex items-center justify-between gap-3 py-2.5"><dt class="text-[#8C9B94]">{{ __('Status') }}</dt><dd class="font-semibold text-forest-700">{{ ($data['status'] ?? 'published') === 'published' ? __('Published') : __('Draft') }}</dd></div>
                        <div class="flex items-center justify-between gap-3 py-2.5"><dt class="text-[#8C9B94]">{{ __('Pembaruan terakhir') }}</dt><dd class="text-right font-semibold text-[#21362D]">{{ $record?->updated_at?->translatedFormat('d M Y, H:i') ?? __('Belum pernah') }}</dd></div>
                    </dl>
                    <a href="{{ url('/produk') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-[11px] font-bold text-forest-700 transition hover:text-forest-900">{{ __('Lihat halaman publik') }} <x-icon name="arrow-up-right" class="h-3.5 w-3.5" /></a>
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

        document.querySelector('[data-products-portfolio-icon-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;

            const previewUrl = URL.createObjectURL(file);
            document.querySelectorAll('[data-products-portfolio-icon]').forEach((image) => {
                image.src = previewUrl;
            });
        });
    </script>
@endsection
