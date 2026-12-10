@extends('admin.layouts.app')

@section('title', 'Detail Bundling Paket')

@section('content')
    @php
        $publishedCount = collect($items)->where('status', 'published')->count();
        $draftCount = collect($items)->where('status', 'draft')->count();
    @endphp

    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Detail Bundling Paket') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Detail Bundling Paket') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Atur isi halaman detail yang dibuka dari kartu bundling di halaman Produk Kami.') }}</p>
            </div>

            <a href="{{ route('admin.content.edit', ['section' => 'products.bundles']) }}" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="package" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Kelola Bundling') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ([
                ['label' => __('Total Bundling'), 'value' => count($items), 'icon' => 'package'],
                ['label' => __('Published'), 'value' => $publishedCount, 'icon' => 'check'],
                ['label' => __('Draft'), 'value' => $draftCount, 'icon' => 'clock'],
            ] as $stat)
                <div class="flex min-h-[82px] items-start justify-between gap-3 rounded-[11px] border border-[#E1E8E3] bg-white p-4">
                    <div>
                        <p class="text-[11px] font-semibold text-[#5F7068]">{{ $stat['label'] }}</p>
                        <p class="mt-1 text-xl font-extrabold leading-tight text-forest-950">{{ $stat['value'] }}</p>
                    </div>
                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-forest-50 text-forest-700"><x-icon :name="$stat['icon']" class="h-4 w-4" /></span>
                </div>
            @endforeach
        </div>

        <section class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="flex flex-col gap-1 border-b border-[#EEF3F0] px-4 py-3.5 sm:px-5">
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Detail Bundling Paket') }}</h2>
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Detail mengikuti status bundling. Bundling Draft tidak tampil di halaman publik.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-xs">
                    <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                        <tr>
                            <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Urutan') }}</th>
                            <th class="px-4 py-3">{{ __('Pratinjau') }}</th>
                            <th class="px-4 py-3">{{ __('Judul') }}</th>
                            <th class="px-4 py-3">{{ __('Ringkasan') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3F0]">
                        @forelse ($items as $index => $bundle)
                            <tr>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('bundle.show', $bundle['id']) }}" target="_blank" rel="noopener noreferrer" title="{{ __('Pratinjau halaman detail') }}" aria-label="{{ __('Pratinjau halaman detail') }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.content.bundle.detail.edit', ['item' => $bundle['id']]) }}" title="{{ __('Edit detail bundling :title', ['title' => $bundle['label']]) }}" aria-label="{{ __('Edit detail bundling :title', ['title' => $bundle['label']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.content.bundle.destroy', ['item' => $bundle['id']]) }}" onsubmit="return confirm('{{ __('Hapus bundling :title?', ['title' => $bundle['label']]) }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="{{ __('Hapus bundling :title', ['title' => $bundle['label']]) }}" aria-label="{{ __('Hapus bundling :title', ['title' => $bundle['label']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-red-50 text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-[#21362D] sm:px-5">{{ $index + 1 }}</td>
                                <td class="px-4 py-3.5">
                                    @if (! empty($bundle['detail_image']) || ! empty($bundle['image']))
                                        <img src="{{ asset($bundle['detail_image'] ?: $bundle['image']) }}" alt="{{ $bundle['label'] ?? '' }}" class="h-12 w-16 rounded-[7px] border border-[#E1E8E3] object-contain">
                                    @else
                                        <span class="grid h-12 w-16 place-items-center rounded-[7px] bg-[#F5F8F6] text-[10px] text-[#8C9B94]">{{ __('Belum ada') }}</span>
                                    @endif
                                </td>
                                <td class="max-w-[240px] px-4 py-3.5 font-bold text-[#21362D]"><span class="line-clamp-2">{{ $bundle['label'] ?? '—' }}</span></td>
                                <td class="max-w-[320px] px-4 py-3.5 text-[#5F7068]"><span class="line-clamp-2">{{ $bundle['overview_title'] ?: $bundle['description'] ?: '—' }}</span></td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ ($bundle['status'] ?? 'published') === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">{{ ($bundle['status'] ?? 'published') === 'published' ? __('Published') : __('Draft') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-xs text-[#7B8A83]">{{ __('Belum ada bundling paket. Buat bundling terlebih dahulu di menu Bundling Paket.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
