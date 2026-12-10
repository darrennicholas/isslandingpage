@extends('admin.layouts.app')

@section('title', __('Dashboard'))

@section('content')
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">CMS / Dashboard</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Dashboard') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Ringkasan konten dan aktivitas situs Interskala Sehat Sejahtera.') }}</p>
            </div>

            <form method="GET" action="{{ route('admin.dashboard') }}" class="flex flex-wrap items-center gap-2">
                <label class="relative block">
                    <span class="sr-only">{{ __('Tanggal mulai') }}</span>
                    <input type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}" class="h-10 w-[148px] rounded-[8px] border border-[#E1E9E4] bg-white px-3 text-[11px] font-semibold text-[#4B5B54] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                </label>
                <span class="text-[11px] font-semibold text-[#8C9B94]">–</span>
                <label class="relative block">
                    <span class="sr-only">{{ __('Tanggal akhir') }}</span>
                    <input type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}" class="h-10 w-[148px] rounded-[8px] border border-[#E1E9E4] bg-white px-3 text-[11px] font-semibold text-[#4B5B54] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                </label>
                <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                    {{ __('Terapkan Periode') }}
                </button>
                <a href="{{ route('products') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-forest-700" />
                    {{ __('Lihat Katalog') }}
                </a>
            </form>
        </div>

        <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($stats as $stat)
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-[13px] font-semibold text-[#4B5B54]">{{ __($stat['label']) }}</p>
                        <span class="grid h-8 w-8 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700">
                            <x-icon :name="$stat['icon']" class="h-4 w-4" />
                        </span>
                    </div>
                    <p class="mt-3 text-[30px] font-extrabold leading-none tracking-[-0.03em] text-forest-950">{{ $stat['value'] }}</p>
                    <p class="mt-2 truncate text-[11px] font-semibold text-forest-600" title="{{ $stat['meta'] }}">{{ $stat['meta'] }}</p>
                </div>
            @endforeach
        </div>

        <div class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.7fr)_minmax(0,1fr)]">
            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                <div class="flex items-center justify-between gap-3">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Produk per Kategori') }}</h2>
                    <span class="rounded-full bg-forest-50 px-2.5 py-1 text-[10px] font-bold text-forest-700">{{ $products->count() }} {{ __('produk') }}</span>
                </div>

                <div class="mt-5 space-y-5">
                    @foreach ($categories as $category => $count)
                        @php
                            $percentage = $products->count() > 0 ? round($count / $products->count() * 100) : 0;
                        @endphp
                        <div>
                            <div class="flex items-center justify-between gap-3 text-xs">
                                <span class="font-semibold text-[#21362D]">{{ __($category) }}</span>
                                <span class="text-[#8C9B94]">{{ $count }} {{ __('produk') }}</span>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-[#EDF3F0]">
                                <div class="h-full rounded-full bg-forest-500" style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <p class="mt-5 text-[11px] leading-5 text-[#8C9B94]">
                    {{ __('Data diambil dari katalog produk yang saat ini dikelola melalui konfigurasi aplikasi.') }}
                </p>
            </section>

            <aside class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Pintasan') }}</h2>

                <div class="mt-4 divide-y divide-[#EEF3F0]">
                    @foreach ([
                        ['label' => 'Lihat Website', 'href' => url('/'), 'icon' => 'globe', 'external' => true],
                        ['label' => 'Katalog Produk', 'href' => route('products'), 'icon' => 'package', 'external' => true],
                        ['label' => 'Berita & Artikel', 'href' => route('news'), 'icon' => 'newspaper', 'external' => true],
                        ['label' => 'Manajemen Pengguna', 'href' => route('admin.users'), 'icon' => 'users', 'external' => false],
                    ] as $shortcut)
                        <a
                            href="{{ $shortcut['href'] }}"
                            @if ($shortcut['external']) target="_blank" rel="noopener noreferrer" @endif
                            class="flex items-center gap-3 py-3 text-xs font-semibold text-[#21362D] transition hover:text-forest-700"
                        >
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700">
                                <x-icon :name="$shortcut['icon']" class="h-4 w-4" />
                            </span>
                            {{ __($shortcut['label']) }}
                            <x-icon name="arrow-right" class="ml-auto h-3.5 w-3.5 text-[#8C9B94]" />
                        </a>
                    @endforeach
                </div>
            </aside>
        </div>
    </div>
@endsection
