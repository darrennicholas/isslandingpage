@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Bundling') : __('Ubah Bundling'))

@section('content')
    <div class="mx-auto w-full max-w-[1150px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Bundling Paket / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Bundling') : __('Ubah Bundling') }}</h1>
            </div>
            <a href="{{ route('admin.content.edit', ['section' => $section]) }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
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

        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.bundle.store') : route('admin.content.bundle.update', ['item' => $item['id']]) }}" class="mt-5">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1">
                <button type="button" data-bundle-tab="card" class="inline-flex h-9 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[12px] font-bold text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)] transition">
                    <x-icon name="package" class="h-3.5 w-3.5" />
                    {{ __('Kartu Bundling') }}
                </button>
                <button type="button" data-bundle-tab="detail" class="inline-flex h-9 items-center gap-2 rounded-[8px] px-4 text-[12px] font-bold text-[#5F7068] transition hover:bg-white/80">
                    <x-icon name="layers" class="h-3.5 w-3.5" />
                    {{ __('Detail Halaman') }}
                </button>
            </div>

            <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="min-w-0 space-y-4">
            <div data-bundle-panel="card" class="space-y-4">

            @unless ($isCreating)
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Tampilan Header Section Bundling') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Teks eyebrow, judul, deskripsi, dan label tautan kartu yang tampil di atas daftar bundling landing page.') }}</p>
                    <div data-content-locale-tabs-slot class="mt-4"></div>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field-eyebrow" class="block text-[11px] font-bold text-[#21362D]">{{ __('Teks Kecil di Atas Judul') }}</label>
                            <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Section Bundling') }} <span class="text-red-500">*</span></label>
                            <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="field-description" class="block text-[11px] font-bold text-[#21362D]">{{ __('Deskripsi Section Bundling') }}</label>
                            <textarea id="field-description" name="fields[description]" rows="3" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.description', $data['description'] ?? '') }}</textarea>
                        </div>
                        <div class="sm:col-span-2">
                            <label for="field-link-label" class="block text-[11px] font-bold text-[#21362D]">{{ __('Label Tautan Kartu') }}</label>
                            <input id="field-link-label" type="text" name="fields[link_label]" value="{{ old('fields.link_label', $data['link_label'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-status" class="block text-[11px] font-bold text-[#21362D]">{{ __('Status Publikasi Section Bundling') }}</label>
                            <select id="field-status" name="fields[status]" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                <option value="published" @selected(old('fields.status', $data['status'] ?? 'published') === 'published')>{{ __('Published') }}</option>
                                <option value="draft" @selected(old('fields.status', $data['status'] ?? 'published') === 'draft')>{{ __('Draft') }}</option>
                            </select>
                            @error('fields.status')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Bundling Paket') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur gambar, judul, dan deskripsi bundling yang tampil di halaman Produk Kami.') }}</p>
                <div data-content-locale-tabs-slot class="mt-4"></div>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Bundling') }} <span class="text-red-500">*</span></label>
                        <input id="item-label" type="text" name="item[label]" value="{{ old('item.label', $item['label'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('item.label')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Bundling') }}</label>
                        <textarea id="item-description" name="item[description]" rows="4" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.description', $item['description'] ?? '') }}</textarea>
                        @error('item.description')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tautan') }}</label>
                        <input id="item-url" type="text" name="item[url]" value="{{ old('item.url', $item['url'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('URL tombol kartu di landing page. Kosongkan atau #catalog untuk memakai halaman detail bundling.') }}</p>
                    </div>

                    <div>
                        <label for="item-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Bundling') }}</label>
                        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-white" style="height: 5rem; width: 7rem; overflow: hidden;">
                                @if (! empty($item['image']))
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['image_alt'] ?? '' }}" class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" data-bundle-image-preview>
                                @else
                                    <x-icon name="image" class="h-6 w-6 text-[#8C9B94]" />
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="item-image" name="item_image" accept="image/jpeg,image/png,image/webp" data-bundle-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB. Kosongkan jika tidak ingin mengganti gambar.') }}</p>
                                @error('item_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="item-image-alt" class="block text-[12px] font-bold text-[#21362D]">{{ __('Alt Text Gambar') }}</label>
                        <input id="item-image-alt" type="text" name="item[image_alt]" value="{{ old('item.image_alt', $item['image_alt'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>

            </section>
            </div>

            <div data-bundle-panel="detail" hidden class="space-y-4">
                @include('admin.content.partials.bundle-detail-fields', ['item' => $item])
            </div>

            <div class="mt-4">
                <x-cms-status-actions
                    :status="$item['status'] ?? 'draft'"
                    status-field="item[status]"
                    :cancel-url="route('admin.content.edit', ['section' => $section])"
                    :preview-url="url('/produk')"
                />
            </div>
            </div>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Bundling') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-4 flex h-[190px] w-full items-center justify-center overflow-hidden rounded-[10px] border border-[#E1E8E3] bg-[#F7FAF8] p-4">
                        @if (! empty($item['image']))
                            <img src="{{ asset($item['image']) }}" alt="{{ $item['label'] ?? '' }}" data-bundle-preview-image class="max-h-full max-w-full object-contain">
                        @else
                            <x-icon name="image" class="h-8 w-8 text-[#8C9B94]" />
                        @endif
                    </div>

                    <div class="mt-4">
                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#1B84A3]">{{ $isCreating ? __('Bundling Baru') : __('Bundling Paket') }}</p>
                        <p class="mt-1 font-serif text-xl font-semibold leading-tight text-[#0A303E]" data-bundle-preview-name>{{ old('item.label', $item['label'] ?? '') ?: __('Judul Bundling') }}</p>
                        <p class="mt-2 text-[11px] leading-5 text-[#5B6B70]" data-bundle-preview-description>{{ old('item.description', $item['description'] ?? '') ?: __('Deskripsi bundling akan tampil di sini.') }}</p>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti kartu bundling di halaman Produk Kami.') }}</p>
                </div>
            </aside>
            </div>
        </form>
    </div>

    <script>
        (() => {
            const tabButtons = [...document.querySelectorAll('[data-bundle-tab]')];
            const panels = [...document.querySelectorAll('[data-bundle-panel]')];
            const activeClasses = ['bg-forest-700', 'text-white', 'shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]'];
            const idleClasses = ['text-[#5F7068]', 'hover:bg-white/80'];

            const moveLocaleTabs = (name) => {
                const localeTabs = document.querySelector('[data-content-locale-tabs]');
                const panel = document.querySelector(`[data-bundle-panel="${name}"]`);
                const slot = [...(panel?.querySelectorAll('[data-content-locale-tabs-slot]') ?? [])].find((element) => element.offsetParent !== null) ?? panel?.querySelector('[data-content-locale-tabs-slot]');
                if (localeTabs && slot) slot.appendChild(localeTabs);
            };

            tabButtons.forEach((button) => {
                button.addEventListener('click', () => {
                    tabButtons.forEach((item) => {
                        const active = item === button;
                        item.classList.remove(...activeClasses, ...idleClasses);
                        item.classList.add(...(active ? activeClasses : idleClasses));
                    });
                    panels.forEach((panel) => {
                        panel.hidden = panel.dataset.bundlePanel !== button.dataset.bundleTab;
                    });
                    moveLocaleTabs(button.dataset.bundleTab);
                });
            });

            const bundlePreviewName = document.querySelector('[data-bundle-preview-name]');
            const bundlePreviewDescription = document.querySelector('[data-bundle-preview-description]');
            const bundlePreviewImage = document.querySelector('[data-bundle-preview-image]');
            document.querySelector('#item-label')?.addEventListener('input', (event) => {
                if (bundlePreviewName) bundlePreviewName.textContent = event.target.value || '{{ __('Judul Bundling') }}';
            });
            document.querySelector('#item-description')?.addEventListener('input', (event) => {
                if (bundlePreviewDescription) bundlePreviewDescription.textContent = event.target.value || '{{ __('Deskripsi bundling akan tampil di sini.') }}';
            });

            document.querySelector('[data-bundle-image-input]')?.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const previewUrl = URL.createObjectURL(file);
                document.querySelectorAll('[data-bundle-image-preview]').forEach((image) => {
                    image.src = previewUrl;
                });
                if (bundlePreviewImage) bundlePreviewImage.src = previewUrl;
            });

                    document.querySelector('[data-bundle-detail-image-input]')?.addEventListener('change', (event) => {
                        const file = event.target.files?.[0];
                        if (!file) return;

                        const previewUrl = URL.createObjectURL(file);
                        document.querySelectorAll('[data-bundle-detail-image-preview]').forEach((image) => {
                            image.src = previewUrl;
                        });
                    });

                    document.querySelector('[data-bundle-detail-logo-input]')?.addEventListener('change', (event) => {
                        const file = event.target.files?.[0];
                        if (!file) return;

                        const previewUrl = URL.createObjectURL(file);
                        document.querySelectorAll('[data-bundle-detail-logo-preview]').forEach((image) => {
                            image.src = previewUrl;
                        });
                    });

                    document.querySelectorAll('[data-discover-select]').forEach((select) => {
                        select.addEventListener('change', () => {
                            const preview = document.querySelector(`[data-discover-preview="${select.dataset.discoverSelect}"]`);
                            if (!preview) return;

                            const option = select.selectedOptions[0];
                            const image = preview.querySelector('[data-discover-image]');
                            const empty = preview.querySelector('[data-discover-empty]');
                            const name = preview.querySelector('[data-discover-name]');
                            const description = preview.querySelector('[data-discover-description]');

                            if (!select.value) {
                                image.classList.add('hidden');
                                empty.classList.remove('hidden');
                                name.textContent = '';
                                description.textContent = '';
                                return;
                            }

                            image.src = option.dataset.image;
                            image.alt = option.dataset.name;
                            image.classList.remove('hidden');
                            empty.classList.add('hidden');
                            name.textContent = option.dataset.name;
                            description.textContent = option.dataset.description;
                        });
                    });
        })();
    </script>
@endsection
