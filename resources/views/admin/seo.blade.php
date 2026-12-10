@extends('admin.layouts.app')

@section('title', 'Pengaturan SEO')

@section('content')
    @php
        $indexed = collect($items)->where('robots_index', '1')->count();
        $complete = collect($items)->filter(fn ($item) => $item['meta_title'] !== '' && $item['meta_description'] !== '')->count();
    @endphp

    <div class="mx-auto w-full max-w-[1400px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __('CMS Landing / Media & SEO / Pengaturan SEO') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Pengaturan SEO') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Atur judul dan deskripsi meta untuk halaman utama ISS.') }}</p>
            </div>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ([
                ['label' => __('Halaman Terdaftar'), 'value' => count($items), 'meta' => __('Halaman inti landing page'), 'icon' => 'globe'],
                ['label' => __('Index Aktif'), 'value' => $indexed, 'meta' => __('Konfigurasi mengizinkan indeks'), 'icon' => 'search'],
                ['label' => __('Metadata Lengkap'), 'value' => $complete, 'meta' => __('Memiliki title dan description'), 'icon' => 'check'],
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

        <div class="mt-4 grid gap-4 xl:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)]">
            <section class="overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
                <div class="border-b border-[#EEF3F0] px-4 py-3.5 sm:px-5">
                    <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Halaman SEO') }}</h2>
                    <p class="mt-0.5 text-[11px] text-[#7B8A83]">{{ count($items) }} {{ __('konfigurasi') }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[720px] text-left text-xs">
                        <thead class="bg-[#F8FAF9] text-[9px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                            <tr>
                                <th class="px-4 py-3 sm:px-5">{{ __('Halaman & Rute') }}</th>
                                <th class="px-4 py-3">{{ __('Judul Meta') }}</th>
                                <th class="px-4 py-3">{{ __('Deskripsi Meta') }}</th>
                                <th class="px-4 py-3">{{ __('Indeks') }}</th>
                                <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EEF3F0]">
                            @foreach ($items as $item)
                                <tr class="{{ $active && $active['page'] === $item['page'] ? 'bg-forest-50/50' : '' }}">
                                    <td class="px-4 py-3.5 sm:px-5">
                                        <p class="font-bold text-[#21362D]">{{ $item['label'] }}</p>
                                        <p class="mt-0.5 text-[10px] text-[#8C9B94]">{{ $item['path'] }}</p>
                                    </td>
                                    <td class="max-w-[200px] px-4 py-3.5 text-[#5F7068]"><span class="line-clamp-2">{{ $item['meta_title'] ?: '—' }}</span></td>
                                    <td class="max-w-[260px] px-4 py-3.5 text-[#5F7068]"><span class="line-clamp-2">{{ $item['meta_description'] ?: '—' }}</span></td>
                                    <td class="px-4 py-3.5">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-[9px] font-bold {{ $item['robots_index'] === '1' ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">{{ $item['robots_index'] === '1' ? __('Index') : __('No Index') }}</span>
                                    </td>
                                    <td class="px-4 py-3.5 sm:px-5">
                                        <a href="{{ route('admin.seo.index', ['page' => $item['page']]) }}" class="inline-flex h-8 items-center gap-1.5 rounded-[7px] bg-forest-50 px-2.5 text-[10px] font-bold text-forest-700 hover:bg-forest-100">
                                            <x-icon name="pencil" class="h-3.5 w-3.5" />
                                            {{ __('Edit') }}
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>

            @if ($active)
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] xl:sticky xl:top-4 xl:self-start">
                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-forest-600">{{ __('Edit Halaman') }}</p>
                    <h2 class="mt-1 text-[15px] font-extrabold text-forest-950">{{ $active['label'] }}</h2>
                    <p class="mt-1 text-[11px] text-[#8C9B94]">{{ $active['path'] }}</p>

                    <form method="POST" action="{{ route('admin.seo.update') }}" class="mt-4 space-y-4">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="page" value="{{ $active['page'] }}">

                        <div>
                            <label for="meta-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Meta') }}</label>
                            <input id="meta-title" type="text" name="meta_title" maxlength="70" value="{{ old('meta_title', $active['meta_title']) }}" placeholder="{{ __('Maksimal 70 karakter') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('meta_title')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="meta-description" class="block text-[11px] font-bold text-[#21362D]">{{ __('Deskripsi Meta') }}</label>
                            <textarea id="meta-description" name="meta_description" rows="4" maxlength="200" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('meta_description', $active['meta_description']) }}</textarea>
                            @error('meta_description')<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="canonical-url" class="block text-[11px] font-bold text-[#21362D]">{{ __('Canonical URL') }}</label>
                            <input id="canonical-url" type="text" name="canonical_url" value="{{ old('canonical_url', $active['canonical_url']) }}" placeholder="{{ url($active['path']) }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>

                        <label class="flex items-start gap-3 rounded-[8px] border border-[#E1E8E3] bg-[#FAFCFB] p-3">
                            <input type="checkbox" name="robots_index" value="1" @checked($active['robots_index'] === '1') class="mt-0.5 h-4 w-4 rounded border-[#DDE7E1] text-forest-700 focus:ring-forest-500">
                            <span>
                                <span class="block text-[11px] font-bold text-[#21362D]">{{ __('Izinkan mesin pencari mengindeks halaman') }}</span>
                                <span class="mt-0.5 block text-[10px] text-[#8C9B94]">{{ __('Nonaktifkan untuk menambahkan noindex.') }}</span>
                            </span>
                        </label>

                        <button type="submit" class="inline-flex h-10 w-full items-center justify-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                            <x-icon name="check" class="h-4 w-4" />
                            {{ __('Simpan Pengaturan SEO') }}
                        </button>
                    </form>
                </section>
            @endif
        </div>
    </div>
@endsection
