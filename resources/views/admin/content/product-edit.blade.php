@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Produk') : __('Edit Produk'))

@section('content')
    @php
        $selectedRelated = collect(preg_split('/[,\r\n]+/', (string) old('item.related_products', $detail['related_products'] ?? '')))
            ->map(fn (string $value): string => trim($value))
            ->filter()
            ->unique()
            ->values()
            ->all();
        $hasDetailErrors = $errors->has('item.type')
            || $errors->has('item.specs')
            || $errors->has('item.about')
            || $errors->has('item.related_products')
            || $errors->has('fields.detail_related_eyebrow')
            || $errors->has('fields.detail_related_title_prefix')
            || $errors->has('fields.detail_related_link_label');
        $activeTab = $hasDetailErrors ? 'detail' : 'card';
        $tabBase = 'inline-flex h-9 items-center gap-2 rounded-[8px] px-4 text-[12px] font-bold transition';
        $previewCategory = collect($categories)->firstWhere('slug', old('item.category', $item['category']))['name'] ?? old('item.category', $item['category']);
    @endphp

    <div class="mx-auto w-full max-w-[1150px]">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Daftar Produk / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950">{{ $isCreating ? __('Tambah Produk') : __('Edit Produk') }}</h1>
            </div>
            <a href="{{ route('admin.content.product.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54]">
                <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                {{ __('Kembali ke daftar') }}
            </a>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.product.store') : route('admin.content.product.update', ['item' => $item['id']]) }}" class="mt-5">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1">
                <button type="button" data-product-tab="card" class="{{ $tabBase }} {{ $activeTab === 'card' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80' }}">
                    <x-icon name="tag" class="h-3.5 w-3.5" />
                    {{ __('Kartu Produk') }}
                </button>
                <button type="button" data-product-tab="detail" class="{{ $tabBase }} {{ $activeTab === 'detail' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80' }}">
                    <x-icon name="layers" class="h-3.5 w-3.5" />
                    {{ __('Detail Halaman') }}
                </button>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="min-w-0 space-y-4">
            <div data-product-panel="card" @if ($activeTab !== 'card') hidden @endif class="space-y-4">
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Produk') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Informasi ini membentuk kartu produk di katalog landing page.') }}</p>
                    <div data-content-locale-tabs-slot class="mt-4"></div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="product-name" class="text-xs font-bold">{{ __('Nama Produk') }} *</label>
                            <input id="product-name" name="item[name]" value="{{ old('item.name', $item['name']) }}" required class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 text-sm">
                            <p class="mt-1 text-[10px] text-red-600">@error('item.name'){{ $message }}@enderror</p>
                        </div>
                        <div>
                            <label for="product-slug" class="text-xs font-bold">{{ __('Slug') }} *</label>
                            <input id="product-slug" name="item[slug]" value="{{ old('item.slug', $item['slug']) }}" required pattern="[a-z0-9]+(?:-[a-z0-9]+)*" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 text-sm">
                            <p class="mt-1 text-[10px] text-[#7B8A83]">{{ __('Huruf kecil, angka, tanda hubung.') }} @error('item.slug')<span class="text-red-600">{{ $message }}</span>@enderror</p>
                        </div>
                        <div>
                            <label for="product-category" class="text-xs font-bold">{{ __('Kategori') }} *</label>
                            <select id="product-category" name="item[category]" required class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm">
                                <option value="">{{ __('Pilih kategori') }}</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category['slug'] }}" @selected(old('item.category', $item['category']) === $category['slug'])>{{ $category['name'] }}</option>
                                @endforeach
                            </select>
                            @error('item.category')<p class="mt-1 text-[10px] text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="product-brand" class="text-xs font-bold">{{ __('Brand') }}</label>
                            <input id="product-brand" name="item[brand]" value="{{ old('item.brand', $item['brand']) }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 text-sm">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="product-description" class="text-xs font-bold">{{ __('Deskripsi Singkat') }} *</label>
                            <textarea id="product-description" name="item[description]" required rows="3" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 py-3 text-sm">{{ old('item.description', $item['description']) }}</textarea>
                            @error('item.description')<p class="mt-1 text-[10px] text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="product-image" class="text-xs font-bold">{{ __('Gambar Produk') }} @if ($isCreating)*@endif</label>
                            <div class="mt-2 flex items-center gap-4">
                                <img src="{{ $item['image'] ? asset($item['image']) : asset('images/iss-logo.png') }}" alt="{{ $item['name'] }}" class="h-20 w-28 rounded-lg border border-[#E1E8E3] bg-[#EEF3EF] object-contain" data-product-image-preview>
                                <input id="product-image" type="file" name="item_image" accept="image/jpeg,image/png,image/webp" @required($isCreating) data-product-image-input class="block min-w-0 text-xs file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:font-bold file:text-forest-700">
                            </div>
                            <p class="mt-1 text-[10px] text-[#7B8A83]">{{ __('JPG, PNG, atau WebP, maksimal 4 MB.') }} @error('item_image')<span class="text-red-600">{{ $message }}</span>@enderror</p>
                        </div>
                    </div>
                </section>
            </div>

            <div data-product-panel="detail" @if ($activeTab !== 'detail') hidden @endif class="space-y-4">
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Detail Halaman Produk') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Isi halaman detail produk di /produk/{slug}:'), ' ', $item['slug'] ?: '—' }}</p>
                    <div data-content-locale-tabs-slot class="mt-4"></div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="product-detail-type" class="block text-[11px] font-bold text-[#21362D]">{{ __('Jenis Produk') }}</label>
                            <input id="product-detail-type" type="text" name="item[type]" value="{{ old('item.type', $detail['type'] ?? '') }}" placeholder="{{ __('Contoh: Hemodialysis') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('item.type')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="product-detail-specs" class="block text-[11px] font-bold text-[#21362D]">{{ __('Spesifikasi Produk') }}</label>
                            <textarea id="product-detail-specs" name="item[specs]" rows="5" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.specs', implode("\n", $detail['specs'] ?? [])) }}</textarea>
                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Satu spesifikasi per baris.') }}</p>
                            @error('item.specs')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="product-detail-about" class="block text-[11px] font-bold text-[#21362D]">{{ __('Tentang Produk Ini') }}</label>
                            <textarea id="product-detail-about" name="item[about]" rows="6" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.about', implode("\n\n", $detail['about'] ?? [])) }}</textarea>
                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pisahkan paragraf dengan baris kosong.') }}</p>
                            @error('item.about')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2" data-related-picker>
                            <label for="product-detail-related" class="block text-[11px] font-bold text-[#21362D]">{{ __('Produk Terkait') }}</label>
                            <input id="product-detail-related" type="hidden" name="item[related_products]" value="{{ old('item.related_products', $detail['related_products'] ?? '') }}" data-related-input>

                            <div class="relative mt-1.5">
                                <button
                                    type="button"
                                    data-related-toggle
                                    aria-expanded="false"
                                    class="flex h-11 w-full items-center justify-between gap-3 rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-left text-sm text-[#21362D] transition focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                                >
                                    <span class="truncate font-medium" data-related-label>{{ count($selectedRelated) > 0 ? count($selectedRelated).' '.__('produk dipilih') : __('Pilih produk terkait...') }}</span>
                                    <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-[#8C9B94]" />
                                </button>

                                <div data-related-panel hidden class="absolute left-0 right-0 top-[calc(100%+6px)] z-30 max-h-[360px] overflow-y-auto rounded-[10px] border border-[#E1E8E3] bg-white p-1.5 shadow-[0_18px_45px_-20px_rgba(11,51,39,0.35)]">
                                    @forelse ($relatedOptions as $option)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-[8px] p-2 transition hover:bg-forest-50">
                                            <input type="checkbox" value="{{ $option['slug'] }}" @checked(in_array($option['slug'], $selectedRelated, true)) data-related-checkbox class="h-4 w-4 shrink-0 accent-forest-700">
                                            <span class="flex h-12 w-16 shrink-0 items-center justify-center overflow-hidden rounded-[6px] border border-[#E1E8E3] bg-[#F7FAF8] p-1">
                                                @if (! empty($option['image']))
                                                    <img src="{{ $option['image'] }}" alt="{{ $option['name'] }}" class="h-full w-full object-contain">
                                                @else
                                                    <x-icon name="image" class="h-4 w-4 text-[#8C9B94]" />
                                                @endif
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-xs font-bold text-[#21362D]">{{ $option['name'] }}</span>
                                                <span class="mt-0.5 block truncate text-[10px] text-[#8C9B94]">{{ $option['category'] }} &middot; {{ $option['slug'] }}</span>
                                            </span>
                                            @if (($option['status'] ?? 'published') !== 'published')
                                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-700">{{ __('Draf') }}</span>
                                            @endif
                                        </label>
                                    @empty
                                        <p class="px-3 py-4 text-center text-xs text-[#8C9B94]">{{ __('Belum ada produk lain untuk dipilih.') }}</p>
                                    @endforelse
                                </div>
                            </div>

                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pilih satu atau beberapa produk. Kosongkan untuk otomatis menampilkan produk lain di kategori yang sama.') }}</p>
                            <div class="mt-3 grid gap-2 sm:grid-cols-2" data-related-preview></div>
                            @error('item.related_products')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Tampilan Section Temukan Lainnya') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur teks section produk terkait di bawah detail produk. Nama kategori produk otomatis ditambahkan setelah judul.') }}</p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="product-detail-related-eyebrow" class="block text-[11px] font-bold text-[#21362D]">{{ __('Teks Kecil di Atas Judul') }}</label>
                            <input id="product-detail-related-eyebrow" type="text" name="fields[detail_related_eyebrow]" value="{{ old('fields.detail_related_eyebrow', $detailData['detail_related_eyebrow'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.detail_related_eyebrow')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="product-detail-related-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Section (Awalan)') }}</label>
                            <input id="product-detail-related-title" type="text" name="fields[detail_related_title_prefix]" value="{{ old('fields.detail_related_title_prefix', $detailData['detail_related_title_prefix'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.detail_related_title_prefix')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="product-detail-related-link" class="block text-[11px] font-bold text-[#21362D]">{{ __('Label Tautan Kartu Produk Terkait') }}</label>
                            <input id="product-detail-related-link" type="text" name="fields[detail_related_link_label]" value="{{ old('fields.detail_related_link_label', $detailData['detail_related_link_label'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.detail_related_link_label')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>
            </div>

            <div class="mt-4">
                <x-cms-status-actions
                    :status="old('item.status', $item['status'] ?? 'draft')"
                    status-field="item[status]"
                    :cancel-url="route('admin.content.product.index')"
                    :preview-url="$isCreating ? url('/produk') : route('product.show', $item['slug'])"
                />
            </div>
            </div>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Produk') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-4 flex h-[190px] w-full items-center justify-center overflow-hidden rounded-[10px] border border-[#E1E8E3] bg-[#F7FAF8] p-4">
                        <img src="{{ $item['image'] ? asset($item['image']) : asset('images/iss-logo.png') }}" alt="{{ $item['name'] }}" data-product-preview-image class="max-h-full max-w-full object-contain">
                    </div>

                    <div class="mt-4">
                        <span class="inline-flex rounded-full bg-[#EAF5F1] px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.12em] text-[#168C79]" data-product-preview-category>{{ $previewCategory ?: __('Kategori') }}</span>
                        <p class="mt-2 text-[10px] font-bold uppercase tracking-[0.14em] text-[#1B84A3]" data-product-preview-brand>{{ old('item.brand', $item['brand']) ?: 'MKCELLS' }}</p>
                        <p class="mt-1 font-serif text-xl font-semibold leading-tight text-[#0A303E]" data-product-preview-name>{{ old('item.name', $item['name']) ?: __('Nama Produk') }}</p>
                        <p class="mt-2 text-[11px] leading-5 text-[#5B6B70]" data-product-preview-description>{{ old('item.description', $item['description']) ?: __('Deskripsi singkat produk akan tampil di sini.') }}</p>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti kartu produk di halaman Produk Kami.') }}</p>
                </div>
            </aside>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const tabButtons = [...document.querySelectorAll('[data-product-tab]')];
            const panels = [...document.querySelectorAll('[data-product-panel]')];
            const activeClasses = ['bg-forest-700', 'text-white', 'shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]'];
            const idleClasses = ['text-[#5F7068]', 'hover:bg-white/80'];

            const moveLocaleTabs = (name) => {
                const localeTabs = document.querySelector('[data-content-locale-tabs]');
                const panel = document.querySelector(`[data-product-panel="${name}"]`);
                const slot = panel?.querySelector('[data-content-locale-tabs-slot]');
                if (localeTabs && slot) slot.appendChild(localeTabs);
            };

            const activateTab = (name) => {
                tabButtons.forEach((button) => {
                    const active = button.dataset.productTab === name;
                    button.classList.remove(...activeClasses, ...idleClasses);
                    button.classList.add(...(active ? activeClasses : idleClasses));
                });
                panels.forEach((panel) => {
                    panel.hidden = panel.dataset.productPanel !== name;
                });
                moveLocaleTabs(name);
            };

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => activateTab(button.dataset.productTab));
            });

            const picker = document.querySelector('[data-related-picker]');
            if (picker) {
                const hiddenInput = picker.querySelector('[data-related-input]');
                const toggle = picker.querySelector('[data-related-toggle]');
                const panel = picker.querySelector('[data-related-panel]');
                const label = picker.querySelector('[data-related-label]');
                const preview = picker.querySelector('[data-related-preview]');
                const checkboxes = [...picker.querySelectorAll('[data-related-checkbox]')];
                const options = @json($relatedOptions);
                const optionMap = Object.fromEntries(options.map((option) => [option.slug, option]));

                const closePanel = () => {
                    panel.hidden = true;
                    toggle.setAttribute('aria-expanded', 'false');
                };

                const render = () => {
                    const selected = checkboxes.filter((checkbox) => checkbox.checked).map((checkbox) => checkbox.value);
                    hiddenInput.value = selected.join(', ');
                    label.textContent = selected.length > 0
                        ? `${selected.length} {{ __('produk dipilih') }}`
                        : '{{ __('Pilih produk terkait...') }}';

                    preview.replaceChildren();

                    if (selected.length === 0) {
                        const empty = document.createElement('p');
                        empty.className = 'rounded-[8px] border border-dashed border-[#DDE7E1] bg-[#FAFCFB] px-3 py-2.5 text-[10px] leading-4 text-[#8C9B94] sm:col-span-2';
                        empty.textContent = '{{ __('Belum ada produk terkait dipilih. Produk akan otomatis diambil dari kategori yang sama.') }}';
                        preview.appendChild(empty);
                        return;
                    }

                    selected.forEach((slug) => {
                        const option = optionMap[slug];
                        if (!option) return;

                        const card = document.createElement('div');
                        card.className = 'flex items-center gap-3 rounded-[9px] border border-[#E1E8E3] bg-white p-2.5';

                        const thumb = document.createElement('span');
                        thumb.className = 'flex h-12 w-16 shrink-0 items-center justify-center overflow-hidden rounded-[6px] border border-[#E1E8E3] bg-[#F7FAF8] p-1';

                        if (option.image) {
                            const image = document.createElement('img');
                            image.src = option.image;
                            image.alt = option.name;
                            image.className = 'h-full w-full object-contain';
                            thumb.appendChild(image);
                        } else {
                            thumb.textContent = '—';
                        }

                        const copy = document.createElement('span');
                        copy.className = 'min-w-0 flex-1';
                        const name = document.createElement('span');
                        name.className = 'block truncate text-xs font-bold text-[#21362D]';
                        name.textContent = option.name;
                        const meta = document.createElement('span');
                        meta.className = 'mt-0.5 block truncate text-[10px] text-[#8C9B94]';
                        meta.textContent = `${option.category} · ${option.slug}`;
                        copy.append(name, meta);

                        const remove = document.createElement('button');
                        remove.type = 'button';
                        remove.className = 'grid h-7 w-8 shrink-0 place-items-center rounded-[6px] border border-[#DDE7E1] bg-white text-sm font-bold text-[#5F7068] transition hover:border-red-200 hover:bg-red-50 hover:text-red-600';
                        remove.setAttribute('aria-label', `{{ __('Hapus') }} ${option.name}`);
                        remove.textContent = '×';
                        remove.addEventListener('click', () => {
                            const checkbox = checkboxes.find((item) => item.value === slug);
                            if (checkbox) checkbox.checked = false;
                            render();
                        });

                        card.append(thumb, copy, remove);
                        preview.appendChild(card);
                    });
                };

                toggle.addEventListener('click', () => {
                    const willOpen = panel.hidden;
                    panel.hidden = !willOpen;
                    toggle.setAttribute('aria-expanded', String(willOpen));
                });

                checkboxes.forEach((checkbox) => checkbox.addEventListener('change', render));

                document.addEventListener('click', (event) => {
                    if (!picker.contains(event.target)) closePanel();
                });

                document.addEventListener('keydown', (event) => {
                    if (event.key === 'Escape') closePanel();
                });

                render();
            }

            const nameInput = document.querySelector('#product-name');
            const slugInput = document.querySelector('#product-slug');
            if ({{ $isCreating ? 'true' : 'false' }}) {
                nameInput?.addEventListener('input', () => {
                    slugInput.value = nameInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                });
            }

            const previewName = document.querySelector('[data-product-preview-name]');
            const previewBrand = document.querySelector('[data-product-preview-brand]');
            const previewCategory = document.querySelector('[data-product-preview-category]');
            const previewDescription = document.querySelector('[data-product-preview-description]');
            const previewImage = document.querySelector('[data-product-preview-image]');
            const categorySelect = document.querySelector('#product-category');

            document.querySelector('#product-name')?.addEventListener('input', (event) => {
                if (previewName) previewName.textContent = event.target.value || '{{ __('Nama Produk') }}';
            });
            document.querySelector('#product-brand')?.addEventListener('input', (event) => {
                if (previewBrand) previewBrand.textContent = event.target.value || 'MKCELLS';
            });
            document.querySelector('#product-description')?.addEventListener('input', (event) => {
                if (previewDescription) previewDescription.textContent = event.target.value || '{{ __('Deskripsi singkat produk akan tampil di sini.') }}';
            });
            const updatePreviewCategory = () => {
                if (!categorySelect || !previewCategory) return;
                const selected = categorySelect.selectedOptions[0];
                previewCategory.textContent = selected && selected.value ? selected.textContent.trim() : '{{ __('Kategori') }}';
            };
            categorySelect?.addEventListener('change', updatePreviewCategory);
            updatePreviewCategory();

            document.querySelector('[data-product-image-input]')?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;
                const previewUrl = URL.createObjectURL(file);
                document.querySelector('[data-product-image-preview]')?.setAttribute('src', previewUrl);
                previewImage?.setAttribute('src', previewUrl);
            });
        })();
    </script>
@endsection
