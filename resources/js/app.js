import './dropdown';

const header = document.getElementById('site-header');
const menuButton = document.getElementById('menu-toggle');
const mobileMenu = document.getElementById('mobile-menu');
const menuIconOpen = document.getElementById('menu-icon-open');
const menuIconClose = document.getElementById('menu-icon-close');

const setMenu = (open) => {
    if (!menuButton || !mobileMenu) return;

    mobileMenu.classList.toggle('hidden', !open);
    menuButton.setAttribute('aria-expanded', String(open));
    menuIconOpen?.classList.toggle('hidden', open);
    menuIconClose?.classList.toggle('hidden', !open);
};

menuButton?.addEventListener('click', () => {
    setMenu(mobileMenu.classList.contains('hidden'));
});

mobileMenu?.querySelectorAll('a').forEach((link) => {
    link.addEventListener('click', () => setMenu(false));
});

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') setMenu(false);
});

const onScroll = () => header?.classList.toggle('is-scrolled', window.scrollY > 8);
onScroll();
window.addEventListener('scroll', onScroll, { passive: true });

const dots = [...document.querySelectorAll('[data-city-dot]')];
const chips = [...document.querySelectorAll('[data-city-chip]')];

const activateCity = (city) => {
    dots.forEach((dot) => dot.classList.toggle('is-active', dot.dataset.cityDot === city));
    chips.forEach((chip) => {
        const active = chip.dataset.cityChip === city;
        chip.classList.toggle('is-active', active);
        chip.setAttribute('aria-pressed', String(active));
    });
};

chips.forEach((chip) => chip.addEventListener('click', () => activateCity(chip.dataset.cityChip)));
dots.forEach((dot) => dot.addEventListener('click', () => activateCity(dot.dataset.cityDot)));

if (dots.length > 0) {
    activateCity(dots.find((dot) => dot.classList.contains('is-active'))?.dataset.cityDot ?? dots[0].dataset.cityDot);
}

const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

const animateCount = (element) => {
    const target = Number(element.dataset.count ?? 0);
    const suffix = element.dataset.suffix ?? '';
    const duration = 1200;
    const start = performance.now();

    const tick = (now) => {
        const progress = Math.min((now - start) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        element.textContent = `${Math.round(target * eased)}${suffix}`;

        if (progress < 1) requestAnimationFrame(tick);
    };

    requestAnimationFrame(tick);
};

const counters = document.querySelectorAll('[data-count]');

if (counters.length > 0) {
    if (reduceMotion) {
        counters.forEach((counter) => {
            counter.textContent = `${counter.dataset.count}${counter.dataset.suffix ?? ''}`;
        });
    } else {
        const counterObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    animateCount(entry.target);
                    observer.unobserve(entry.target);
                });
            },
            { threshold: 0.5 },
        );

        counters.forEach((counter) => counterObserver.observe(counter));
    }
}

