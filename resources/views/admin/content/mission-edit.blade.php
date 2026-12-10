@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Butir Misi') : __('Ubah Butir Misi'))

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Tentang / Misi / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Butir Misi') : __('Ubah Butir Misi') }}</h1>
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

        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.mission.store') : route('admin.content.mission.update', ['item' => $item['id']]) }}" class="mt-5 space-y-4">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Butir Misi') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Pilih ikon dan isi butir misi yang tampil di halaman Tentang Kami.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-image" class="block text-[12px] font-bold text-[#21362D]">{{ __('Ikon / Gambar Misi') }}</label>
                        <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                            <span class="flex h-20 w-28 shrink-0 items-center justify-center overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-white" style="height: 5rem; width: 7rem; overflow: hidden;">
                                @if (! empty($item['image']))
                                    <img src="{{ asset($item['image']) }}" alt="{{ $item['text'] ?? '' }}" class="h-full w-full object-cover" style="width: 100%; height: 100%; object-fit: cover;" data-mission-image-preview>
                                @else
                                    <x-icon :name="$item['icon'] ?? 'lightbulb'" class="h-6 w-6 text-[#0A7B8C]" />
                                @endif
                            </span>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="item-image" name="item_image" accept="image/jpeg,image/png,image/webp" data-mission-image-input class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Upload gambar untuk ikon misi. Format JPG, PNG, atau WebP, maksimal 4 MB. Jika kosong, ikon contoh digunakan.') }}</p>
                                @error('item_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div>
                        <label for="item-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Isi Butir Misi') }} <span class="text-red-500">*</span></label>
                        <textarea id="item-text" name="item[text]" rows="4" maxlength="500" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('item.text', $item['text'] ?? '') }}</textarea>
                        @error('item.text')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$item['status'] ?? 'draft'"
                        status-field="item[status]"
                        :cancel-url="route('admin.content.edit', ['section' => $section])"
                        :preview-url="url('/tentang-kami')"
                    />
                </div>
            </section>

            <details class="group rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-4 marker:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-forest-500">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] bg-forest-50 text-forest-700"><x-icon name="flag" class="h-4 w-4" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-xs font-bold text-forest-950">{{ __('Pengaturan Section Misi') }}</span>
                        <span class="mt-0.5 block text-[11px] text-[#7B8A83]">{{ __('Judul section dan status publikasi halaman misi.') }}</span>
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
                    </div>
                    <div>
                        <label for="field-eyebrow" class="block text-[11px] font-bold text-[#21362D]">{{ __('Teks kecil di atas misi') }}</label>
                        <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div class="sm:col-span-2">
                        <label for="field-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Misi') }}</label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>
            </details>
        </form>
    </div>
@endsection
