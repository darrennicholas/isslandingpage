@extends('admin.layouts.app')

@section('title', 'Sorotan')

@section('content')
    @php
        $publicationOptions = collect(\App\Models\CmsSection::publicationItems(\App\Models\CmsSection::content('news.publications')))
            ->where('status', 'published')
            ->values();
        $rawHighlightSlugs = old('highlight_slugs', \App\Models\CmsSection::highlightSlugs($data));
        $selectedHighlightSlugs = collect(is_array($rawHighlightSlugs) ? $rawHighlightSlugs : [])
            ->filter(fn ($slug): bool => is_string($slug) && trim($slug) !== '')
            ->map(fn (string $slug): string => trim($slug))
            ->unique()
            ->values();
        $selectedHighlights = $selectedHighlightSlugs
            ->map(fn (string $slug) => $publicationOptions->firstWhere('slug', $slug))
            ->filter()
            ->values();
    @endphp

    <div class="mx-auto w-full max-w-[1000px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __('Konten Landing Page / Dokumentasi / Sorotan') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Sorotan') }}</h1>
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

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_320px]">
            @csrf
            @method('PUT')

            <div class="min-w-0 space-y-4">
            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Judul Section') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Teks pembuka di atas kartu sorotan.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="field-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Kecil di Atas Judul') }}</label>
                        <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" data-preview-source="eyebrow" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Section') }} <span class="text-red-500">*</span></label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" data-preview-source="title" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="field-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Section') }}</label>
                        <textarea id="field-description" name="fields[description]" rows="3" data-preview-source="description" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.description', $data['description'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label for="field-link-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Tautan Publikasi') }}</label>
                        <input id="field-link-label" type="text" name="fields[link_label]" value="{{ old('fields.link_label', $data['link_label'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Sorotan Utama') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Kartu besar di sisi kiri.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-[220px_minmax(0,1fr)]">
                    <div>
                        <span class="block h-36 w-full overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-[#F5F8F6]" style="height: 9rem; overflow: hidden;">
                            <img src="{{ asset($data['featured_image'] ?? '') }}" alt="" class="block h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-news-highlight-preview="featured">
                        </span>
                        <input type="file" name="images[featured_image]" accept="image/jpeg,image/png,image/webp" data-news-highlight-input="featured" class="mt-2 block w-full text-xs text-[#7B8A83] file:mr-2 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-2.5 file:py-1.5 file:text-[10px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                        @error('images.featured_image')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="space-y-4">
                        <div>
                            <label for="field-featured-meta" class="block text-[11px] font-bold text-[#21362D]">{{ __('Label Kategori / Tanggal') }}</label>
                            <input id="field-featured-meta" type="text" name="fields[featured_meta]" value="{{ old('fields.featured_meta', $data['featured_meta'] ?? '') }}" data-preview-source="featured_meta" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-featured-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Sorotan Utama') }} <span class="text-red-500">*</span></label>
                            <input id="field-featured-title" type="text" name="fields[featured_title]" value="{{ old('fields.featured_title', $data['featured_title'] ?? '') }}" data-preview-source="featured_title" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.featured_title')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="field-featured-description" class="block text-[11px] font-bold text-[#21362D]">{{ __('Deskripsi Sorotan Utama') }}</label>
                            <textarea id="field-featured-description" name="fields[featured_description]" rows="3" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.featured_description', $data['featured_description'] ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="flex items-start gap-3">
                        <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700"><x-icon name="newspaper" class="h-4 w-4" /></span>
                        <div>
                            <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Sorotan Kanan') }}</h2>
                            <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Pilih publikasi dari Ruang Publikasi untuk kartu sorotan. Kamu bisa menambah lebih dari dua sorotan.') }}</p>
                        </div>
                    </div>
                    <button type="button" data-highlight-add class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-[10px] font-bold text-forest-700 transition hover:border-forest-300 hover:bg-forest-50">
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        {{ __('Tambah Sorotan') }}
                    </button>
                </div>

                <div class="mt-5 space-y-3" data-highlight-rows>
                    @foreach ($selectedHighlightSlugs as $slug)
                        @php $selectedHighlight = $publicationOptions->firstWhere('slug', $slug); @endphp
                        <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4" data-highlight-row>
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Sorotan') }} <span data-highlight-number>{{ $loop->iteration }}</span></p>
                                <button type="button" data-highlight-remove class="text-[10px] font-bold text-red-500 transition hover:text-red-700">{{ __('Hapus') }}</button>
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-[minmax(0,1fr)_200px]">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#21362D]">{{ __('Pilih Berita') }}</label>
                                    <select data-highlight-select class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                        <option value="">— {{ __('Tidak dipilih') }} —</option>
                                        @foreach ($publicationOptions as $publication)
                                            <option
                                                value="{{ $publication['slug'] }}"
                                                data-image="{{ asset($publication['image']) }}"
                                                data-category="{{ $publication['category'] }}"
                                                data-tag="{{ $publication['tag'] }}"
                                                data-title="{{ $publication['title'] }}"
                                                @selected($slug === $publication['slug'])
                                            >{{ $publication['title'] }} — {{ $publication['category'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex gap-2 rounded-[7px] border border-[#E1E8E3] bg-white p-2" data-highlight-preview>
                                    <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]" style="height: 3rem; width: 4rem; overflow: hidden;">
                                        <img src="{{ $selectedHighlight ? asset($selectedHighlight['image']) : '' }}" alt="" class="block h-full w-full object-cover {{ $selectedHighlight ? '' : 'hidden' }}" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-highlight-image>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]" data-highlight-meta>{{ $selectedHighlight ? $selectedHighlight['category'].' · '.$selectedHighlight['tag'] : '' }}</p>
                                        <p class="mt-0.5 text-[9px] font-semibold leading-4 text-[#0A303E]" data-highlight-title>{{ $selectedHighlight['title'] ?? '' }}</p>
                                        <p class="mt-0.5 text-[8px] text-[#8C9B94] {{ $selectedHighlight ? 'hidden' : '' }}" data-highlight-empty>{{ __('Belum dipilih') }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach

                    @if ($selectedHighlightSlugs->isEmpty())
                        <p class="rounded-[9px] border border-dashed border-[#E1E8E3] p-4 text-center text-[11px] text-[#8C9B94]" data-highlight-empty-state>{{ __('Belum ada sorotan dipilih. Klik Tambah Sorotan.') }}</p>
                    @endif
                </div>

                <template id="highlight-row-template">
                    <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4" data-highlight-row>
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Sorotan') }} <span data-highlight-number></span></p>
                            <button type="button" data-highlight-remove class="text-[10px] font-bold text-red-500 transition hover:text-red-700">{{ __('Hapus') }}</button>
                        </div>
                        <div class="mt-3 grid gap-3 sm:grid-cols-[minmax(0,1fr)_200px]">
                            <div>
                                <label class="block text-[11px] font-bold text-[#21362D]">{{ __('Pilih Berita') }}</label>
                                <select data-highlight-select class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    <option value="">— {{ __('Tidak dipilih') }} —</option>
                                    @foreach ($publicationOptions as $publication)
                                        <option
                                            value="{{ $publication['slug'] }}"
                                            data-image="{{ asset($publication['image']) }}"
                                            data-category="{{ $publication['category'] }}"
                                            data-tag="{{ $publication['tag'] }}"
                                            data-title="{{ $publication['title'] }}"
                                        >{{ $publication['title'] }} — {{ $publication['category'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex gap-2 rounded-[7px] border border-[#E1E8E3] bg-white p-2" data-highlight-preview>
                                <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]" style="height: 3rem; width: 4rem; overflow: hidden;">
                                    <img src="" alt="" class="block hidden h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-highlight-image>
                                </span>
                                <div class="min-w-0">
                                    <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]" data-highlight-meta></p>
                                    <p class="mt-0.5 text-[9px] font-semibold leading-4 text-[#0A303E]" data-highlight-title></p>
                                    <p class="mt-0.5 text-[8px] text-[#8C9B94]" data-highlight-empty>{{ __('Belum dipilih') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <x-cms-status-actions
                    :status="$data['status'] ?? 'published'"
                    status-field="fields[status]"
                    :cancel-url="route('admin.dashboard')"
                    :preview-url="url('/berita')"
                />
            </section>
            </div>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Sorotan') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-4 overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-white">
                        <div class="p-3">
                            <p class="text-[8px] font-bold uppercase tracking-[0.14em] text-[#1B84A3]" data-preview-text="eyebrow">{{ $data['eyebrow'] ?? '' }}</p>
                            <p class="mt-1 font-serif text-[16px] font-medium leading-tight text-[#0A303E]" data-preview-text="title">{{ $data['title'] ?? '' }}</p>
                            <p class="mt-1 text-[9px] leading-4 text-[#5B6B70]" data-preview-text="description">{{ $data['description'] ?? '' }}</p>
                        </div>

                        <div class="border-t border-[#EEF3F0] p-3">
                            <div class="relative overflow-hidden rounded-[6px] bg-[#0A303E]" style="height: 6rem; overflow: hidden;">
                                <img src="{{ asset($data['featured_image'] ?? '') }}" alt="" class="absolute inset-0 h-full w-full object-cover" style="position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover;" data-news-highlight-preview="featured">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#062F3A] via-[#0A303E]/40 to-transparent"></div>
                                <div class="relative flex h-full flex-col justify-end p-2.5 text-white">
                                    <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#99E0FF]" data-preview-text="featured_meta">{{ $data['featured_meta'] ?? '' }}</p>
                                    <p class="mt-1 font-serif text-[11px] font-medium leading-tight" data-preview-text="featured_title">{{ $data['featured_title'] ?? '' }}</p>
                                </div>
                            </div>

                            <div data-highlight-sidebar-list>
                                @forelse ($selectedHighlights as $highlight)
                                    <div class="mt-2 flex gap-2 rounded-[6px] border border-[#E1E8E3] p-1.5">
                                        <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]" style="height: 3rem; width: 4rem; overflow: hidden;">
                                            <img src="{{ asset($highlight['image']) }}" alt="" class="block h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;">
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]">{{ $highlight['category'] }} · {{ $highlight['tag'] }}</p>
                                            <p class="mt-0.5 text-[9px] font-semibold leading-4 text-[#0A303E]">{{ $highlight['title'] }}</p>
                                        </div>
                                    </div>
                                @empty
                                    <p class="mt-2 text-[9px] text-[#8C9B94]">{{ __('Belum ada sorotan kanan yang dipilih.') }}</p>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti kartu Sorotan di halaman Berita & Artikel.') }}</p>
                </div>
            </aside>
        </form>
    </div>

    <script>
        document.querySelectorAll('[data-preview-source]').forEach((input) => {
            input.addEventListener('input', () => {
                document.querySelectorAll(`[data-preview-text="${input.dataset.previewSource}"]`).forEach((output) => {
                    output.textContent = input.value;
                });
            });
        });

        document.querySelectorAll('[data-news-highlight-input]').forEach((input) => {
            input.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const previewUrl = URL.createObjectURL(file);
                document.querySelectorAll(`[data-news-highlight-preview="${input.dataset.newsHighlightInput}"]`).forEach((image) => {
                    image.src = previewUrl;
                });
            });
        });

        const highlightRows = document.querySelector('[data-highlight-rows]');
        const highlightTemplate = document.getElementById('highlight-row-template');
        const highlightSidebarList = document.querySelector('[data-highlight-sidebar-list]');

        const updateHighlightRowPreview = (row) => {
            const select = row.querySelector('[data-highlight-select]');
            const preview = row.querySelector('[data-highlight-preview]');
            if (!select || !preview) return;

            const option = select.selectedOptions[0];
            const image = preview.querySelector('[data-highlight-image]');
            const meta = preview.querySelector('[data-highlight-meta]');
            const title = preview.querySelector('[data-highlight-title]');
            const empty = preview.querySelector('[data-highlight-empty]');

            if (!select.value) {
                image?.classList.add('hidden');
                empty?.classList.remove('hidden');
                if (meta) meta.textContent = '';
                if (title) title.textContent = '';
                return;
            }

            if (image) {
                image.src = option.dataset.image;
                image.classList.remove('hidden');
            }

            empty?.classList.add('hidden');
            if (meta) meta.textContent = `${option.dataset.category} · ${option.dataset.tag}`;
            if (title) title.textContent = option.dataset.title;
        };

        const renderHighlightSidebar = () => {
            if (!highlightSidebarList) return;

            highlightSidebarList.innerHTML = '';
            const selected = [];

            highlightRows?.querySelectorAll('[data-highlight-row]').forEach((row) => {
                const select = row.querySelector('[data-highlight-select]');
                const option = select?.selectedOptions[0];
                if (!select?.value || !option) return;

                selected.push({
                    image: option.dataset.image,
                    category: option.dataset.category,
                    tag: option.dataset.tag,
                    title: option.dataset.title,
                });
            });

            if (selected.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'mt-2 text-[9px] text-[#8C9B94]';
                empty.textContent = @json(__('Belum ada sorotan kanan yang dipilih.'));
                highlightSidebarList.appendChild(empty);
                return;
            }

            selected.forEach((item) => {
                const card = document.createElement('div');
                card.className = 'mt-2 flex gap-2 rounded-[6px] border border-[#E1E8E3] p-1.5';

                const thumb = document.createElement('span');
                thumb.className = 'block h-12 w-16 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]';
                thumb.style.cssText = 'height: 3rem; width: 4rem; overflow: hidden;';

                const image = document.createElement('img');
                image.src = item.image;
                image.alt = '';
                image.className = 'block h-full w-full object-cover';
                image.style.cssText = 'display: block; width: 100%; height: 100%; object-fit: cover;';
                thumb.appendChild(image);

                const copy = document.createElement('div');
                copy.className = 'min-w-0';

                const meta = document.createElement('p');
                meta.className = 'text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]';
                meta.textContent = `${item.category} · ${item.tag}`;

                const title = document.createElement('p');
                title.className = 'mt-0.5 text-[9px] font-semibold leading-4 text-[#0A303E]';
                title.textContent = item.title;

                copy.append(meta, title);
                card.append(thumb, copy);
                highlightSidebarList.appendChild(card);
            });
        };

        const updateHighlightNumbers = () => {
            highlightRows?.querySelectorAll('[data-highlight-row]').forEach((row, index) => {
                const number = row.querySelector('[data-highlight-number]');
                if (number) number.textContent = String(index + 1);
            });
        };

        const bindHighlightRow = (row) => {
            row.querySelector('[data-highlight-select]')?.addEventListener('change', () => {
                updateHighlightRowPreview(row);
                renderHighlightSidebar();
            });

            row.querySelector('[data-highlight-remove]')?.addEventListener('click', () => {
                row.remove();
                updateHighlightNumbers();
                renderHighlightSidebar();
            });
        };

        highlightRows?.querySelectorAll('[data-highlight-row]').forEach(bindHighlightRow);

        document.querySelector('[data-highlight-add]')?.addEventListener('click', () => {
            if (!highlightRows || !highlightTemplate) return;

            highlightRows.querySelector('[data-highlight-empty-state]')?.remove();
            highlightRows.insertAdjacentHTML('beforeend', highlightTemplate.innerHTML);
            const rows = highlightRows.querySelectorAll('[data-highlight-row]');
            const row = rows[rows.length - 1];
            bindHighlightRow(row);
            updateHighlightNumbers();
            renderHighlightSidebar();
        });

        updateHighlightNumbers();
        renderHighlightSidebar();
    </script>
@endsection
