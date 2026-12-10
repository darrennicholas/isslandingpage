@extends('admin.layouts.app')

@section('title', 'Media Library')

@section('content')
    <div class="mx-auto w-full max-w-[1400px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __('CMS Landing / Media & SEO / Media Library') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Media Library') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Kumpulan aset gambar yang dipakai di landing page ISS.') }}</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            @foreach ([
                ['label' => __('Total File Media'), 'value' => $stats['total'], 'meta' => 'JPG, PNG, WebP, SVG', 'icon' => 'image'],
                ['label' => __('Kapasitas Terpakai'), 'value' => number_format($stats['size'] / 1024 / 1024, 1, ',', '.').' MB', 'meta' => __('Total ukuran file tersimpan'), 'icon' => 'layers'],
                ['label' => __('Format'), 'value' => $stats['formats'], 'meta' => __('Jenis format media'), 'icon' => 'grid'],
                ['label' => __('Dipakai di Halaman'), 'value' => $stats['used'], 'meta' => __('Aset terhubung ke konten'), 'icon' => 'check'],
            ] as $stat)
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-start justify-between gap-3">
                        <p class="text-[12px] font-semibold text-[#4B5B54]">{{ $stat['label'] }}</p>
                        <span class="grid h-8 w-8 place-items-center rounded-[8px] bg-forest-50 text-forest-700"><x-icon :name="$stat['icon']" class="h-4 w-4" /></span>
                    </div>
                    <p class="mt-3 text-[26px] font-extrabold leading-none text-forest-950">{{ $stat['value'] }}</p>
                    <p class="mt-2 text-[10px] text-forest-600">{{ $stat['meta'] }}</p>
                </div>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-4 rounded-[11px] border border-[#E1E8E3] bg-white p-5">
            @csrf
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="min-w-0 flex-1">
                    <p class="text-[13px] font-extrabold text-forest-950">{{ __('Unggah Media Baru') }}</p>
                    <input type="file" name="files[]" accept="image/jpeg,image/png,image/webp" multiple class="mt-2 block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                    <p class="mt-1 text-[10px] text-[#8C9B94]">{{ __('JPG, PNG, atau WebP. Maksimal 4 MB per file.') }}</p>
                </div>
                <button type="submit" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                    <x-icon name="arrow-up-right" class="h-4 w-4 rotate-90" />
                    {{ __('Unggah ke Media Library') }}
                </button>
            </div>
        </form>

        <section class="mt-4 rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="flex flex-col gap-3 border-b border-[#EEF3F0] p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div>
                    <h2 class="text-sm font-extrabold text-forest-950">{{ __('Perpustakaan Media') }}</h2>
                    <p class="mt-0.5 text-[11px] text-[#7B8A83]">{{ $paginator->total() }} {{ __('file') }}</p>
                </div>
                <form method="GET" action="{{ route('admin.media.index') }}" class="flex gap-2">
                    <input type="search" name="q" value="{{ $query }}" placeholder="{{ __('Cari nama file...') }}" class="h-9 w-full rounded-[8px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none sm:w-[240px]">
                    <button type="submit" class="h-9 rounded-[8px] border border-[#DDE7E1] bg-white px-3 text-[10px] font-bold text-forest-700 hover:bg-forest-50">{{ __('Cari') }}</button>
                </form>
            </div>

            <div class="grid gap-4 p-4 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-4">
                @forelse ($paginator as $file)
                    <article class="overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-white">
                        <a href="{{ asset($file['path']) }}" target="_blank" rel="noopener noreferrer" title="{{ __('Buka :name', ['name' => $file['name']]) }}" class="flex aspect-[4/3] items-center justify-center overflow-hidden bg-[#F8FAF9] p-4">
                            <img src="{{ asset($file['path']) }}" alt="{{ $file['name'] }}" class="max-h-full max-w-full object-contain object-center" loading="lazy">
                        </a>
                        <div class="p-3">
                            <p class="truncate text-[11px] font-bold text-[#21362D]" title="{{ $file['name'] }}">{{ $file['name'] }}</p>
                            <p class="mt-1 text-[10px] text-[#8C9B94]">
                                {{ $file['format'] }} · {{ number_format($file['size'] / 1024, 0, ',', '.') }} KB
                                @if ($file['width'] && $file['height'])
                                    · {{ $file['width'] }} × {{ $file['height'] }} px
                                @endif
                            </p>
                            <span class="mt-2 inline-flex rounded-full px-2 py-1 text-[9px] font-bold {{ $file['used'] ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">
                                {{ $file['used'] ? __('Dipakai di halaman') : __('Belum dipakai') }}
                            </span>
                        </div>
                    </article>
                @empty
                    <p class="col-span-full py-10 text-center text-xs text-[#7B8A83]">{{ __('Media tidak ditemukan.') }}</p>
                @endforelse
            </div>

            @if ($paginator->hasPages())
                <div class="border-t border-[#EEF3F0] px-4 py-3">{{ $paginator->links() }}</div>
            @endif
        </section>
    </div>
@endsection
