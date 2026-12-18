@extends('admin.layouts.app')

@section('title', __('Detail Portofolio Produk'))

@section('content')
    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Detail Portofolio Produk') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Detail Portofolio Produk') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Kelola header katalog, label kartu, dan isi halaman detail tiap produk di /produk/{slug}.') }}</p>
            </div>

            <a href="{{ route('products') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Lihat Halaman Produk') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="flex min-h-[82px] items-start justify-between gap-3 rounded-[11px] border border-[#E1E8E3] bg-white p-4">
                <div>
                    <p class="text-[11px] font-semibold text-[#5F7068]">{{ __('Total Produk Portofolio') }}</p>
                    <p class="mt-1 text-xl font-extrabold leading-tight text-forest-950">{{ count($items) }}</p>
                </div>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-forest-50 text-forest-700"><x-icon name="package" class="h-4 w-4" /></span>
            </div>
        </div>

        <section class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="flex flex-col gap-1 border-b border-[#EEF3F0] px-4 py-3.5 sm:px-5">
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Detail Portofolio Produk') }}</h2>
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Pengaturan header katalog, label kartu, tombol, dan isi detail dapat diedit per produk.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-xs">
                    <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                        <tr>
                            <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                            <th class="px-4 py-3">{{ __('Urutan') }}</th>
                            <th class="px-4 py-3">{{ __('Pratinjau') }}</th>
                            <th class="px-4 py-3">{{ __('Nama Produk') }}</th>
                            <th class="px-4 py-3">{{ __('Kategori') }}</th>
                            <th class="px-4 py-3">{{ __('Jenis') }}</th>
                            <th class="px-4 py-3">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3F0]">
                        @forelse ($items as $slug => $product)
                            <tr>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-1.5">
                                        @if (($product['status'] ?? 'published') === 'published')
                                            <a href="{{ route('product.show', $slug) }}" target="_blank" rel="noopener noreferrer" title="{{ __('Pratinjau detail produk') }}" aria-label="{{ __('Pratinjau detail produk :name', ['name' => $product['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100">
                                                <x-icon name="eye" class="h-4 w-4" />
                                            </a>
                                        @endif
                                        <a href="{{ route('admin.content.product-detail.edit', ['slug' => $slug]) }}" title="{{ __('Edit detail produk') }}" aria-label="{{ __('Edit detail produk :name', ['name' => $product['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-[#21362D]">{{ $loop->iteration }}</td>
                                <td class="px-4 py-3.5">
                                    @if (! empty($product['image']))
                                        <img src="{{ asset($product['image']) }}" alt="{{ $product['name'] }}" class="h-12 w-16 rounded-[7px] border border-[#E1E8E3] bg-[#EEF3EF] object-contain">
                                    @else
                                        <span class="grid h-12 w-16 place-items-center rounded-[7px] bg-[#F5F8F6] text-[10px] text-[#8C9B94]">{{ __('Belum ada') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-bold text-[#21362D]">{{ $product['name'] }}</p>
                                    <p class="mt-1 text-[10px] text-[#7B8A83]">{{ $slug }}</p>
                                </td>
                                <td class="px-4 py-3.5 text-[#5F7068]">{{ $product['category'] }}</td>
                                <td class="px-4 py-3.5 text-[#5F7068]">{{ $product['type'] ?: '—' }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="rounded-full px-2.5 py-1 text-[10px] font-bold {{ ($product['status'] ?? 'published') === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-amber-50 text-amber-700' }}">
                                        {{ ($product['status'] ?? 'published') === 'published' ? __('Terbit') : __('Draf') }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-12 text-center text-sm text-[#7B8A83]">{{ __('Belum ada produk portofolio.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
