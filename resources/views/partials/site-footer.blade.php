@php
    $contactSocial = \App\Models\CmsSection::content('contact.social');
    $footerPublished = ($contactSocial['status'] ?? 'published') === 'published';
@endphp
@if ($footerPublished)
<footer id="site-footer" class="relative overflow-hidden bg-[#0A303E] text-white">
    @php
        $contactInfo = \App\Models\CmsSection::content('contact.info');
        $contactInfoPublished = ($contactInfo['status'] ?? 'published') === 'published';
        $contactLocation = \App\Models\CmsSection::content('contact.location');
        $locationPublished = ($contactLocation['status'] ?? 'published') === 'published';
        $mapLatitude = trim((string) ($contactLocation['latitude'] ?? ''));
        $mapLongitude = trim((string) ($contactLocation['longitude'] ?? ''));
        $mapQuery = ($mapLatitude !== '' && $mapLongitude !== '')
            ? $mapLatitude.','.$mapLongitude
            : ($contactInfo['address'] ?? 'Green Sedayu Biz Park Jakarta');
        $mapSrc = 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=16&output=embed';
        $mapLink = trim((string) ($contactLocation['maps_url'] ?? ''));

        if ($mapLink === '') {
            $mapLink = ($mapLatitude !== '' && $mapLongitude !== '')
                ? 'https://maps.google.com/?q='.rawurlencode($mapLatitude.','.$mapLongitude)
                : '#';
        }

        $mapAlt = trim((string) ($contactLocation['map_image_alt'] ?? '')) ?: __('Peta lokasi kantor');
        $contactEmailLabel = trim((string) ($contactInfo['email_label'] ?? ''));
        $contactEmailHref = $contactEmailLabel === ''
            ? '#'
            : (str_starts_with($contactEmailLabel, 'mailto:') ? $contactEmailLabel : 'mailto:'.$contactEmailLabel);
        $contactPhoneLabel = trim((string) ($contactInfo['phone_label'] ?? ''));
        $contactPhoneDigits = preg_replace('/(?!^\+)[^\d+]/', '', $contactPhoneLabel);
        $contactPhoneHref = $contactPhoneLabel === ''
            ? '#'
            : (str_starts_with($contactPhoneLabel, 'tel:') ? $contactPhoneLabel : ($contactPhoneDigits === '' ? '#' : 'tel:'.$contactPhoneDigits));
    @endphp
    <div class="mx-auto w-full max-w-[920px] px-5 pb-8 pt-14 sm:px-6 lg:px-0 lg:pt-16 2xl:max-w-[1193px]">
        <div class="grid gap-12 md:grid-cols-2 {{ $contactInfoPublished ? 'lg:grid-cols-[1.1fr_0.8fr_0.85fr_1.25fr]' : 'lg:grid-cols-[1.1fr_0.8fr_0.85fr]' }} lg:gap-8">
            <div>
                <div class="flex items-center gap-2.5">
                    <img
                        src="{{ asset($contactSocial['iss_logo'] ?? 'images/iss-mark-footer.png') }}"
                        alt="{{ $contactSocial['iss_logo_alt'] ?? 'Interskala Sehat Sejahtera' }}"
                        class="h-8 w-auto shrink-0"
                        width="347"
                        height="320"
                        loading="lazy"
                    >
                    <img
                        src="{{ asset($contactSocial['group_logo'] ?? 'images/interskala-group-footer.png') }}"
                        alt="{{ $contactSocial['group_logo_alt'] ?? 'Interskala Group' }}"
                        class="h-8 w-auto shrink-0"
                        width="107"
                        height="53"
                        loading="lazy"
                    >
                </div>
                <p class="mt-4 max-w-[210px] text-[13px] font-semibold leading-5 text-white">
                    {{ $contactSocial['tagline'] }}
                </p>
                <p class="mt-1.5 text-[11px] font-medium text-white/55">
                    {{ $contactSocial['member_text'] }}
                </p>

                <div class="mt-4 flex items-center gap-2.5">
                    @if (! empty($contactSocial['instagram_url']))
                        <a href="{{ $contactSocial['instagram_url'] }}" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-[2px] border border-white/30 text-white/80 transition hover:border-white hover:bg-white/10 hover:text-white" aria-label="Instagram Interskala Sehat Sejahtera">
                            <x-icon name="instagram" class="h-4 w-4" />
                        </a>
                    @endif
                    @if (! empty($contactSocial['facebook_url']))
                        <a href="{{ $contactSocial['facebook_url'] }}" target="_blank" rel="noopener noreferrer" class="grid h-9 w-9 place-items-center rounded-[2px] border border-white/30 text-white/80 transition hover:border-white hover:bg-white/10 hover:text-white" aria-label="Facebook Interskala Sehat Sejahtera">
                            <x-icon name="facebook" class="h-4 w-4" />
                        </a>
                    @endif
                </div>
            </div>

            <div>
                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#A9D9E0]">{{ __('Tautan Cepat') }}</h2>
                <ul class="mt-4 space-y-3 text-[15px]">
                    @for ($i = 1; $i <= 6; $i++)
                        @if (! empty($contactSocial["quick_{$i}_label"]))
                            @php
                                $quickUrl = trim((string) ($contactSocial["quick_{$i}_url"] ?? '/'));
                                $quickHref = in_array($quickUrl, ['#kontak', '/#kontak'], true) ? route('contact') : url($quickUrl);
                            @endphp
                            <li><a href="{{ $quickHref }}" class="text-white/75 transition hover:text-white">{{ $contactSocial["quick_{$i}_label"] }}</a></li>
                        @endif
                    @endfor
                </ul>
            </div>

            <div>
                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#A9D9E0]">{{ __('Produk') }}</h2>
                <ul class="mt-4 space-y-3 text-[15px]">
                    @for ($i = 1; $i <= 7; $i++)
                        @if (! empty($contactSocial["product_{$i}_label"]))
                            <li><a href="{{ url($contactSocial["product_{$i}_url"] ?? '/produk') }}" class="text-white/75 transition hover:text-white">{{ $contactSocial["product_{$i}_label"] }}</a></li>
                        @endif
                    @endfor
                </ul>
            </div>

            @if ($contactInfoPublished)
            <div>
                <h2 class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#A9D9E0]">{{ __('Kontak') }}</h2>
                <ul class="mt-4 space-y-3 text-[15px]">
                    <li class="leading-5 text-white/75">
                        {{ $contactInfo['address'] }}
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="phone" class="h-4 w-4 shrink-0 text-[#A9D9E0]" />
                        <a href="{{ $contactPhoneHref }}" class="text-white/75 transition hover:text-white">{{ $contactInfo['phone_label'] }}</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="mail" class="h-4 w-4 shrink-0 text-[#A9D9E0]" />
                        <a href="{{ $contactEmailHref }}" class="break-all text-white/75 transition hover:text-white">{{ $contactInfo['email_label'] }}</a>
                    </li>
                    <li class="flex items-center gap-3">
                        <x-icon name="whatsapp" class="h-4 w-4 shrink-0 text-[#A9D9E0]" />
                        <a href="{{ $contactInfo['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="text-white/75 transition hover:text-white">{{ $contactInfo['whatsapp_label'] ?? '' }}</a>
                    </li>
                </ul>

                @if ($locationPublished)
                <div class="mt-4 overflow-hidden rounded-[2px] border border-white/15 bg-white">
                    <iframe src="{{ $mapSrc }}" title="{{ $mapAlt }}" class="block h-[160px] w-full border-0 sm:h-[96px]" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
                <a href="{{ $mapLink }}" target="_blank" rel="noopener noreferrer" class="mt-1 inline-flex items-center gap-1 text-[10px] font-semibold text-[#A9D9E0] transition hover:text-white">
                    {{ __('Buka di Google Maps') }}
                    <x-icon name="arrow-up-right" class="h-3 w-3" />
                </a>
                @endif
            </div>
            @endif
        </div>

        <div class="mt-10 flex flex-col gap-4 border-t border-white/10 pt-5 text-[11px] text-white/50 sm:flex-row sm:items-center sm:justify-between">
            <p>&copy; {{ date('Y') }} {{ $contactSocial['copyright_text'] }}</p>
            <a href="{{ $contactSocial['privacy_url'] ?? '#' }}" class="transition hover:text-white">{{ $contactSocial['privacy_label'] }}</a>
        </div>
    </div>
</footer>
@endif
