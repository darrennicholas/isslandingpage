@extends('admin.layouts.app')

@section('title', 'Berita Terbaru')

@section('content')
    @php
        $adminLocale = in_array(session('cms_content_locale', 'id'), ['id', 'en'], true)
            ? session('cms_content_locale', 'id')
            : 'id';
        $publicationOptions = collect(\App\Models\CmsSection::publicationItems(\App\Models\CmsSection::contentFor('news.publications', $adminLocale)))
            ->where('status', 'published')
            ->values();
        $rawSelectedSlugs = old('publication_slugs', $data['publication_slugs'] ?? []);
        $selectedSlugs = collect(is_array($rawSelectedSlugs) ? $rawSelectedSlugs : [])
            ->filter(fn ($slug): bool => is_string($slug) && trim($slug) !== '')
            ->map(fn (string $slug): string => trim($slug))
            ->unique()
            ->values();
        $selectedPublications = $selectedSlugs
            ->map(fn (string $slug) => $publicationOptions->firstWhere('slug', $slug))
            ->filter()
            ->values();
    @endphp

    <div class="mx-auto w-full max-w-[1000px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __('Pengaturan Konten / Beranda / Berita Terbaru') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Berita Terbaru') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/#berita') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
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

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_340px]">
            @csrf
            @method('PUT')

            <div class="min-w-0 space-y-4">
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Judul Section') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Teks pembuka dan tautan menuju halaman Berita & Artikel.') }}</p>
                    <div data-content-locale-tabs-slot class="mt-4"></div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Section') }} <span class="text-red-500">*</span></label>
                            <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" data-news-preview-source="title" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="field-link-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Tautan') }}</label>
                            <input id="field-link-label" type="text" name="fields[link_label]" value="{{ old('fields.link_label', $data['link_label'] ?? '') }}" data-news-preview-source="link_label" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-link-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tautan') }}</label>
                            <input id="field-link-url" type="text" name="fields[link_url]" value="{{ old('fields.link_url', $data['link_url'] ?? '') }}" placeholder="/berita" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.link_url')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700"><x-icon name="newspaper" class="h-4 w-4" /></span>
                            <div>
                                <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pilih Berita Terbaru') }}</h2>
                                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Pilih berita dari menu Ruang Publikasi (Dokumentasi). Data judul, gambar, tanggal, dan tautan mengikuti Ruang Publikasi.') }}</p>
                            </div>
                        </div>
                        <button type="button" data-news-add class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-[10px] font-bold text-forest-700 transition hover:border-forest-300 hover:bg-forest-50">
                            <x-icon name="plus" class="h-3.5 w-3.5" />
                            {{ __('Tambah Berita') }}
                        </button>
                    </div>

                    <div class="mt-5 space-y-3" data-news-rows>
                        @foreach ($selectedSlugs as $slug)
                            @php $selectedPublication = $publicationOptions->firstWhere('slug', $slug); @endphp
                            <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4" data-news-row>
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Berita') }} <span data-news-number>{{ $loop->iteration }}</span></p>
                                    <button type="button" data-news-remove class="text-[10px] font-bold text-red-500 transition hover:text-red-700">{{ __('Hapus') }}</button>
                                </div>
                                <div class="mt-3 grid gap-3 sm:grid-cols-[minmax(0,1fr)_200px]">
                                    <div>
                                        <label class="block text-[11px] font-bold text-[#21362D]">{{ __('Pilih Berita') }}</label>
                                        <select data-news-select class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                            <option value="">— {{ __('Tidak dipilih') }} —</option>
                                            @foreach ($publicationOptions as $publication)
                                                <option
                                                    value="{{ $publication['slug'] }}"
                                                    data-image="{{ asset($publication['image']) }}"
                                                    data-category="{{ $publication['category'] }}"
                                                    data-tag="{{ $publication['tag'] }}"
                                                    data-title="{{ $publication['title'] }}"
                                                    data-date="{{ $publication['date'] }}"
                                                    @selected($slug === $publication['slug'])
                                                >{{ $publication['title'] }} — {{ $publication['category'] }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="flex gap-2 rounded-[7px] border border-[#E1E8E3] bg-white p-2" data-news-preview>
                                        <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]" style="height: 3rem; width: 4rem; overflow: hidden;">
                                            <img src="{{ $selectedPublication ? asset($selectedPublication['image']) : '' }}" alt="" class="block h-full w-full object-cover {{ $selectedPublication ? '' : 'hidden' }}" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-news-image>
                                        </span>
                                        <div class="min-w-0">
                                            <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]" data-news-meta>{{ $selectedPublication ? $selectedPublication['category'].' · '.$selectedPublication['tag'] : '' }}</p>
                                            <p class="mt-0.5 text-[9px] font-semibold leading-4 text-[#0A303E]" data-news-title>{{ $selectedPublication['title'] ?? '' }}</p>
                                            <p class="mt-0.5 text-[8px] text-[#8C9B94] {{ $selectedPublication ? 'hidden' : '' }}" data-news-empty>{{ __('Belum dipilih') }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        @if ($selectedSlugs->isEmpty())
                            <p class="rounded-[9px] border border-dashed border-[#E1E8E3] p-4 text-center text-[11px] text-[#8C9B94]" data-news-empty-state>{{ __('Belum ada berita dipilih. Klik Tambah Berita.') }}</p>
                        @endif
                    </div>

                    <template id="news-row-template">
                        <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4" data-news-row>
                            <div class="flex items-center justify-between gap-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Berita') }} <span data-news-number></span></p>
                                <button type="button" data-news-remove class="text-[10px] font-bold text-red-500 transition hover:text-red-700">{{ __('Hapus') }}</button>
                            </div>
                            <div class="mt-3 grid gap-3 sm:grid-cols-[minmax(0,1fr)_200px]">
                                <div>
                                    <label class="block text-[11px] font-bold text-[#21362D]">{{ __('Pilih Berita') }}</label>
                                    <select data-news-select class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                        <option value="">— {{ __('Tidak dipilih') }} —</option>
                                        @foreach ($publicationOptions as $publication)
                                            <option
                                                value="{{ $publication['slug'] }}"
                                                data-image="{{ asset($publication['image']) }}"
                                                data-category="{{ $publication['category'] }}"
                                                data-tag="{{ $publication['tag'] }}"
                                                data-title="{{ $publication['title'] }}"
                                                data-date="{{ $publication['date'] }}"
                                            >{{ $publication['title'] }} — {{ $publication['category'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="flex gap-2 rounded-[7px] border border-[#E1E8E3] bg-white p-2" data-news-preview>
                                    <span class="block h-12 w-16 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]" style="height: 3rem; width: 4rem; overflow: hidden;">
                                        <img src="" alt="" class="block hidden h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;" data-news-image>
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]" data-news-meta></p>
                                        <p class="mt-0.5 text-[9px] font-semibold leading-4 text-[#0A303E]" data-news-title></p>
                                        <p class="mt-0.5 text-[8px] text-[#8C9B94]" data-news-empty>{{ __('Belum dipilih') }}</p>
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
                        :preview-url="url('/#berita')"
                    />
                </section>
            </div>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Berita Terbaru') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-4 rounded-[9px] border border-[#E1E8E3] bg-white p-3">
                        <div class="flex items-center justify-between gap-2">
                            <p class="font-serif text-[17px] font-medium leading-tight text-[#0A303E]" data-news-preview-output="title">{{ $data['title'] ?? '' }}</p>
                            <span class="shrink-0 text-[9px] font-bold text-[#1B84A3]" data-news-preview-output="link_label">{{ $data['link_label'] ?? '' }}</span>
                        </div>
                        <div class="mt-3 space-y-2" data-news-sidebar-list>
                            @forelse ($selectedPublications as $publication)
                                <div class="flex gap-2 rounded-[6px] border border-[#E1E8E3] p-1.5">
                                    <span class="block h-14 w-20 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]" style="height: 3.5rem; width: 5rem; overflow: hidden;">
                                        <img src="{{ asset($publication['image']) }}" alt="" class="block h-full w-full object-cover" style="display: block; width: 100%; height: 100%; object-fit: cover;">
                                    </span>
                                    <div class="min-w-0">
                                        <p class="text-[7px] font-bold uppercase tracking-[0.1em] text-[#1B84A3]">{{ $publication['category'] }} · {{ $publication['tag'] }}</p>
                                        <p class="mt-0.5 line-clamp-2 text-[9px] font-semibold leading-4 text-[#0A303E]">{{ $publication['title'] }}</p>
                                        <p class="mt-0.5 text-[8px] text-[#8C9B94]">{{ $publication['date'] }}</p>
                                    </div>
                                </div>
                            @empty
                                <p class="text-[9px] text-[#8C9B94]">{{ __('Belum ada berita dipilih.') }}</p>
                            @endforelse
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti kartu Berita Terbaru di beranda. Sumber data: Ruang Publikasi.') }}</p>
                </div>
            </aside>
        </form>
    </div>

    <script>
        document.querySelectorAll('[data-news-preview-source]').forEach((input) => {
            input.addEventListener('input', () => {
                document.querySelectorAll(`[data-news-preview-output="${input.dataset.newsPreviewSource}"]`).forEach((output) => {
                    output.textContent = input.value;
                });
            });
        });

        const newsRows = document.querySelector('[data-news-rows]');
        const newsTemplate = document.getElementById('news-row-template');
        const newsSidebarList = document.querySelector('[data-news-sidebar-list]');

        const updateNewsRowPreview = (row) => {
            const select = row.querySelector('[data-news-select]');
            const preview = row.querySelector('[data-news-preview]');
            if (!select || !preview) return;

            const option = select.selectedOptions[0];
            const image = preview.querySelector('[data-news-image]');
            const meta = preview.querySelector('[data-news-meta]');
            const title = preview.querySelector('[data-news-title]');
            const empty = preview.querySelector('[data-news-empty]');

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

        const renderNewsSidebar = () => {
            if (!newsSidebarList) return;

            newsSidebarList.innerHTML = '';
            const selected = [];

            newsRows?.querySelectorAll('[data-news-row]').forEach((row) => {
                const select = row.querySelector('[data-news-select]');
                const option = select?.selectedOptions[0];
                if (!select?.value || !option) return;

                selected.push({
                    image: option.dataset.image,
                    category: option.dataset.category,
                    tag: option.dataset.tag,
                    title: option.dataset.title,
                    date: option.dataset.date,
                });
            });

            if (selected.length === 0) {
                const empty = document.createElement('p');
                empty.className = 'text-[9px] text-[#8C9B94]';
                empty.textContent = @json(__('Belum ada berita dipilih.'));
                newsSidebarList.appendChild(empty);
                return;
            }

            selected.forEach((item) => {
                const card = document.createElement('div');
                card.className = 'flex gap-2 rounded-[6px] border border-[#E1E8E3] p-1.5';

                const thumb = document.createElement('span');
                thumb.className = 'block h-14 w-20 shrink-0 overflow-hidden rounded-[4px] bg-[#F5F8F6]';
                thumb.style.cssText = 'height: 3.5rem; width: 5rem; overflow: hidden;';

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
                title.className = 'mt-0.5 line-clamp-2 text-[9px] font-semibold leading-4 text-[#0A303E]';
                title.textContent = item.title;

                const date = document.createElement('p');
                date.className = 'mt-0.5 text-[8px] text-[#8C9B94]';
                date.textContent = item.date;

                copy.append(meta, title, date);
                card.append(thumb, copy);
                newsSidebarList.appendChild(card);
            });
        };

        const updateNewsNumbers = () => {
            newsRows?.querySelectorAll('[data-news-row]').forEach((row, index) => {
                const number = row.querySelector('[data-news-number]');
                if (number) number.textContent = String(index + 1);
            });
        };

        const bindNewsRow = (row) => {
            row.querySelector('[data-news-select]')?.addEventListener('change', () => {
                updateNewsRowPreview(row);
                renderNewsSidebar();
            });

            row.querySelector('[data-news-remove]')?.addEventListener('click', () => {
                row.remove();
                updateNewsNumbers();
                renderNewsSidebar();
            });
        };

        newsRows?.querySelectorAll('[data-news-row]').forEach(bindNewsRow);

        document.querySelector('[data-news-add]')?.addEventListener('click', () => {
            if (!newsRows || !newsTemplate) return;

            newsRows.querySelector('[data-news-empty-state]')?.remove();
            newsRows.insertAdjacentHTML('beforeend', newsTemplate.innerHTML);
            const rows = newsRows.querySelectorAll('[data-news-row]');
            const row = rows[rows.length - 1];
            bindNewsRow(row);
            updateNewsNumbers();
            renderNewsSidebar();
        });

        updateNewsNumbers();
        renderNewsSidebar();
    </script>
@endsection
