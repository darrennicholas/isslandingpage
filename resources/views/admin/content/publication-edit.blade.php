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
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['title'] ?? '' }}" class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" data-publication-image-preview>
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
                        <textarea id="item-body" name="item[body]" rows="12" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.body', implode("\n\n", $item['body'] ?? [])) }}</textarea>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pisahkan paragraf dengan satu baris kosong. Gunakan **teks** untuk menebalkan bagian tertentu.') }}</p>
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
@endsection
