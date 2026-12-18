@php
    $globalCta = \App\Models\CmsSection::content('home.cta');
    $globalCtaStatus = $globalCta['status'] ?? 'published';
    $resolveGlobalCtaUrl = function (?string $url): string {
        $url = trim((string) $url);

        if ($url === '') {
            return '#';
        }

        if ($url === '#kontak') {
            return route('contact');
        }

        if (preg_match('/^(https?:\/\/|#|mailto:|tel:)/', $url)) {
            return $url;
        }

        return url($url);
    };
@endphp

@if ($globalCtaStatus === 'published')
    <section class="bg-[#004961] text-white" aria-labelledby="cta-title">
        <div class="mx-auto flex w-full max-w-[1466px] flex-col gap-8 px-5 py-14 sm:px-6 lg:flex-row lg:items-center lg:justify-between lg:px-8 lg:py-16">
            <h2 id="cta-title" class="max-w-[620px] font-serif text-[2.15rem] font-medium leading-[1.15] sm:text-[2.6rem]">
                {{ $globalCta['heading_line_1'] }}
                @if (! empty($globalCta['heading_line_2']))
                    <br class="hidden sm:block"> {{ $globalCta['heading_line_2'] }}
                @endif
                @if (! empty($globalCta['heading_line_3']))
                    <br class="hidden sm:block"> {{ $globalCta['heading_line_3'] }}
                @endif
            </h2>

            <div class="flex shrink-0 flex-wrap gap-3">
                @if (! empty($globalCta['whatsapp_label']))
                    <a href="{{ $resolveGlobalCtaUrl($globalCta['whatsapp_url'] ?? 'https://wa.me/6281113910912') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-[52px] items-center justify-center gap-2 rounded-[2px] bg-[#99E0FF] px-6 text-sm font-semibold text-[#0A303E] transition hover:bg-[#b8ebff]">
                        <x-icon name="whatsapp" class="h-4 w-4" />
                        {{ $globalCta['whatsapp_label'] }}
                    </a>
                @endif
                @if (! empty($globalCta['contact_label']))
                    <a href="{{ $resolveGlobalCtaUrl($globalCta['contact_url'] ?? '#kontak') }}" class="inline-flex h-[52px] items-center justify-center rounded-[2px] border border-white/70 px-7 text-sm font-semibold text-white transition hover:bg-white/10">
                        {{ $globalCta['contact_label'] }}
                    </a>
                @endif
            </div>
        </div>
    </section>
@endif
