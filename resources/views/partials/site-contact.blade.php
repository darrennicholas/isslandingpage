@php
    $contactInfo = \App\Models\CmsSection::content('contact.info');
    $contactSocial = \App\Models\CmsSection::content('contact.social');
    $contactReach = \App\Models\CmsSection::content('contact.reach');
    $contactLocation = \App\Models\CmsSection::content('contact.location');
    $mapLatitude = trim((string) ($contactSocial['map_latitude'] ?? $contactLocation['latitude'] ?? ''));
    $mapLongitude = trim((string) ($contactSocial['map_longitude'] ?? $contactLocation['longitude'] ?? ''));
    $mapQuery = ($mapLatitude !== '' && $mapLongitude !== '')
        ? $mapLatitude.','.$mapLongitude
        : ($contactInfo['address'] ?? 'Green Sedayu Biz Park Jakarta');
    $mapSrc = 'https://maps.google.com/maps?q='.urlencode($mapQuery).'&z=16&output=embed';
    $contactEmail = trim((string) ($contactInfo['email_label'] ?? ''));
    $contactEmailHref = $contactEmail === ''
        ? '#'
        : (str_starts_with($contactEmail, 'mailto:') ? $contactEmail : 'mailto:'.$contactEmail);
    $contactPhone = trim((string) ($contactInfo['phone_label'] ?? ''));
    $contactPhoneNumber = preg_replace('/(?!^\+)[^\d+]/', '', $contactPhone);
    $contactPhoneHref = $contactPhone === ''
        ? '#'
        : (str_starts_with($contactPhone, 'tel:') ? $contactPhone : ($contactPhoneNumber === '' ? '#' : 'tel:'.$contactPhoneNumber));
    $contactInfoPublished = ($contactInfo['status'] ?? 'published') === 'published';
    $reachPublished = ($contactReach['status'] ?? 'published') === 'published';
    $locationPublished = ($contactLocation['status'] ?? 'published') === 'published';
@endphp

