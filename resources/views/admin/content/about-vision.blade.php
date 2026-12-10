@extends('admin.layouts.app')

@section('title', 'Visi')

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Tentang / Visi</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Visi Perusahaan</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/tentang-kami') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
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
                <p>{{ __('Section Visi tampil di halaman Tentang Kami.') }}</p>
                <a href="{{ url('/tentang-kami') }}#vision-title" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">{{ __('Buka visi perusahaan') }} <x-icon name="arrow-up-right" class="h-3 w-3" /></a>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" class="mt-4 space-y-4">
            @csrf
            @method('PUT')

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Visi Perusahaan') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur pernyataan visi perusahaan yang tampil di halaman Tentang Kami.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="field-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks kecil di atas visi') }}</label>
                        <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Pernyataan Visi') }}</label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Pernyataan Visi') }} <span class="text-red-500">*</span></label>
                        <textarea id="field-text" name="fields[text]" rows="7" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.text', $data['text'] ?? '') }}</textarea>
                        @error('fields.text')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$data['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/tentang-kami')"
                    />
                </div>
            </section>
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
    </script>
@endsection
