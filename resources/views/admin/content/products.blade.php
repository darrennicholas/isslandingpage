@extends('admin.layouts.app')

@section('title', 'Daftar Produk')

@section('content')
    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Daftar Produk') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Produk Katalog') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Kelola produk yang tampil di katalog halaman Produk Kami.') }}</p>
            </div>
            <a href="{{ route('admin.content.product.create') }}" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white hover:bg-forest-800"><x-icon name="plus" class="h-4 w-4" />{{ __('Tambah Produk') }}</a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        <div class="mt-5 grid gap-3 sm:grid-cols-3">
            @foreach ([['label' => __('Total Produk'), 'value' => count($items), 'icon' => 'package'], ['label' => __('Terbit'), 'value' => collect($items)->where('status', 'published')->count(), 'icon' => 'eye'], ['label' => __('Draf'), 'value' => collect($items)->where('status', 'draft')->count(), 'icon' => 'circle']] as $stat)
                <div class="flex min-h-[82px] items-start justify-between gap-3 rounded-[11px] border border-[#E1E8E3] bg-white p-4"><div><p class="text-[11px] font-semibold text-[#5F7068]">{{ $stat['label'] }}</p><p class="mt-1 text-xl font-extrabold leading-tight text-forest-950">{{ $stat['value'] }}</p></div><span class="grid h-8 w-8 place-items-center rounded-full bg-forest-50 text-forest-700"><x-icon :name="$stat['icon']" class="h-4 w-4" /></span></div>
            @endforeach
        </div>

        <section class="mt-5 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="border-b border-[#EEF3F0] px-4 py-3.5 sm:px-5"><h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Produk') }}</h2><p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Produk yang sama dengan katalog di landing page.') }}</p></div>
            <div class="overflow-x-auto"><table class="w-full min-w-[900px] text-left text-xs">
                <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]"><tr><th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th><th class="px-4 py-3">{{ __('Gambar') }}</th><th class="px-4 py-3">{{ __('Nama Produk') }}</th><th class="px-4 py-3">{{ __('Kategori') }}</th><th class="px-4 py-3">{{ __('Status') }}</th></tr></thead>
                <tbody class="divide-y divide-[#EEF3F0]">
                    @forelse ($items as $product)
                        @php
                            $isConfigOnly = empty($product['id']);
                            $editUrl = $isConfigOnly
                                ? route('admin.content.product-detail.edit', ['slug' => $product['slug']])
                                : route('admin.content.product.edit', ['item' => $product['id']]);
                        @endphp
                        <tr>
                            <td class="px-4 py-3.5 sm:px-5"><div class="flex items-center gap-1.5">
                                @if (! $isConfigOnly)
                                    <a href="{{ route('admin.content.product.show', ['item' => $product['id']]) }}" title="{{ __('Detail produk') }}" aria-label="{{ __('Detail produk :name', ['name' => $product['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 hover:bg-forest-100"><x-icon name="eye" class="h-4 w-4" /></a>
                                @else
                                    <a href="{{ route('product.show', $product['slug']) }}" target="_blank" rel="noopener noreferrer" title="{{ __('Pratinjau halaman produk') }}" aria-label="{{ __('Pratinjau halaman produk :name', ['name' => $product['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 hover:bg-forest-100"><x-icon name="eye" class="h-4 w-4" /></a>
                                @endif
                                <a href="{{ $editUrl }}" title="{{ __('Edit produk') }}" aria-label="{{ __('Edit produk :name', ['name' => $product['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 hover:bg-forest-100"><x-icon name="pencil" class="h-4 w-4" /></a>
                                @if (! $isConfigOnly)
                                    <form method="POST" action="{{ route('admin.content.product.destroy', ['item' => $product['id']]) }}" onsubmit="return confirm('{{ __('Hapus produk :name?', ['name' => $product['name']]) }}')">@csrf @method('DELETE')<button title="{{ __('Hapus produk') }}" aria-label="{{ __('Hapus produk :name', ['name' => $product['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-red-50 text-red-600 hover:bg-red-100"><x-icon name="trash" class="h-4 w-4" /></button></form>
                                @endif
                            </div></td>
                            <td class="px-4 py-3"><img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="h-14 w-20 rounded-md bg-[#EEF3EF] object-contain"></td>
                            <td class="px-4 py-3"><p class="font-bold text-[#21362D]">{{ $product['name'] }}</p><p class="mt-1 text-[10px] text-[#7B8A83]">{{ $product['brand'] }} · {{ $product['slug'] }} @if ($isConfigOnly)<span class="ml-1 rounded-full bg-[#F2F6F4] px-1.5 py-0.5 text-[9px] font-bold text-[#5F7068]">{{ __('Config') }}</span>@endif</p></td>
                            <td class="px-4 py-3">{{ $product['category_name'] ?? $product['category'] }}</td>
                            <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ $product['status'] === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-amber-50 text-amber-700' }}">{{ $product['status'] === 'published' ? __('Terbit') : __('Draf') }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-12 text-center text-sm text-[#7B8A83]">{{ __('Belum ada produk katalog.') }}</td></tr>
                    @endforelse
                </tbody>
            </table></div>
        </section>
    </div>
@endsection