@if ($reachPublished || $locationPublished)
<section id="kontak" class="scroll-mt-24 bg-white py-16 sm:py-20 lg:py-24" @if ($reachPublished) aria-labelledby="contact-heading" @endif>
    @if ($reachPublished)
    <div class="mx-auto w-full max-w-[1120px] px-5 sm:px-8">
        <div class="grid gap-6 border-b border-[#D9E0E1] pb-10 md:grid-cols-2 md:items-center md:gap-12 lg:pb-14">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.12em] text-[#087A98]">{{ $contactReach['eyebrow'] }}</p>
                <h2 id="contact-heading" class="mt-3 max-w-[570px] font-serif text-3xl font-medium leading-[1.35] text-[#101820] sm:text-4xl lg:text-[42px]">
                    {{ $contactReach['title'] }}
                </h2>
            </div>
            <p class="border-l-2 border-[#D5DADB] pl-5 text-sm font-medium leading-7 text-[#77848A] sm:text-base">
                {{ $contactReach['description'] }}
            </p>
        </div>

        <div class="grid gap-10 py-10 md:grid-cols-[0.8fr_1.2fr] md:gap-16 lg:py-14">
            <div>
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-[#55717B]">{{ $contactReach['info_eyebrow'] }}</p>
                <h3 class="mt-2 font-serif text-2xl font-semibold text-[#101820]">{{ $contactReach['info_title'] }}</h3>
                <p class="mt-2 max-w-sm text-sm leading-6 text-[#52646B]">{{ $contactReach['info_description'] }}</p>

                @if ($contactInfoPublished)
                <dl class="mt-6 divide-y divide-[#CBD2D4] border-y border-[#CBD2D4]">
                    <div class="flex gap-4 py-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-[#F0F3F4] text-[#1686A1]"><x-icon name="map-pin" class="h-5 w-5" /></span>
                        <div><dt class="font-semibold text-[#47616B]">{{ $contactReach['address_title'] }}</dt><dd class="mt-1 whitespace-pre-line text-sm leading-6 text-[#52646B]">{{ $contactInfo['address'] ?? '' }}</dd></div>
                    </div>
                    <div class="flex gap-4 py-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-[#F0F3F4] text-[#1686A1]"><x-icon name="mail" class="h-5 w-5" /></span>
                        <div><dt class="font-semibold text-[#47616B]">{{ $contactReach['email_title'] }}</dt><dd class="mt-1 text-sm"><a href="{{ $contactEmailHref }}" class="text-[#52646B] hover:text-[#087A98]">{{ $contactEmail }}</a></dd></div>
                    </div>
                    <div class="flex gap-4 py-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-[#F0F3F4] text-[#1686A1]"><x-icon name="phone" class="h-5 w-5" /></span>
                        <div><dt class="font-semibold text-[#47616B]">{{ $contactReach['phone_title'] }}</dt><dd class="mt-1 text-sm"><a href="{{ $contactPhoneHref }}" class="text-[#52646B] hover:text-[#087A98]">{{ $contactInfo['phone_label'] ?? '' }}</a></dd></div>
                    </div>
                    <div class="flex gap-4 py-5">
                        <span class="grid h-10 w-10 shrink-0 place-items-center rounded-md bg-[#F0F3F4] text-[#1686A1]"><x-icon name="whatsapp" class="h-5 w-5" /></span>
                        <div><dt class="font-semibold text-[#47616B]">{{ $contactReach['whatsapp_title'] }}</dt><dd class="mt-1 text-sm"><a href="{{ $contactInfo['whatsapp_url'] ?? '#' }}" target="_blank" rel="noopener noreferrer" class="text-[#52646B] hover:text-[#087A98]">{{ $contactInfo['whatsapp_label'] ?? '' }}</a></dd></div>
                    </div>
                </dl>
                @endif
            </div>

            <div class="rounded-xl border border-[#DDE4E6] bg-[#F4F8F9] p-5 shadow-sm sm:p-7">
                <p class="text-[10px] font-bold text-[#55717B]">{{ $contactReach['form_eyebrow'] }}</p>
                <h3 class="mt-2 font-serif text-2xl font-semibold text-[#101820] sm:text-3xl">{{ $contactReach['form_title'] }}</h3>
                <p class="mt-2 border-b border-[#AEBABD] pb-4 text-xs leading-5 text-[#52646B]">{{ $contactReach['form_description'] }}</p>
                <form class="mt-5 grid gap-4 sm:grid-cols-2" data-contact-form data-email="{{ $contactEmail }}">
                    <div><label for="contact-name" class="text-sm font-semibold text-[#202D32]">{{ __('Nama Lengkap*') }}</label><input required id="contact-name" name="name" autocomplete="name" class="mt-2 h-11 w-full rounded-md border border-[#C9D1D3] bg-white px-3 text-sm" placeholder="{{ __('Nama Anda') }}"></div>
                    <div><label for="contact-email" class="text-sm font-semibold text-[#202D32]">{{ __('Alamat Email*') }}</label><input required id="contact-email" name="email" type="email" autocomplete="email" class="mt-2 h-11 w-full rounded-md border border-[#C9D1D3] bg-white px-3 text-sm" placeholder="nama@perusahaan.com"></div>
                    <div><label for="contact-phone" class="text-sm font-semibold text-[#202D32]">{{ __('Nomor Telepon*') }}</label><input required id="contact-phone" name="phone" type="tel" autocomplete="tel" class="mt-2 h-11 w-full rounded-md border border-[#C9D1D3] bg-white px-3 text-sm" placeholder="08XX XXXX XXXX"></div>
                    <div><label for="contact-company" class="text-sm font-semibold text-[#202D32]">{{ __('Instansi / Fasilitas') }}</label><input id="contact-company" name="company" autocomplete="organization" class="mt-2 h-11 w-full rounded-md border border-[#C9D1D3] bg-white px-3 text-sm" placeholder="{{ __('Nama Instansi') }}"></div>
                    <div class="sm:col-span-2"><label for="contact-topic" class="text-sm font-semibold text-[#202D32]">{{ __('Topik Pertanyaan*') }}</label><select required id="contact-topic" name="topic" class="mt-2 h-11 w-full rounded-md border border-[#C9D1D3] bg-white px-3 text-sm"><option value="">{{ __('Pilih topik pertanyaan') }}</option><option>{{ __('Informasi Produk') }}</option><option>{{ __('Layanan') }}</option><option>{{ __('Peluang Kerja Sama') }}</option><option>{{ __('Lainnya') }}</option></select></div>
                    <div class="sm:col-span-2"><label for="contact-product" class="text-sm font-semibold text-[#202D32]">{{ __('Produk') }}</label><select id="contact-product" name="product" class="mt-2 h-11 w-full rounded-md border border-[#C9D1D3] bg-white px-3 text-sm"><option value="">{{ __('Pilih produk') }}</option>@foreach (\App\Models\CmsSection::catalogProducts(\App\Models\CmsSection::content('products.catalog')) as $product)<option value="{{ $product['name'] }}">{{ $product['name'] }}</option>@endforeach</select></div>
                    <div class="sm:col-span-2"><label for="contact-message" class="text-sm font-semibold text-[#202D32]">{{ __('Pesan*') }}</label><textarea required id="contact-message" name="message" rows="5" class="mt-2 w-full resize-y rounded-md border border-[#C9D1D3] bg-white px-3 py-3 text-sm" placeholder="{{ __('Tuliskan detail pertanyaan anda.') }}"></textarea></div>
                    <div class="flex justify-end sm:col-span-2"><button type="submit" class="inline-flex h-11 items-center justify-center gap-2 rounded-md bg-[#00728A] px-5 text-sm font-semibold text-white hover:bg-[#00596D]">{{ $contactReach['form_submit_label'] }} <x-icon name="arrow-up-right" class="h-4 w-4" /></button></div>
                </form>
            </div>
        </div>
    </div>
    @endif

    @if ($locationPublished)
    <div class="bg-[#F7F9FA] py-12 sm:py-16">
        <div class="mx-auto grid w-full max-w-[1120px] items-center gap-8 px-5 sm:px-8 md:grid-cols-[0.8fr_1.2fr] md:gap-14">
            <div><p class="text-[10px] font-bold uppercase tracking-wide text-[#55717B]">{{ $contactLocation['eyebrow'] }}</p><h3 class="mt-2 font-serif text-2xl font-semibold leading-tight text-[#101820]">{{ $contactLocation['title'] }}</h3><p class="mt-3 text-sm leading-6 text-[#52646B]">{{ $contactLocation['description'] }}</p></div>
            <div class="overflow-hidden rounded-xl border border-[#DDE4E6] bg-white shadow-sm"><iframe src="{{ $mapSrc }}" title="{{ $contactInfo['map_image_alt'] ?? __('Peta lokasi kantor') }}" class="block h-[260px] w-full border-0 sm:h-[320px]" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
        </div>
    </div>
    @endif
</section>

@if ($reachPublished)
<script>
    document.querySelector('[data-contact-form]')?.addEventListener('submit', (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const values = new FormData(form);
        const subject = encodeURIComponent(`Pertanyaan website: ${values.get('topic')}`);
        const body = encodeURIComponent([
            `Nama: ${values.get('name')}`,
            `Email: ${values.get('email')}`,
            `Telepon: ${values.get('phone')}`,
            `Instansi: ${values.get('company') || '-'}`,
            `Produk: ${values.get('product') || '-'}`,
            '',
            values.get('message'),
        ].join('\n'));
        window.location.href = `mailto:${form.dataset.email}?subject=${subject}&body=${body}`;
    });
</script>
@endif
@endif
