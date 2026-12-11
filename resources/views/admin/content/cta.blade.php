@extends('admin.layouts.app')

@section('title', 'Informasi Kontak')

@section('content')
    <div class="mx-auto w-full max-w-[1200px]" data-cta-editor>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Kontak & Footer / Informasi Kontak</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Informasi Kontak</h1>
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
                <p>{{ __('Tampilan CTA global ini dipakai di semua halaman publik dan tombol WhatsApp di footer.') }}</p>
                <a href="{{ url('/') }}#kontak" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">
                    {{ __('Buka tampilan kontak global') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <form id="cta-form" method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)]">
            @csrf
            @method('PUT')

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Konten Kontak Global') }}</h2>
                        <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur judul dan tombol kontak global yang tampil di beranda.') }}</p>
                    </div>
                </div>

                <div class="mt-5 flex flex-wrap items-center gap-3 border-b border-[#EEF3F0] pb-3">
                    <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1" role="tablist" aria-label="Bahasa konten">
                        <a href="{{ route('admin.content-language', 'id') }}" role="tab" aria-selected="{{ session('cms_content_locale', 'id') === 'id' ? 'true' : 'false' }}" class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'id' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}">Bahasa Indonesia <span class="{{ session('cms_content_locale', 'id') === 'id' ? 'text-green-200' : 'text-red-500' }}">*</span></a>
                        <a href="{{ route('admin.content-language', 'en') }}" role="tab" aria-selected="{{ session('cms_content_locale', 'id') === 'en' ? 'true' : 'false' }}" class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'en' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}">Bahasa Inggris</a>
                    </div>
                </div>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="field-heading-1" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Bagian / Headline') }} <span class="text-red-500">*</span></label>
                        <input id="field-heading-1" type="text" name="fields[heading_line_1]" value="{{ old('fields.heading_line_1', $data['heading_line_1'] ?? '') }}" data-preview-target="heading_line_1" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.heading_line_1')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field-heading-2" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Baris 2') }}</label>
                            <input id="field-heading-2" type="text" name="fields[heading_line_2]" value="{{ old('fields.heading_line_2', $data['heading_line_2'] ?? '') }}" data-preview-target="heading_line_2" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-heading-3" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Baris 3') }}</label>
                            <input id="field-heading-3" type="text" name="fields[heading_line_3]" value="{{ old('fields.heading_line_3', $data['heading_line_3'] ?? '') }}" data-preview-target="heading_line_3" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                    </div>

                    <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                        <h3 class="text-[11px] font-extrabold text-forest-950">{{ __('Tombol WhatsApp') }}</h3>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="field-whatsapp-label" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Label Tombol') }}</label>
                                <input id="field-whatsapp-label" type="text" name="fields[whatsapp_label]" value="{{ old('fields.whatsapp_label', $data['whatsapp_label'] ?? '') }}" data-preview-target="whatsapp_label" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                            <div>
                                <label for="field-whatsapp-url" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Tautan URL Tujuan') }}</label>
                                <input id="field-whatsapp-url" type="text" name="fields[whatsapp_url]" value="{{ old('fields.whatsapp_url', $data['whatsapp_url'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                        </div>
                    </div>

                    <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                        <h3 class="text-[11px] font-extrabold text-forest-950">{{ __('Tombol Kontak') }}</h3>
                        <div class="mt-3 grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="field-contact-label" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Label Tombol') }}</label>
                                <input id="field-contact-label" type="text" name="fields[contact_label]" value="{{ old('fields.contact_label', $data['contact_label'] ?? '') }}" data-preview-target="contact_label" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                            <div>
                                <label for="field-contact-url" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Tautan URL Tujuan') }}</label>
                                <input id="field-contact-url" type="text" name="fields[contact_url]" value="{{ old('fields.contact_url', $data['contact_url'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                        </div>
                    </div>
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
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Live CTA') }}</h2>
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
                        <span class="text-[#9AA8A1]">{{ __('Beranda / CTA') }}</span>
                    </div>

                    <div class="mt-4 rounded-[10px] bg-[#004961] p-5 text-white" data-preview-surface>
                        <h3 class="font-serif text-[22px] font-medium leading-[1.15]">
                            <span data-preview-output="heading_line_1">{{ $data['heading_line_1'] ?? '' }}</span>
                            @if (! empty($data['heading_line_2']))
                                <br><span data-preview-output="heading_line_2">{{ $data['heading_line_2'] }}</span>
                            @endif
                            @if (! empty($data['heading_line_3']))
                                <br><span data-preview-output="heading_line_3">{{ $data['heading_line_3'] }}</span>
                            @endif
                        </h3>

                        <div class="mt-5 flex flex-wrap gap-2">
                            @if (! empty($data['whatsapp_label']))
                                <span class="inline-flex h-9 items-center gap-1.5 rounded-[2px] bg-[#99E0FF] px-3 text-[10px] font-semibold text-[#0A303E]">
                                    <x-icon name="whatsapp" class="h-3.5 w-3.5" />
                                    <span data-preview-output="whatsapp_label">{{ $data['whatsapp_label'] }}</span>
                                </span>
                            @endif
                            @if (! empty($data['contact_label']))
                                <span class="inline-flex h-9 items-center rounded-[2px] border border-white/70 px-4 text-[10px] font-semibold text-white">
                                    <span data-preview-output="contact_label">{{ $data['contact_label'] }}</span>
                                </span>
                            @endif
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti komponen CTA global yang tampil di semua halaman publik.') }}</p>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Riwayat Konten') }}</h3>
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
        const previewButtons = [...document.querySelectorAll('[data-preview-mode]')];

        const setPreviewMode = (mode) => {
            if (!previewSurface) return;

            previewSurface.classList.toggle('mx-auto', mode === 'mobile');
            previewSurface.classList.toggle('max-w-[320px]', mode === 'mobile');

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
