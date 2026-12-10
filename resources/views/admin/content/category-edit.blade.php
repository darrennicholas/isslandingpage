@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Kategori') : __('Ubah Kategori'))

@section('content')
    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Pengaturan Konten / Beranda / Kategori Produk / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Kategori') : __('Ubah Kategori') }}</h1>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.content.edit', ['section' => $section]) }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
                    <x-icon name="arrow-right" class="h-3.5 w-3.5 rotate-180" />
                    {{ __('Kembali ke daftar') }}
                </a>
                <button type="submit" form="category-form" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-3.5 text-[11px] font-bold text-white transition hover:bg-forest-800">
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

        <form id="category-form" method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.category.store') : route('admin.content.category.update', ['card' => $card['id']]) }}" class="mt-5 space-y-4">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Informasi Kategori') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Konten kartu kategori yang tampil di beranda.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="card-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Kategori') }} <span class="text-red-500">*</span></label>
                        <input id="card-title" type="text" name="card[title]" value="{{ old('card.title', $card['title'] ?? '') }}" maxlength="40" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('card.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="card-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Gambar Kategori') }}</label>
                        <div class="mt-2 flex flex-col gap-3 sm:flex-row sm:items-center">
                            <span class="grid h-16 w-16 shrink-0 place-items-center overflow-hidden rounded-[12px] bg-[#E6F7FA] text-[#0A7B8C]">
                                @if (! empty($card['image']))
                                    <img src="{{ asset($card['image']) }}" alt="" class="h-full w-full object-cover">
                                @else
                                    <x-icon :name="$card['icon'] ?? 'image'" class="h-7 w-7" />
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="card-image" name="card_image" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-1 text-[10px] leading-4 text-[#8C9B94]">{{ __('Upload gambar kategori. Format JPG, PNG, atau WebP, maksimal 4 MB. Jika kosong, ikon contoh akan digunakan.') }}</p>
                                @error('card_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="card-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Kategori') }}</label>
                        <textarea id="card-description" name="card[description]" rows="5" maxlength="400" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('card.description', $card['description'] ?? '') }}</textarea>
                        @error('card.description')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="card-status" class="block text-[12px] font-bold text-[#21362D]">{{ __('Status Kategori') }} <span class="text-red-500">*</span></label>
                        <select id="card-status" name="card[status]" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            <option value="published" @selected(old('card.status', $card['status'] ?? 'draft') === 'published')>{{ __('Published') }}</option>
                            <option value="draft" @selected(old('card.status', $card['status'] ?? 'draft') === 'draft')>{{ __('Draft') }}</option>
                        </select>
                        @error('card.status')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>

            <aside class="space-y-4">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-sm font-extrabold text-forest-950">{{ __('Konten Section') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Judul, subjudul, dan tautan yang digunakan bersama oleh semua kategori.') }}</p>

                    <div class="mt-5 space-y-4">
                        <div>
                            <label for="field-status" class="block text-[11px] font-bold text-[#21362D]">{{ __('Status Section') }}</label>
                            <select id="field-status" name="fields[status]" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                <option value="published" @selected(old('fields.status', $data['status'] ?? 'published') === 'published')>{{ __('Published') }}</option>
                                <option value="draft" @selected(old('fields.status', $data['status'] ?? 'published') === 'draft')>{{ __('Draft') }}</option>
                            </select>
                            @error('fields.status')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="field-eyebrow" class="block text-[11px] font-bold text-[#21362D]">{{ __('Teks kecil di atas judul') }}</label>
                            <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>

                        <div>
                            <label for="field-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Section') }} <span class="text-red-500">*</span></label>
                            <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="field-subtitle" class="block text-[11px] font-bold text-[#21362D]">{{ __('Subjudul Section') }}</label>
                            <input id="field-subtitle" type="text" name="fields[subtitle]" value="{{ old('fields.subtitle', $data['subtitle'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>

                        <div class="grid gap-3 sm:grid-cols-2">
                            <div>
                                <label for="field-link-label" class="block text-[11px] font-bold text-[#21362D]">{{ __('Label Tautan') }}</label>
                                <input id="field-link-label" type="text" name="fields[link_label]" value="{{ old('fields.link_label', $data['link_label'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                            <div>
                                <label for="field-link-url" class="block text-[11px] font-bold text-[#21362D]">{{ __('URL Tautan') }}</label>
                                <input id="field-link-url" type="text" name="fields[link_url]" value="{{ old('fields.link_url', $data['link_url'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </form>
    </div>
@endsection
