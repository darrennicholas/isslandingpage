@extends('admin.layouts.app')

@section('title', $isCreating ? __('Tambah Produk') : __('Edit Produk'))

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
        <div class="flex items-end justify-between gap-4"><div><p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Tambah Produk') }}</p><h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950">{{ $isCreating ? __('Tambah Produk') : __('Edit Produk') }}</h1></div><a href="{{ route('admin.content.product.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54]">{{ __('Kembali ke daftar') }}</a></div>
        @if ($errors->any())<div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert"><p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p><ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
        <form method="POST" enctype="multipart/form-data" action="{{ $isCreating ? route('admin.content.product.store') : route('admin.content.product.update', ['item' => $item['id']]) }}" class="mt-5">
            @csrf @unless ($isCreating) @method('PUT') @endunless
            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 sm:p-6"><h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Produk') }}</h2><p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Informasi ini membentuk kartu produk di katalog landing page.') }}</p>
                <div class="mt-5 grid gap-5 sm:grid-cols-2">
                    <div><label for="product-name" class="text-xs font-bold">{{ __('Nama Produk') }} *</label><input id="product-name" name="item[name]" value="{{ old('item.name', $item['name']) }}" required class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 text-sm"><p class="mt-1 text-[10px] text-red-600">@error('item.name'){{ $message }}@enderror</p></div>
                    <div><label for="product-slug" class="text-xs font-bold">{{ __('Slug') }} *</label><input id="product-slug" name="item[slug]" value="{{ old('item.slug', $item['slug']) }}" required pattern="[a-z0-9]+(?:-[a-z0-9]+)*" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 text-sm"><p class="mt-1 text-[10px] text-[#7B8A83]">{{ __('Huruf kecil, angka, tanda hubung.') }} @error('item.slug')<span class="text-red-600">{{ $message }}</span>@enderror</p></div>
                    <div><label for="product-category" class="text-xs font-bold">{{ __('Kategori') }} *</label><select id="product-category" name="item[category]" required class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm"><option value="">{{ __('Pilih kategori') }}</option>@foreach ($categories as $category)<option value="{{ $category['slug'] }}" @selected(old('item.category', $item['category']) === $category['slug'])>{{ $category['name'] }}</option>@endforeach</select>@error('item.category')<p class="mt-1 text-[10px] text-red-600">{{ $message }}</p>@enderror</div>
                    <div><label for="product-brand" class="text-xs font-bold">{{ __('Brand') }}</label><input id="product-brand" name="item[brand]" value="{{ old('item.brand', $item['brand']) }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 text-sm"></div>
                    <div class="sm:col-span-2"><label for="product-description" class="text-xs font-bold">{{ __('Deskripsi Singkat') }} *</label><textarea id="product-description" name="item[description]" required rows="3" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] px-3.5 py-3 text-sm">{{ old('item.description', $item['description']) }}</textarea>@error('item.description')<p class="mt-1 text-[10px] text-red-600">{{ $message }}</p>@enderror</div>
                    <div class="sm:col-span-2"><label for="product-image" class="text-xs font-bold">{{ __('Gambar Produk') }} @if ($isCreating)*@endif</label><div class="mt-2 flex items-center gap-4"><img src="{{ $item['image'] ? asset($item['image']) : asset('images/iss-logo.png') }}" alt="{{ $item['name'] }}" class="h-20 w-28 rounded-lg border border-[#E1E8E3] bg-[#EEF3EF] object-contain" data-product-image-preview><input id="product-image" type="file" name="item_image" accept="image/jpeg,image/png,image/webp" @required($isCreating) data-product-image-input class="block min-w-0 text-xs file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:font-bold file:text-forest-700"></div><p class="mt-1 text-[10px] text-[#7B8A83]">{{ __('JPG, PNG, atau WebP, maksimal 4 MB.') }} @error('item_image')<span class="text-red-600">{{ $message }}</span>@enderror</p></div>
                </div>
                <div class="mt-6"><x-cms-status-actions :status="$item['status']" status-field="item[status]" :cancel-url="route('admin.content.product.index')" :preview-url="url('/produk').'#catalog'" /></div>
            </section>
        </form>
    </div>
    <script>
        const nameInput = document.querySelector('#product-name');
        const slugInput = document.querySelector('#product-slug');
        if ({{ $isCreating ? 'true' : 'false' }}) {
            nameInput?.addEventListener('input', () => {
                slugInput.value = nameInput.value.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
            });
        }
        document.querySelector('[data-product-image-input]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (file) document.querySelector('[data-product-image-preview]').src = URL.createObjectURL(file);
        });
    </script>
@endsection
