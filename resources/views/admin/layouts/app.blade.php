<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex,nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', __('Dashboard')) | ISS Admin</title>

    <link rel="icon" href="{{ asset('favicon.png') }}?v=4" type="image/png">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lora:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="admin-shell h-[100svh] overflow-hidden bg-[#F5F8F6] font-sans text-[#21362D] antialiased">
    <div class="flex h-full">
        <aside data-admin-sidebar class="fixed inset-y-0 left-0 z-50 flex w-[276px] -translate-x-full flex-col border-r border-[#E3ECE7] bg-white transition-transform duration-200 lg:static lg:translate-x-0">
            <div class="flex h-[76px] shrink-0 items-center gap-3 border-b border-[#EEF3F0] px-4">
                <img src="{{ asset('images/iss-logo.png') }}" alt="Interskala Sehat Sejahtera" class="h-8 w-auto">
                <span class="min-w-0 border-l border-[#E3ECE7] pl-3">
                    <span class="block truncate text-[10px] font-extrabold uppercase tracking-[0.14em] text-[#5F7068]">CMS Landing</span>
                    <span class="mt-0.5 block truncate text-[9px] font-semibold uppercase tracking-[0.14em] text-forest-600">{{ __('Panel Admin') }}</span>
                </span>
            </div>

            <div class="px-3 pt-4">
                <label class="relative block">
                    <span class="sr-only">{{ __('Cari menu') }}</span>
                    <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-[#93A39C]" />
                    <input
                        type="search"
                        data-admin-search
                        placeholder="{{ __('Cari menu...') }}"
                        class="h-10 w-full rounded-[9px] border border-[#E1E9E4] bg-[#FAFCFB] pl-9 pr-9 text-xs text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                    >
                    <span class="pointer-events-none absolute right-2.5 top-1/2 -translate-y-1/2 rounded border border-[#E1E9E4] bg-white px-1.5 py-0.5 text-[9px] font-semibold text-[#9AA8A1]">/</span>
                </label>
            </div>

            <nav class="min-h-0 flex-1 overflow-y-auto px-2 pb-5 pt-4" aria-label="Navigasi admin" data-admin-nav>
                @foreach (config('admin.nav') as $section)
                    <div class="mb-5" data-admin-nav-section>
                        <p class="px-3 text-[10px] font-extrabold uppercase tracking-[0.16em] text-[#8C9B94]">{{ __($section['label']) }}</p>
                        <div class="mt-2 space-y-0.5">
                            @foreach ($section['items'] as $item)
                                @php
                                    $children = $item['children'] ?? [];
                                    $isExpanded = collect($children)->contains(fn ($child) => request()->route('section') === ($child['section'] ?? null)
                                        || (! empty($child['active']) && request()->routeIs($child['active'])));
                                    $isActive = ! empty($item['active'])
                                        && request()->routeIs($item['active'])
                                        && (empty($item['section']) || request()->route('section') === $item['section']);
                                    $href = isset($item['route']) ? route($item['route'], $item['params'] ?? []) : url($item['url'] ?? '/');
                                @endphp
                                @if ($children)
                                    <div data-admin-nav-group>
                                        <button
                                            type="button"
                                            data-admin-nav-item
                                            data-admin-nav-parent
                                            data-nav-label="{{ strtolower(__($item['label'])) }}"
                                            aria-expanded="{{ $isExpanded ? 'true' : 'false' }}"
                                            class="group flex h-[42px] w-full items-center gap-3 rounded-[7px] px-3 text-left text-[13px] transition {{ $isExpanded ? 'bg-forest-50 font-semibold text-forest-800' : 'font-medium text-[#4B5B54] hover:bg-[#F6F9F7] hover:text-forest-800' }}"
                                        >
                                            <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0 {{ $isExpanded ? 'text-forest-700' : 'text-[#8C9B94] group-hover:text-forest-700' }}" />
                                            <span class="truncate">{{ __($item['label']) }}</span>
                                            <x-icon name="chevron-down" class="ml-auto h-3.5 w-3.5 shrink-0 text-[#8C9B94] transition-transform {{ $isExpanded ? 'rotate-180' : '' }}" />
                                        </button>
                                        <div data-admin-nav-children class="ml-4 mt-1 space-y-0.5 border-l border-[#E3ECE7] pl-2 {{ $isExpanded ? '' : 'hidden' }}">
                                            @foreach ($children as $child)
                                                @php
                                                    $isChildActive = request()->route('section') === ($child['section'] ?? null)
                                                        || (! empty($child['active']) && request()->routeIs($child['active']));
                                                    $childHref = route($child['route'], $child['params'] ?? []);
                                                @endphp
                                                <a
                                                    href="{{ $childHref }}"
                                                    @if ($isChildActive) aria-current="page" @endif
                                                    data-admin-nav-item
                                                    data-nav-label="{{ strtolower(__($child['label'])) }}"
                                                    class="group relative flex h-[40px] items-center gap-3 rounded-[7px] px-3 text-[12px] transition {{ $isChildActive ? 'bg-forest-50 font-semibold text-forest-800' : 'font-medium text-[#5F7068] hover:bg-[#F6F9F7] hover:text-forest-800' }}"
                                                >
                                                    @if ($isChildActive)
                                                        <span class="absolute -left-[9px] top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-r bg-forest-600" aria-hidden="true"></span>
                                                    @endif
                                                    <x-icon :name="$child['icon']" class="h-4 w-4 shrink-0 {{ $isChildActive ? 'text-forest-700' : 'text-[#8C9B94] group-hover:text-forest-700' }}" />
                                                    <span class="truncate">{{ __($child['label']) }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @else
                                <a
                                    href="{{ $href }}"
                                    @if ($isActive) aria-current="page" @endif
                                    @if (! empty($item['external'])) target="_blank" rel="noopener noreferrer" @endif
                                    data-admin-nav-item
                                    data-nav-label="{{ strtolower(__($item['label'])) }}"
                                    class="group relative flex h-[42px] items-center gap-3 rounded-[7px] px-3 text-[13px] transition {{ $isActive ? 'bg-forest-50 font-semibold text-forest-800' : 'font-medium text-[#4B5B54] hover:bg-[#F6F9F7] hover:text-forest-800' }}"
                                >
                                    @if ($isActive)
                                        <span class="absolute left-0 top-1/2 h-5 w-[3px] -translate-y-1/2 rounded-r bg-forest-600" aria-hidden="true"></span>
                                    @endif
                                    <x-icon :name="$item['icon']" class="h-[18px] w-[18px] shrink-0 {{ $isActive ? 'text-forest-700' : 'text-[#8C9B94] group-hover:text-forest-700' }}" />
                                    <span class="truncate">{{ __($item['label']) }}</span>
                                    @if (! empty($item['external']))
                                        <x-icon name="arrow-up-right" class="ml-auto h-3 w-3 shrink-0 text-[#B2BDB7]" />
                                    @endif
                                </a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @endforeach
            </nav>
        </aside>

        <div data-admin-overlay class="fixed inset-0 z-40 hidden bg-forest-950/40 lg:hidden" aria-hidden="true"></div>

        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-[68px] shrink-0 items-center gap-3 border-b border-[#E3ECE7] bg-white px-4 sm:px-6">
                <button type="button" data-admin-toggle class="grid h-10 w-10 shrink-0 place-items-center rounded-[8px] border border-[#E1E9E4] text-[#4B5B54] transition hover:border-forest-300 hover:bg-forest-50 lg:hidden" aria-label="{{ __('Buka menu') }}" aria-expanded="false">
                    <x-icon name="menu" class="h-5 w-5" />
                </button>

                <label class="relative hidden w-full max-w-[420px] sm:block">
                    <span class="sr-only">{{ __('Cari menu') }}</span>
                    <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-[#93A39C]" />
                    <input
                        type="search"
                        data-admin-search
                        placeholder="{{ __('Cari menu...') }}"
                        class="h-10 w-full rounded-[10px] border border-[#E1E9E4] bg-[#FAFCFB] pl-10 pr-4 text-xs text-[#21362D] placeholder:text-[#9AA8A1] focus:border-forest-500 focus:outline-none focus:ring-2 focus:ring-forest-500/10"
                    >
                </label>

                <div class="ml-auto flex items-center gap-2">
                    <a href="{{ url('/') }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-10 items-center gap-2 rounded-[8px] border border-[#DDE7E1] bg-white px-3.5 text-xs font-bold text-[#21362D] transition hover:border-forest-300 hover:bg-forest-50">
                        <x-icon name="arrow-up-right" class="h-4 w-4 text-forest-700" />
                        <span class="hidden sm:inline">{{ __('Lihat Website') }}</span>
                    </a>

                    <div class="relative" data-admin-user>
                        <button type="button" data-admin-user-toggle class="flex items-center gap-2.5 rounded-[8px] p-1.5 transition hover:bg-[#F4F8F6]" aria-expanded="false">
                            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-forest-700 text-xs font-extrabold text-white">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                            <span class="hidden text-left sm:block">
                                <span class="block max-w-[150px] truncate text-xs font-bold text-forest-950">{{ auth()->user()->name }}</span>
                                <span class="mt-0.5 block text-[10px] text-[#8C9B94]">{{ auth()->user()->is_admin ? __('Administrator') : __('Pengguna') }}</span>
                            </span>
                            <x-icon name="chevron-down" class="hidden h-3.5 w-3.5 text-[#8C9B94] sm:block" />
                        </button>

                        <div data-admin-user-panel class="absolute right-0 top-[calc(100%+8px)] z-50 hidden w-60 overflow-hidden rounded-[10px] border border-[#E3ECE7] bg-white p-1.5 shadow-[0_20px_45px_-25px_rgba(11,51,39,0.45)]">
                            <div class="px-3 py-2.5">
                                <p class="text-xs font-bold text-forest-950">{{ auth()->user()->name }}</p>
                                <p class="mt-0.5 truncate text-[10px] text-[#8C9B94]">{{ auth()->user()->email }}</p>
                            </div>
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="flex w-full items-center gap-2 rounded-[7px] px-3 py-2 text-left text-xs font-semibold text-red-600 transition hover:bg-red-50">
                                    <x-icon name="logout" class="h-4 w-4" />
                                    {{ __('Keluar') }}
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="min-h-0 flex-1 overflow-y-auto p-4 sm:p-6 lg:p-7">
                @php
                    $showContentLocaleTabs = request()->routeIs('admin.content.*')
                        && ! in_array(request()->route()?->getName(), [
                            'admin.content.product.index',
                            'admin.content.product-detail.index',
                            'admin.content.product-category.index',
                            'admin.content.service.index',
                            'admin.content.comparison.index',
                            'admin.content.publication.index',
                            'admin.content.bundle.detail.index',
                            'admin.content.vision-missions',
                        ], true)
                        && ! in_array(request()->route('section'), [
                            'home.hero',
                            'home.categories',
                            'home.news',
                            'about.missions',
                            'products.bundles',
                        ], true);
                @endphp
                @if ($showContentLocaleTabs)
                    <div data-content-locale-tabs class="mx-auto mb-3 hidden w-full max-w-[1400px]">
                        <div class="inline-flex w-fit rounded-[9px] bg-[#EDF4F0] p-1" role="tablist" aria-label="Bahasa konten">
                            <a
                                href="{{ route('admin.content-language', 'id') }}"
                                role="tab"
                                aria-selected="{{ session('cms_content_locale', 'id') === 'id' ? 'true' : 'false' }}"
                                class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'id' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}"
                            >Bahasa Indonesia <span class="{{ session('cms_content_locale', 'id') === 'id' ? 'text-green-200' : 'text-red-500' }}">*</span></a>
                            <a
                                href="{{ route('admin.content-language', 'en') }}"
                                role="tab"
                                aria-selected="{{ session('cms_content_locale', 'id') === 'en' ? 'true' : 'false' }}"
                                class="rounded-[8px] px-4 py-2.5 text-[13px] font-bold transition {{ session('cms_content_locale', 'id') === 'en' ? 'bg-forest-700 text-white shadow-[0_3px_10px_-4px_rgba(27,115,85,0.55)]' : 'text-[#5F7068] hover:bg-white/80 hover:text-forest-800' }}"
                            >Bahasa Inggris</a>
                        </div>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        const adminSidebar = document.querySelector('[data-admin-sidebar]');
        const adminOverlay = document.querySelector('[data-admin-overlay]');
        const adminToggle = document.querySelector('[data-admin-toggle]');

        const setAdminSidebar = (open) => {
            if (!adminSidebar || !adminOverlay) return;

            adminSidebar.classList.toggle('-translate-x-full', !open);
            adminOverlay.classList.toggle('hidden', !open);
            adminToggle?.setAttribute('aria-expanded', String(open));
        };

        adminToggle?.addEventListener('click', () => {
            setAdminSidebar(adminSidebar.classList.contains('-translate-x-full'));
        });
        adminOverlay?.addEventListener('click', () => setAdminSidebar(false));
        adminSidebar?.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setAdminSidebar(false));
        });

        const adminSearchInputs = [...document.querySelectorAll('[data-admin-search]')];

        const placeContentLocaleTabs = () => {
            const tabs = document.querySelector('[data-content-locale-tabs]');
            if (!tabs) return;

            const slots = [...document.querySelectorAll('[data-content-locale-tabs-slot]')];
            const slot = slots.find((element) => element.offsetParent !== null) ?? slots[0];

            if (slot) {
                slot.appendChild(tabs);
                tabs.classList.remove('hidden', 'mx-auto', 'mb-3', 'max-w-[1400px]');
                return;
            }

            const editorHeading = document.querySelector('main form h2');
            const editorDescription = editorHeading?.nextElementSibling?.matches('p') ? editorHeading.nextElementSibling : editorHeading;

            if (editorDescription) {
                editorDescription.insertAdjacentElement('afterend', tabs);
            }

            tabs.classList.remove('hidden');
        };

        const bindContentLocaleTabs = () => {
            document.querySelectorAll('[data-content-locale-tabs] a[role="tab"]').forEach((link) => {
                link.addEventListener('click', async (event) => {
                    event.preventDefault();

                    if (link.getAttribute('aria-selected') === 'true') {
                        return;
                    }

                    const currentMain = document.querySelector('main');
                    const scrollTop = currentMain?.scrollTop ?? 0;

                    try {
                        await fetch(link.href, {
                            credentials: 'same-origin',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        });

                        const response = await fetch(window.location.href, {
                            credentials: 'same-origin',
                            headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        });

                        if (!response.ok) {
                            throw new Error('Locale switch failed');
                        }

                        const html = await response.text();
                        const nextDocument = new DOMParser().parseFromString(html, 'text/html');
                        const nextMain = nextDocument.querySelector('main');

                        if (!nextMain) {
                            throw new Error('Unexpected locale response');
                        }

                        currentMain.replaceWith(nextMain);
                        document.title = nextDocument.title;
                        placeContentLocaleTabs();
                        bindContentLocaleTabs();
                        nextMain.scrollTop = scrollTop;

                        nextMain.querySelectorAll('script').forEach((oldScript) => {
                            const script = document.createElement('script');
                            [...oldScript.attributes].forEach((attribute) => script.setAttribute(attribute.name, attribute.value));

                            if (oldScript.src) {
                                script.src = oldScript.src;
                            } else {
                                // shortcut: isolate each re-run inline script so const declarations do not collide across locale switches.
                                script.textContent = `(function () {\n${oldScript.textContent}\n})();`;
                            }

                            oldScript.replaceWith(script);
                        });
                    } catch {
                        window.location.reload();
                    }
                });
            });
        };

        placeContentLocaleTabs();
        bindContentLocaleTabs();

        const adminNavItems = [...document.querySelectorAll('[data-admin-nav-item]')];
        const adminNavSections = [...document.querySelectorAll('[data-admin-nav-section]')];
        const adminNavParents = [...document.querySelectorAll('[data-admin-nav-parent]')];

        adminNavParents.forEach((parent) => {
            parent.addEventListener('click', () => {
                const children = parent.nextElementSibling;
                const expanded = parent.getAttribute('aria-expanded') === 'true';

                parent.setAttribute('aria-expanded', String(!expanded));
                parent.querySelector('svg:last-child')?.classList.toggle('rotate-180', !expanded);
                children?.classList.toggle('hidden', expanded);
            });
        });

        const filterAdminNav = (value) => {
            const query = value.trim().toLocaleLowerCase();

            adminNavItems.forEach((item) => {
                const isParent = item.hasAttribute('data-admin-nav-parent');
                const children = isParent ? item.nextElementSibling?.querySelectorAll('[data-admin-nav-item]') : null;
                const hasMatchingChild = [...(children ?? [])].some((child) => child.dataset.navLabel.includes(query));
                const matches = item.dataset.navLabel.includes(query);

                item.classList.toggle('hidden', query !== '' && !matches && !hasMatchingChild);

                if (isParent && children) {
                    children.forEach((child) => child.classList.toggle('hidden', query !== '' && !matches && !child.dataset.navLabel.includes(query)));
                    const childList = item.nextElementSibling;
                    const showChildren = query === '' ? item.getAttribute('aria-expanded') === 'true' : matches || hasMatchingChild;
                    childList.classList.toggle('hidden', !showChildren);
                }
            });
            adminNavSections.forEach((section) => {
                const hasVisibleItem = [...section.querySelectorAll('[data-admin-nav-item]')].some((item) => !item.classList.contains('hidden'));
                section.classList.toggle('hidden', !hasVisibleItem);
            });
        };

        adminSearchInputs.forEach((input) => {
            input.addEventListener('input', () => {
                adminSearchInputs.forEach((other) => {
                    if (other !== input) other.value = input.value;
                });
                filterAdminNav(input.value);
            });
        });

        const liveImageUrls = new WeakMap();
        const findUploadPreview = (input) => {
            const form = input.closest('form');
            let branch = input;

            while (branch.parentElement && branch.parentElement !== form) {
                const parent = branch.parentElement;
                const preview = [...parent.children].find((sibling) => sibling !== branch
                    && (sibling.matches('img, [data-image-preview]') || sibling.querySelector('img, [data-image-preview], svg')));

                if (preview) {
                    const image = preview.matches('img') ? preview : preview.querySelector('img, [data-image-preview]');

                    if (image) {
                        return image;
                    }

                    const icon = preview.querySelector('svg');
                    const placeholder = icon?.parentElement;

                    if (placeholder) {
                        const image = document.createElement('img');
                        image.alt = '';
                        image.className = 'h-full w-full object-cover';
                        placeholder.replaceChildren(image);

                        return image;
                    }
                }

                branch = parent;
            }

            return null;
        };

        document.addEventListener('change', (event) => {
            const input = event.target;

            if (!(input instanceof HTMLInputElement) || input.type !== 'file' || input.multiple) {
                return;
            }

            const file = input.files?.[0];

            if (!file?.type.startsWith('image/')) {
                return;
            }

            const previousUrl = liveImageUrls.get(input);

            if (previousUrl) {
                URL.revokeObjectURL(previousUrl);
            }

            const previewUrl = URL.createObjectURL(file);
            liveImageUrls.set(input, previewUrl);
            const preview = findUploadPreview(input);

            if (preview) {
                preview.src = previewUrl;
            }

            const previewKey = input.dataset.liveImageInput;

            if (previewKey) {
                document.querySelectorAll(`[data-live-image-preview="${previewKey}"]`).forEach((image) => {
                    image.src = previewUrl;
                });
            }
        });

        const adminUser = document.querySelector('[data-admin-user]');
        const adminUserToggle = document.querySelector('[data-admin-user-toggle]');
        const adminUserPanel = document.querySelector('[data-admin-user-panel]');

        adminUserToggle?.addEventListener('click', () => {
            const open = adminUserPanel.classList.contains('hidden');
            adminUserPanel.classList.toggle('hidden', !open);
            adminUserToggle.setAttribute('aria-expanded', String(open));
        });

        document.addEventListener('click', (event) => {
            if (adminUser && !adminUser.contains(event.target)) {
                adminUserPanel?.classList.add('hidden');
                adminUserToggle?.setAttribute('aria-expanded', 'false');
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setAdminSidebar(false);
                adminUserPanel?.classList.add('hidden');
                adminUserToggle?.setAttribute('aria-expanded', 'false');
            }

            if (event.key === '/' && !['INPUT', 'TEXTAREA'].includes(event.target.tagName)) {
                event.preventDefault();
                adminSearchInputs[0]?.focus();
            }
        });
    </script>

    @stack('scripts')
    @include('partials.admin-global-feedback')
</body>
</html>
