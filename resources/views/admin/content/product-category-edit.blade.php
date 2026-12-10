@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Kategori') : __('Ubah Kategori'))

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Kategori Produk / :action', ['action' => $isCreating ? __('Tambah Data') : __('Edit')]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $isCreating ? __('Tambah Kategori') : __('Ubah Kategori') }}</h1>
            </div>
            <a href="{{ route('admin.content.product-category.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54] transition hover:bg-[#F5F8F6]">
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

        <form method="POST" action="{{ $isCreating ? route('admin.content.product-category.store') : route('admin.content.product-category.update', ['card' => $item['id']]) }}" class="mt-5">
            @csrf
            @unless ($isCreating)
                @method('PUT')
            @endunless

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Kategori') }}</h2>
                <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Nama kategori tampil sebagai tab filter dan opsi dropdown di segmen Our Products.') }}</p>

                <div class="mt-5 space-y-5">
                    <div>
                        <label for="item-name" class="block text-[12px] font-bold text-[#21362D]">{{ __('Nama Kategori') }} <span class="text-red-500">*</span></label>
                        <input id="item-name" type="text" name="item[name]" value="{{ old('item.name', $item['name'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10" data-category-name>
                        @error('item.name')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-slug" class="block text-[12px] font-bold text-[#21362D]">{{ __('Slug') }} <span class="text-red-500">*</span></label>
                        <input id="item-slug" type="text" name="item[slug]" value="{{ old('item.slug', $item['slug'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10" data-category-slug>
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Gunakan huruf kecil, angka, dan tanda hubung. Contoh: patient-care.') }}</p>
                        @error('item.slug')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label for="item-description" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Singkat') }}</label>
                        <input id="item-description" type="text" name="item[description]" value="{{ old('item.description', $item['description'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ __('Ditampilkan sebagai keterangan kecil di bawah nama kategori pada tabel.') }}</p>
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$item['status'] ?? 'draft'"
                        status-field="item[status]"
                        :cancel-url="route('admin.content.product-category.index')"
                        :preview-url="url('/produk').'#catalog'"
                    />
                </div>
            </section>
        </form>
    </div>

    @if ($isCreating)
        <script>
            const categoryName = document.querySelector('[data-category-name]');
            const categorySlug = document.querySelector('[data-category-slug]');

            categoryName?.addEventListener('input', () => {
                categorySlug.value = categoryName.value
                    .toLowerCase()
                    .replace(/[^a-z0-9]+/g, '-')
                    .replace(/^-+|-+$/g, '');
            });
        </script>
    @endif
@endsection
