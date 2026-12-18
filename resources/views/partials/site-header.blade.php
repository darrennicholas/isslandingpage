<header id="site-header" class="site-header sticky top-0 z-50 bg-white">
    <div class="mx-auto flex h-[76px] w-full max-w-[1620px] items-center justify-between gap-5 px-5 sm:px-6 lg:h-[88px] lg:px-4">
        <a href="{{ url('/') }}" class="ml-1 inline-flex shrink-0 items-center sm:ml-2 lg:ml-3" aria-label="Interskala Sehat Sejahtera">
            <img
                src="{{ asset('images/logo-iss-figma.png') }}"
                alt="Interskala Sehat Sejahtera"
                class="h-[30px] w-auto sm:h-[34px] lg:h-[38px]"
                width="4096"
                height="1115"
            >
        </a>

        @php
            $isHome = request()->routeIs('home');
            $isAbout = request()->routeIs('about');
            $isProducts = request()->routeIs('products');
            $isNews = request()->routeIs('news*');
            $navBase = 'border-b pb-1 text-[12px] transition hover:text-[#006786] xl:text-[13px]';
        @endphp

        <nav class="hidden items-center gap-5 lg:flex xl:gap-7" aria-label="Navigasi utama">
            <a href="{{ route('home') }}" class="{{ $navBase }} {{ $isHome ? 'border-[#0A303E] font-semibold text-iss-900' : 'border-transparent font-medium text-[#0A303E]/70' }}">{{ __('Beranda') }}</a>
            <a href="{{ route('about') }}" class="{{ $navBase }} {{ $isAbout ? 'border-[#0A303E] font-semibold text-iss-900' : 'border-transparent font-medium text-[#0A303E]/70' }}">{{ __('Tentang Kami') }}</a>
            <a href="{{ route('products') }}" class="{{ $navBase }} {{ $isProducts ? 'border-[#0A303E] font-semibold text-iss-900' : 'border-transparent font-medium text-[#0A303E]/70' }}">{{ __('Produk') }}</a>
            <a href="{{ route('news') }}" class="{{ $navBase }} {{ $isNews ? 'border-[#0A303E] font-semibold text-iss-900' : 'border-transparent font-medium text-[#0A303E]/70' }}">{{ __('Berita & Artikel') }}</a>
            <a href="{{ route('contact') }}" class="{{ $navBase }} border-transparent font-medium text-[#0A303E]/70">{{ __('Karir') }}</a>
        </nav>

        <div class="hidden shrink-0 items-center gap-4 lg:flex xl:gap-6">
            <div class="hidden h-[38px] items-center gap-2 border border-[#0A303E]/20 px-3 text-[11px] lg:inline-flex" aria-label="{{ __('Pilih bahasa') }}">
                <x-icon name="globe" class="h-3.5 w-3.5 text-[#0A303E]/70" />
                <a href="{{ route('language.switch', 'id') }}" hreflang="id" lang="id" class="{{ app()->getLocale() === 'id' ? 'font-bold text-[#0A303E]' : 'font-medium text-[#0A303E]/55 hover:text-[#006786]' }}">ID</a>
                <span class="text-[#0A303E]/35">|</span>
                <a href="{{ route('language.switch', 'en') }}" hreflang="en" lang="en" class="{{ app()->getLocale() === 'en' ? 'font-bold text-[#0A303E]' : 'font-medium text-[#0A303E]/55 hover:text-[#006786]' }}">EN</a>
            </div>
            <a href="{{ route('contact') }}" class="inline-flex h-[42px] items-center justify-center rounded-[2px] bg-[#006786] px-4 text-[12px] font-semibold text-white transition hover:bg-[#00536c] xl:px-5 xl:text-[13px]">
                {{ __('Hubungi Sales') }}
            </a>
        </div>

        <button
            id="menu-toggle"
            type="button"
            class="inline-flex h-11 w-11 items-center justify-center rounded-[2px] border border-[#0A303E]/15 text-[#0A303E] transition hover:border-[#006786] hover:bg-[#E8F8FA] lg:hidden"
            aria-controls="mobile-menu"
            aria-expanded="false"
            aria-label="{{ __('Buka menu navigasi') }}"
        >
            <x-icon id="menu-icon-open" name="menu" class="h-5 w-5" />
            <x-icon id="menu-icon-close" name="x" class="hidden h-5 w-5" />
        </button>
    </div>

    <div id="mobile-menu" class="hidden max-h-[calc(100dvh-76px)] overflow-y-auto border-t border-slate-100 bg-white px-5 pb-6 pt-3 shadow-[0_18px_35px_-24px_rgba(10,48,62,0.35)] lg:hidden">
        <nav class="mx-auto flex max-w-[1620px] flex-col" aria-label="Navigasi mobile">
            <a href="{{ route('home') }}" class="rounded-[2px] px-4 py-3.5 text-sm font-semibold text-iss-900 hover:bg-[#E8F8FA]">{{ __('Beranda') }}</a>
            <a href="{{ route('about') }}" class="rounded-[2px] px-4 py-3.5 text-sm font-semibold text-slate-600 hover:bg-[#E8F8FA]">{{ __('Tentang Kami') }}</a>
            <a href="{{ route('products') }}" class="rounded-[2px] px-4 py-3.5 text-sm font-semibold text-slate-600 hover:bg-[#E8F8FA]">{{ __('Produk') }}</a>
            <a href="{{ route('news') }}" class="rounded-[2px] px-4 py-3.5 text-sm font-semibold text-slate-600 hover:bg-[#E8F8FA]">{{ __('Berita & Artikel') }}</a>
            <a href="{{ route('contact') }}" class="rounded-[2px] px-4 py-3.5 text-sm font-semibold text-slate-600 hover:bg-[#E8F8FA]">{{ __('Karir') }}</a>

            <div class="mt-3 flex flex-col gap-3">
                <a href="{{ route('contact') }}" class="inline-flex h-12 items-center justify-center rounded-[2px] bg-[#006786] px-5 text-sm font-semibold text-white">
                    {{ __('Hubungi Sales') }}
                </a>
                <div class="inline-flex h-10 items-center gap-2 self-start border border-[#0A303E]/20 px-3 text-[11px]" aria-label="{{ __('Pilih bahasa') }}">
                    <x-icon name="globe" class="h-3.5 w-3.5 text-[#0A303E]/70" />
                    <a href="{{ route('language.switch', 'id') }}" hreflang="id" lang="id" class="{{ app()->getLocale() === 'id' ? 'font-bold text-[#0A303E]' : 'font-medium text-[#0A303E]/55 hover:text-[#006786]' }}">ID</a>
                    <span class="text-[#0A303E]/35">|</span>
                    <a href="{{ route('language.switch', 'en') }}" hreflang="en" lang="en" class="{{ app()->getLocale() === 'en' ? 'font-bold text-[#0A303E]' : 'font-medium text-[#0A303E]/55 hover:text-[#006786]' }}">EN</a>
                </div>
            </div>
        </nav>
    </div>
</header>