if (!document.body.classList.contains('admin-shell')) {
    const landingMain = document.querySelector('main');

    if (landingMain) {
        const isHome = Boolean(landingMain.querySelector('[data-hero]'));

        if (isHome) {
            landingMain.querySelectorAll(':scope > section:not([data-hero])').forEach((section) => {
                if (!section.hasAttribute('data-reveal')) {
                    section.setAttribute('data-reveal', '');
                }
            });
        }

        landingMain.querySelectorAll('section article').forEach((card, index) => {
            if (card.hasAttribute('data-reveal')) return;

            card.setAttribute('data-reveal', '');
            card.style.transitionDelay = `${Math.min(index % 4, 3) * 70}ms`;
        });

        const firstHero = landingMain.querySelector(':scope > section, :scope > header');

        if (!isHome) {
            firstHero?.querySelectorAll('h1, nav').forEach((element, index) => {
                element.classList.add('hero-enter');
                element.style.animationDelay = `${100 + index * 90}ms`;
            });

            landingMain.querySelectorAll(':scope > section .grid > *').forEach((element, index) => {
                if (element.hasAttribute('data-reveal')) return;

                element.setAttribute('data-reveal', '');
                element.style.transitionDelay = `${Math.min(index % 6, 5) * 55}ms`;
            });

            landingMain.querySelectorAll(':scope > section h1, :scope > section h2, :scope > section h3, :scope > section p, :scope > section img, :scope > section svg').forEach((element, index) => {
                if (element.closest('[data-reveal]') || firstHero?.contains(element)) return;
                if (element.classList.contains('landing-hero-bg') || element.classList.contains('hero-slide')) return;

                element.setAttribute('data-reveal', '');
                element.style.transitionDelay = `${Math.min(index % 6, 5) * 55}ms`;
            });

            const profileSection = landingMain.querySelector('section[aria-labelledby="profile-title"]');
            const profileGrid = profileSection?.querySelector('.grid');
            const profileText = profileGrid?.querySelector(':scope > div');

            if (profileText) {
                profileText.removeAttribute('data-reveal');
                profileText.style.transitionDelay = '';

                profileText.querySelectorAll('p, h2, h3').forEach((element, index) => {
                    element.setAttribute('data-reveal', '');
                    element.classList.add('reveal-from-bottom');
                    element.style.transitionDelay = `${index * 70}ms`;
                });
            }

            const profileImage = profileGrid?.querySelector(':scope > img');

            if (profileImage) {
                profileImage.setAttribute('data-reveal', '');
                profileImage.classList.add('reveal-from-bottom');
                profileImage.style.transitionDelay = '140ms';
            }

            const markDirectional = (elements, direction, step = 70) => {
                [...elements].forEach((element, index) => {
                    element.setAttribute('data-reveal', '');
                    element.classList.add(direction);
                    element.style.transitionDelay = `${index * step}ms`;
                });
            };

            const portfolioGrid = landingMain.querySelector('section[aria-labelledby="portfolio-title"] .grid');

            if (portfolioGrid) {
                const textColumn = portfolioGrid.querySelector(':scope > div');

                if (textColumn) {
                    textColumn.removeAttribute('data-reveal');
                    markDirectional(textColumn.querySelectorAll('p, h2, h3'), 'reveal-from-left');
                }

                const panelColumn = portfolioGrid.lastElementChild;

                if (panelColumn && panelColumn !== textColumn) {
                    panelColumn.removeAttribute('data-reveal');
                    markDirectional(panelColumn.querySelectorAll(':scope > div, h3, p, img'), 'reveal-from-right');
                }
            }

            const highlightSection = landingMain.querySelector('section[aria-labelledby="featured-title"]');

            if (highlightSection) {
                const header = highlightSection.querySelector(':scope > div > div.flex');
                const headerLink = header?.querySelector(':scope > a');

                if (header) {
                    markDirectional(header.querySelectorAll('p, h2'), 'reveal-from-left');
                }

                if (headerLink) {
                    markDirectional([headerLink], 'reveal-from-right', 0);
                }

                const highlightGrid = highlightSection.querySelector(':scope > div > div.grid');
                const featuredCard = highlightGrid?.querySelector(':scope > a');

                if (featuredCard) {
                    markDirectional([featuredCard], 'reveal-from-left', 0);
                }

                const rightColumn = highlightGrid?.querySelector(':scope > div');

                if (rightColumn) {
                    rightColumn.removeAttribute('data-reveal');
                    markDirectional(rightColumn.querySelectorAll(':scope > a, :scope > div'), 'reveal-from-right');
                }
            }
        }

        const hero = landingMain.querySelector('[data-hero]');

        if (hero) {
            hero.querySelectorAll('h1, p, a').forEach((element, index) => {
                element.classList.add('hero-enter');
                element.style.animationDelay = `${120 + Math.min(index, 6) * 90}ms`;
            });
        }

        landingMain.querySelectorAll('section > img, header > div > img').forEach((image) => {
            if (!image.classList.contains('absolute') || !image.classList.contains('object-cover')) return;
            image.classList.add('landing-hero-bg');
        });
    }
}

const revealItems = document.querySelectorAll('[data-reveal]');
let revealObserver = null;

if (revealItems.length > 0) {
    if (reduceMotion) {
        revealItems.forEach((item) => item.classList.add('is-visible'));
    } else {
        revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (!entry.isIntersecting) return;

                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.1 },
        );

        revealItems.forEach((item) => revealObserver.observe(item));
    }
}

window.addEventListener('pageshow', (event) => {
    if (!event.persisted || !revealObserver) return;

    document.querySelectorAll('[data-reveal].is-visible').forEach((item) => {
        item.classList.remove('is-visible');
        revealObserver.observe(item);
    });
});

const heroSlides = [...document.querySelectorAll('.hero-slide')];
const heroSection = document.querySelector('[data-hero]');

