@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Banner') : __('Ubah Banner'))

@section('content')
    @php
        $headlineValue = trim((string) old('fields.headline', $data['headline'] ?? ''));
        if ($headlineValue === '') {
            $headlineValue = collect([1, 2, 3, 4])->map(fn ($line) => trim((string) ($data["heading_line_{$line}"] ?? '')))->filter()->implode("\n");
        }
        $imagePath = $currentSlide['image'] ?? '';
        $position = old('fields.position', $currentSlide['position'] ?? 'center');
        $position = in_array($position, ['left', 'justify', 'right', 'center'], true) ? $position : 'center';
        $positionCss = match ($position) { 'left' => 'left center', 'right' => 'right center', 'justify' => 'center center', default => 'center' };
        $status = old('fields.status', $currentSlide['status'] ?? 'draft');
        $heroFields = [
            ['name' => 'eyebrow', 'label' => __('Teks kecil di atas judul')],
            ['name' => 'headline', 'label' => __('Judul Headline'), 'type' => 'textarea', 'required' => true],
            ['name' => 'description', 'label' => __('Deskripsi'), 'type' => 'textarea'],
            ['name' => 'primary_label', 'label' => __('Label tombol utama')],
            ['name' => 'primary_url', 'label' => __('URL tombol utama')],
            ['name' => 'secondary_label', 'label' => __('Label tombol kedua')],
            ['name' => 'secondary_url', 'label' => __('URL tombol kedua')],
            ['name' => 'text_alignment', 'label' => __('Perataan teks')],
        ];
        $alignment = old('fields.text_alignment', $data['text_alignment'] ?? 'left');
    @endphp

    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Beranda / Hero / Banner / :action', ['action' => $isCreating ? __('Tambah Banner') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950">{{ $isCreating ? __('Tambah Banner') : __('Ubah Banner :number', ['number' => $slide]) }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.content.edit', ['section' => $section]) }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
                    <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                    {{ __('Kembali ke daftar') }}
                </a>
                <button type="submit" form="slide-form" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-3.5 text-[11px] font-bold text-white transition hover:bg-forest-800">
                    <x-icon name="check" class="h-3.5 w-3.5" />
                    {{ $isCreating ? __('Simpan') : __('Simpan Perubahan') }}
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form id="slide-form" method="POST" action="{{ $isCreating ? route('admin.content.slide.store', ['section' => $section]) : route('admin.content.slide.update', ['section' => $section, 'slide' => $slide]) }}" enctype="multipart/form-data" class="mt-5 grid gap-4 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]">
            @csrf
            @unless ($isCreating) @method('PUT') @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 sm:p-6">
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Informasi Banner') }}</h2>
                <div class="mt-4 space-y-5">
                    <div>
                        <label for="slide-alt" class="block text-[12px] font-bold text-[#21362D]">{{ __('Alt text gambar') }}</label>
                        <input id="slide-alt" type="text" name="fields[alt]" value="{{ old('fields.alt', $currentSlide['alt'] ?? '') }}" maxlength="160" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.alt')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slide-position" class="block text-[12px] font-bold text-[#21362D]">{{ __('Posisi gambar') }}</label>
                        <select id="slide-position" name="fields[position]" data-preview-position class="mt-2 h-11 w-full rounded-[9px] border border-forest-300 bg-forest-50 px-3.5 text-sm font-semibold text-forest-900 focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/20">
                            @foreach (['left' => 'Align Left', 'justify' => 'Justify', 'right' => 'Align Right', 'center' => 'Center'] as $option => $label)
                                <option value="{{ $option }}" @selected($position === $option)>{{ $label }}</option>
                            @endforeach
                        </select>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pilih posisi fokus gambar banner.') }}</p>
                        @error('fields.position')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="slide-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Ganti gambar banner') }}</label>
                        <input id="slide-image" type="file" name="images[image]" accept="image/jpeg,image/png,image/webp" data-preview-file class="mt-2 block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ $isCreating ? __('Pilih gambar banner. JPG, PNG, atau WebP, maksimal 4 MB.') : __('Kosongkan jika tidak ingin mengganti gambar. Format JPG, PNG, atau WebP. Maksimal 4 MB.') }}</p>
                        @error('images.image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="mt-6 border-t border-[#EEF3F0] pt-5">
                    <h3 class="text-sm font-extrabold text-forest-950">{{ __('Konten Hero') }}</h3>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Teks dan tombol ini digunakan bersama oleh seluruh slide hero.') }}</p>
                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        @foreach ($heroFields as $field)
                            @php
                                $name = $field['name'];
                                $value = $name === 'headline' ? $headlineValue : old("fields.{$name}", $data[$name] ?? '');
                                $wide = ($field['type'] ?? '') === 'textarea';
                            @endphp
                            <div class="{{ $wide ? 'sm:col-span-2' : '' }}">
                                <label for="hero-{{ $name }}" class="block text-[11px] font-bold text-[#21362D]">{{ $field['label'] }}@if (! empty($field['required'])) <span class="text-red-600">*</span>@endif</label>
                                @if ($name === 'text_alignment')
                                    <select id="hero-{{ $name }}" name="fields[{{ $name }}]" data-preview-alignment class="mt-2 h-10 w-full rounded-[8px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                        @foreach (['left' => __('Kiri'), 'center' => __('Tengah'), 'right' => __('Kanan')] as $option => $label)
                                            <option value="{{ $option }}" @selected($value === $option)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                @elseif ($wide)
                                    <textarea id="hero-{{ $name }}" name="fields[{{ $name }}]" rows="3" data-preview-input="{{ $name }}" @required(! empty($field['required'])) class="mt-2 w-full rounded-[8px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-xs leading-5 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ $value }}</textarea>
                                @else
                                    <input id="hero-{{ $name }}" type="text" name="fields[{{ $name }}]" value="{{ $value }}" data-preview-input="{{ $name }}" @required(! empty($field['required'])) class="mt-2 h-10 w-full rounded-[8px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                @endif
                                @error("fields.{$name}")<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="mt-6 border-t border-[#EEF3F0] pt-5">
                    <h3 class="text-sm font-extrabold text-forest-950">{{ __('Status Publikasi') }}</h3>
                    <p class="mt-1 text-[11px] text-[#7B8A83]">{{ __('Banner Published tampil di beranda. Draft hanya tersimpan di CMS.') }}</p>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        @foreach (['published' => [__('Published'), __('Tampilkan di beranda'), 'bg-emerald-500'], 'draft' => [__('Draft'), __('Simpan tanpa menampilkan di landing page'), 'bg-slate-400']] as $value => [$label, $description, $dot])
                            <label class="flex cursor-pointer items-start gap-2.5 rounded-[8px] border p-3 {{ $status === $value ? 'border-forest-500 bg-forest-50' : 'border-[#DDE7E1] bg-white' }}">
                                <input type="radio" name="fields[status]" value="{{ $value }}" @checked($status === $value) class="mt-1 accent-forest-700">
                                <span><span class="flex items-center gap-2 text-xs font-bold text-[#21362D]"><span class="h-2 w-2 rounded-full {{ $dot }}"></span>{{ $label }}</span><span class="mt-1 block text-[10px] text-[#7B8A83]">{{ $description }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('fields.status')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div class="mt-6 flex justify-end border-t border-[#EEF3F0] pt-5">
                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                        <x-icon name="check" class="h-4 w-4" />{{ $isCreating ? __('Simpan') : __('Simpan Perubahan') }}
                    </button>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-4 sm:p-5">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-sm font-extrabold text-forest-950">{{ __('Pratinjau Banner') }}</h2>
                    <span class="text-[10px] font-bold text-forest-700">{{ __('Slide :number', ['number' => $slide]) }}</span>
                </div>
                <div class="relative mt-3 flex min-h-[300px] items-center overflow-hidden rounded-[9px] bg-[#0A303E] p-6 text-white sm:min-h-[420px] sm:p-8">
                    <img @if ($imagePath) src="{{ asset($imagePath) }}" @endif alt="" data-preview-image @class(['absolute inset-0 h-full w-full object-cover', 'hidden' => ! $imagePath]) style="object-position: {{ $positionCss }}">
                    <div class="absolute inset-0 bg-gradient-to-r from-[#0A303E]/90 via-[#0A303E]/60 to-[#0A303E]/20" aria-hidden="true"></div>
                    <div class="relative max-w-[620px]" data-preview-copy style="text-align: {{ $alignment }}">
                        <p data-preview-optional="eyebrow" @class(['text-[10px] font-semibold uppercase tracking-[0.18em] text-white/75', 'hidden' => empty(old('fields.eyebrow', $data['eyebrow'] ?? ''))])><span data-preview-output="eyebrow">{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}</span></p>
                        <h2 class="mt-3 whitespace-pre-line text-2xl font-extrabold leading-tight tracking-[-0.025em] sm:text-4xl">
                            <span data-preview-output="headline">{{ $headlineValue }}</span>
                        </h2>
                        <p data-preview-optional="description" @class(['mt-3 max-w-[52ch] text-xs leading-6 text-white/85 sm:text-sm', 'hidden' => empty(old('fields.description', $data['description'] ?? ''))])><span data-preview-output="description">{{ old('fields.description', $data['description'] ?? '') }}</span></p>
                        <div class="mt-5 flex flex-wrap gap-2" data-preview-buttons style="justify-content: {{ $alignment === 'center' ? 'center' : ($alignment === 'right' ? 'flex-end' : 'flex-start') }}">
                            <span data-preview-optional="primary_label" @class(['rounded-[3px] bg-[#99E0FF] px-3 py-2 text-[10px] font-bold text-[#0A303E]', 'hidden' => empty(old('fields.primary_label', $data['primary_label'] ?? ''))])><span data-preview-output="primary_label">{{ old('fields.primary_label', $data['primary_label'] ?? '') }}</span></span>
                            <span data-preview-optional="secondary_label" @class(['rounded-[3px] border border-white/70 px-3 py-2 text-[10px] font-bold text-white', 'hidden' => empty(old('fields.secondary_label', $data['secondary_label'] ?? ''))])><span data-preview-output="secondary_label">{{ old('fields.secondary_label', $data['secondary_label'] ?? '') }}</span></span>
                        </div>
                    </div>
                </div>
            </section>
        </form>
        <script>
            const slideForm = document.getElementById('slide-form');
            slideForm?.querySelectorAll('[data-preview-input]').forEach((input) => {
                const output = document.querySelector(`[data-preview-output="${input.dataset.previewInput}"]`);
                const update = () => {
                    if (output) output.textContent = input.value;
                    document.querySelector(`[data-preview-optional="${input.dataset.previewInput}"]`)?.classList.toggle('hidden', input.value.trim() === '');
                };
                input.addEventListener('input', update);
            });
            slideForm?.querySelector('[data-preview-alignment]')?.addEventListener('change', (event) => {
                const alignment = event.target.value;
                document.querySelector('[data-preview-copy]').style.textAlign = alignment;
                document.querySelector('[data-preview-buttons]').style.justifyContent = { left: 'flex-start', center: 'center', right: 'flex-end' }[alignment];
            });
            slideForm?.querySelector('[data-preview-position]')?.addEventListener('change', (event) => {
                const positions = { left: 'left center', right: 'right center', justify: 'center center', center: 'center' };
                document.querySelector('[data-preview-image]').style.objectPosition = positions[event.target.value] || 'center';
            });
            slideForm?.querySelector('[data-preview-file]')?.addEventListener('change', (event) => {
                const file = event.target.files[0];
                if (!file) return;
                const image = document.querySelector('[data-preview-image]');
                image.src = URL.createObjectURL(file);
                image.classList.remove('hidden');
            });
        </script>
    </div>
@endsection
