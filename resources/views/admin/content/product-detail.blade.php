@extends('admin.layouts.app')

@section('title', __('Detail Produk'))

@section('content')
    <div class="mx-auto w-full max-w-[900px]">
        <div class="flex items-end justify-between gap-4"><div><p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Tambah Produk / Detail') }}</p><h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950">{{ $item['name'] }}</h1></div><a href="{{ route('admin.content.product.index') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#4B5B54]">{{ __('Kembali ke daftar') }}</a></div>
        <section class="mt-5 grid gap-6 rounded-[11px] border border-[#E1E8E3] bg-white p-5 sm:grid-cols-[240px_1fr] sm:p-6">
            <div class="flex min-h-[220px] items-center justify-center rounded-lg bg-[#EEF3EF] p-5"><img src="{{ asset($item['image']) }}" alt="{{ $item['name'] }}" class="max-h-[220px] w-full object-contain"></div>
            <dl class="grid content-start gap-4 sm:grid-cols-2">
                <div><dt class="text-[10px] font-bold uppercase tracking-wide text-[#7B8A83]">{{ __('Nama Produk') }}</dt><dd class="mt-1 font-semibold">{{ $item['name'] }}</dd></div>
                <div><dt class="text-[10px] font-bold uppercase tracking-wide text-[#7B8A83]">{{ __('Brand') }}</dt><dd class="mt-1 font-semibold">{{ $item['brand'] }}</dd></div>
                <div><dt class="text-[10px] font-bold uppercase tracking-wide text-[#7B8A83]">{{ __('Kategori') }}</dt><dd class="mt-1 font-semibold">{{ $category }}</dd></div>
                <div><dt class="text-[10px] font-bold uppercase tracking-wide text-[#7B8A83]">{{ __('Status') }}</dt><dd class="mt-1 font-semibold">{{ $item['status'] === 'published' ? __('Terbit') : __('Draf') }}</dd></div>
                <div class="sm:col-span-2"><dt class="text-[10px] font-bold uppercase tracking-wide text-[#7B8A83]">{{ __('Deskripsi') }}</dt><dd class="mt-1 leading-6">{{ $item['description'] }}</dd></div>
            </dl>
            <div class="flex flex-wrap gap-2 sm:col-span-2"><a href="{{ route('admin.content.product.edit', ['item' => $item['id']]) }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white"><x-icon name="pencil" class="h-4 w-4" />{{ __('Edit Produk') }}</a>@if ($item['status'] === 'published')<a href="{{ route('product.show', $item['slug']) }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] px-4 text-[11px] font-bold text-forest-700"><x-icon name="arrow-up-right" class="h-4 w-4" />{{ __('Lihat di website') }}</a>@endif</div>
        </section>
    </div>
@endsection
