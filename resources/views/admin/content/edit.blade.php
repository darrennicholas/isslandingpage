@extends('admin.layouts.app')

@section('title', $config['label'])

@section('content')
    @php
        $isHeroSection = $section === 'home.hero';
        $heroSlides = $isHeroSection ? \App\Models\CmsSection::heroSlides($data) : [];
        $heroSlideCount = count($heroSlides);
        $publishedCount = collect($heroSlides)->where('status', 'published')->count();
        $draftCount = collect($heroSlides)->where('status', 'draft')->count();
        $fieldGroups = $isHeroSection
            ? [['id' => null, 'label' => __('Konten Utama'), 'description' => __('Teks dan tombol yang tampil di area utama beranda.'), 'fields' => collect($config['fields'])->reject(fn ($field) => str_starts_with($field['name'], 'slide_'))->reject(fn ($field) => $field['name'] === 'status')->values()]]
            : [['label' => null, 'description' => null, 'fields' => collect($config['fields'])->reject(fn ($field) => $field['name'] === 'status')->values()]];
        $hasStatusField = collect($config['fields'])->contains(fn ($field) => $field['name'] === 'status');
    @endphp

    <div class="mx-auto w-full max-w-[1200px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#7B8A83]">{{ $isHeroSection ? __('Pengaturan Konten / Beranda / Hero / Banner') : __('CMS / Konten Beranda / :section', ['section' => $config['label']]) }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ $config['label'] }}</h1>
                @unless ($isHeroSection)
                    <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
                @endunless
            </div>

            @if ($isHeroSection)
                <a href="{{ route('admin.content.slide.create', ['section' => $section]) }}" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                    <x-icon name="plus" class="h-4 w-4" />
                    {{ __('Tambah Data') }}
                </a>
            @else
                <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                    <x-icon name="arrow-up-right" class="h-3.5 w-3.5 text-forest-700" />
                    {{ __('Lihat Halaman') }}
                </a>
            @endif
        </div>

        @if ($isHeroSection)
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
                    <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Perubahan pada teks dan gambar akan digunakan di area hero beranda setelah disimpan.') }}</p>
                    <a href="{{ url('/#beranda') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-9 items-center gap-2 rounded-[8px] border border-[#DDE7E1] px-3 text-[11px] font-bold text-forest-700 transition hover:bg-forest-50">
                        {{ __('Buka Beranda') }}
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>
            </details>

            <div class="mt-4 grid gap-3 sm:grid-cols-3">
                @foreach ([
                    ['label' => __('Total Slide'), 'value' => $heroSlideCount, 'icon' => 'image'],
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
                    <h2 class="text-sm font-extrabold text-forest-950">{{ __('Daftar Slide Banner') }}</h2>
                    <p class="text-[11px] leading-5 text-[#7B8A83]">{{ __('Slide Published tampil di beranda. Slide Draft hanya tersimpan di CMS.') }}</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full min-w-[760px] text-left text-xs">
                        <thead class="bg-[#F8FAF9] text-[10px] font-bold uppercase tracking-[0.1em] text-[#7B8A83]">
                            <tr>
                                <th class="px-4 py-3 sm:px-5">{{ __('Aksi') }}</th>
                                <th class="px-4 py-3 sm:px-5">{{ __('Urutan') }}</th>
                                <th class="px-4 py-3">{{ __('Pratinjau gambar') }}</th>
                                <th class="px-4 py-3">{{ __('Alt text') }}</th>
                                <th class="px-4 py-3">{{ __('Posisi gambar') }}</th>
                                <th class="px-4 py-3 sm:px-5">{{ __('Status') }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#EEF3F0]">
                            @forelse ($heroSlides as $index => $slideItem)
                                <tr>
                                    <td class="px-4 py-3.5 sm:px-5">
                                        <div class="flex items-center gap-1.5">
                                            <a href="{{ route('admin.content.slide.edit', ['section' => $section, 'slide' => $slideItem['id']]) }}" title="{{ __('Edit slide :number', ['number' => $index + 1]) }}" aria-label="{{ __('Edit slide :number', ['number' => $index + 1]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-forest-50 text-forest-700 transition hover:bg-forest-100 focus:outline-none focus:ring-2 focus:ring-forest-500/30">
                                                <x-icon name="pencil" class="h-4 w-4" />
                                            </a>
                                            <form method="POST" action="{{ route('admin.content.slide.destroy', ['section' => $section, 'slide' => $slideItem['id']]) }}" onsubmit="return confirm('{{ __('Hapus slide :number dari beranda?', ['number' => $index + 1]) }}')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="{{ __('Hapus slide :number', ['number' => $index + 1]) }}" aria-label="{{ __('Hapus slide :number', ['number' => $index + 1]) }}" class="grid h-8 w-8 place-items-center rounded-[7px] bg-red-50 text-red-600 transition hover:bg-red-100 focus:outline-none focus:ring-2 focus:ring-red-500/30">
                                                    <x-icon name="trash" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3.5 font-bold text-[#21362D] sm:px-5">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3.5">
                                        @if (! empty($slideItem['image']))
                                            <img src="{{ asset($slideItem['image']) }}" alt="" class="h-14 w-24 rounded-[7px] border border-[#E1E8E3] object-cover">
                                        @else
                                            <span class="grid h-14 w-24 place-items-center rounded-[7px] bg-[#F5F8F6] text-[10px] text-[#8C9B94]">{{ __('Belum ada gambar') }}</span>
                                        @endif
                                    </td>
                                    <td class="max-w-[260px] truncate px-4 py-3.5 text-[#5F7068]">{{ $slideItem['alt'] ?: '—' }}</td>
                                    <td class="px-4 py-3.5 text-[#5F7068]">{{ $slideItem['position'] ?: 'center' }}</td>
                                    <td class="px-4 py-3.5 sm:px-5">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-bold {{ $slideItem['status'] === 'published' ? 'bg-forest-50 text-forest-700' : 'bg-[#F2F5F3] text-[#6B7F77]' }}">{{ $slideItem['status'] === 'published' ? __('Published') : __('Draft') }}</span>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="px-5 py-10 text-center text-xs text-[#7B8A83]">{{ __('Belum ada slide banner. Pilih Tambah Data untuk membuat slide pertama.') }}</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @endif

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

        @if (! $isHeroSection)
        <form id="content-form" method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_300px]">
            @csrf
            @method('PUT')

            <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                <div class="space-y-6">
                    @foreach ($fieldGroups as $group)
                        <section @if (! empty($group['id'])) id="{{ $group['id'] }}" @endif>
                            @if ($group['label'])
                                <div class="mb-4 border-b border-[#EEF3F0] pb-3">
                                    <h2 class="text-sm font-extrabold text-forest-950">{{ $group['label'] }}</h2>
                                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ $group['description'] }}</p>
                                </div>
                            @endif
                            <div class="grid gap-5 md:grid-cols-2">
                                @foreach ($group['fields'] as $field)
                                    @php
                                        $name = $field['name'];
                                        $type = $field['type'];
                                        $value = old("fields.{$name}", $data[$name] ?? '');
                                        $wide = in_array($type, ['textarea', 'image'], true);
                                    @endphp

                                    <div class="{{ $wide ? 'md:col-span-2' : '' }}">
                                        <label for="field-{{ $name }}" class="block text-[12px] font-bold text-[#21362D]">{{ $field['label'] }}</label>

                                        @if ($type === 'textarea')
                                            <textarea id="field-{{ $name }}" name="fields[{{ $name }}]" rows="4" class="mt-2 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 py-3 text-sm leading-6 text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">{{ $value }}</textarea>
                                        @elseif ($type === 'image')
                                            <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-center">
                                                <div class="h-28 w-full shrink-0 overflow-hidden rounded-[9px] border border-[#E1E8E3] bg-[#F5F8F6] sm:w-44">
                                                    @if (! empty($data[$name]))
                                                        <img src="{{ asset($data[$name]) }}" alt="" class="h-full w-full object-cover">
                                                    @endif
                                                </div>
                                                <div class="min-w-0 flex-1">
                                                    <input type="file" id="field-{{ $name }}" name="images[{{ $name }}]" accept="image/jpeg,image/png,image/webp" class="block w-full text-xs text-[#7B8A83] file:mr-3 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-3 file:py-2 file:text-[11px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                                    <p class="mt-2 text-[10px] leading-4 text-[#8C9B94]">{{ __('Kosongkan jika tidak ingin mengganti gambar. Format JPG, PNG, atau WebP. Maksimal 4 MB.') }}</p>
                                                </div>
                                            </div>
                                        @elseif ($type === 'select')
                                            <select id="field-{{ $name }}" name="fields[{{ $name }}]" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                                @foreach ($field['options'] ?? [] as $optionValue => $optionLabel)
                                                    <option value="{{ $optionValue }}" @selected((string) $value === (string) $optionValue)>{{ __($optionLabel) }}</option>
                                                @endforeach
                                            </select>
                                        @else
                                            <input type="text" id="field-{{ $name }}" name="fields[{{ $name }}]" value="{{ $value }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                        @endif

                                        @if (! empty($field['help']))
                                            <p class="mt-1.5 text-[10px] leading-4 text-[#8C9B94]">{{ $field['help'] }}</p>
                                        @endif

                                        @error("fields.{$name}")
                                            <p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>
                                        @enderror
                                        @error("images.{$name}")
                                            <p class="mt-1.5 text-[10px] font-semibold text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endforeach
                            </div>
                        </section>
                    @endforeach
                </div>

                <div class="mt-6">
                    @if ($hasStatusField)
                        <x-cms-status-actions
                            :status="$data['status'] ?? 'published'"
                            status-field="fields[status]"
                            :cancel-url="route('admin.dashboard')"
                            :preview-url="url('/')"
                        />
                    @else
                        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#EEF3F0] pt-5">
                            <a href="{{ route('admin.dashboard') }}" class="inline-flex h-10 items-center rounded-[8px] border border-[#DDE7E1] bg-white px-4 text-[11px] font-bold text-[#5F7068] transition hover:bg-[#F5F8F6]">
                                {{ __('Batal') }}
                            </a>
                            <button type="submit" class="inline-flex h-10 items-center gap-2 rounded-[8px] bg-forest-700 px-4 text-[11px] font-bold text-white transition hover:bg-forest-800">
                                <x-icon name="check" class="h-4 w-4" />
                                {{ __('Simpan Perubahan') }}
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            <aside class="space-y-4">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <span class="grid h-10 w-10 place-items-center rounded-[9px] bg-forest-50 text-forest-700">
                        <x-icon :name="$config['icon']" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-3 text-sm font-extrabold text-forest-950">{{ $config['label'] }}</h2>
                    <p class="mt-1.5 text-[11px] leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>

                    <dl class="mt-4 divide-y divide-[#EEF3F0] border-y border-[#EEF3F0] text-[11px]">
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-[#8C9B94]">{{ __('Terakhir diperbarui') }}</dt>
                            <dd class="text-right font-semibold text-[#21362D]">{{ $record?->updated_at?->translatedFormat('d M Y H:i') ?? __('Belum pernah') }}</dd>
                        </div>
                        <div class="flex items-start justify-between gap-3 py-2.5">
                            <dt class="text-[#8C9B94]">{{ __('Kunci section') }}</dt>
                            <dd class="text-right font-semibold text-[#21362D]"><code class="text-[10px]">{{ $section }}</code></dd>
                        </div>
                    </dl>

                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex items-center gap-2 text-[11px] font-bold text-forest-700 transition hover:text-forest-900">
                        {{ __('Lihat Halaman') }}
                        <x-icon name="arrow-up-right" class="h-3.5 w-3.5" />
                    </a>
                </div>

                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <h3 class="text-xs font-extrabold text-forest-950">{{ __('Tips') }}</h3>
                    <ul class="mt-2 space-y-2 text-[11px] leading-5 text-[#7B8A83]">
                        <li>{{ __('Perubahan langsung tampil di halaman publik setelah disimpan.') }}</li>
                        <li>{{ __('Gunakan URL internal seperti /produk, /berita, atau #kontak.') }}</li>
                        <li>{{ __('Gambar akan disimpan ke storage publik aplikasi.') }}</li>
                    </ul>
                </div>
            </aside>
        </form>
        @endif
    </div>
@endsection
