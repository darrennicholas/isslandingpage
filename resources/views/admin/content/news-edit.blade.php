@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Berita') : __('Ubah Berita'))

@section('content')
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Pengaturan Konten / Beranda / Berita Terbaru / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Berita') : __('Ubah Berita') }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.content.edit', ['section' => $section]) }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
                    <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                    {{ __('Kembali ke daftar') }}
                </a>
                <button type="submit" form="news-form" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-3.5 text-[11px] font-bold text-white transition hover:bg-forest-800">
                    <x-icon name="check" class="h-3.5 w-3.5" />
                    {{ $isCreating ? __('Simpan') : __('Simpan Perubahan') }}
                </button>
            </div>
        </div>

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form id="news-form" method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.news.store') : route('admin.content.news.update', ['item' => $item['id']]) }}" class="mt-5 space-y-4">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Informasi Berita') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Konten berita yang tampil pada bagian Berita Terbaru di beranda.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Berita') }} <span class="text-red-500">*</span></label>
                        <input id="item-title" type="text" name="item[title]" value="{{ old('item.title', $item['title'] ?? '') }}" maxlength="160" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('item.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label for="item-tag" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tag / Label') }}</label>
                            <input id="item-tag" type="text" name="item[tag]" value="{{ old('item.tag', $item['tag'] ?? '') }}" maxlength="60" placeholder="{{ __('Contoh: Kolaborasi') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#A1AFA8] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="item-category" class="block text-[12px] font-bold text-[#21362D]">{{ __('Kategori') }}</label>
                            <input id="item-category" type="text" name="item[category]" value="{{ old('item.category', $item['category'] ?? '') }}" maxlength="60" placeholder="{{ __('Berita / Artikel') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#A1AFA8] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="item-date" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tanggal') }}</label>
                            <input id="item-date" type="text" name="item[date]" value="{{ old('item.date', $item['date'] ?? '') }}" maxlength="60" placeholder="{{ __('19 Juni 2026') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#A1AFA8] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                    </div>

                    <div>
                        <label for="item-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Berita') }}</label>
                        <input id="item-url" type="text" name="item[url]" value="{{ old('item.url', $item['url'] ?? '') }}" maxlength="255" placeholder="/berita/judul-berita" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#A1AFA8] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Kosongkan untuk menggunakan halaman daftar berita.') }}</p>
                    </div>

                    <div>
                        <label for="item-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Berita') }}</label>
                        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="h-20 w-32 shrink-0 overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-[#F5F8F6]">
                                @if (! empty($item['image']))
                                    <img src="{{ asset($item['image']) }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <span class="grid h-full w-full place-items-center text-[#8C9B94]"><x-icon name="newspaper" class="h-6 w-6" /></span>
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="item-image" name="item_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP, maksimal 4 MB. Kosongkan jika tidak ingin mengganti gambar.') }}</p>
                                @error('item_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="item-status" class="block text-[12px] font-bold text-[#21362D]">{{ __('Status Berita') }} <span class="text-red-500">*</span></label>
                        <select id="item-status" name="item[status]" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            <option value="published" @selected(old('item.status', $item['status'] ?? 'draft') === 'published')>{{ __('Published') }}</option>
                            <option value="draft" @selected(old('item.status', $item['status'] ?? 'draft') === 'draft')>{{ __('Draft') }}</option>
                        </select>
                        @error('item.status')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <details class="group rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-4 marker:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-forest-500">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] bg-forest-50 text-forest-700"><x-icon name="newspaper" class="h-4 w-4" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-xs font-bold text-forest-950">{{ __('Pengaturan Section Berita') }}</span>
                        <span class="mt-0.5 block text-[11px] text-[#7B8A83]">{{ __('Judul section dan tautan yang digunakan bersama semua berita.') }}</span>
                    </span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-[#8C9B94] transition-transform group-open:rotate-180" />
                </summary>
                <div class="grid gap-4 border-t border-[#EEF3F0] px-5 py-5 sm:grid-cols-2">
                    <div>
                        <label for="field-status" class="block text-[11px] font-bold text-[#21362D]">{{ __('Status Section') }}</label>
                        <select id="field-status" name="fields[status]" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            <option value="published" @selected(old('fields.status', $data['status'] ?? 'published') === 'published')>{{ __('Published') }}</option>
                            <option value="draft" @selected(old('fields.status', $data['status'] ?? 'published') === 'draft')>{{ __('Draft') }}</option>
                        </select>
                        @error('fields.status')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="field-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Section') }} <span class="text-red-500">*</span></label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="field-link-label" class="block text-[11px] font-bold text-[#21362D]">{{ __('Label Tautan') }}</label>
                        <input id="field-link-label" type="text" name="fields[link_label]" value="{{ old('fields.link_label', $data['link_label'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="field-link-url" class="block text-[11px] font-bold text-[#21362D]">{{ __('URL Tautan') }}</label>
                        <input id="field-link-url" type="text" name="fields[link_url]" value="{{ old('fields.link_url', $data['link_url'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>
            </details>
        </form>
    </div>
@endsection
