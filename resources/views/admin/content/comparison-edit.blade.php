@extends('admin.layouts.app')

@section('title', ($isCreating ?? false) ? __('Tambah Komparasi Produk') : __('Ubah Komparasi :name', ['name' => $item['name'] ?: __('Produk')]))

@section('content')
    @php $isCreating = $isCreating ?? false; @endphp

    <div class="mx-auto w-full max-w-[1080px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ $isCreating ? __('Konten Landing Page / Produk / Komparasi Produk / Tambah') : __('Konten Landing Page / Produk / Komparasi Produk / Edit') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Komparasi Produk') : __('Ubah Komparasi Produk') }}</h1>
            </div>
            <a href="{{ route('admin.content.comparison.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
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

        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.comparison.store') : route('admin.content.comparison.update', ['item' => $item['id']]) }}" class="mt-5">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Produk Komparasi') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Pilih produk dari katalog. Fitur dan spesifikasi mengikuti data produk tersebut.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-slug" class="block text-[12px] font-bold text-[#21362D]">{{ __('Produk') }} <span class="text-red-500">*</span></label>
                        <select id="item-slug" name="item[slug]" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @foreach ($products as $slug => $product)
                                <option value="{{ $slug }}" @selected(old('item.slug', $item['slug'] ?? '') === $slug)>{{ $product['name'] }} — {{ $product['category'] }}</option>
                            @endforeach
                        </select>
                        @error('item.slug')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-name" class="block text-[12px] font-bold text-[#21362D]">{{ __('Nama Tampilan') }} <span class="text-red-500">*</span></label>
                        <input id="item-name" type="text" name="item[name]" value="{{ old('item.name', $item['name'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('item.name')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi') }}</label>
                        <textarea id="item-description" name="item[description]" rows="4" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.description', $item['description'] ?? '') }}</textarea>
                        @error('item.description')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    @php
                        $featureRows = old('item.features', $item['features'] ?? []);
                        $nextFeatureIndex = collect(array_keys($featureRows))->map(fn ($key): int => (int) $key)->max() ?? -1;
                        $nextFeatureIndex++;

                        $specRows = old('item.specs');
                        if ($specRows === null) {
                            $specRows = collect($item['specs'] ?? [])
                                ->map(fn ($value, $label): array => ['label' => $label, 'value' => $value])
                                ->values()
                                ->all();
                        }
                        $nextSpecIndex = collect(array_keys($specRows))->map(fn ($key): int => (int) $key)->max() ?? -1;
                        $nextSpecIndex++;
                    @endphp

                    <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h3 class="text-[13px] font-extrabold text-forest-950">{{ __('Key Features') }}</h3>
                                <p class="mt-1 text-[10px] leading-4 text-[#7B8A83]">{{ __('Gambar fitur, judul, dan keterangan tampil di panel komparasi landing page.') }}</p>
                            </div>
                            <button type="button" data-add-feature class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-[7px] border border-forest-200 bg-forest-50 px-3 text-[10px] font-bold text-forest-700 transition hover:bg-forest-100">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                {{ __('Tambah Fitur') }}
                            </button>
                        </div>

                        <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3" data-feature-rows>
                            @foreach ($featureRows as $index => $feature)
                                <div class="flex flex-col overflow-hidden rounded-[12px] border border-[#E1E8E3] bg-white shadow-[0_4px_14px_-10px_rgba(11,51,39,0.28)]" data-feature-row>
                                    <div class="relative aspect-[16/10] w-full overflow-hidden bg-white">
                                        <div class="absolute inset-3 flex items-center justify-center">
                                            <img src="{{ ! empty($feature['image']) ? asset($feature['image']) : '' }}" alt="{{ $feature['title'] ?? '' }}" class="h-full w-full object-contain object-center {{ empty($feature['image']) ? 'hidden' : '' }}" data-feature-preview>
                                        </div>
                                        <span class="absolute inset-0 flex items-center justify-center text-[10px] font-semibold text-[#9AA8A1] {{ empty($feature['image']) ? '' : 'hidden' }}" data-feature-placeholder>{{ __('Belum ada gambar') }}</span>
                                    </div>

                                    <div class="flex flex-1 flex-col gap-3 border-t border-[#EEF3F0] bg-[#FBFDFC] p-4">
                                        <input type="hidden" name="item[features][{{ $index }}][image]" value="{{ $feature['image'] ?? '' }}">

                                        <div class="flex items-center gap-2">
                                            <label class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-[7px] border border-dashed border-forest-200 bg-white text-[10px] font-bold text-forest-700 transition hover:bg-forest-50">
                                                <x-icon name="image" class="h-3.5 w-3.5" />
                                                {{ __('Ganti Gambar') }}
                                                <input type="file" name="feature_images[{{ $index }}]" accept="image/jpeg,image/png,image/webp" data-feature-image class="sr-only">
                                            </label>
                                            <button type="button" data-remove-feature class="grid h-9 w-9 shrink-0 place-items-center rounded-[7px] border border-red-100 bg-white text-red-500 transition hover:bg-red-50 hover:text-red-700" title="{{ __('Hapus fitur') }}" aria-label="{{ __('Hapus fitur') }}">
                                                <x-icon name="trash" class="h-3.5 w-3.5" />
                                            </button>
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold text-[#5F7068]">{{ __('Judul Fitur') }}</label>
                                            <input type="text" name="item[features][{{ $index }}][title]" value="{{ $feature['title'] ?? '' }}" placeholder="{{ __('Judul fitur') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                        </div>

                                        <div>
                                            <label class="block text-[10px] font-bold text-[#5F7068]">{{ __('Keterangan') }}</label>
                                            <input type="text" name="item[features][{{ $index }}][text]" value="{{ $feature['text'] ?? '' }}" placeholder="{{ __('Opsional') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <template data-feature-template>
                            <div class="flex flex-col overflow-hidden rounded-[12px] border border-[#E1E8E3] bg-white shadow-[0_4px_14px_-10px_rgba(11,51,39,0.28)]" data-feature-row>
                                <div class="relative aspect-[16/10] w-full overflow-hidden bg-white">
                                    <div class="absolute inset-3 flex items-center justify-center">
                                        <img src="" alt="" class="hidden h-full w-full object-contain object-center" data-feature-preview>
                                    </div>
                                    <span class="absolute inset-0 flex items-center justify-center text-[10px] font-semibold text-[#9AA8A1]" data-feature-placeholder>{{ __('Belum ada gambar') }}</span>
                                </div>

                                <div class="flex flex-1 flex-col gap-3 border-t border-[#EEF3F0] bg-[#FBFDFC] p-4">
                                    <input type="hidden" name="item[features][__INDEX__][image]" value="">

                                    <div class="flex items-center gap-2">
                                        <label class="inline-flex h-9 flex-1 cursor-pointer items-center justify-center gap-1.5 rounded-[7px] border border-dashed border-forest-200 bg-white text-[10px] font-bold text-forest-700 transition hover:bg-forest-50">
                                            <x-icon name="image" class="h-3.5 w-3.5" />
                                            {{ __('Ganti Gambar') }}
                                            <input type="file" name="feature_images[__INDEX__]" accept="image/jpeg,image/png,image/webp" data-feature-image class="sr-only">
                                        </label>
                                        <button type="button" data-remove-feature class="grid h-9 w-9 shrink-0 place-items-center rounded-[7px] border border-red-100 bg-white text-red-500 transition hover:bg-red-50 hover:text-red-700" title="{{ __('Hapus fitur') }}" aria-label="{{ __('Hapus fitur') }}">
                                            <x-icon name="trash" class="h-3.5 w-3.5" />
                                        </button>
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold text-[#5F7068]">{{ __('Judul Fitur') }}</label>
                                        <input type="text" name="item[features][__INDEX__][title]" value="" placeholder="{{ __('Judul fitur') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-bold text-[#5F7068]">{{ __('Keterangan') }}</label>
                                        <input type="text" name="item[features][__INDEX__][text]" value="" placeholder="{{ __('Opsional') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5">
                        <div class="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <h3 class="text-[13px] font-extrabold text-forest-950">{{ __('Spesifikasi Komparasi') }}</h3>
                                    <span class="rounded-full bg-[#F2F7F5] px-2 py-0.5 text-[9px] font-bold uppercase tracking-[0.08em] text-[#7B8A83]">{{ __('Opsional') }}</span>
                                </div>
                                <p class="mt-1 text-[10px] leading-4 text-[#7B8A83]">{{ __('Tambahkan label dan nilai spesifikasi yang tampil di panel komparasi.') }}</p>
                            </div>
                            <button type="button" data-add-spec class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-[7px] border border-forest-200 bg-forest-50 px-3 text-[10px] font-bold text-forest-700 transition hover:bg-forest-100">
                                <x-icon name="plus" class="h-3.5 w-3.5" />
                                {{ __('Tambah Spesifikasi') }}
                            </button>
                        </div>

                        <div class="mt-4 space-y-2" data-spec-rows>
                            @foreach ($specRows as $index => $spec)
                                <div class="grid gap-2 rounded-[8px] border border-[#EEF3F0] bg-[#FAFCFB] p-2.5 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)_auto]" data-spec-row>
                                    <input type="text" name="item[specs][{{ $index }}][label]" value="{{ $spec['label'] ?? '' }}" placeholder="{{ __('Label, contoh: Blood Flow Rate') }}" class="h-9 w-full rounded-[6px] border border-[#DDE7E1] bg-white px-2.5 text-[11px] text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    <input type="text" name="item[specs][{{ $index }}][value]" value="{{ $spec['value'] ?? '' }}" placeholder="{{ __('Nilai, contoh: 0.30–600 ml/min') }}" class="h-9 w-full rounded-[6px] border border-[#DDE7E1] bg-white px-2.5 text-[11px] text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    <button type="button" data-remove-spec class="grid h-9 w-9 place-items-center rounded-[6px] bg-red-50 text-red-500 transition hover:bg-red-100 hover:text-red-700" title="{{ __('Hapus spesifikasi') }}" aria-label="{{ __('Hapus spesifikasi') }}">
                                        <x-icon name="trash" class="h-3.5 w-3.5" />
                                    </button>
                                </div>
                            @endforeach
                        </div>

                        <template data-spec-template>
                            <div class="grid gap-2 rounded-[8px] border border-[#EEF3F0] bg-[#FAFCFB] p-2.5 sm:grid-cols-[minmax(0,1fr)_minmax(0,1.2fr)_auto]" data-spec-row>
                                <input type="text" name="item[specs][__INDEX__][label]" value="" placeholder="{{ __('Label, contoh: Blood Flow Rate') }}" class="h-9 w-full rounded-[6px] border border-[#DDE7E1] bg-white px-2.5 text-[11px] text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                <input type="text" name="item[specs][__INDEX__][value]" value="" placeholder="{{ __('Nilai, contoh: 0.30–600 ml/min') }}" class="h-9 w-full rounded-[6px] border border-[#DDE7E1] bg-white px-2.5 text-[11px] text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                <button type="button" data-remove-spec class="grid h-9 w-9 place-items-center rounded-[6px] bg-red-50 text-red-500 transition hover:bg-red-100 hover:text-red-700" title="{{ __('Hapus spesifikasi') }}" aria-label="{{ __('Hapus spesifikasi') }}">
                                    <x-icon name="trash" class="h-3.5 w-3.5" />
                                </button>
                            </div>
                        </template>
                    </div>

                    <div>
                        <label for="item-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Detail Produk') }}</label>
                        <input id="item-url" type="text" name="item[url]" value="{{ old('item.url', $item['url'] ?? '') }}" placeholder="/produk/mk-hd2" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Kosongkan untuk memakai halaman detail produk bawaan.') }}</p>
                    </div>

                    <div>
                        <label for="item-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Produk') }}</label>
                        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="flex aspect-[4/3] w-full max-w-[160px] shrink-0 items-center justify-center overflow-hidden rounded-[10px] border border-[#E1E8E3] bg-white p-3">
                                <img src="{{ ! empty($item['image']) ? asset($item['image']) : '' }}" alt="{{ $item['name'] ?? '' }}" class="h-full w-full object-contain object-center {{ empty($item['image']) ? 'hidden' : '' }}" data-comparison-image-preview>
                                @if (empty($item['image']))
                                    <x-icon name="image" class="h-6 w-6 text-[#8C9B94]" data-comparison-image-placeholder />
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="item-image" name="item_image" accept="image/jpeg,image/png,image/webp" data-comparison-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB. Kosongkan jika tidak ingin mengganti gambar.') }}</p>
                                @error('item_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$item['status'] ?? 'published'"
                        status-field="item[status]"
                        :cancel-url="route('admin.content.comparison.index')"
                        :preview-url="route('product.show', $item['slug'])"
                    />
                </div>
            </section>
        </form>
    </div>

    <script>
        document.querySelector('[data-comparison-image-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;

            const previewUrl = URL.createObjectURL(file);
            document.querySelectorAll('[data-comparison-image-preview]').forEach((image) => {
                image.src = previewUrl;
                image.classList.remove('hidden');
            });
            document.querySelectorAll('[data-comparison-image-placeholder]').forEach((placeholder) => {
                placeholder.classList.add('hidden');
            });
        });

        let nextFeatureIndex = {{ $nextFeatureIndex }};
        const featureRows = document.querySelector('[data-feature-rows]');
        const featureTemplate = document.querySelector('[data-feature-template]');

        document.querySelector('[data-add-feature]')?.addEventListener('click', () => {
            if (!featureRows || !featureTemplate) return;

            featureRows.insertAdjacentHTML('beforeend', featureTemplate.innerHTML.replaceAll('__INDEX__', String(nextFeatureIndex++)));
        });

        featureRows?.addEventListener('click', (event) => {
            const removeButton = event.target.closest('[data-remove-feature]');
            if (removeButton) {
                removeButton.closest('[data-feature-row]')?.remove();
            }
        });

        featureRows?.addEventListener('change', (event) => {
            if (!event.target.matches('[data-feature-image]')) return;

            const file = event.target.files?.[0];
            if (!file) return;

            const row = event.target.closest('[data-feature-row]');
            const image = row?.querySelector('[data-feature-preview]');
            if (!image) return;

            image.src = URL.createObjectURL(file);
            image.classList.remove('hidden');
            row.querySelector('[data-feature-placeholder]')?.classList.add('hidden');
        });

        let nextSpecIndex = {{ $nextSpecIndex }};
        const specRows = document.querySelector('[data-spec-rows]');
        const specTemplate = document.querySelector('[data-spec-template]');

        document.querySelector('[data-add-spec]')?.addEventListener('click', () => {
            if (!specRows || !specTemplate) return;

            specRows.insertAdjacentHTML('beforeend', specTemplate.innerHTML.replaceAll('__INDEX__', String(nextSpecIndex++)));
        });

        specRows?.addEventListener('click', (event) => {
            const removeButton = event.target.closest('[data-remove-spec]');
            if (removeButton) {
                removeButton.closest('[data-spec-row]')?.remove();
            }
        });
    </script>
@endsection
