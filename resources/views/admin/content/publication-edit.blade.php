@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Publikasi') : __('Ubah Publikasi'))

@section('content')
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Dokumentasi / Ruang Publikasi / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Publikasi') : __('Ubah Publikasi') }}</h1>
            </div>
            <a href="{{ route('admin.content.publication.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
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

        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.publication.store') : route('admin.content.publication.update', ['item' => $item['id']]) }}" class="mt-5 space-y-4">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Publikasi') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur tipe, judul, sampul, dan isi publikasi.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="item-type" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tipe Publikasi') }} <span class="text-red-500">*</span></label>
                        <select id="item-type" name="item[type]" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            <option value="berita" @selected(old('item.type', $item['type'] ?? 'berita') === 'berita')>{{ __('Berita') }}</option>
                            <option value="artikel" @selected(old('item.type', $item['type'] ?? 'berita') === 'artikel')>{{ __('Artikel') }}</option>
                        </select>
                    </div>
                    <div>
                        <label for="item-tag" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tag / Kategori') }}</label>
                        <input id="item-tag" type="text" name="item[tag]" value="{{ old('item.tag', $item['tag'] ?? '') }}" placeholder="{{ __('Kemitraan') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul') }} <span class="text-red-500">*</span></label>
                        <input id="item-title" type="text" name="item[title]" value="{{ old('item.title', $item['title'] ?? '') }}" data-publication-title class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('item.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-slug" class="block text-[12px] font-bold text-[#21362D]">{{ __('Slug URL') }} <span class="text-red-500">*</span></label>
                        <input id="item-slug" type="text" name="item[slug]" value="{{ old('item.slug', $item['slug'] ?? '') }}" data-publication-slug class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Huruf kecil, angka, dan tanda hubung. Contoh: perkuat-layanan-kesehatan.') }}</p>
                        @error('item.slug')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="item-date" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tanggal Publikasi') }} <span class="text-red-500">*</span></label>
                        <input id="item-date" type="text" name="item[date]" value="{{ old('item.date', $item['date'] ?? '') }}" placeholder="15 Juli 2026" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-event-date" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tanggal Kegiatan') }}</label>
                        <input id="item-event-date" type="text" name="item[event_date]" value="{{ old('item.event_date', $item['event_date'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-location" class="block text-[12px] font-bold text-[#21362D]">{{ __('Lokasi') }}</label>
                        <input id="item-location" type="text" name="item[location]" value="{{ old('item.location', $item['location'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-topic" class="block text-[12px] font-bold text-[#21362D]">{{ __('Topik') }}</label>
                        <input id="item-topic" type="text" name="item[topic]" value="{{ old('item.topic', $item['topic'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-subtitle" class="block text-[12px] font-bold text-[#21362D]">{{ __('Subjudul') }}</label>
                        <textarea id="item-subtitle" name="item[subtitle]" rows="2" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.subtitle', $item['subtitle'] ?? '') }}</textarea>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-excerpt" class="block text-[12px] font-bold text-[#21362D]">{{ __('Ringkasan Kartu') }}</label>
                        <textarea id="item-excerpt" name="item[excerpt]" rows="2" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.excerpt', $item['excerpt'] ?? '') }}</textarea>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="item-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Sampul') }}</label>
                        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="flex h-24 w-36 shrink-0 items-center justify-center overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-[#F5F8F6]" style="height: 6rem; width: 9rem; overflow: hidden;">
                                @if (! empty($item['image']))
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['image_alt'] ?? $item['title'] ?? '' }}" class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" data-publication-image-preview>
                                @else
                                    <x-icon name="image" class="h-6 w-6 text-[#8C9B94]" />
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="item-image" name="item_image" accept="image/jpeg,image/png,image/webp" data-publication-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB.') }}</p>
                                @error('item_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="mt-3">
                            <label for="item-image-alt" class="block text-[12px] font-bold text-[#21362D]">{{ __('Alt Text Gambar Sampul') }}</label>
                            <input id="item-image-alt" type="text" name="item[image_alt]" value="{{ old('item.image_alt', $item['image_alt'] ?? '') }}" placeholder="{{ __('Deskripsi singkat gambar sampul') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('item.image_alt')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Isi Publikasi') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Isi halaman detail publikasi.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-lead" class="block text-[12px] font-bold text-[#21362D]">{{ __('Paragraf Pembuka') }}</label>
                        <textarea id="item-lead" name="item[lead]" rows="2" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.lead', $item['lead'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label for="item-body" class="block text-[12px] font-bold text-[#21362D]">{{ __('Isi Artikel') }}</label>
                        @php
                            $editorBodyHtml = \App\Models\CmsSection::publicationBodyHtml(old('item.body', $item['body'] ?? ''));
                        @endphp
                        <div class="publication-editor mt-2 overflow-hidden rounded-[12px] border border-[#DDE7E1] bg-white">
                            <div id="publication-body-toolbar" class="publication-toolbar" role="toolbar" aria-label="{{ __('Toolbar editor artikel') }}">
                                <button type="button" data-quill-action="bold" title="{{ __('Tebal') }}" aria-label="{{ __('Tebal') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M7 5h6a4 4 0 0 1 0 8H7z"/><path d="M7 13h7a4 4 0 0 1 0 8H7z"/></svg>
                                </button>
                                <button type="button" data-quill-action="italic" title="{{ __('Miring') }}" aria-label="{{ __('Miring') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 5h7M7 19h7M14 5l-4 14"/></svg>
                                </button>
                                <button type="button" data-quill-action="list" data-quill-value="ordered" title="{{ __('Daftar bernomor') }}" aria-label="{{ __('Daftar bernomor') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><path d="M4 5h1v4M4 9h2M4 15h2l-2 3h2" stroke-width="1.4"/></svg>
                                </button>
                                <button type="button" data-quill-action="list" data-quill-value="bullet" title="{{ __('Daftar poin') }}" aria-label="{{ __('Daftar poin') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 6h10M10 12h10M10 18h10"/><circle cx="5" cy="6" r="1.3" fill="currentColor" stroke="none"/><circle cx="5" cy="12" r="1.3" fill="currentColor" stroke="none"/><circle cx="5" cy="18" r="1.3" fill="currentColor" stroke="none"/></svg>
                                </button>
                                <button type="button" data-quill-action="link" title="{{ __('Sisipkan tautan') }}" aria-label="{{ __('Sisipkan tautan') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.1.1l2-2a5 5 0 0 0-7.1-7.1l-1.1 1.1"/><path d="M14 11a5 5 0 0 0-7.1-.1l-2 2A5 5 0 0 0 12 20l1.1-1.1"/></svg>
                                </button>
                                <label class="publication-toolbar-picker" aria-label="{{ __('Ukuran teks') }}" title="{{ __('Ukuran teks') }}">
                                    <span class="publication-toolbar-size-label" data-quill-size-label>12px</span>
                                    <svg class="publication-toolbar-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 9 5-5 5 5M7 15l5 5 5-5"/></svg>
                                    <select data-quill-size class="publication-toolbar-native-select">
                                        <option value="12px" selected>12px</option>
                                        <option value="14px">14px</option>
                                        <option value="16px">16px</option>
                                        <option value="18px">18px</option>
                                        <option value="20px">20px</option>
                                    </select>
                                </label>
                                <label class="publication-toolbar-picker" aria-label="{{ __('Perataan teks') }}" title="{{ __('Perataan teks') }}">
                                    <svg class="publication-toolbar-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 6h16M4 10h10M4 14h16M4 18h10"/></svg>
                                    <svg class="publication-toolbar-caret" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m7 9 5-5 5 5M7 15l5 5 5-5"/></svg>
                                    <select data-quill-align class="publication-toolbar-native-select">
                                        <option value="" selected>{{ __('Kiri') }}</option>
                                        <option value="center">{{ __('Tengah') }}</option>
                                        <option value="right">{{ __('Kanan') }}</option>
                                        <option value="justify">{{ __('Justify') }}</option>
                                    </select>
                                </label>
                                <button type="button" data-quill-image-url title="{{ __('Sisipkan gambar dari URL') }}" aria-label="{{ __('Sisipkan gambar dari URL') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><circle cx="8.5" cy="9.5" r="1.5" fill="currentColor" stroke="none"/><path d="m4 17 5-5 4 4 3-3 4 4"/></svg>
                                </button>
                                <button type="button" data-quill-image title="{{ __('Unggah gambar') }}" aria-label="{{ __('Unggah gambar') }}">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="16" rx="2.5"/><circle cx="8.5" cy="9.5" r="1.5" fill="currentColor" stroke="none"/><path d="m4 17 5-5 4 4 3-3 4 4"/><path d="M18 3v4M16 5h4"/></svg>
                                </button>
                            </div>
                            <div id="publication-body-editor">{!! $editorBodyHtml !!}</div>
                        </div>
                        <textarea id="item-body" name="item[body]" class="hidden">{{ $editorBodyHtml }}</textarea>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Gunakan toolbar untuk memformat teks, membuat daftar, atau menyisipkan gambar di dalam artikel.') }}</p>
                        @error('item.body')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$item['status'] ?? 'draft'"
                        status-field="item[status]"
                        :cancel-url="route('admin.content.publication.index')"
                        :preview-url="url('/berita')"
                    />
                </div>
            </section>
        </form>
    </div>

    @if ($isCreating)
        <script>
            const title = document.querySelector('[data-publication-title]');
            const slug = document.querySelector('[data-publication-slug]');

            title?.addEventListener('input', () => {
                slug.value = title.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            });
        </script>
    @endif

    <script>
        document.querySelector('[data-publication-image-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;

            const previewUrl = URL.createObjectURL(file);
            document.querySelectorAll('[data-publication-image-preview]').forEach((image) => {
                image.src = previewUrl;
            });
        });
    </script>

    @push('styles')
        <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    @endpush

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
        <script>
            (() => {
                const editor = document.getElementById('publication-body-editor');
                const textarea = document.getElementById('item-body');
                const toolbar = document.getElementById('publication-body-toolbar');

                if (!editor || !textarea) return;

                if (typeof window.Quill === 'undefined') {
                    editor.closest('.publication-editor')?.classList.add('hidden');
                    textarea.classList.remove('hidden');
                    textarea.classList.add('mt-2', 'w-full', 'rounded-[9px]', 'border', 'border-[#DDE7E1]', 'bg-white', 'px-3.5', 'py-3', 'text-sm', 'leading-6', 'text-[#21362D]');
                    return;
                }

                try {
                    const SizeAttributor = window.Quill.import('attributors/style/size');
                    if (SizeAttributor) {
                        SizeAttributor.whitelist = ['12px', '14px', '16px', '18px', '20px'];
                        window.Quill.register(SizeAttributor, true);
                    }
                } catch (error) {
                    // Keep the default Quill size format if style size is unavailable.
                }

                let quill;
                let lastRange = { index: 0, length: 0 };

                const syncBody = () => {
                    textarea.value = quill.root.innerHTML.trim();
                };

                const focusAtLastRange = () => {
                    if (quill.hasFocus()) return;
                    quill.setSelection(lastRange.index ?? quill.getLength(), lastRange.length ?? 0, 'silent');
                };

                const sizeSelect = toolbar?.querySelector('[data-quill-size]');
                const sizeLabel = toolbar?.querySelector('[data-quill-size-label]');
                const alignSelect = toolbar?.querySelector('[data-quill-align]');

                const syncToolbarState = () => {
                    if (!toolbar) return;

                    const formats = quill.getFormat();
                    toolbar.querySelectorAll('[data-quill-action]').forEach((button) => {
                        const action = button.dataset.quillAction;
                        let active = false;

                        if (action === 'list') {
                            active = formats.list === button.dataset.quillValue;
                        } else if (['bold', 'italic', 'link'].includes(action)) {
                            active = Boolean(formats[action]);
                        }

                        button.classList.toggle('is-active', active);
                    });

                    if (sizeSelect) {
                        const sizes = ['12px', '14px', '16px', '18px', '20px'];
                        sizeSelect.value = sizes.includes(formats.size) ? formats.size : '12px';
                    }

                    if (sizeLabel && sizeSelect) {
                        sizeLabel.textContent = sizeSelect.value;
                    }

                    if (alignSelect) {
                        alignSelect.value = ['center', 'right', 'justify'].includes(formats.align) ? formats.align : '';
                    }
                };

                const uploadImage = () => {
                    const input = document.createElement('input');
                    input.type = 'file';
                    input.accept = 'image/jpeg,image/png,image/webp';
                    input.addEventListener('change', async () => {
                        const file = input.files?.[0];
                        if (!file) return;

                        const formData = new FormData();
                        formData.append('image', file);

                        try {
                            const response = await fetch(@json(route('admin.content.publication.image.store')), {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content ?? '',
                                    'Accept': 'application/json',
                                },
                                body: formData,
                            });

                            if (!response.ok) {
                                const payload = await response.json().catch(() => ({}));
                                window.alert(payload.message || @json(__('Gagal mengunggah gambar artikel.')));
                                return;
                            }

                            const payload = await response.json();
                            if (!payload.url) return;

                            focusAtLastRange();
                            const range = quill.getSelection() ?? lastRange;
                            quill.insertEmbed(range.index ?? quill.getLength(), 'image', payload.url, 'user');
                            quill.setSelection((range.index ?? quill.getLength()) + 1, 0, 'user');
                        } catch (error) {
                            window.alert(@json(__('Gagal mengunggah gambar artikel.')));
                        }
                    });

                    input.click();
                };

                quill = new window.Quill(editor, {
                    theme: 'snow',
                    placeholder: @json(__('Tulis isi artikel di sini...')),
                    modules: {
                        toolbar: false,
                    },
                });

                toolbar?.querySelectorAll('[data-quill-action]').forEach((button) => {
                    button.addEventListener('mousedown', (event) => event.preventDefault());
                    button.addEventListener('click', () => {
                        const action = button.dataset.quillAction;
                        focusAtLastRange();

                        if (action === 'link') {
                            const current = quill.getFormat().link || '';
                            const input = window.prompt(@json(__('Masukkan URL tautan')), current);

                            if (input === null) return;

                            const url = input.trim();

                            if (url === '') {
                                quill.format('link', false, 'user');
                                return;
                            }

                            const normalized = /^(https?:\/\/|mailto:|tel:|\/)/i.test(url) ? url : `https://${url}`;
                            quill.format('link', normalized, 'user');
                            return;
                        }

                        if (action === 'list') {
                            quill.format('list', button.dataset.quillValue, 'user');
                            return;
                        }

                        quill.format(action, !quill.getFormat()[action], 'user');
                    });
                });

                toolbar?.querySelector('[data-quill-image]')?.addEventListener('mousedown', (event) => event.preventDefault());
                toolbar?.querySelector('[data-quill-image]')?.addEventListener('click', uploadImage);

                toolbar?.querySelector('[data-quill-image-url]')?.addEventListener('mousedown', (event) => event.preventDefault());
                toolbar?.querySelector('[data-quill-image-url]')?.addEventListener('click', () => {
                    focusAtLastRange();
                    const input = window.prompt(@json(__('Masukkan URL gambar')), '');
                    if (input === null) return;

                    const url = input.trim();
                    if (!url) return;

                    const normalized = /^(https?:\/\/|\/)/i.test(url) ? url : `https://${url}`;
                    focusAtLastRange();
                    const range = quill.getSelection() ?? lastRange;
                    quill.insertEmbed(range.index ?? quill.getLength(), 'image', normalized, 'user');
                    quill.setSelection((range.index ?? quill.getLength()) + 1, 0, 'user');
                });

                sizeSelect?.addEventListener('change', () => {
                    focusAtLastRange();
                    quill.format('size', sizeSelect.value === '12px' ? false : sizeSelect.value, 'user');
                    syncToolbarState();
                });

                alignSelect?.addEventListener('change', () => {
                    focusAtLastRange();
                    quill.format('align', alignSelect.value === '' ? false : alignSelect.value, 'user');
                    syncToolbarState();
                });

                quill.on('selection-change', (range) => {
                    if (range) lastRange = range;
                    syncToolbarState();
                });

                quill.on('text-change', () => {
                    syncBody();
                    syncToolbarState();
                });

                syncBody();
                syncToolbarState();
                editor.closest('form')?.addEventListener('submit', syncBody);
            })();
        </script>
    @endpush
@endsection
