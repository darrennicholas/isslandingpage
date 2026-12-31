@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Layanan') : __('Ubah Layanan'))

@section('content')
    @php
        $hasDetailErrors = $errors->has('item.detail_title')
            || $errors->has('item.detail_description')
            || $errors->has('item.detail_points')
            || $errors->has('item.detail_about')
            || $errors->has('item_detail_image')
            || $errors->has('related_services')
            || $errors->has('related_services.*');
        $activeTab = $hasDetailErrors || request()->query('tab') === 'detail' ? 'detail' : 'card';
        $serviceOptions = $serviceOptions ?? [];
        $selectedRelated = collect(old('related_services', preg_split('/[,\r\n]+/', (string) ($item['related_services'] ?? ''))))
            ->filter(fn ($slug): bool => is_string($slug) && trim($slug) !== '')
            ->map(fn (string $slug): string => trim($slug))
            ->unique()
            ->values()
            ->all();
        $relatedOptions = collect($serviceOptions)
            ->map(fn (array $option): array => [
                'slug' => $option['slug'],
                'name' => $option['name'],
                'eyebrow' => $option['eyebrow'],
                'image' => ! empty($option['image']) ? asset($option['image']) : '',
            ])
            ->values()
            ->all();
        $tabBase = 'inline-flex h-9 items-center gap-2 rounded-[8px] px-4 text-[12px] font-bold transition';
        $activeTabClass = 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]';
        $idleTabClass = 'text-[#5F7068] hover:bg-white/80';
        $previewUrl = ! $isCreating && ! empty($item['slug'])
            ? route('service.show', $item['slug'])
            : url('/produk').'#layanan';
    @endphp

    <div class="mx-auto w-full max-w-[1000px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Layanan Kami / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Layanan') : __('Ubah Layanan') }}</h1>
            </div>
            <a href="{{ route('admin.content.service.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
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

        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.service.store') : route('admin.content.service.update', ['item' => $item['id']]) }}" class="mt-5">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1" role="tablist" aria-label="{{ __('Tab Layanan') }}">
                <button type="button" data-service-tab="card" role="tab" aria-selected="{{ $activeTab === 'card' ? 'true' : 'false' }}" class="{{ $tabBase }} {{ $activeTab === 'card' ? $activeTabClass : $idleTabClass }}">
                    <x-icon name="tag" class="h-3.5 w-3.5" />
                    {{ __('Kartu Layanan') }}
                </button>
                <button type="button" data-service-tab="detail" role="tab" aria-selected="{{ $activeTab === 'detail' ? 'true' : 'false' }}" class="{{ $tabBase }} {{ $activeTab === 'detail' ? $activeTabClass : $idleTabClass }}">
                    <x-icon name="layers" class="h-3.5 w-3.5" />
                    {{ __('Detail Halaman') }}
                </button>
            </div>

            <div data-service-panel="card" @if ($activeTab !== 'card') hidden @endif class="mt-4 space-y-4">
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Layanan') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Nama, deskripsi, gambar, dan tautan layanan yang tampil di tab Layanan Kami.') }}</p>
                    <div data-content-locale-tabs-slot class="mt-3"></div>

                    <div class="mt-5 space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="item-name" class="block text-[12px] font-bold text-[#21362D]">{{ __('Nama Layanan') }} <span class="text-red-500">*</span></label>
                                <input id="item-name" type="text" name="item[name]" value="{{ old('item.name', $item['name'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                @error('item.name')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="item-slug" class="block text-[12px] font-bold text-[#21362D]">{{ __('Slug') }}</label>
                                <input id="item-slug" type="text" name="item[slug]" value="{{ old('item.slug', $item['slug'] ?? '') }}" pattern="[a-z0-9]+(?:-[a-z0-9]+)*" placeholder="instalasi-dan-pelatihan" data-service-slug-input class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Huruf kecil, angka, tanda hubung. Kosongkan untuk membuat otomatis dari nama.') }}</p>
                                @error('item.slug')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="item-badge" class="block text-[12px] font-bold text-[#21362D]">{{ __('Badge di Atas Gambar') }}</label>
                                <input id="item-badge" type="text" name="item[badge]" value="{{ old('item.badge', $item['badge'] ?? '') }}" placeholder="{{ __('Layanan ISS') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                            <div>
                                <label for="item-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Kategori / Eyebrow') }}</label>
                                <input id="item-eyebrow" type="text" name="item[eyebrow]" value="{{ old('item.eyebrow', $item['eyebrow'] ?? '') }}" placeholder="INTERSKALA" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                        </div>

                        <div>
                            <label for="item-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Layanan') }}</label>
                            <textarea id="item-description" name="item[description]" rows="4" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.description', $item['description'] ?? '') }}</textarea>
                            @error('item.description')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="item-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Layanan') }}</label>
                            <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                                <span class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-white" style="height: 5rem; width: 7rem; overflow: hidden;">
                                    @if (! empty($item['image']))
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] ?? '' }}" class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" data-service-image-preview>
                                    @else
                                        <x-icon name="image" class="h-6 w-6 text-[#8C9B94]" />
                                    @endif
                                </span>
                                <div class="min-w-0 flex-1">
                                    <input type="file" id="item-image" name="item_image" accept="image/jpeg,image/png,image/webp" data-service-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                    <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB. Kosongkan jika tidak ingin mengganti gambar.') }}</p>
                                    @error('item_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <div data-service-panel="detail" @if ($activeTab !== 'detail') hidden @endif class="mt-4 space-y-4">
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Detail Halaman Layanan') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Isi halaman detail layanan di /layanan/{slug}. Kosongkan field tertentu untuk memakai nilai dari kartu layanan.') }}</p>
                    <div data-content-locale-tabs-slot class="mt-3"></div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="item-detail-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Halaman Detail') }}</label>
                            <input id="item-detail-title" type="text" name="item[detail_title]" value="{{ old('item.detail_title', $item['detail_title'] ?? '') }}" placeholder="{{ $item['name'] ?? '' }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('item.detail_title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="item-detail-type" class="block text-[12px] font-bold text-[#21362D]">{{ __('Jenis Layanan') }}</label>
                            <input id="item-detail-type" type="text" name="item[detail_type]" value="{{ old('item.detail_type', $item['detail_type'] ?? '') }}" placeholder="{{ $item['badge'] ?? 'Layanan ISS' }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('item.detail_type')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="item-detail-category" class="block text-[12px] font-bold text-[#21362D]">{{ __('Kategori') }}</label>
                            <input id="item-detail-category" type="text" name="item[detail_category]" value="{{ old('item.detail_category', $item['detail_category'] ?? '') }}" placeholder="{{ $item['eyebrow'] ?? 'INTERSKALA' }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('item.detail_category')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="item-detail-provider" class="block text-[12px] font-bold text-[#21362D]">{{ __('Penyedia') }}</label>
                            <input id="item-detail-provider" type="text" name="item[detail_provider]" value="{{ old('item.detail_provider', $item['detail_provider'] ?? '') }}" placeholder="Interskala Sehat Sejahtera" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('item.detail_provider')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="item-detail-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Halaman Detail') }}</label>
                            <textarea id="item-detail-description" name="item[detail_description]" rows="4" placeholder="{{ $item['description'] ?? '' }}" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.detail_description', $item['detail_description'] ?? '') }}</textarea>
                            @error('item.detail_description')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="item-detail-points" class="block text-[12px] font-bold text-[#21362D]">{{ __('Ruang Lingkup Layanan') }}</label>
                            <textarea id="item-detail-points" name="item[detail_points]" rows="5" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.detail_points', $item['detail_points'] ?? '') }}</textarea>
                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Satu poin per baris.') }}</p>
                            @error('item.detail_points')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="item-detail-about" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tentang Layanan') }}</label>
                            <textarea id="item-detail-about" name="item[detail_about]" rows="6" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.detail_about', $item['detail_about'] ?? '') }}</textarea>
                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pisahkan paragraf dengan baris kosong.') }}</p>
                            @error('item.detail_about')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="item-detail-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Halaman Detail') }}</label>
                            <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                                <span class="flex h-24 w-32 shrink-0 items-center justify-center overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-[#F5F8F6]">
                                    @if (! empty($item['detail_image']))
                                        <img src="{{ asset($item['detail_image']) }}" alt="{{ $item['name'] ?? '' }}" class="h-full w-full object-contain" data-service-detail-image-preview>
                                    @elseif (! empty($item['image']))
                                        <img src="{{ asset($item['image']) }}" alt="{{ $item['name'] ?? '' }}" class="h-full w-full object-contain" data-service-detail-image-preview>
                                    @else
                                        <x-icon name="image" class="h-6 w-6 text-[#8C9B94]" />
                                    @endif
                                </span>
                                <div class="min-w-0 flex-1">
                                    <input type="file" id="item-detail-image" name="item_detail_image" accept="image/jpeg,image/png,image/webp" data-service-detail-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                    <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Kosongkan untuk memakai gambar kartu layanan. Format JPG, PNG, atau WebP, maksimal 4 MB.') }}</p>
                                    @error('item_detail_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                </div>
                            </div>
                        </div>

                        <div class="sm:col-span-2" data-service-related-picker>
                            <label class="block text-[12px] font-bold text-[#21362D]">{{ __('Layanan Terkait') }}</label>
                            <input type="hidden" name="related_services_present" value="1">

                            <div class="relative mt-2">
                                <button
                                    type="button"
                                    data-related-toggle
                                    aria-expanded="false"
                                    class="flex h-11 w-full items-center justify-between gap-3 rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-left text-sm text-[#21362D] transition focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                                >
                                    <span class="truncate font-medium" data-related-label>{{ count($selectedRelated) > 0 ? count($selectedRelated).' '.__('layanan dipilih') : __('Pilih layanan terkait...') }}</span>
                                    <x-icon name="chevron-down" class="h-4 w-4 shrink-0 text-[#8C9B94]" />
                                </button>

                                <div data-related-panel hidden class="absolute left-0 right-0 top-[calc(100%+6px)] z-30 max-h-[360px] overflow-y-auto rounded-[10px] border border-[#E1E8E3] bg-white p-1.5 shadow-[0_18px_45px_-20px_rgba(11,51,39,0.35)]">
                                    @forelse ($serviceOptions as $option)
                                        <label class="flex cursor-pointer items-center gap-3 rounded-[8px] p-2 transition hover:bg-forest-50">
                                            <input type="checkbox" name="related_services[]" value="{{ $option['slug'] }}" @checked(in_array($option['slug'], $selectedRelated, true)) data-related-checkbox class="h-4 w-4 shrink-0 accent-forest-700">
                                            <span class="flex h-12 w-16 shrink-0 items-center justify-center overflow-hidden rounded-[6px] border border-[#E1E8E3] bg-[#F7FAF8] p-1">
                                                @if (! empty($option['image']))
                                                    <img src="{{ asset($option['image']) }}" alt="{{ $option['name'] }}" class="h-full w-full object-contain">
                                                @else
                                                    <x-icon name="image" class="h-4 w-4 text-[#8C9B94]" />
                                                @endif
                                            </span>
                                            <span class="min-w-0 flex-1">
                                                <span class="block truncate text-xs font-bold text-[#21362D]">{{ $option['name'] }}</span>
                                                <span class="mt-0.5 block truncate text-[10px] text-[#8C9B94]">{{ $option['eyebrow'] }} &middot; {{ $option['slug'] }}</span>
                                            </span>
                                            @if (($option['status'] ?? 'published') !== 'published')
                                                <span class="rounded-full bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-700">{{ __('Draf') }}</span>
                                            @endif
                                        </label>
                                    @empty
                                        <p class="px-3 py-4 text-center text-xs text-[#8C9B94]">{{ __('Belum ada layanan lain untuk dipilih.') }}</p>
                                    @endforelse
                                </div>
                            </div>

                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pilih satu atau beberapa layanan. Kosongkan untuk otomatis menampilkan layanan published lainnya.') }}</p>
                            <div class="mt-3 grid gap-2 sm:grid-cols-2" data-related-preview></div>
                            @error('related_services')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            @error('related_services.*')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>
            </div>

            <div class="mt-4">
                <x-cms-status-actions
                    :status="old('item.status', $item['status'] ?? 'draft')"
                    status-field="item[status]"
                    :cancel-url="route('admin.content.service.index')"
                    :preview-url="$previewUrl"
                />
            </div>
        </form>
    </div>

    <script>
        (() => {
            const tabButtons = [...document.querySelectorAll('[data-service-tab]')];
            const panels = [...document.querySelectorAll('[data-service-panel]')];
            const activeClasses = ['bg-forest-700', 'text-white', 'shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]'];
            const idleClasses = ['text-[#5F7068]', 'hover:bg-white/80'];

            const moveLocaleTabs = (name) => {
                const localeTabs = document.querySelector('[data-content-locale-tabs]');
                const panel = document.querySelector(`[data-service-panel="${name}"]`);
                const slot = panel?.querySelector('[data-content-locale-tabs-slot]');
                if (localeTabs && slot) slot.appendChild(localeTabs);
            };

            const activateTab = (name) => {
                tabButtons.forEach((button) => {
                    const active = button.dataset.serviceTab === name;
                    button.classList.remove(...activeClasses, ...idleClasses);
                    button.classList.add(...(active ? activeClasses : idleClasses));
                    button.setAttribute('aria-selected', String(active));
                });
                panels.forEach((panel) => {
                    panel.hidden = panel.dataset.servicePanel !== name;
                });
                moveLocaleTabs(name);
            };

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => activateTab(button.dataset.serviceTab));
            });

            moveLocaleTabs('{{ $activeTab }}');

            const picker = document.querySelector('[data-service-related-picker]');
            if (picker) {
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
                    label.textContent = selected.length > 0
                        ? `${selected.length} {{ __('layanan dipilih') }}`
                        : '{{ __('Pilih layanan terkait...') }}';

                    preview.replaceChildren();

                    if (selected.length === 0) {
                        const empty = document.createElement('p');
                        empty.className = 'rounded-[8px] border border-dashed border-[#DDE7E1] bg-[#FAFCFB] px-3 py-2.5 text-[10px] leading-4 text-[#8C9B94] sm:col-span-2';
                        empty.textContent = '{{ __('Belum ada layanan terkait dipilih. Layanan akan otomatis diambil dari layanan published lainnya.') }}';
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
                        meta.textContent = `${option.eyebrow} · ${option.slug}`;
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

            const bindImagePreview = (inputSelector, previewSelector) => {
                document.querySelector(inputSelector)?.addEventListener('change', (event) => {
                    const file = event.target.files?.[0];
                    if (!file) return;

                    const previewUrl = URL.createObjectURL(file);
                    document.querySelectorAll(previewSelector).forEach((image) => {
                        image.src = previewUrl;
                    });
                });
            };

            bindImagePreview('[data-service-image-input]', '[data-service-image-preview]');
            bindImagePreview('[data-service-detail-image-input]', '[data-service-detail-image-preview]');

            @if ($isCreating)
                const nameInput = document.querySelector('#item-name');
                const slugInput = document.querySelector('[data-service-slug-input]');

                nameInput?.addEventListener('input', () => {
                    if (!slugInput) return;
                    slugInput.value = nameInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
                });
            @endif
        })();
    </script>
@endsection
