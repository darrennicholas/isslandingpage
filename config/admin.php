<?php

return [
    'nav' => [
        [
            'label' => 'Dashboard',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'icon' => 'grid', 'active' => 'admin.dashboard'],
            ],
        ],
        [
            'label' => 'Konten Landing Page',
            'items' => [
                ['label' => 'Beranda', 'icon' => 'home', 'children' => [
                    ['label' => 'Hero / Banner', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.hero'], 'section' => 'home.hero', 'icon' => 'monitor'],
                    ['label' => 'Pencapaian', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.stats'], 'section' => 'home.stats', 'icon' => 'check'],
                    ['label' => 'Jangkauan Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.distribution'], 'section' => 'home.distribution', 'icon' => 'map-pin'],
                    ['label' => 'Kategori Produk', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.categories'], 'section' => 'home.categories', 'icon' => 'sliders'],
                    ['label' => 'Berita Terbaru', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.news'], 'section' => 'home.news', 'icon' => 'newspaper'],
                ]],
                ['label' => 'Tentang', 'icon' => 'info', 'children' => [
                    ['label' => 'Tentang Perusahaan', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.company'], 'section' => 'about.company', 'icon' => 'building'],
                    ['label' => 'Profil Perusahaan', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.profile'], 'section' => 'about.profile', 'icon' => 'globe'],
                    ['label' => 'Tonggak Sejarah', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.milestones'], 'section' => 'about.milestones', 'icon' => 'clock'],
                    ['label' => 'Profil Produk', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.mkcells'], 'section' => 'about.mkcells', 'icon' => 'flask'],
                    ['label' => 'Visi & Misi', 'route' => 'admin.content.vision-missions', 'section' => 'about.vision', 'icon' => 'lightbulb', 'active' => ['admin.content.vision-missions', 'admin.content.mission.*']],
                ]],
                ['label' => 'Produk', 'icon' => 'package', 'children' => [
                    ['label' => 'Produk Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'products.hero'], 'section' => 'products.hero', 'icon' => 'heart-pulse'],
                    ['label' => 'Portofolio Produk', 'route' => 'admin.content.edit', 'params' => ['section' => 'products.portfolio'], 'section' => 'products.portfolio', 'icon' => 'layers'],
                    ['label' => 'Bundling Paket', 'route' => 'admin.content.edit', 'params' => ['section' => 'products.bundles'], 'section' => 'products.bundles', 'icon' => 'plus'],
                    ['label' => 'Detail Bundling Paket', 'route' => 'admin.content.bundle.detail.index', 'section' => 'products.bundles.detail', 'icon' => 'eye'],
                    ['label' => 'Kategori Produk', 'route' => 'admin.content.product-category.index', 'section' => 'products.categories', 'icon' => 'hospital', 'active' => 'admin.content.product-category.*'],
                    ['label' => 'Daftar Produk', 'route' => 'admin.content.product.index', 'section' => 'products.catalog', 'icon' => 'tag', 'active' => 'admin.content.product.*'],
                    ['label' => 'Layanan Kami', 'route' => 'admin.content.service.index', 'section' => 'products.services', 'icon' => 'wrench', 'active' => 'admin.content.service.*'],
                    ['label' => 'Komparasi Produk', 'route' => 'admin.content.comparison.index', 'section' => 'products.comparison', 'icon' => 'shield-check', 'active' => 'admin.content.comparison.*'],
                ]],
                ['label' => 'Dokumentasi', 'icon' => 'chat', 'children' => [
                    ['label' => 'Berita & Artikel', 'route' => 'admin.content.edit', 'params' => ['section' => 'news.hero'], 'section' => 'news.hero', 'icon' => 'pencil'],
                    ['label' => 'Sorotan', 'route' => 'admin.content.edit', 'params' => ['section' => 'news.highlights'], 'section' => 'news.highlights', 'icon' => 'sparkles'],
                    ['label' => 'Ruang Publikasi', 'route' => 'admin.content.publication.index', 'section' => 'news.publications', 'icon' => 'mail'],
                ]],
                ['label' => 'Kontak', 'icon' => 'phone', 'children' => [
                    ['label' => 'Halaman Kontak Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'contact.page'], 'section' => 'contact.page', 'icon' => 'image'],
                    ['label' => 'Hubungi Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'contact.reach'], 'section' => 'contact.reach', 'icon' => 'chat'],
                    ['label' => 'Lokasi Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'contact.location'], 'section' => 'contact.location', 'icon' => 'map-pin'],
                ]],
                ['label' => 'Footer', 'icon' => 'layers', 'children' => [
                    ['label' => 'Informasi Kontak', 'route' => 'admin.content.edit', 'params' => ['section' => 'contact.info'], 'section' => 'contact.info', 'icon' => 'smartphone'],
                    ['label' => 'CTA Global', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.cta'], 'section' => 'home.cta', 'icon' => 'handshake'],
                    ['label' => 'Sosial Media & Footer', 'route' => 'admin.content.edit', 'params' => ['section' => 'contact.social'], 'section' => 'contact.social', 'icon' => 'instagram'],
                ]],
            ],
        ],
        [
            'label' => 'Media & SEO',
            'items' => [
                ['label' => 'Media Library', 'route' => 'admin.media.index', 'icon' => 'image', 'active' => 'admin.media.*'],
                ['label' => 'Pengaturan SEO', 'route' => 'admin.seo.index', 'icon' => 'search', 'active' => 'admin.seo.*'],
            ],
        ],
        [
            'label' => 'Administrasi',
            'items' => [
                ['label' => 'Pengguna', 'route' => 'admin.users', 'icon' => 'users', 'active' => 'admin.users'],
            ],
        ],
    ],
];
