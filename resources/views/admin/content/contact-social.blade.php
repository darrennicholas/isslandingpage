@extends('admin.layouts.app')

@section('title', 'Sosial Media & Footer')

@section('content')
    @php
        $contactInfo = \App\Models\CmsSection::content('contact.info');
        $globalContact = \App\Models\CmsSection::content('home.cta');
        $previewLatitude = trim((string) ($data['map_latitude'] ?? ''));
        $previewLongitude = trim((string) ($data['map_longitude'] ?? ''));
        $previewMapQuery = ($previewLatitude !== '' && $previewLongitude !== '')
            ? $previewLatitude.','.$previewLongitude
            : ($contactInfo['address'] ?? 'Green Sedayu Biz Park Jakarta');
        $previewMapSrc = 'https://maps.google.com/maps?q='.urlencode($previewMapQuery).'&z=16&output=embed';
    @endphp

    <div class="mx-auto w-full max-w-[1240px]">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __('Konten Landing Page / Kontak & Footer / Sosial Media & Footer') }}</p>
                <h1 class="mt-1 text-[26px] font-extrabold tracking-[-0.03em] text-forest-950 sm:text-[30px]">{{ __('Sosial Media & Footer') }}</h1>
                <p class="mt-1.5 text-xs leading-5 text-[#7B8A83]">{{ $config['description'] }}</p>
            </div>
            <a href="{{ route('contact') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 shrink-0 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-[11px] font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                <x-icon name="eye" class="h-3.5 w-3.5 text-forest-700" />
                {{ __('Pratinjau Footer') }}
            </a>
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

        <form method="POST" action="{{ route('admin.content.update', ['section' => $section]) }}" enctype="multipart/form-data" class="mt-4 grid gap-4 lg:grid-cols-[minmax(0,1fr)_460px]">
            @csrf
            @method('PUT')

            <div class="min-w-0 space-y-4">
                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Brand & Sosial Media') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Tagline, teks grup, dan tautan sosial media di kolom kiri footer.') }}</p>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="field-tagline" class="block text-[12px] font-bold text-[#21362D]">{{ __('Tagline Footer') }}</label>
                            <input id="field-tagline" type="text" name="fields[tagline]" value="{{ old('fields.tagline', $data['tagline'] ?? '') }}" data-preview-source="tagline" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="field-member-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Anggota Grup') }}</label>
                            <input id="field-member-text" type="text" name="fields[member_text]" value="{{ old('fields.member_text', $data['member_text'] ?? '') }}" data-preview-source="member_text" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>

                        <div class="sm:col-span-2 grid gap-3 sm:grid-cols-2">
                            @foreach ([
                                ['key' => 'iss_logo', 'alt' => 'iss_logo_alt', 'label' => __('Logo ISS'), 'fallback' => 'images/iss-mark-footer.png'],
                                ['key' => 'group_logo', 'alt' => 'group_logo_alt', 'label' => __('Logo Interskala Group'), 'fallback' => 'images/interskala-group-footer.png'],
                            ] as $logo)
                                <div class="rounded-[9px] border border-[#E1E8E3] bg-[#FAFCFB] p-3">
                                    <p class="text-[11px] font-bold text-[#21362D]">{{ $logo['label'] }}</p>
                                    <span class="mt-2 flex h-14 items-center justify-start overflow-hidden rounded-[7px] border border-[#E1E8E3] bg-white px-3" style="height: 3.5rem; overflow: hidden;">
                                        <img src="{{ asset($data[$logo['key']] ?? $logo['fallback']) }}" alt="{{ $data[$logo['alt']] ?? '' }}" class="max-h-full w-auto object-contain" style="max-height: 100%; width: auto; object-fit: contain;" data-contact-logo-preview="{{ $logo['key'] }}">
                                    </span>
                                    <input type="file" name="images[{{ $logo['key'] }}]" accept="image/jpeg,image/png,image/webp" data-contact-logo-input="{{ $logo['key'] }}" class="mt-2 block w-full text-xs text-[#7B8A83] file:mr-2 file:rounded-[7px] file:border-0 file:bg-forest-50 file:px-2.5 file:py-1.5 file:text-[10px] file:font-bold file:text-forest-700 hover:file:bg-forest-100">
                                    @error("images.{$logo['key']}")<p class="mt-1 text-[10px] font-semibold text-red-600">{{ $message }}</p>@enderror
                                    <input type="text" name="fields[{{ $logo['alt'] }}]" value="{{ old("fields.{$logo['alt']}", $data[$logo['alt']] ?? '') }}" placeholder="{{ __('Alt text') }}" class="mt-2 h-8 w-full rounded-[6px] border border-[#DDE7E1] bg-white px-2.5 text-[11px] text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                </div>
                            @endforeach
                        </div>

                        <div>
                            <label for="field-instagram-url" class="flex items-center gap-2 text-[12px] font-bold text-[#21362D]">
                                <span class="grid h-6 w-6 place-items-center rounded-[5px] border border-[#DDE7E1] bg-white text-forest-700"><x-icon name="instagram" class="h-3.5 w-3.5" /></span>
                                {{ __('URL Instagram') }}
                            </label>
                            <input id="field-instagram-url" type="text" name="fields[instagram_url]" value="{{ old('fields.instagram_url', $data['instagram_url'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-facebook-url" class="flex items-center gap-2 text-[12px] font-bold text-[#21362D]">
                                <span class="grid h-6 w-6 place-items-center rounded-[5px] border border-[#DDE7E1] bg-white text-forest-700"><x-icon name="facebook" class="h-3.5 w-3.5" /></span>
                                {{ __('URL Facebook') }}
                            </label>
                            <input id="field-facebook-url" type="text" name="fields[facebook_url]" value="{{ old('fields.facebook_url', $data['facebook_url'] ?? '') }}" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                    </div>
                </section>

                @foreach ([
                    ['title' => __('Tautan Cepat'), 'prefix' => 'quick', 'count' => 6],
                    ['title' => __('Produk'), 'prefix' => 'product', 'count' => 7],
                ] as $group)
                    <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                        <h2 class="text-[15px] font-extrabold text-forest-950">{{ $group['title'] }}</h2>
                        <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur label dan URL tautan kolom :column.', ['column' => $group['title']]) }}</p>

                        <div class="mt-5 space-y-3">
                            @for ($i = 1; $i <= $group['count']; $i++)
                                <div class="grid gap-2 sm:grid-cols-[minmax(0,1fr)_minmax(0,1fr)]">
                                    <input type="text" name="fields[{{ $group['prefix'] }}_{{ $i }}_label]" value="{{ old("fields.{$group['prefix']}_{$i}_label", $data["{$group['prefix']}_{$i}_label"] ?? '') }}" placeholder="{{ __('Label') }}" data-preview-source="{{ $group['prefix'] }}_{{ $i }}_label" class="h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                    <input type="text" name="fields[{{ $group['prefix'] }}_{{ $i }}_url]" value="{{ old("fields.{$group['prefix']}_{$i}_url", $data["{$group['prefix']}_{$i}_url"] ?? '') }}" placeholder="{{ __('URL') }}" class="h-10 w-full rounded-[7px] border border-[#DDE7E1] bg-white px-3 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                                </div>
                            @endfor
                        </div>
                    </section>
                @endforeach

                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Peta Lokasi Footer') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Isi link Google Maps atau koordinat titik peta. Kosongkan untuk memakai alamat kantor.') }}</p>

                    <div class="mt-5">
                        <label for="field-map-link" class="block text-[12px] font-bold text-[#21362D]">{{ __('Link Google Maps') }}</label>
                        <input id="field-map-link" type="text" name="fields[map_link]" value="{{ old('fields.map_link', $data['map_link'] ?? '') }}" placeholder="https://maps.google.com/..." class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                    </div>

                    <div class="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field-map-latitude" class="block text-[12px] font-bold text-[#21362D]">{{ __('Latitude') }}</label>
                            <input id="field-map-latitude" type="text" name="fields[map_latitude]" value="{{ old('fields.map_latitude', $data['map_latitude'] ?? '') }}" placeholder="-6.1528" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-map-longitude" class="block text-[12px] font-bold text-[#21362D]">{{ __('Longitude') }}</label>
                            <input id="field-map-longitude" type="text" name="fields[map_longitude]" value="{{ old('fields.map_longitude', $data['map_longitude'] ?? '') }}" placeholder="106.7068" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                    </div>
                </section>

                <section class="rounded-[11px] border border-[#E1E8E3] bg-white p-5 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)] sm:p-6">
                    <h2 class="text-[15px] font-extrabold text-forest-950">{{ __('Hak Cipta & Kebijakan Privasi') }}</h2>
                    <p class="mt-1 text-[11px] leading-5 text-[#7B8A83]">{{ __('Atur teks hak cipta dan tautan kebijakan privasi di bagian bawah footer.') }}</p>

                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="field-copyright-text" class="block text-[12px] font-bold text-[#21362D]">{{ __('Teks Hak Cipta') }}</label>
                            <input id="field-copyright-text" type="text" name="fields[copyright_text]" value="{{ old('fields.copyright_text', $data['copyright_text'] ?? '') }}" data-preview-source="copyright_text" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div>
                            <label for="field-privacy-label" class="block text-[12px] font-bold text-[#21362D]">{{ __('Label Kebijakan Privasi') }}</label>
                            <input id="field-privacy-label" type="text" name="fields[privacy_label]" value="{{ old('fields.privacy_label', $data['privacy_label'] ?? '') }}" data-preview-source="privacy_label" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                        <div class="sm:col-span-2">
                            <label for="field-privacy-url" class="block text-[12px] font-bold text-[#21362D]">{{ __('URL Kebijakan Privasi') }}</label>
                            <input id="field-privacy-url" type="text" name="fields[privacy_url]" value="{{ old('fields.privacy_url', $data['privacy_url'] ?? '') }}" placeholder="/kebijakan-privasi" class="mt-2 h-11 w-full rounded-[9px] border border-[#DDE7E1] bg-white px-3.5 text-sm text-[#21362D] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10">
                        </div>
                    </div>
                </section>

                <x-cms-status-actions
                    :status="$data['status'] ?? 'published'"
                    status-field="fields[status]"
                    :cancel-url="route('admin.dashboard')"
                    :preview-url="url('/')"
                />
            </div>

            <aside class="min-w-0 space-y-4 lg:sticky lg:top-4 lg:self-start">
                <div class="rounded-[11px] border border-[#E1E8E3] bg-white p-4 shadow-[0_2px_10px_-6px_rgba(11,51,39,0.15)]">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="text-[13px] font-extrabold text-forest-950">{{ __('Pratinjau Footer') }}</h2>
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-semibold text-forest-600"><span class="h-1.5 w-1.5 rounded-full bg-forest-500"></span>{{ __('Live Sync') }}</span>
                    </div>

                    <div class="mt-3 overflow-hidden rounded-[8px] bg-[#0A303E] p-4 text-white" style="font-size: 9px;">
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="flex items-center gap-2">
                                    <img src="{{ asset($data['iss_logo'] ?? 'images/iss-mark-footer.png') }}" alt="{{ $data['iss_logo_alt'] ?? '' }}" class="h-6 w-auto" data-contact-logo-preview="iss_logo">
                                    <img src="{{ asset($data['group_logo'] ?? 'images/interskala-group-footer.png') }}" alt="{{ $data['group_logo_alt'] ?? '' }}" class="h-6 w-auto" data-contact-logo-preview="group_logo">
                                </div>
                                <p class="mt-2 text-[9px] font-semibold leading-4" data-preview-text="tagline">{{ $data['tagline'] ?? '' }}</p>
                                <p class="mt-1 text-[8px] text-white/55" data-preview-text="member_text">{{ $data['member_text'] ?? '' }}</p>
                                <div class="mt-2 flex gap-2">
                                    <span class="grid h-6 w-6 place-items-center border border-white/30 text-white/80 {{ empty($data['instagram_url']) ? 'opacity-40' : '' }}" title="Instagram"><x-icon name="instagram" class="h-3 w-3" /></span>
                                    <span class="grid h-6 w-6 place-items-center border border-white/30 text-white/80 {{ empty($data['facebook_url']) ? 'opacity-40' : '' }}" title="Facebook"><x-icon name="facebook" class="h-3 w-3" /></span>
                                </div>
                            </div>

                            <div>
                                <p class="text-[7px] font-bold uppercase tracking-[0.12em] text-[#A9D9E0]">{{ __('Kontak') }}</p>
                                <p class="mt-2 leading-4 text-white/75">{{ $contactInfo['address'] ?? '' }}</p>
                                <p class="mt-1 text-white/75">{{ $globalContact['whatsapp_label'] ?? '' }}</p>
                                <p class="mt-1 break-all text-white/75">{{ $contactInfo['email_label'] ?? '' }}</p>
                                <div class="mt-2 overflow-hidden rounded-[4px] border border-white/15 bg-white">
                                    <iframe src="{{ $previewMapSrc }}" title="{{ __('Peta lokasi kantor') }}" class="block w-full border-0" style="height: 3rem; width: 100%; border: 0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                                </div>
                            </div>

                            <div>
                                <p class="text-[7px] font-bold uppercase tracking-[0.12em] text-[#A9D9E0]">{{ __('Tautan Cepat') }}</p>
                                <ul class="mt-2 space-y-1 text-white/75">
                                    @for ($i = 1; $i <= 6; $i++)
                                        @if (! empty($data["quick_{$i}_label"]))
                                            <li data-preview-text="quick_{{ $i }}_label">{{ $data["quick_{$i}_label"] }}</li>
                                        @endif
                                    @endfor
                                </ul>
                            </div>

                            <div>
                                <p class="text-[7px] font-bold uppercase tracking-[0.12em] text-[#A9D9E0]">{{ __('Produk') }}</p>
                                <ul class="mt-2 space-y-1 text-white/75">
                                    @for ($i = 1; $i <= 7; $i++)
                                        @if (! empty($data["product_{$i}_label"]))
                                            <li data-preview-text="product_{{ $i }}_label">{{ $data["product_{$i}_label"] }}</li>
                                        @endif
                                    @endfor
                                </ul>
                            </div>
                        </div>

                        <div class="mt-4 flex items-center justify-between border-t border-white/10 pt-2 text-[7px] text-white/50">
                            <span>&copy; {{ date('Y') }} <span data-preview-text="copyright_text">{{ $data['copyright_text'] ?? '' }}</span></span>
                            <span data-preview-text="privacy_label">{{ $data['privacy_label'] ?? '' }}</span>
                        </div>
                    </div>

                    <p class="mt-3 text-[10px] leading-4 text-[#8C9B94]">{{ __('Pratinjau mengikuti susunan footer di landing page. Kolom Kontak mengikuti menu Informasi Kontak.') }}</p>
                </div>
            </aside>
        </form>
    </div>

    <script>
        document.querySelectorAll('[data-preview-source]').forEach((input) => {
            input.addEventListener('input', () => {
                document.querySelectorAll(`[data-preview-text="${input.dataset.previewSource}"]`).forEach((output) => {
                    output.textContent = input.value;
                });
            });
        });

        document.querySelectorAll('[data-contact-logo-input]').forEach((input) => {
            input.addEventListener('change', (event) => {
                const file = event.target.files?.[0];
                if (!file) return;

                const previewUrl = URL.createObjectURL(file);
                document.querySelectorAll(`[data-contact-logo-preview="${input.dataset.contactLogoInput}"]`).forEach((image) => {
                    image.src = previewUrl;
                });
            });
        });
    </script>
@endsection
