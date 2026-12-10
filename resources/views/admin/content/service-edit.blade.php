@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Layanan') : __('Ubah Layanan'))

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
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

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Layanan') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Nama, deskripsi, gambar, dan tautan layanan yang tampil di tab Our Services.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-name" class="block text-[12px] font-bold text-[#21362D]">{{ __('Nama Layanan') }} <span class="text-red-500">*</span></label>
                        <input id="item-name" type="text" name="item[name]" value="{{ old('item.name', $item['name'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        @error('item.name')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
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
                        <label for="item-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Tautan') }}</label>
                        <input id="item-url" type="text" name="item[url]" value="{{ old('item.url', $item['url'] ?? '') }}" placeholder="/#kontak" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Gunakan URL internal seperti /#kontak atau URL eksternal lengkap.') }}</p>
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

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$item['status'] ?? 'draft'"
                        status-field="item[status]"
                        :cancel-url="route('admin.content.service.index')"
                        :preview-url="url('/produk')"
                    />
                </div>
            </section>
        </form>
    </div>

    <script>
        document.querySelector('[data-service-image-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;

            const previewUrl = URL.createObjectURL(file);
            document.querySelectorAll('[data-service-image-preview]').forEach((image) => {
                image.src = previewUrl;
            });
        });
    </script>
@endsection
