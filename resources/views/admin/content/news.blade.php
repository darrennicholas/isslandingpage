@extends('admin.layouts.app')

@section('title', 'Berita Terbaru')

@section('content')
    @php
        $newsItems = \App\Models\CmsSection::newsItems($data);
        $publishedCount = collect($newsItems)->where('status', 'published')->count();
        $draftCount = collect($newsItems)->where('status', 'draft')->count();
        $sectionStatus = $data['status'] ?? 'published';
    @endphp

    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ __('Pengaturan Konten / Beranda / Berita Terbaru') }}</p>
                <div class="mt-1 flex flex-wrap items-center gap-2">
                    <h1 class="text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Berita Terbaru') }}</h1>
                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $sectionStatus === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">
                        {{ $sectionStatus === 'published' ? __('Published') : __('Draft') }}
                    </span>
                </div>
            </div>

            <a href="{{ route('admin.content.news.create') }}" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                <x-icon name="plus" class="h-4 w-4" />
                {{ __('Tambah Data') }}
            </a>
        </div>

        <details class="group mt-5 overflow-hidden rounded-[11px] border border-[#DDE7E1] bg-white">
            <summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-3.5 marker:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-forest-500 sm:px-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] bg-forest-50 text-forest-700"><x-icon name="eye" class="h-4 w-4" /></span>
                <span class="min-w-0 flex-1">
                    <span class="block text-xs font-bold text-forest-800">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[11px] text-[#7B8A83]">{{ __('Pratinjau beranda dengan konten yang sudah tersimpan') }}</span>
                </span>
                <x-icon name="chevron-down" class="h-4 w-4 text-forest-700 transition-transform group-open:rotate-180" />
            </summary>
            <div class="flex flex-wrap items-center justify-between gap-3 border-t border-[#EEF3F0] px-4 py-3 sm:px-5">
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Berita Published tampil di beranda. Berita Draft hanya tersimpan di CMS.') }}</p>
                <a href="{{ url('/#berita') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 items-center gap-2 rounded-[8px] border border-[#DDE7E1] px-3 text-[11px] font-bold text-forest-700 transition hover:bg-forest-50">
                    {{ __('Buka Beranda') }}
                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                </a>
            </div>
        </details>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            @foreach ([
                ['label' => __('Total Berita'), 'value' => count($newsItems), 'icon' => 'newspaper'],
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
                <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Berita') }}</h2>
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Berita Published tampil di beranda. Berita Draft hanya tersimpan di CMS.') }}</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[880px] text-left text-xs">
                    <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                        <tr>
                            <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Urutan') }}</th>
                            <th class="px-4 py-3">{{ __('Pratinjau Gambar') }}</th>
                            <th class="px-4 py-3">{{ __('Judul') }}</th>
                            <th class="px-4 py-3">{{ __('Kategori / Tag') }}</th>
                            <th class="px-4 py-3">{{ __('Tanggal') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3F0]">
                        @forelse ($newsItems as $index => $newsItem)
                            <tr>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('admin.content.news.edit', ['item' => $newsItem['id']]) }}" title="{{ __('Edit berita :title', ['title' => $newsItem['title']]) }}" aria-label="{{ __('Edit berita :title', ['title' => $newsItem['title']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30">
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        <form method="POST" action="{{ route('admin.content.news.destroy', ['item' => $newsItem['id']]) }}" onsubmit="return confirm('{{ __('Hapus berita ini dari beranda?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="{{ __('Hapus berita', ['title' => $newsItem['title']]) }}" aria-label="{{ __('Hapus berita', ['title' => $newsItem['title']]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-red-50 text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-[#21362D] sm:px-5">{{ $index + 1 }}</td>
                                <td class="px-4 py-3.5">
                                    @if (! empty($newsItem['image']))
                                        <img src="{{ asset($newsItem['image']) }}" alt="" class="h-14 w-24 rounded-[7px] border border-[#E1E8E3] object-cover">
                                    @else
                                        <span class="grid h-14 w-24 place-items-center rounded-[7px] bg-[#F5F8F6] text-[#8C9B94]">
                                            <x-icon name="newspaper" class="h-5 w-5" />
                                        </span>
                                    @endif
                                </td>
                                <td class="max-w-[280px] px-4 py-3.5 font-bold text-[#21362D]"><span class="line-clamp-2">{{ $newsItem['title'] ?? '—' }}</span></td>
                                <td class="px-4 py-3.5 text-[#5F7068]">
                                    <span class="inline-flex rounded-full bg-[#F4F7F5] px-2.5 py-1 text-[10px] font-semibold text-[#5F7068]">{{ $newsItem['tag'] ?: ($newsItem['category'] ?? '—') }}</span>
                                </td>
                                <td class="px-4 py-3.5 text-[#5F7068]">{{ $newsItem['date'] ?: '—' }}</td>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ ($newsItem['status'] ?? 'published') === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">{{ ($newsItem['status'] ?? 'published') === 'published' ? __('Published') : __('Draft') }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-5 py-10 text-center text-xs text-[#7B8A83]">{{ __('Belum ada berita. Pilih Tambah Data untuk membuat berita pertama.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" class="mt-4">
            @csrf
            @method('PUT')
            <x-cms-status-actions :status="$sectionStatus" status-field="fields[status]" :cancel-url="route('admin.dashboard')" :preview-url="url('/')" />
        </form>
    </div>
@endsection