if (heroSlides.length > 1) {
    let activeSlide = 0;
    let slideTimer = null;

    const showSlide = (index) => {
        heroSlides.forEach((slide, slideIndex) => {
            slide.classList.toggle('is-active', slideIndex === index);
        });
    };

    const stopSlideshow = () => {
        if (slideTimer) {
            clearInterval(slideTimer);
            slideTimer = null;
        }
    };

    const startSlideshow = () => {
        stopSlideshow();
        slideTimer = setInterval(() => {
            activeSlide = (activeSlide + 1) % heroSlides.length;
            showSlide(activeSlide);
        }, 5000);
    };

    heroSection?.addEventListener('focusin', stopSlideshow);
    heroSection?.addEventListener('focusout', startSlideshow);
    document.addEventListener('visibilitychange', () => {
        document.hidden ? stopSlideshow() : startSlideshow();
    });

    startSlideshow();
}

const catalogTabs = [...document.querySelectorAll('[data-tab-target]')];
const catalogPanels = [...document.querySelectorAll('[data-tab-panel]')];

catalogTabs.forEach((tab) => {
    tab.addEventListener('click', () => {
        const target = tab.dataset.tabTarget;

        catalogTabs.forEach((item) => {
            const active = item === tab;
            item.classList.toggle('is-active', active);
            item.setAttribute('aria-selected', String(active));
        });
        catalogPanels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.tabPanel !== target));
    });
});

if (window.location.hash === '#layanan') {
    document.querySelector('[data-tab-target="services"]')?.click();
}

const newsFilters = [...document.querySelectorAll('[data-news-filter]')];
const newsCards = [...document.querySelectorAll('[data-news-card]')];
const newsCount = document.querySelector('[data-news-count]');

newsFilters.forEach((filter) => {
    filter.addEventListener('click', () => {
        const type = filter.dataset.newsFilter;
        let visible = 0;

        newsFilters.forEach((item) => item.classList.toggle('is-active', item === filter));
        newsCards.forEach((card) => {
            const show = type === 'all' || card.dataset.newsCard === type;
            card.classList.toggle('hidden', !show);
            if (show) visible++;
        });

        if (newsCount) {
            newsCount.textContent = `${visible} publikasi ditemukan.`;
        }
    });
});

const productFilters = [...document.querySelectorAll('[data-product-filter]')];
const productCards = [...document.querySelectorAll('[data-product-card]')];
const productCounts = [...document.querySelectorAll('[data-product-count]')];
const productEmpty = document.querySelector('[data-product-empty]');
const productSearch = document.querySelector('[data-product-search]');
const productCategory = document.querySelector('[data-product-category]');
let activeProductFilter = 'all';

const applyProductFilter = (type = activeProductFilter) => {
    activeProductFilter = type;
    const query = productSearch?.value.trim().toLocaleLowerCase() ?? '';
    let visible = 0;

    productFilters.forEach((filter) => {
        const reset = filter.dataset.productFilter === 'all';
        filter.classList.toggle('is-active', reset ? type === 'all' : filter.dataset.productFilter === type);
    });

    productCards.forEach((card) => {
        const matchesCategory = type === 'all' || card.dataset.productCard === type;
        const matchesSearch = (card.dataset.productName ?? '').toLocaleLowerCase().includes(query);
        const show = matchesCategory && matchesSearch;
        card.classList.toggle('hidden', !show);
        if (show) visible++;
    });

    productCounts.forEach((count) => {
        count.textContent = visible;
    });

    productEmpty?.classList.toggle('hidden', visible > 0);
};

productFilters.forEach((filter) => {
    filter.addEventListener('click', () => applyProductFilter(filter.dataset.productFilter));
});

productCategory?.addEventListener('change', () => applyProductFilter(productCategory.value));
productSearch?.addEventListener('input', () => applyProductFilter());
document.querySelector('[data-product-reset]')?.addEventListener('click', () => {
    if (productSearch) productSearch.value = '';
    if (productCategory) {
        productCategory.value = 'all';
        productCategory.dispatchEvent(new Event('change', { bubbles: true }));
    }
    applyProductFilter('all');
});

applyProductFilter();

const compareColumns = [...document.querySelectorAll('[data-compare-column]')];

compareColumns.forEach((column) => {
    const select = column.querySelector('[data-compare-select]');
    const panels = [...column.querySelectorAll('[data-compare-panel]')];

    const showPanel = () => {
        panels.forEach((panel) => panel.classList.toggle('hidden', panel.dataset.comparePanel !== select?.value));
    };

    select?.addEventListener('change', showPanel);
    showPanel();
});
