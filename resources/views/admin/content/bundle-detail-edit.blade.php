@extends('admin.layouts.app')

@section('title', __('Detail :label', ['label' => $item['label'] ?: __('Bundling Paket')]))

@section('content')
    @php
        $discoverProductOptions = config('products.details', []);
    @endphp
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Detail Bundling Paket / Edit') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Detail Bundling Paket') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Isi halaman detail untuk :label.', ['label' => $item['label'] ?: __('bundling ini')]) }}</p>
            </div>
            <div class="flex shrink-0 flex-wrap gap-2">
                <a href="{{ route('admin.content.bundle.detail.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
                    <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                    {{ __('Kembali') }}
                </a>
                @if (! empty($item['label']))
                    <a href="{{ route('bundle.show', $item['id']) }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                        <x-icon name="eye" class="h-3.5 w-3.5 text-forest-700" />
                        {{ __('Pratinjau') }}
                    </a>
                @endif
            </div>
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

        <form method="POST" enctype="multipart/form-data" action="{{ route('admin.content.bundle.detail.update', ['item' => $item['id']]) }}" class="mt-5 space-y-4">
            @csrf
            @method('PUT')

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Bagian Atas Detail') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Teks, gambar, dan tombol di bagian paling atas halaman detail. Field kosong memakai nilai bawaan.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="item-detail-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Halaman Detail') }}</label>
                        <input id="item-detail-title" type="text" name="item[detail_title]" value="{{ old('item.detail_title', $item['detail_title'] ?? '') }}" placeholder="{{ $item['label'] ?: __('Judul bundling') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-category" class="block text-[12px] font-bold text-[#21362D]">{{ __('Kategori') }}</label>
                        <input id="item-category" type="text" name="item[category]" value="{{ old('item.category', $item['category'] ?? '') }}" placeholder="{{ __('Hemodialisa') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-badge" class="block text-[12px] font-bold text-[#21362D]">{{ __('Badge di Bawah Judul') }}</label>
                        <input id="item-badge" type="text" name="item[badge]" value="{{ old('item.badge', $item['badge'] ?? '') }}" placeholder="{{ __('Solusi Hemodialisis') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-detail-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Detail') }}</label>
                        <textarea id="item-detail-description" name="item[detail_description]" rows="3" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.detail_description', $item['detail_description'] ?? '') }}</textarea>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Kosongkan untuk memakai deskripsi bundling.') }}</p>
                    </div>
                    <div>
                        <label for="item-brand" class="block text-[12px] font-bold text-[#21362D]">{{ __('Merek') }}</label>
                        <input id="item-brand" type="text" name="item[brand]" value="{{ old('item.brand', $item['brand'] ?? '') }}" placeholder="MKCELLS" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-related-products" class="block text-[12px] font-bold text-[#21362D]">{{ __('Produk Terkait') }}</label>
                        <input id="item-related-products" type="text" name="item[related_products]" value="{{ old('item.related_products', $item['related_products'] ?? '') }}" placeholder="MK-HD2, MK-HD1, MK-HDF" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pisahkan dengan koma.') }}</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="item-detail-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Produk') }}</label>
                        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="flex h-24 w-32 shrink-0 items-center justify-center overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-[#F5F8F6]" style="height: 6rem; width: 8rem; overflow: hidden;">
                                @if (! empty($item['detail_image']))
                                    <img src="{{ asset($item['detail_image']) }}" alt="{{ $item['label'] ?? '' }}" class="h-full w-full object-contain" style="width: 100%; height: 100%; object-fit: contain;" data-bundle-detail-image-preview>
                                @elseif (! empty($item['image']))
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['label'] ?? '' }}" class="h-full w-full object-contain" style="width: 100%; height: 100%; object-fit: contain;" data-bundle-detail-image-preview>
                                @else
                                    <x-icon name="image" class="h-6 w-6 text-[#8C9B94]" />
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="item-detail-image" name="item_detail_image" accept="image/jpeg,image/png,image/webp" data-bundle-detail-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Kosongkan untuk memakai gambar bundling. Format JPG, PNG, atau WebP, maksimal 4 MB.') }}</p>
                                @error('item_detail_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="item-product-image-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label di Atas Gambar') }}</label>
                        <input id="item-product-image-label" type="text" name="item[product_image_label]" value="{{ old('item.product_image_label', $item['product_image_label'] ?? '') }}" placeholder="{{ __('Product Image') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="detail-logo" class="block text-[12px] font-bold text-[#21362D]">{{ __('Logo di Atas Gambar') }}</label>
                        <div class="mt-2 flex items-center gap-3">
                            <span class="flex h-11 w-16 shrink-0 items-center justify-center overflow-hidden rounded-[7px] border border-[#E1E8E3] bg-white">
                                <img src="{{ asset($item['detail_logo'] ?: 'images/mkcells-logo-crop.png') }}" alt="Logo" class="max-h-full max-w-full object-contain" data-bundle-detail-logo-preview>
                            </span>
                            <input type="file" id="detail-logo" name="detail_logo" accept="image/jpeg,image/png,image/webp" data-bundle-detail-logo-input class="block w-full text-xs text-[#7B8A83] file:mr-2 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                        </div>
                        @error('detail_logo')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-primary-button-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Tombol Utama') }}</label>
                        <input id="item-primary-button-label" type="text" name="item[primary_button_label]" value="{{ old('item.primary_button_label', $item['primary_button_label'] ?? '') }}" placeholder="{{ __('Lihat produk') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-primary-button-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tombol Utama') }}</label>
                        <input id="item-primary-button-url" type="text" name="item[primary_button_url]" value="{{ old('item.primary_button_url', $item['primary_button_url'] ?? '') }}" placeholder="/produk/mk-hd2" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-secondary-button-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Tombol Sekunder') }}</label>
                        <input id="item-secondary-button-label" type="text" name="item[secondary_button_label]" value="{{ old('item.secondary_button_label', $item['secondary_button_label'] ?? '') }}" placeholder="{{ __('Contact Sales') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-secondary-button-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tombol Sekunder') }}</label>
                        <input id="item-secondary-button-url" type="text" name="item[secondary_button_url]" value="{{ old('item.secondary_button_url', $item['secondary_button_url'] ?? '') }}" placeholder="https://wa.me/6281113910912" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Ringkasan Paket') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Judul, teks, daftar isi paket, dan catatan di bawah daftar.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="item-overview-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Ringkasan') }}</label>
                        <input id="item-overview-title" type="text" name="item[overview_title]" value="{{ old('item.overview_title', $item['overview_title'] ?? '') }}" placeholder="{{ __('Ringkasan Paket') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-overview-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Ringkasan') }}</label>
                        <input id="item-overview-text" type="text" name="item[overview_text]" value="{{ old('item.overview_text', $item['overview_text'] ?? '') }}" placeholder="{{ __('Kosongkan untuk memakai deskripsi detail.') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-features" class="block text-[12px] font-bold text-[#21362D]">{{ __('Isi Paket') }}</label>
                        <textarea id="item-features" name="item[features]" rows="6" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10" placeholder="{{ __('MK-HD2 | Mesin hemodialisa dengan layar sentuh') }}">{{ old('item.features', $item['features'] ?? '') }}</textarea>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Satu baris per poin. Pisahkan nama dan spesifikasi dengan tanda |. Kosongkan untuk memakai spesifikasi produk otomatis.') }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-overview-note" class="block text-[12px] font-bold text-[#21362D]">{{ __('Catatan di Bawah Daftar') }}</label>
                        <textarea id="item-overview-note" name="item[overview_note]" rows="2" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.overview_note', $item['overview_note'] ?? '') }}</textarea>
                    </div>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Perbandingan Produk') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Section ajakan membandingkan produk di bawah ringkasan.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="item-compare-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Kecil') }}</label>
                        <input id="item-compare-eyebrow" type="text" name="item[compare_eyebrow]" value="{{ old('item.compare_eyebrow', $item['compare_eyebrow'] ?? '') }}" placeholder="{{ __('Perbandingan Produk') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-compare-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul') }}</label>
                        <input id="item-compare-title" type="text" name="item[compare_title]" value="{{ old('item.compare_title', $item['compare_title'] ?? '') }}" placeholder="{{ __('Masih Mencari Produk yang Paling Sesuai?') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="item-compare-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi') }}</label>
                        <textarea id="item-compare-text" name="item[compare_text]" rows="3" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.compare_text', $item['compare_text'] ?? '') }}</textarea>
                    </div>
                    <div>
                        <label for="item-compare-button-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Tombol') }}</label>
                        <input id="item-compare-button-label" type="text" name="item[compare_button_label]" value="{{ old('item.compare_button_label', $item['compare_button_label'] ?? '') }}" placeholder="{{ __('Bandingkan Produk') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-compare-button-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tombol') }}</label>
                        <input id="item-compare-button-url" type="text" name="item[compare_button_url]" value="{{ old('item.compare_button_url', $item['compare_button_url'] ?? '') }}" placeholder="/produk#product-comparison" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>
            </section>

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Produk Lainnya') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Judul section, tautan daftar produk, dan pilihan produk yang tampil.') }}</p>

                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div>
                        <label for="item-discover-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Kecil') }}</label>
                        <input id="item-discover-eyebrow" type="text" name="item[discover_eyebrow]" value="{{ old('item.discover_eyebrow', $item['discover_eyebrow'] ?? '') }}" placeholder="{{ __('Produk Lainnya') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-discover-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul') }}</label>
                        <input id="item-discover-title" type="text" name="item[discover_title]" value="{{ old('item.discover_title', $item['discover_title'] ?? '') }}" placeholder="{{ __('Produk Hemodialisis Lainnya') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-discover-link-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Tautan') }}</label>
                        <input id="item-discover-link-label" type="text" name="item[discover_link_label]" value="{{ old('item.discover_link_label', $item['discover_link_label'] ?? '') }}" placeholder="{{ __('Jelajahi Semua Produk') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="item-discover-link-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tautan') }}</label>
                        <input id="item-discover-link-url" type="text" name="item[discover_link_url]" value="{{ old('item.discover_link_url', $item['discover_link_url'] ?? '') }}" placeholder="/produk#catalog" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>

                <div class="mt-8 border-t border-[#EEF3F0] pt-6">
                    <h3 class="text-[12px] font-extrabold text-forest-950">{{ __('Pilih Produk Lainnya') }}</h3>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Pilih maksimal tiga produk dari seluruh katalog. Kosongkan untuk memakai produk hemodialisis otomatis.') }}</p>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        @for ($i = 1; $i <= 3; $i++)
                            @php
                                $selectedSlug = old("item.discover_product_{$i}", $item["discover_product_{$i}"] ?? '');
                                $selectedProduct = $selectedSlug !== '' ? ($discoverProductOptions[$selectedSlug] ?? null) : null;
                            @endphp
                            <div>
                                <label for="item-discover-product-{{ $i }}" class="block text-[11px] font-bold text-[#21362D]">{{ __('Produk') }} {{ $i }}</label>
                                <select id="item-discover-product-{{ $i }}" name="item[discover_product_{{ $i }}]" data-discover-select="{{ $i }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    <option value="">— {{ __('Tidak dipilih') }} —</option>
                                    @foreach ($discoverProductOptions as $slug => $product)
                                        <option value="{{ $slug }}" data-image="{{ asset($product['image']) }}" data-name="{{ $product['name'] }}" data-description="{{ $product['description'] }}" @selected($selectedSlug === $slug)>{{ $product['name'] }} — {{ $product['category'] }}</option>
                                    @endforeach
                                </select>
                            </div>
                        @endfor
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-3">
                        @for ($i = 1; $i <= 3; $i++)
                            @php
                                $selectedSlug = old("item.discover_product_{$i}", $item["discover_product_{$i}"] ?? '');
                                $selectedProduct = $selectedSlug !== '' ? ($discoverProductOptions[$selectedSlug] ?? null) : null;
                            @endphp
                            <div class="overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-white" data-discover-preview="{{ $i }}">
                                <div class="relative grid aspect-[4/3] place-items-center bg-[#F5F8F6] p-3">
                                    <img src="{{ $selectedProduct ? asset($selectedProduct['image']) : '' }}" alt="{{ $selectedProduct['name'] ?? '' }}" class="max-h-full max-w-full object-contain {{ $selectedProduct ? '' : 'hidden' }}" data-discover-image>
                                    <span class="text-[10px] font-semibold text-[#8C9B94] {{ $selectedProduct ? 'hidden' : '' }}" data-discover-empty>{{ __('Belum dipilih') }}</span>
                                </div>
                                <div class="p-3">
                                    <p class="text-[11px] font-bold text-forest-950" data-discover-name>{{ $selectedProduct['name'] ?? '' }}</p>
                                    <p class="mt-1 line-clamp-2 text-[10px] leading-4 text-[#7B8A83]" data-discover-description>{{ $selectedProduct['description'] ?? '' }}</p>
                                </div>
                            </div>
                        @endfor
                    </div>
                </div>

                <div class="mt-6 flex flex-wrap items-center justify-end gap-3 border-t border-[#EEF3F0] pt-5">
                    <a href="{{ route('admin.content.bundle.detail.index') }}" class="inline-flex h-10 items-center rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#5F7068] transition hover:bg-[#F5F8F6]">{{ __('Batal') }}</a>
                    <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                        <x-icon name="check" class="h-4 w-4" />
                        {{ __('Simpan Detail') }}
                    </button>
                </div>
            </section>
        </form>
    </div>

    <script>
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
    </script>
@endsection
