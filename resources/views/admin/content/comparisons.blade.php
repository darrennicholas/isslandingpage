@extends('admin.layouts.app')

@section('title', 'Komparasi Produk')

@section('content')
    @php
        $publishedCount = collect($items)->where('status', 'published')->count();
        $draftCount = collect($items)->where('status', 'draft')->count();
    @endphp

    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Konten Landing Page / Produk / Komparasi Produk') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Pengaturan Komparasi Produk') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Atur produk yang dibandingkan di halaman Produk Kami. Maksimal 3 produk, tanpa tambah produk baru.') }}</p>
            </div>
        </div>

        <details class="group mt-5 overflow-hidden rounded-[11px] border border-[#DDE7E1] bg-white">
            <summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-3.5 marker:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-forest-500 sm:px-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] bg-forest-50 text-forest-700"><x-icon name="eye" class="h-4 w-4" /></span>
                <span class="min-w-0 flex-1">
                    <span class="block text-xs font-bold text-forest-800">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[11px] text-[#7B8A83]">{{ __('Pratinjau section komparasi di halaman Produk Kami') }}</span>
                </span>
                <x-icon name="chevron-down" class="h-4 w-4 text-forest-700 transition-transform group-open:rotate-180" />
            </summary>
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EEF3F0] px-4 py-3 sm:px-5">
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Produk Published tampil sebagai kolom komparasi. Produk Draft disembunyikan.') }}</p>
                <a href="{{ url('/produk') }}#product-comparison" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 items-center gap-2 rounded-[8px] border border-[#DDE7E1] px-3 text-[11px] font-bold text-forest-700 transition hover:bg-forest-50">
                    {{ __('Buka Komparasi') }}
                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </details>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ([
                ['label' => __('Total Kolom'), 'value' => count($items), 'icon' => 'layers'],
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

        <div class="mt-4 flex items-start gap-3 rounded-[10px] border border-[#CFE3F5] bg-[#F1F7FD] px-4 py-3">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-[8px] bg-white text-[#2B6C9E]"><x-icon name="info" class="h-4 w-4" /></span>
            <p class="text-[11px] leading-5 text-[#45607A]">{{ __('Komparasi dibatasi maksimal 3 produk. Tidak ada tombol tambah; gunakan edit untuk mengganti produk, atau hapus untuk mengurangi kolom.') }}</p>
        </div>

        <section class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="flex flex-col gap-1 border-b border-[#EEF3F0] px-4 py-3.5 sm:px-5">
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Produk Komparasi') }}</h2>
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Fitur dan spesifikasi mengikuti data produk di katalog. Nama, deskripsi, gambar, dan URL dapat diubah di sini.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[860px] text-left text-xs">
                    <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                        <tr>
                            <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Urutan') }}</th>
                            <th class="px-4 py-3">{{ __('Pratinjau') }}</th>
                            <th class="px-4 py-3">{{ __('Nama Produk') }}</th>
                            <th class="px-4 py-3">{{ __('Deskripsi') }}</th>
                            <th class="px-4 py-3">{{ __('Status') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Diperbarui') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3F0]">
                        @forelse ($items as $index => $comparison)
                            <tr>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('product.show', $comparison['slug']) }}" target="_blank" rel="noopener noreferrer" title="{{ __('Lihat detail :name', ['name' => $comparison['name']]) }}" aria-label="{{ __('Lihat detail :name', ['name' => $comparison['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30">
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a href="{{ route('admin.content.comparison.edit', ['item' => $comparison['id']]) }}" title="{{ __('Edit komparasi :name', ['name' => $comparison['name']]) }}" aria-label="{{ __('Edit komparasi :name', ['name' => $comparison['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.content.comparison.destroy', ['item' => $comparison['id']]) }}" onsubmit="return confirm('{{ __('Hapus :name dari komparasi?', ['name' => $comparison['name']]) }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="{{ __('Hapus komparasi :name', ['name' => $comparison['name']]) }}" aria-label="{{ __('Hapus komparasi :name', ['name' => $comparison['name']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-red-50 text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-2">
                                        <span class="grid h-8 min-w-8 place-items-center rounded-[7px] bg-[#F2F7F5] px-2 font-bold text-[#21362D]">{{ $index + 1 }}</span>
                                        <div class="flex flex-col">
                                            <form method="POST" action="{{ route('admin.content.comparison.move', ['item' => $comparison['id'], 'direction' => 'up']) }}">
                                                @csrf
                                                <button type="submit" @disabled($loop->first) title="{{ __('Naikkan urutan') }}" aria-label="{{ __('Naikkan urutan') }}" class="grid h-4 w-5 place-items-center text-[#7B8A83] transition hover:text-forest-700 disabled:cursor-not-allowed disabled:opacity-30">
                                                    <x-icon name="chevron-down" class="h-3 w-3 rotate-180" />
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('admin.content.comparison.move', ['item' => $comparison['id'], 'direction' => 'down']) }}">
                                                @csrf
                                                <button type="submit" @disabled($loop->last) title="{{ __('Turunkan urutan') }}" aria-label="{{ __('Turunkan urutan') }}" class="grid h-4 w-5 place-items-center text-[#7B8A83] transition hover:text-forest-700 disabled:cursor-not-allowed disabled:opacity-30">
                                                    <x-icon name="chevron-down" class="h-3 w-3" />
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if (! empty($comparison['image']))
                                        <img src="{{ asset($comparison['image']) }}" alt="{{ $comparison['name'] }}" class="h-12 w-16 rounded-[7px] border border-[#E1E8E3] object-contain">
                                    @else
                                        <span class="grid h-12 w-16 place-items-center rounded-[7px] bg-[#F5F8F6] text-[10px] text-[#8C9B94]">{{ __('Belum ada') }}</span>
                                    @endif
                                </td>
                                <td class="max-w-[240px] px-4 py-3.5">
                                    <p class="font-bold text-[#21362D]">{{ $comparison['name'] }}</p>
                                    <p class="mt-0.5 text-[10px] text-[#8C9B94]">{{ $comparison['slug'] }}</p>
                                </td>
                                <td class="max-w-[320px] px-4 py-3.5 text-[#5F7068]"><span class="line-clamp-2">{{ $comparison['description'] ?: '—' }}</span></td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ ($comparison['status'] ?? 'published') === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">{{ ($comparison['status'] ?? 'published') === 'published' ? __('Published') : __('Draft') }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-[#8C9B94] sm:px-5">{{ $record?->updated_at?->translatedFormat('d M Y, H:i') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-10 text-center text-xs text-[#7B8A83]">{{ __('Belum ada produk komparasi.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" class="mt-4">
            @csrf
            @method('PUT')

            <details class="group rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                <summary class="flex cursor-pointer list-none items-center gap-3 px-5 py-4 marker:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-forest-500">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] bg-forest-50 text-forest-700"><x-icon name="layers" class="h-4 w-4" /></span>
                    <span class="min-w-0 flex-1">
                        <span class="block text-xs font-bold text-forest-950">{{ __('Pengaturan Section Komparasi') }}</span>
                        <span class="mt-0.5 block text-[11px] text-[#7B8A83]">{{ __('Judul, deskripsi, dan catatan bawah section komparasi.') }}</span>
                    </span>
                    <x-icon name="chevron-down" class="h-4 w-4 text-[#8C9B94] transition-transform group-open:rotate-180" />
                </summary>
                <div class="border-t border-[#EEF3F0] px-5 py-5">
                    <div class="space-y-4">
                        <div>
                            <label for="field-title" class="block text-[11px] font-bold text-[#21362D]">{{ __('Judul Section') }} <span class="text-red-500">*</span></label>
                            <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $data['title'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.title')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="field-description" class="block text-[11px] font-bold text-[#21362D]">{{ __('Deskripsi Section') }}</label>
                            <textarea id="field-description" name="fields[description]" rows="3" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.description', $data['description'] ?? '') }}</textarea>
                        </div>
                        <div>
                            <label for="field-note" class="block text-[11px] font-bold text-[#21362D]">{{ __('Catatan Bawah') }}</label>
                            <textarea id="field-note" name="fields[note]" rows="2" class="mt-1.5 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 py-2.5 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.note', $data['note'] ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="mt-6">
                        <x-cms-status-actions
                            :status="$data['status'] ?? 'published'"
                            status-field="fields[status]"
                            :cancel-url="route('admin.dashboard')"
                            :preview-url="url('/produk').'#product-comparison'"
                        />
                    </div>
                </div>
            </details>
        </form>
    </div>
@endsection
