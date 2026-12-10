<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ __('Masuk Admin') }} | ISS</title>

    <link rel="icon" href="{{ asset('favicon.png') }}?v=4" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="h-[100svh] overflow-hidden bg-[#EFF3F0] font-sans text-[#12241D] antialiased">
    <main class="flex h-full items-center justify-center p-3 sm:p-6 lg:p-8">
        <div class="grid h-full max-h-[800px] w-full max-w-[1240px] grid-rows-[auto_minmax(0,1fr)] overflow-hidden rounded-[22px] bg-white shadow-[0_30px_90px_-45px_rgba(11,51,39,0.5)] sm:rounded-[24px] lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:grid-rows-1">
            <aside class="relative flex flex-col justify-between overflow-hidden bg-forest-950 px-6 py-5 text-white sm:px-10 sm:py-7 lg:min-h-0 lg:px-12 lg:py-[clamp(2rem,4.5vh,4rem)]">
                <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-forest-500/15 blur-3xl" aria-hidden="true"></div>
                <div class="pointer-events-none absolute -bottom-32 -left-24 h-80 w-80 rounded-full bg-forest-400/10 blur-3xl" aria-hidden="true"></div>

                <div class="relative flex items-center gap-4">
                    <span class="inline-flex shrink-0 items-center">
                        <img src="{{ asset('images/iss-logo-transparent.png') }}" alt="Interskala Sehat Sejahtera" class="h-9 w-auto sm:h-10">
                    </span>
                    <div>
                        <p class="text-[19px] font-extrabold leading-tight tracking-[-0.02em] sm:text-[22px]">CMS Landing</p>
                        <p class="mt-1 text-[10px] font-semibold uppercase tracking-[0.16em] text-forest-300 sm:text-[11px]">{{ __('Admin Panel') }}</p>
                    </div>
                </div>

                <div class="relative mt-12 hidden max-w-[400px] lg:mt-0 lg:block">
                    <h1 class="text-[clamp(2rem,5.2vh,3.1rem)] font-extrabold leading-[1.12] tracking-[-0.035em]">
                        {{ __('Kelola konten') }} <span class="text-forest-300">{{ __('website perusahaan.') }}</span>
                    </h1>
                </div>

                <p class="relative mt-10 hidden text-[11px] text-white/40 lg:block">&copy; {{ date('Y') }} PT Interskala Sehat Sejahtera</p>
            </aside>

            <section class="flex min-h-0 items-center justify-center overflow-hidden px-6 py-6 sm:px-10 sm:py-8 lg:px-14 lg:py-[clamp(1.5rem,4vh,3.5rem)]">
                <div class="w-full max-w-[470px]">
                    <h2 class="text-[clamp(1.7rem,4.5vh,2.55rem)] font-extrabold leading-tight tracking-[-0.035em] text-[#12241D]">
                        {{ __('Masuk ke Admin Panel') }}
                    </h2>
                    <p class="mt-2 text-sm leading-6 text-[#7B8A83] sm:text-[15px] sm:leading-7">
                        {{ __('Kelola konten landing page company profile.') }}
                    </p>

                    @if ($errors->any())
                        <div class="mt-4 rounded-[12px] border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">
                            <p class="font-semibold">{{ __('Gagal masuk.') }}</p>
                            <p class="mt-1">{{ $errors->first() }}</p>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('admin.login.store') }}" class="mt-6 space-y-4 lg:mt-8 lg:space-y-5">
                        @csrf

                        <div>
                            <label for="email" class="block text-[13px] font-bold text-[#21362D] sm:text-[14px]">
                                {{ __('Alamat Email') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative mt-2">
                                <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#93A39C]" />
                                <input
                                    id="email"
                                    name="email"
                                    type="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="hama@perusahaan.co.id"
                                    class="h-[clamp(52px,7vh,60px)] w-full rounded-[12px] border bg-white pl-12 pr-4 text-[15px] text-[#12241D] placeholder:text-[#A1AFA8] transition focus:border-forest-500 focus:outline-none focus:ring-4 focus:ring-forest-500/10 @error('email') border-red-400 @else border-[#D6E0DA] @enderror"
                                >
                            </div>
                        </div>

                        <div>
                            <label for="password" class="block text-[13px] font-bold text-[#21362D] sm:text-[14px]">
                                {{ __('Kata Sandi') }} <span class="text-red-500">*</span>
                            </label>
                            <div class="relative mt-2">
                                <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-5 w-5 -translate-y-1/2 text-[#93A39C]" />
                                <input
                                    id="password"
                                    name="password"
                                    type="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="{{ __('Masukkan kata sandi') }}"
                                    class="h-[clamp(52px,7vh,60px)] w-full rounded-[12px] border bg-white pl-12 pr-14 text-[15px] text-[#12241D] placeholder:text-[#A1AFA8] transition focus:border-forest-500 focus:outline-none focus:ring-4 focus:ring-forest-500/10 @error('password') border-red-400 @else border-[#D6E0DA] @enderror"
                                >
                                <button
                                    type="button"
                                    data-password-toggle
                                    aria-label="{{ __('Tampilkan kata sandi') }}"
                                    aria-pressed="false"
                                    class="absolute right-3 top-1/2 grid h-9 w-9 -translate-y-1/2 place-items-center rounded-full text-[#93A39C] transition hover:bg-forest-50 hover:text-forest-700"
                                >
                                    <x-icon name="eye" class="h-5 w-5" />
                                </button>
                            </div>
                        </div>

                        <div class="pt-1.5">
                            <button
                                type="submit"
                                class="inline-flex h-[52px] items-center justify-center gap-2.5 rounded-[12px] bg-forest-700 px-8 text-[15px] font-bold text-white shadow-[0_16px_32px_-18px_rgba(27,115,85,0.85)] transition hover:bg-forest-800 focus:outline-none focus:ring-4 focus:ring-forest-500/25"
                            >
                                {{ __('Masuk') }}
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                        </div>
                    </form>
                </div>
            </section>
        </div>
    </main>

    <script>
        document.querySelector('[data-password-toggle]')?.addEventListener('click', function () {
            const input = document.getElementById('password');
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';
            this.setAttribute('aria-pressed', String(show));
            this.setAttribute('aria-label', show ? '{{ __('Sembunyikan kata sandi') }}' : '{{ __('Tampilkan kata sandi') }}');
        });
    </script>

    @include('partials.admin-global-feedback')
</body>
</html>
