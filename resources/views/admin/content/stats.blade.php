@extends('admin.layouts.app')

@section('title', 'Pencapaian')

@section('content')
    <div class="mx-auto w-full max-w-[1280px]" data-stats-editor>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Beranda / Pencapaian</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Pencapaian</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Preview Landing Page') }}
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
                <ul class="mt-1 list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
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
                <p>{{ __('Section Pencapaian tampil tepat di bawah banner beranda.') }}</p>
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">
                    {{ __('Buka beranda') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <form id="stats-form" method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)]">
            @csrf
            @method('PUT')

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Pencapaian') }}</h2>
                        <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Empat indikator utama yang tampil di bawah banner beranda.') }}</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3 border-b border-[#EEF3F0] pb-3">
                    <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1" role="tablist" aria-label="Bahasa konten">
                        <a href="{{ route('admin.content-language', 'id') }}" role="tab" aria-selected="{{ session('cms_content_locale', 'id') === 'id' ? 'true' : 'false' }}" class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'id' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}">Bahasa Indonesia <span class="{{ session('cms_content_locale', 'id') === 'id' ? 'text-green-200' : 'text-red-500' }}">*</span></a>
                        <a href="{{ route('admin.content-language', 'en') }}" role="tab" aria-selected="{{ session('cms_content_locale', 'id') === 'en' ? 'true' : 'false' }}" class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'en' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}">Bahasa Inggris</a>
                    </div>
                </div>

                <div class="mt-5 flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-[13px] font-extrabold text-forest-950">{{ __('Indikator & Angka Statistik') }}</h3>
                        <p class="mt-1 text-[10px] leading-4 text-[#8C9B94]">{{ __('Nilai ditampilkan sebagai angka besar di beranda.') }}</p>
                    </div>
                    <span class="shrink-0 rounded-full bg-[#F4F7F5] px-2.5 py-1 text-[10px] font-semibold text-[#7B8A83]">{{ __('4 metrik') }}</span>
                </div>

                <div class="mt-3 grid gap-3 sm:grid-cols-2">
                    @foreach ([1, 2, 3, 4] as $index)
                        @php
                            $valueKey = "stat_{$index}_value";
                            $suffixKey = "stat_{$index}_suffix";
                            $labelKey = "stat_{$index}_label";
                        @endphp

                        <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                            <div class="flex items-center justify-between">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Metrik') }} {{ $index }}</p>
                                <span class="text-[9px] font-semibold text-[#B2BDB7]">#{{ $index }}</span>
                            </div>

                            <div class="mt-3 grid grid-cols-[1fr_90px] gap-2">
                                <div>
                                    <label for="field-{{ $valueKey }}" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Nilai / Angka') }}</label>
                                    <input
                                        type="text"
                                        id="field-{{ $valueKey }}"
                                        name="fields[{{ $valueKey }}]"
                                        value="{{ old("fields.{$valueKey}", $data[$valueKey] ?? '') }}"
                                        data-preview-target="{{ $valueKey }}"
                                        class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                                    >
                                </div>
                                <div>
                                    <label for="field-{{ $suffixKey }}" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Akhiran') }}</label>
                                    <input
                                        type="text"
                                        id="field-{{ $suffixKey }}"
                                        name="fields[{{ $suffixKey }}]"
                                        value="{{ old("fields.{$suffixKey}", $data[$suffixKey] ?? '') }}"
                                        data-preview-target="{{ $suffixKey }}"
                                        placeholder="+"
                                        class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                                    >
                                </div>
                            </div>

                            <div class="mt-2">
                                <label for="field-{{ $labelKey }}" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Label Keterangan') }}</label>
                                <input
                                    type="text"
                                    id="field-{{ $labelKey }}"
                                    name="fields[{{ $labelKey }}]"
                                    value="{{ old("fields.{$labelKey}", $data[$labelKey] ?? '') }}"
                                    data-preview-target="{{ $labelKey }}"
                                    class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                                >
                            </div>

                            @error("fields.{$valueKey}")
                                <p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                            @error("fields.{$labelKey}")
                                <p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    @endforeach
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$data['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/')"
                    />
                </div>
            </section>

            <aside class="space-y-4">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Pencapaian') }}</h2>
                        <div class="flex items-center gap-1 rounded-[7px] border border-[#E1E8E3] bg-[#F8FAF9] p-1" aria-label="{{ __('Mode pratinjau') }}">
                            <button type="button" data-preview-mode="desktop" class="grid h-7 w-7 place-items-center rounded-[5px] bg-white text-forest-700 shadow-sm" aria-label="{{ __('Tampilan desktop') }}" aria-pressed="true">
                                <x-icon name="monitor" class="h-4 w-4" />
                            </button>
                            <button type="button" data-preview-mode="mobile" class="grid h-7 w-7 place-items-center rounded-[5px] text-[#8C9B94] transition hover:text-forest-700" aria-label="{{ __('Tampilan mobile') }}" aria-pressed="false">
                                <x-icon name="smartphone" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 text-[10px]">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-forest-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>
                            {{ __('Live Sync') }}
                        </span>
                        <span class="text-[#9AA8A1]">{{ __('Beranda / Pencapaian') }}</span>
                    </div>

                    <div class="mt-4 rounded-[10px] border border-[#E1E8E3] bg-[#F4F5F5] p-3" data-preview-surface>
                        <div class="grid grid-cols-2 gap-px overflow-hidden rounded-[7px] bg-[#DCE3E4]" data-preview-grid>
                            @foreach ([1, 2, 3, 4] as $index)
                                @php
                                    $valueKey = "stat_{$index}_value";
                                    $suffixKey = "stat_{$index}_suffix";
                                    $labelKey = "stat_{$index}_label";
                                @endphp
                                <div class="bg-[#F4F5F5] px-2 py-4 text-center">
                                    <p class="text-[18px] font-extrabold leading-none tracking-[-0.03em] text-[#0A303E]">
                                        <span data-preview-output="{{ $valueKey }}">{{ $data[$valueKey] ?? '' }}</span><span data-preview-output="{{ $suffixKey }}">{{ $data[$suffixKey] ?? '' }}</span>
                                    </p>
                                    <p class="mt-2 text-[9px] font-medium leading-4 text-[#5B6B70]" data-preview-output="{{ $labelKey }}">{{ $data[$labelKey] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">
                        {{ __('Pratinjau mengikuti komponen Pencapaian di beranda. Angka akan dianimasikan saat halaman dibuka.') }}
                    </p>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Terakhir diperbarui') }}</h3>
                    <p class="mt-1.5 text-[11px] text-[#7B8A83]">{{ $record?->updated_at?->translatedFormat('d M Y H:i') ?? __('Belum pernah') }}</p>
                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Perubahan langsung tampil di landing page setelah disimpan.') }}</p>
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

        const previewSurface = document.querySelector('[data-preview-surface]');
        const previewGrid = document.querySelector('[data-preview-grid]');
        const previewButtons = [...document.querySelectorAll('[data-preview-mode]')];

        const setPreviewMode = (mode) => {
            if (!previewSurface || !previewGrid) return;

            previewSurface.classList.toggle('mx-auto', mode === 'mobile');
            previewSurface.classList.toggle('max-w-[320px]', mode === 'mobile');
            previewGrid.classList.toggle('grid-cols-4', mode === 'desktop');
            previewGrid.classList.toggle('grid-cols-2', mode === 'mobile');

            previewButtons.forEach((button) => {
                const active = button.dataset.previewMode === mode;
                button.classList.toggle('bg-white', active);
                button.classList.toggle('text-forest-700', active);
                button.classList.toggle('shadow-sm', active);
                button.classList.toggle('text-[#8C9B94]', !active);
                button.setAttribute('aria-pressed', String(active));
            });
        };

        previewButtons.forEach((button) => {
            button.addEventListener('click', () => setPreviewMode(button.dataset.previewMode));
        });

        setPreviewMode('desktop');
    </script>
@endsection
