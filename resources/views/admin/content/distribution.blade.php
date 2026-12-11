@extends('admin.layouts.app')

@section('title', 'Jangkauan Kami')

@section('content')
    @php
        $points = $data['points'] ?? [];
    @endphp

    <div class="mx-auto w-full max-w-[1280px]" data-distribution-editor>
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">Konten Landing Page / Beranda / Jangkauan Kami</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">Jangkauan Kami</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>

            <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Preview Landing Page') }}
            </a>
        </div>

        @if (session('status'))
            <div class="mt-4 rounded-[10px] border border-forest-200 bg-forest-50 px-4 py-3 text-xs font-semibold text-forest-800" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mt-4 rounded-[10px] border border-red-200 bg-red-50 px-4 py-3 text-xs text-red-700" role="alert">
                <p class="font-bold">{{ __('Periksa kembali isian berikut:') }}</p>
                <ul class="mt-1 list-disc pl-4">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="mt-4 overflow-hidden rounded-[11px] border border-[#E1E8E3] bg-white shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
            <button type="button" data-info-toggle class="flex w-full items-center gap-3 px-4 py-3.5 text-left" aria-expanded="false">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-[8px] bg-forest-50 text-forest-700">
                    <x-icon name="eye" class="h-4 w-4" />
                </span>
                <span class="min-w-0">
                    <span class="block text-[12px] font-bold text-forest-950">{{ __('Lihat tampilan section di website') }}</span>
                    <span class="mt-0.5 block text-[10px] text-[#8C9B94]">{{ __('Pratinjau konten yang sudah terbit') }}</span>
                </span>
                <x-icon name="chevron-down" class="ml-auto h-4 w-4 shrink-0 text-[#8C9B94] transition-transform" data-info-chevron />
            </button>
            <div data-info-panel class="hidden border-t border-[#EEF3F0] px-4 py-3 text-[11px] leading-5 text-[#6B7F77]">
                <p>{{ __('Section Jangkauan Kami tampil pada bagian distribusi nasional di beranda.') }}</p>
                <a href="{{ url('/') }}#tentang" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 font-bold text-forest-700 hover:text-forest-900">
                    {{ __('Buka section jangkauan') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
            </div>
        </div>

        <form id="distribution-form" method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1.45fr)_minmax(0,1fr)]">
            @csrf
            @method('PUT')

            <section class="space-y-4">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Informasi Jangkauan') }}</h2>
                            <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur teks dan peta yang tampil pada section distribusi nasional.') }}</p>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center gap-3 border-b border-[#EEF3F0] pb-3">
                        <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1" role="tablist" aria-label="Bahasa konten">
                            <a href="{{ route('admin.content-language', 'id') }}" role="tab" aria-selected="{{ session('cms_content_locale', 'id') === 'id' ? 'true' : 'false' }}" class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'id' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}">Bahasa Indonesia <span class="{{ session('cms_content_locale', 'id') === 'id' ? 'text-green-200' : 'text-red-500' }}">*</span></a>
                            <a href="{{ route('admin.content-language', 'en') }}" role="tab" aria-selected="{{ session('cms_content_locale', 'id') === 'en' ? 'true' : 'false' }}" class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'en' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}">Bahasa Inggris</a>
                        </div>
                    </div>

                    <div class="mt-5 space-y-5">
                        <div>
                            <label for="field-eyebrow" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks kecil di atas judul') }}</label>
                            <input id="field-eyebrow" type="text" name="fields[eyebrow]" value="{{ old('fields.eyebrow', $data['eyebrow'] ?? '') }}" data-preview-target="eyebrow" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                            @error('fields.eyebrow')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="field-title-1" class="block text-[12px] font-bold text-[#21362D]">{{ __('Judul Bagian / Headline') }} <span class="text-red-500">*</span></label>
                                <input id="field-title-1" type="text" name="fields[title_line_1]" value="{{ old('fields.title_line_1', $data['title_line_1'] ?? '') }}" data-preview-target="title_line_1" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                @error('fields.title_line_1')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="field-title-2" class="block text-[12px] font-bold text-[#21362D]">{{ __('Subjudul') }}</label>
                                <input id="field-title-2" type="text" name="fields[title_line_2]" value="{{ old('fields.title_line_2', $data['title_line_2'] ?? '') }}" data-preview-target="title_line_2" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                @error('fields.title_line_2')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div>
                            <label for="field-paragraph" class="block text-[12px] font-bold text-[#21362D]">{{ __('Deskripsi Singkat') }}</label>
                            <textarea id="field-paragraph" name="fields[paragraph]" rows="4" data-preview-target="paragraph" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ old('fields.paragraph', $data['paragraph'] ?? '') }}</textarea>
                            @error('fields.paragraph')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Gambar Ilustrasi / Peta Jangkauan') }} <span class="text-red-500">*</span></h2>
                            <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Pilih gambar yang digunakan pada bagian jangkauan di halaman beranda.') }}</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                        <div class="flex flex-col gap-4 md:flex-row md:items-start">
                            <div class="aspect-[1876/861] w-full max-w-[240px] shrink-0 overflow-hidden rounded-[8px] border border-[#E1E8E3] bg-white p-1">
                                @if (! empty($data['map_image']))
                                    <img src="{{ asset($data['map_image']) }}" alt="{{ $data['map_alt'] ?? '' }}" class="h-full w-full object-contain" data-map-preview-image>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <input type="file" id="map-file" name="images[map_image]" accept="image/jpeg,image/png,image/webp" data-map-file class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Format JPG, PNG, atau WebP. Maksimal 4 MB. Kosongkan jika tidak ingin mengganti gambar.') }}</p>
                                @error('images.map_image')<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror

                                <div class="mt-3">
                                    <label for="field-map-alt" class="block text-[11px] font-bold text-[#4B5B54]">{{ __('Alt text peta') }}</label>
                                    <input id="field-map-alt" type="text" name="fields[map_alt]" value="{{ old('fields.map_alt', $data['map_alt'] ?? '') }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-xs text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Indikator & Angka Statistik Jangkauan') }}</h2>
                            <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Empat nilai utama yang tampil di samping peta jangkauan.') }}</p>
                        </div>
                        <span class="shrink-0 rounded-full bg-[#F4F7F5] px-2.5 py-1 text-[10px] font-semibold text-[#7B8A83]">{{ __('4 metrik') }}</span>
                    </div>

                    <div class="mt-4 grid gap-3 sm:grid-cols-2">
                        @foreach ([1, 2, 3, 4] as $index)
                            @php
                                $valueKey = "stat_{$index}_value";
                                $suffixKey = "stat_{$index}_suffix";
                                $labelKey = "stat_{$index}_label";
                            @endphp
                            <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4">
                                <div class="flex items-center justify-between">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Metrik') }} {{ $index }}</p>
                                    <span class="text-[9px] font-semibold text-[#B2BDB7]">#{{ $index }}</span>
                                </div>
                                <div class="mt-3 grid grid-cols-[1fr_90px] gap-2">
                                    <div>
                                        <label for="field-{{ $valueKey }}" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Nilai / Angka') }}</label>
                                        <input type="text" id="field-{{ $valueKey }}" name="fields[{{ $valueKey }}]" value="{{ old("fields.{$valueKey}", $data[$valueKey] ?? '') }}" data-preview-target="{{ $valueKey }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                    <div>
                                        <label for="field-{{ $suffixKey }}" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Akhiran') }}</label>
                                        <input type="text" id="field-{{ $suffixKey }}" name="fields[{{ $suffixKey }}]" value="{{ old("fields.{$suffixKey}", $data[$suffixKey] ?? '') }}" data-preview-target="{{ $suffixKey }}" placeholder="+" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <label for="field-{{ $labelKey }}" class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Label Keterangan') }}</label>
                                    <input type="text" id="field-{{ $labelKey }}" name="fields[{{ $labelKey }}]" value="{{ old("fields.{$labelKey}", $data[$labelKey] ?? '') }}" data-preview-target="{{ $labelKey }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                </div>
                                @error("fields.{$valueKey}")<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                @error("fields.{$labelKey}")<p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Titik Jangkauan') }}</h2>
                            <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur nama kota, jumlah lokasi, dan posisi titik pada peta.') }}</p>
                        </div>
                        <button type="button" data-add-point class="inline-flex h-9 shrink-0 items-center gap-1.5 rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-[10px] font-bold text-forest-700 transition hover:border-forest-300 hover:bg-forest-50">
                            <x-icon name="plus" class="h-3.5 w-3.5" />
                            {{ __('Tambah Titik') }}
                        </button>
                    </div>

                    <div class="mt-4 space-y-3" data-points>
                        @foreach ($points as $index => $point)
                            <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4" data-point-row data-point-index="{{ $index }}">
                                <div class="flex items-center justify-between">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Titik') }} {{ $index + 1 }}</p>
                                    <button type="button" data-remove-point class="text-[10px] font-bold text-red-500 transition hover:text-red-700">{{ __('Hapus') }}</button>
                                </div>

                                <div class="mt-3 grid gap-2 sm:grid-cols-2">
                                    <div>
                                        <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Nama Kota') }}</label>
                                        <input type="text" name="points[{{ $index }}][name]" value="{{ $point['name'] ?? '' }}" data-point-field="name" data-point-index="{{ $index }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Jumlah Lokasi') }}</label>
                                        <input type="number" name="points[{{ $index }}][count]" value="{{ $point['count'] ?? 0 }}" min="0" data-point-field="count" data-point-index="{{ $index }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Posisi Kiri (%)') }}</label>
                                        <input type="number" step="0.1" min="0" max="100" name="points[{{ $index }}][left]" value="{{ $point['left'] ?? 0 }}" data-point-field="left" data-point-index="{{ $index }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                    <div>
                                        <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Posisi Atas (%)') }}</label>
                                        <input type="number" step="0.1" min="0" max="100" name="points[{{ $index }}][top]" value="{{ $point['top'] ?? 0 }}" data-point-field="top" data-point-index="{{ $index }}" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    </div>
                                </div>

                                <label class="mt-3 inline-flex items-center gap-2 text-[10px] font-semibold text-[#5F7068]">
                                    <input type="checkbox" name="points[{{ $index }}][active]" value="1" data-point-active @checked(! empty($point['active'])) class="h-3.5 w-3.5 rounded border-[#C9D8D1] text-forest-700 focus:ring-forest-500/20">
                                    {{ __('Jadikan titik aktif') }}
                                </label>
                            </div>
                        @endforeach
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Posisi titik menggunakan persentase terhadap gambar peta. Titik baru akan tampil di pratinjau setelah disimpan.') }}</p>
                </div>

                <div class="mt-6">
                    <x-cms-status-actions
                        :status="$data['status'] ?? 'published'"
                        status-field="fields[status]"
                        :cancel-url="route('admin.dashboard')"
                        :preview-url="url('/')"
                    />
                </div>
            </section>

            <aside class="space-y-4">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Jangkauan') }}</h2>
                        <div class="flex items-center gap-1 rounded-[7px] border border-[#E1E8E3] bg-[#F8FAF9] p-1" aria-label="{{ __('Mode pratinjau') }}">
                            <button type="button" data-preview-mode="desktop" class="grid h-7 w-7 place-items-center rounded-[5px] bg-white text-forest-700 shadow-sm" aria-label="{{ __('Tampilan desktop') }}" aria-pressed="true">
                                <x-icon name="monitor" class="h-4 w-4" />
                            </button>
                            <button type="button" data-preview-mode="mobile" class="grid h-7 w-7 place-items-center rounded-[5px] text-[#8C9B94] transition hover:text-forest-700" aria-label="{{ __('Tampilan mobile') }}" aria-pressed="false">
                                <x-icon name="smartphone" class="h-4 w-4" />
                            </button>
                        </div>
                    </div>

                    <div class="mt-3 flex items-center justify-between gap-3 text-[10px]">
                        <span class="inline-flex items-center gap-1.5 font-semibold text-forest-600">
                            <span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>
                            {{ __('Live Sync') }}
                        </span>
                        <span class="text-[#9AA8A1]">{{ __('Beranda / Jangkauan') }}</span>
                    </div>

                    <div class="mt-4 rounded-[10px] border border-[#E1E8E3] bg-white p-4" data-preview-surface>
                        <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-forest-600" data-preview-output="eyebrow">{{ $data['eyebrow'] ?? '' }}</p>
                        <p class="mt-2 font-serif text-[17px] font-semibold leading-tight text-forest-950" data-preview-output="title_line_1">{{ $data['title_line_1'] ?? '' }}</p>
                        @if (! empty($data['title_line_2']))
                            <p class="font-serif text-[17px] font-semibold leading-tight text-forest-950" data-preview-output="title_line_2">{{ $data['title_line_2'] }}</p>
                        @else
                            <p class="hidden font-serif text-[17px] font-semibold leading-tight text-forest-950" data-preview-output="title_line_2"></p>
                        @endif
                        <p class="mt-3 text-[10px] leading-5 text-[#7B8A83]" data-preview-output="paragraph">{{ $data['paragraph'] ?? '' }}</p>

                        <div class="relative mt-4 h-[140px] w-full overflow-hidden rounded-[7px] border border-[#E1E8E3] bg-white" data-map-preview>
                            <img src="{{ asset($data['map_image']) }}" alt="" class="absolute inset-0 h-full w-full object-contain" data-map-preview-image>
                            <div data-preview-points class="absolute inset-0">
                                @foreach ($points as $index => $point)
                                    <button
                                        type="button"
                                        class="absolute h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-forest-500 shadow transition after:absolute after:-inset-2 after:rounded-full after:content-[''] hover:scale-125 focus:outline-none focus:ring-2 focus:ring-forest-700/40"
                                        style="left: {{ $point['left'] ?? 50 }}%; top: {{ $point['top'] ?? 50 }}%"
                                        data-preview-point="{{ $index }}"
                                        data-point-name="{{ $point['name'] ?? '' }}"
                                        data-point-count="{{ $point['count'] ?? 0 }}"
                                        title="{{ $point['name'] ?? '' }} · {{ $point['count'] ?? 0 }} {{ __('lokasi') }}"
                                        aria-label="{{ $point['name'] ?? '' }} · {{ $point['count'] ?? 0 }} {{ __('lokasi') }}"
                                        aria-pressed="false"
                                    ></button>
                                @endforeach
                            </div>
                        </div>
                        <p class="mt-2 text-center text-[9px] text-[#8C9B94]">{{ __('Peta jangkauan layanan') }} · <span data-preview-city-count>{{ count($points) }}</span> {{ __('kota') }}</p>

                        <div class="mt-2 flex items-center justify-between gap-3 rounded-[7px] border border-[#E1E8E3] bg-[#F8FAF9] px-3 py-2" aria-live="polite">
                            <span class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#8C9B94]">{{ __('Titik dipilih') }}</span>
                            <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-950">
                                <span data-preview-point-name>—</span>
                                <span class="text-[#8C9B94]">·</span>
                                <span data-preview-point-count>0</span>
                                <span class="font-medium text-[#8C9B94]">{{ __('lokasi') }}</span>
                            </span>
                        </div>

                        <div class="mt-4 grid grid-cols-2 gap-px overflow-hidden rounded-[7px] bg-[#DCE3E4]" data-preview-grid>
                            @foreach ([1, 2, 3, 4] as $index)
                                @php
                                    $valueKey = "stat_{$index}_value";
                                    $suffixKey = "stat_{$index}_suffix";
                                    $labelKey = "stat_{$index}_label";
                                @endphp
                                <div class="bg-white px-2 py-3 text-center">
                                    <p class="font-serif text-[18px] leading-none text-[#0A5A70]"><span data-preview-output="{{ $valueKey }}">{{ $data[$valueKey] ?? '' }}</span><span data-preview-output="{{ $suffixKey }}">{{ $data[$suffixKey] ?? '' }}</span></p>
                                    <p class="mt-1.5 text-[9px] leading-4 text-[#5B6B70]" data-preview-output="{{ $labelKey }}">{{ $data[$labelKey] ?? '' }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti komponen Jangkauan Kami di beranda. Perubahan titik baru tampil setelah disimpan.') }}</p>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Riwayat Konten') }}</h3>
                    <dl class="mt-3 divide-y divide-[#EEF3F0] border-y border-[#EEF3F0] text-[11px]">
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <dt class="text-[#8C9B94]">{{ __('Status') }}</dt>
                            <dd class="font-semibold text-forest-700">{{ __('Published') }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <dt class="text-[#8C9B94]">{{ __('Pembaruan terakhir') }}</dt>
                            <dd class="text-right font-semibold text-[#21362D]">{{ $record?->updated_at?->translatedFormat('d M Y, H:i') ?? __('Belum pernah') }}</dd>
                        </div>
                    </dl>
                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Perubahan langsung tampil di landing page setelah disimpan.') }}</p>
                </div>
            </aside>
        </form>
    </div>

    <template id="point-row-template">
        <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-4" data-point-row data-point-index="__INDEX__">
            <div class="flex items-center justify-between">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#5F7068]">{{ __('Titik Baru') }}</p>
                <button type="button" data-remove-point class="text-[10px] font-bold text-red-500 transition hover:text-red-700">{{ __('Hapus') }}</button>
            </div>

            <div class="mt-3 grid gap-2 sm:grid-cols-2">
                <div>
                    <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Nama Kota') }}</label>
                    <input type="text" name="points[__INDEX__][name]" value="" data-point-field="name" data-point-index="__INDEX__" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Jumlah Lokasi') }}</label>
                    <input type="number" name="points[__INDEX__][count]" value="0" min="0" data-point-field="count" data-point-index="__INDEX__" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Posisi Kiri (%)') }}</label>
                    <input type="number" step="0.1" min="0" max="100" name="points[__INDEX__][left]" value="50" data-point-field="left" data-point-index="__INDEX__" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-[#4B5B54]">{{ __('Posisi Atas (%)') }}</label>
                    <input type="number" step="0.1" min="0" max="100" name="points[__INDEX__][top]" value="50" data-point-field="top" data-point-index="__INDEX__" class="mt-1.5 h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                </div>
            </div>

            <label class="mt-3 inline-flex items-center gap-2 text-[10px] font-semibold text-[#5F7068]">
                <input type="checkbox" name="points[__INDEX__][active]" value="1" data-point-active class="h-3.5 w-3.5 rounded border-[#C9D8D1] text-forest-700 focus:ring-forest-500/20">
                {{ __('Jadikan titik aktif') }}
            </label>
        </div>
    </template>

    <script>
        const infoToggle = document.querySelector('[data-info-toggle]');
        const infoPanel = document.querySelector('[data-info-panel]');
        const infoChevron = document.querySelector('[data-info-chevron]');

        infoToggle?.addEventListener('click', () => {
            const open = infoPanel?.classList.contains('hidden');
            infoPanel?.classList.toggle('hidden', !open);
            infoChevron?.classList.toggle('rotate-180', open);
            infoToggle.setAttribute('aria-expanded', String(open));
        });

        document.querySelectorAll('[data-preview-target]').forEach((input) => {
            input.addEventListener('input', () => {
                const key = input.dataset.previewTarget;
                document.querySelectorAll(`[data-preview-output="${key}"]`).forEach((output) => {
                    output.textContent = input.value;
                });
            });
        });

        document.querySelector('[data-map-file]')?.addEventListener('change', (event) => {
            const file = event.target.files?.[0];
            if (!file) return;
            const previewUrl = URL.createObjectURL(file);
            document.querySelectorAll('[data-map-preview-image]').forEach((image) => {
                image.src = previewUrl;
            });
        });

        const pointsContainer = document.querySelector('[data-points]');
        const pointTemplate = document.getElementById('point-row-template');
        const previewPoints = document.querySelector('[data-preview-points]');
        const previewCityCounts = [...document.querySelectorAll('[data-preview-city-count]')];
        const pointNameOutput = document.querySelector('[data-preview-point-name]');
        const pointCountOutput = document.querySelector('[data-preview-point-count]');
        let pointIndex = {{ count($points) }};
        let selectedPointIndex = null;

        const updatePointCount = () => {
            const count = pointsContainer?.querySelectorAll('[data-point-row]').length ?? 0;
            previewCityCounts.forEach((item) => { item.textContent = count; });
        };

        const pointInput = (index, field) => pointsContainer?.querySelector(`[data-point-field="${field}"][data-point-index="${index}"]`);

        const getPointData = (index) => {
            const dot = document.querySelector(`[data-preview-point="${index}"]`);
            const name = pointInput(index, 'name')?.value ?? dot?.dataset.pointName ?? '';
            const count = pointInput(index, 'count')?.value ?? dot?.dataset.pointCount ?? '0';

            return {
                name: name.trim() || 'Tanpa nama',
                count: count || '0',
            };
        };

        const updateSelectedPointInfo = () => {
            if (!pointNameOutput || !pointCountOutput) return;

            if (selectedPointIndex === null) {
                pointNameOutput.textContent = '—';
                pointCountOutput.textContent = '0';
                return;
            }

            const data = getPointData(selectedPointIndex);
            pointNameOutput.textContent = data.name;
            pointCountOutput.textContent = data.count;
        };

        const selectPreviewPoint = (index) => {
            selectedPointIndex = index === null || index === undefined ? null : Number(index);

            document.querySelectorAll('[data-preview-point]').forEach((dot) => {
                const active = selectedPointIndex !== null && Number(dot.dataset.previewPoint) === selectedPointIndex;
                dot.setAttribute('aria-pressed', String(active));
                dot.classList.toggle('bg-forest-700', active);
                dot.classList.toggle('scale-125', active);
                dot.classList.toggle('ring-2', active);
                dot.classList.toggle('ring-forest-200', active);
                dot.classList.toggle('bg-forest-500', !active);
            });

            updateSelectedPointInfo();
        };

        const syncPointMeta = (input) => {
            const index = input.dataset.pointIndex;
            const dot = document.querySelector(`[data-preview-point="${index}"]`);
            if (!dot) return;

            const data = getPointData(index);
            dot.dataset.pointName = data.name;
            dot.dataset.pointCount = data.count;
            dot.title = `${data.name} · ${data.count} lokasi`;
            dot.setAttribute('aria-label', `${data.name} · ${data.count} lokasi`);

            if (selectedPointIndex === Number(index)) updateSelectedPointInfo();
        };

        const bindPointPosition = (input) => {
            const index = input.dataset.pointIndex;
            const dot = document.querySelector(`[data-preview-point="${index}"]`);
            if (!dot) return;
            if (input.dataset.pointField === 'left') dot.style.left = `${input.value}%`;
            if (input.dataset.pointField === 'top') dot.style.top = `${input.value}%`;
        };

        document.querySelectorAll('[data-point-field]').forEach((input) => {
            input.addEventListener('input', () => {
                bindPointPosition(input);
                syncPointMeta(input);
            });
        });

        previewPoints?.addEventListener('click', (event) => {
            const dot = event.target.closest('[data-preview-point]');
            if (dot) selectPreviewPoint(dot.dataset.previewPoint);
        });

        document.querySelector('[data-add-point]')?.addEventListener('click', () => {
            if (!pointsContainer || !pointTemplate) return;
            const index = pointIndex++;
            pointsContainer.insertAdjacentHTML('beforeend', pointTemplate.innerHTML.replaceAll('__INDEX__', String(index)));
            previewPoints?.insertAdjacentHTML('beforeend', `<button type="button" class="absolute h-3 w-3 -translate-x-1/2 -translate-y-1/2 rounded-full border-2 border-white bg-forest-500 shadow transition after:absolute after:-inset-2 after:rounded-full after:content-[''] hover:scale-125 focus:outline-none focus:ring-2 focus:ring-forest-700/40" style="left: 50%; top: 50%" data-preview-point="${index}" data-point-name="" data-point-count="0" title="Titik baru · 0 lokasi" aria-label="Titik baru · 0 lokasi" aria-pressed="false"></button>`);
            updatePointCount();
            selectPreviewPoint(index);
        });

        pointsContainer?.addEventListener('input', (event) => {
            const input = event.target;
            if (!input.matches('[data-point-field]')) return;
            bindPointPosition(input);
            syncPointMeta(input);
        });

        pointsContainer?.addEventListener('change', (event) => {
            if (!event.target.matches('[data-point-active]') || !event.target.checked) return;
            pointsContainer.querySelectorAll('[data-point-active]').forEach((checkbox) => {
                if (checkbox !== event.target) checkbox.checked = false;
            });
        });

        pointsContainer?.addEventListener('click', (event) => {
            const remove = event.target.closest('[data-remove-point]');
            if (!remove) return;
            const row = remove.closest('[data-point-row]');
            const index = row?.dataset.pointIndex;
            row?.remove();
            if (index !== undefined) document.querySelector(`[data-preview-point="${index}"]`)?.remove();
            updatePointCount();

            if (selectedPointIndex === Number(index)) {
                selectedPointIndex = null;
                const firstDot = previewPoints?.querySelector('[data-preview-point]');
                if (firstDot) {
                    selectPreviewPoint(firstDot.dataset.previewPoint);
                } else {
                    updateSelectedPointInfo();
                }
            }
        });

        const initialPointIndex = pointsContainer?.querySelector('[data-point-active]:checked')?.dataset.pointIndex
            ?? previewPoints?.querySelector('[data-preview-point]')?.dataset.previewPoint
            ?? null;
        selectPreviewPoint(initialPointIndex);

        const previewSurface = document.querySelector('[data-preview-surface]');
        const previewGrid = document.querySelector('[data-preview-grid]');
        const previewButtons = [...document.querySelectorAll('[data-preview-mode]')];

        const setPreviewMode = (mode) => {
            if (!previewSurface || !previewGrid) return;

            previewSurface.classList.toggle('mx-auto', mode === 'mobile');
            previewSurface.classList.toggle('max-w-[320px]', mode === 'mobile');
            previewGrid.classList.toggle('grid-cols-4', mode === 'desktop');
            previewGrid.classList.toggle('grid-cols-2', mode === 'mobile');

            previewButtons.forEach((button) => {
                const active = button.dataset.previewMode === mode;
                button.classList.toggle('bg-white', active);
                button.classList.toggle('text-forest-700', active);
                button.classList.toggle('shadow-sm', active);
                button.classList.toggle('text-[#8C9B94]', !active);
                button.setAttribute('aria-pressed', String(active));
            });
        };

        previewButtons.forEach((button) => {
            button.addEventListener('click', () => setPreviewMode(button.dataset.previewMode));
        });

        setPreviewMode('desktop');
    </script>
@endsection
