@extends('admin.layouts.app')

@section('title', __('Edit Detail :product', ['product' => $item['name']]))

@section('content')
    @php
        $selectedRelated = collect(preg_split('/[,\r\n]+/', (string) old('item.related_products', $item['related_products'] ?? '')))
            ->map(fn (string $value): string => trim($value))
            ->filter()
            ->unique()
            ->values()
            ->all();
        $relatedOptions = collect($items)
            ->reject(fn (array $product, string $slug): bool => $slug === $item['slug'])
            ->map(fn (array $product, string $slug): array => [
                'slug' => $slug,
                'name' => $product['name'],
                'category' => $product['category'],
                'image' => $product['image'] ? asset($product['image']) : '',
                'status' => $product['status'] ?? 'published',
            ])
            ->values()
            ->all();
    @endphp

    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Detail Portofolio Produk / Edit') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $item['name'] }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Atur isi halaman detail produk ini.') }}</p>
            </div>
            <a href="{{ route('admin.content.product-detail.index') }}" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54]">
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

        <form method="POST" action="{{ route('admin.content.product-detail.update', ['slug' => $item['slug']]) }}" class="mt-5 grid gap-4 lg:grid-cols-[minmax(0,1fr)_320px]">
            @csrf
            @method('PUT')

            <div class="min-w-0 space-y-4">
            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Detail Produk: :name', ['name' => $item['name']]) }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">
                    {{ $item['category'] }} &middot; {{ $item['brand'] }} &middot; <code class="text-[10px]">{{ $item['slug'] }}</code>
                </p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="item-type" class="block text-[11px] font-bold text-[#21362D]">{{ __('Jenis Produk') }}</label>
                        <input id="item-type" type="text" name="item[type]" value="{{ old('item.type', $item['type'] ?? '') }}" placeholder="{{ __('Contoh: Hemodialysis') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('item.type')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="item-specs" class="block text-[11px] font-bold text-[#21362D]">{{ __('Spesifikasi Produk') }}</label>
                        <textarea id="item-specs" name="item[specs]" rows="5" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.specs', implode("\n", $item['specs'] ?? [])) }}</textarea>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Satu spesifikasi per baris.') }}</p>
                        @error('item.specs')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2">
                        <label for="item-about" class="block text-[11px] font-bold text-[#21362D]">{{ __('Tentang Produk Ini') }}</label>
                        <textarea id="item-about" name="item[about]" rows="6" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.about', implode("\n\n", $item['about'] ?? [])) }}</textarea>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pisahkan paragraf dengan baris kosong.') }}</p>
                        @error('item.about')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="sm:col-span-2" data-related-picker>
                        <label for="item-related-products" class="block text-[11px] font-bold text-[#21362D]">{{ __('Produk Terkait') }}</label>
                        <input id="item-related-products" type="hidden" name="item[related_products]" value="{{ old('item.related_products', $item['related_products'] ?? '') }}" data-related-input>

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

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Tampilan Section Temukan Lainnya') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur teks section produk terkait di bawah detail produk. Nama kategori produk otomatis ditambahkan setelah judul.') }}</p>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="field-detail-related-eyebrow" class="block text-[11px] font-bold text-[#21362D]">{{ __('Teks Kecil di Atas Judul') }}</label>
                        <input id="field-detail-related-eyebrow" type="text" name="fields[detail_related_eyebrow]" value="{{ old('fields.detail_related_eyebrow', $data['detail_related_eyebrow'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.detail_related_eyebrow')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="field-detail-related-title-prefix" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Section (Awalan)') }}</label>
                        <input id="field-detail-related-title-prefix" type="text" name="fields[detail_related_title_prefix]" value="{{ old('fields.detail_related_title_prefix', $data['detail_related_title_prefix'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.detail_related_title_prefix')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="field-detail-related-link-label" class="block text-[11px] font-bold text-[#21362D]">{{ __('Label Tautan Kartu Produk Terkait') }}</label>
                        <input id="field-detail-related-link-label" type="text" name="fields[detail_related_link_label]" value="{{ old('fields.detail_related_link_label', $data['detail_related_link_label'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.detail_related_link_label')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <x-cms-status-actions
                :status="$item['status'] ?? 'published'"
                status-field="item[status]"
                :cancel-url="route('admin.content.product-detail.index')"
                :preview-url="route('product.show', $item['slug'])"
            />
            </div>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Produk') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-4 flex h-[210px] w-full items-center justify-center overflow-hidden rounded-[10px] border border-[#E1E8E3] bg-[#F7FAF8] p-4">
                        @if (! empty($item['image']))
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="max-h-full max-w-full object-contain">
                        @else
                            <x-icon name="image" class="h-8 w-8 text-[#8C9B94]" />
                        @endif
                    </div>

                    <div class="mt-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#168C79]">{{ $item['category'] }}</p>
                        <p class="mt-1 font-serif text-xl font-semibold text-forest-950">{{ $item['name'] }}</p>
                        <p class="mt-1 text-[10px] leading-4 text-[#7B8A83]">{{ $item['brand'] }} &middot; <code class="text-[10px]">{{ $item['slug'] }}</code></p>
                    </div>

                    @if (($item['status'] ?? 'published') === 'published')
                        <a href="{{ route('product.show', $item['slug']) }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex h-10 w-full items-center justify-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-forest-700 transition hover:border-forest-300 hover:bg-forest-50">
                            <x-icon name="eye" class="h-4 w-4" />
                            {{ __('Pratinjau') }}
                        </a>
                    @endif

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti halaman detail produk di /produk/{slug}.') }}</p>
                </div>
            </aside>
        </form>
    </div>

    <script>
        (() => {
            const picker = document.querySelector('[data-related-picker]');
            if (!picker) return;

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
        })();
    </script>
@endsection
