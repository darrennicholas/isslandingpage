@extends('admin.layouts.app')

@section('title', 'Visi & Misi')

@section('content')
    @php
        $visionStatus = $vision['status'] ?? 'published';
        $publishedMissions = collect($missionItems)->where('status', 'published')->count();
        $draftMissions = count($missionItems) - $publishedMissions;
    @endphp

    <div class="mx-auto w-full max-w-[1100px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Tentang / Visi & Misi</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Visi & Misi Perusahaan</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ __('Atur pernyataan visi dan butir misi perusahaan yang tampil di halaman Tentang Kami.') }}</p>
            </div>

            <a href="{{ url('/tentang-kami') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="eye" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Pratinjau Halaman') }}
            </a>
        </div>

        <details class="group mt-4 overflow-hidden rounded-[11px] border border-[#DDE7E1] bg-white">
            <summary class="flex cursor-pointer list-none items-center gap-3 px-4 py-3.5 marker:hidden focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-forest-500 sm:px-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[9px] bg-forest-50 text-forest-700"><x-icon name="eye" class="h-4 w-4" /></span>
                <span class="min-w-0 flex-1">
                    <span class="block text-xs font-bold text-forest-800">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[11px] text-[#7B8A83]">{{ __('Pratinjau visi dan misi yang sudah terbit') }}</span>
                </span>
                <x-icon name="chevron-down" class="h-4 w-4 text-forest-700 transition-transform group-open:rotate-180" />
            </summary>
            <div class="border-t border-[#EEF3F0] px-4 py-3 sm:px-5">
                <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Section Visi dan Misi tampil di halaman Tentang Kami. Konten berstatus Draft hanya tersimpan di CMS.') }}</p>
                <a href="{{ url('/tentang-kami') }}#vision-title" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 text-[11px] font-bold text-forest-700 hover:text-forest-900">{{ __('Buka halaman Tentang Kami') }} <x-icon name="arrow-up-right" class="h-3 w-3" /></a>
            </div>
        </details>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">{{ session('status') }}</div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <div class="mt-4 grid gap-3 sm:grid-cols-3">
            <div class="flex min-h-[82px] items-start justify-between gap-3 rounded-[11px] border border-[#E1E8E3] bg-white p-4">
                <div>
                    <p class="text-[11px] font-semibold text-[#5F7068]">{{ __('Total Poin Misi') }}</p>
                    <p class="mt-1 text-xl font-extrabold leading-tight text-forest-950">{{ count($missionItems) }}</p>
                </div>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-forest-50 text-forest-700"><x-icon name="flag" class="h-4 w-4" /></span>
            </div>
            <div class="flex min-h-[82px] items-start justify-between gap-3 rounded-[11px] border border-[#E1E8E3] bg-white p-4">
                <div>
                    <p class="text-[11px] font-semibold text-[#5F7068]">{{ __('Published') }}</p>
                    <p class="mt-1 text-xl font-extrabold leading-tight text-forest-950">{{ $publishedMissions }}</p>
                </div>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-forest-50 text-forest-700"><x-icon name="check" class="h-4 w-4" /></span>
            </div>
            <div class="flex min-h-[82px] items-start justify-between gap-3 rounded-[11px] border border-[#E1E8E3] bg-white p-4">
                <div>
                    <p class="text-[11px] font-semibold text-[#5F7068]">{{ __('Draft') }}</p>
                    <p class="mt-1 text-xl font-extrabold leading-tight text-forest-950">{{ $draftMissions }}</p>
                </div>
                <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-[#FFF7E6] text-[#B7791F]"><x-icon name="clock" class="h-4 w-4" /></span>
            </div>
        </div>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $visionSection]) }}" class="mt-4">
            @csrf
            @method('PUT')

            <section class="overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                <div class="flex flex-col gap-2 border-b border-[#EEF3F0] px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Visi Perusahaan') }}</h2>
                        <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ $visionConfig['description'] }}</p>
                    </div>
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-full px-2.5 py-1 text-[10px] font-bold {{ $visionStatus === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#FFF7E6] text-[#B7791F]' }}">
                        <span class="h-1.5 w-1.5 rounded-full {{ $visionStatus === 'published' ? 'bg-forest-500' : 'bg-[#B7791F]' }}"></span>
                        {{ $visionStatus === 'published' ? __('Published') : __('Draft') }}
                    </span>
                </div>

                <div class="space-y-5 px-5 py-5 sm:px-6">
                    <div>
                        <label for="field-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks kecil di atas visi') }}</label>
                        <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $vision['eyebrow'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Pernyataan Visi') }}</label>
                        <input id="field-title" type="text" name="fields[title]" value="{{ old('fields.title', $vision['title'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div>
                        <label for="field-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Pernyataan Visi') }} <span class="text-red-500">*</span></label>
                        <textarea id="field-text" name="fields[text]" rows="6" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.text', $vision['text'] ?? '') }}</textarea>
                        @error('fields.text')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div class="px-5 pb-5 sm:px-6">
                    <x-cms-status-actions
                        :status="$visionStatus"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/tentang-kami')"
                    />
                </div>
            </section>
        </form>

        <form method="POST" action="{{ route('admin.content.update', ['section' => $missionSection]) }}" class="mt-4">
            @csrf
            @method('PUT')

            <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Pengaturan Section Misi') }}</h2>
                        <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ $missionConfig['description'] }}</p>
                    </div>
                </div>

                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="mission-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks kecil di atas misi') }}</label>
                        <input id="mission-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $mission['eyebrow'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                    <div>
                        <label for="mission-title" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul section misi') }}</label>
                        <input id="mission-title" type="text" name="fields[title]" value="{{ old('fields.title', $mission['title'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$mission['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/tentang-kami')"
                    />
                </div>
            </section>
        </form>

        <section class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white">
            <div class="flex flex-col gap-3 border-b border-[#EEF3F0] px-4 py-3.5 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div class="flex flex-col gap-1">
                    <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Butir Misi') }}</h2>
                    <p class="text-[11px] leading-5 text-[#7B8A83]">{{ $missionConfig['description'] }}</p>
                </div>
                <a href="{{ route('admin.content.mission.create') }}" class="inline-flex h-10 w-fit shrink-0 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('Tambah Poin Misi') }}
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[820px] text-left text-xs">
                    <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                        <tr>
                            <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Urutan') }}</th>
                            <th class="px-4 py-3">{{ __('Ikon') }}</th>
                            <th class="px-4 py-3">{{ __('Isi Butir Misi') }}</th>
                            <th class="px-4 py-3">{{ __('Status') }}</th>
                            <th class="px-4 py-3 sm:px-5">{{ __('Terakhir Diperbarui') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EEF3F0]">
                        @forelse ($missionItems as $index => $missionItem)
                            @php $itemStatus = $missionItem['status'] ?? 'published'; @endphp
                            <tr>
                                <td class="px-4 py-3.5 sm:px-5">
                                    <div class="flex items-center gap-1.5">
                                        <a href="{{ route('admin.content.mission.edit', ['item' => $missionItem['id']]) }}" title="{{ __('Edit butir misi') }}" aria-label="{{ __('Edit butir misi') }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30"><x-icon name="pencil" class="h-4 w-4" /></a>
                                        <form method="POST" action="{{ route('admin.content.mission.destroy', ['item' => $missionItem['id']]) }}" onsubmit="return confirm('{{ __('Hapus butir misi ini?') }}')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" title="{{ __('Hapus butir misi') }}" aria-label="{{ __('Hapus butir misi') }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-red-50 text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30"><x-icon name="trash" class="h-4 w-4" /></button>
                                        </form>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5 font-bold text-[#21362D] sm:px-5">{{ $index + 1 }}</td>
                                <td class="px-4 py-3.5">
                                    <span class="grid h-10 w-10 place-items-center overflow-hidden rounded-[8px] bg-[#E6F7FA] text-[#0A7B8C]">
                                        @if (! empty($missionItem['image']))
                                            <img src="{{ asset($missionItem['image']) }}" alt="{{ $missionItem['text'] ?? '' }}" class="h-full w-full object-cover">
                                        @else
                                            <x-icon :name="$missionItem['icon'] ?? 'lightbulb'" class="h-5 w-5" />
                                        @endif
                                    </span>
                                </td>
                                <td class="max-w-[420px] px-4 py-3.5 text-[#5F7068]"><span class="line-clamp-2">{{ $missionItem['text'] ?? '—' }}</span></td>
                                <td class="px-4 py-3.5">
                                    <span class="inline-flex items-center gap-1.5 rounded-full px-2 py-0.5 text-[10px] font-bold {{ $itemStatus === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#FFF7E6] text-[#B7791F]' }}">
                                        <span class="h-1.5 w-1.5 rounded-full {{ $itemStatus === 'published' ? 'bg-forest-500' : 'bg-[#B7791F]' }}"></span>
                                        {{ $itemStatus === 'published' ? __('Published') : __('Draft') }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5 text-[#8C9B94] sm:px-5">{{ $missionRecord?->updated_at?->translatedFormat('d M Y, H:i') ?? '—' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="px-5 py-10 text-center text-xs text-[#7B8A83]">{{ __('Belum ada butir misi. Pilih Tambah Poin Misi untuk membuat butir pertama.') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
