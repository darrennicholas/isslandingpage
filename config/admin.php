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
                    ['label' => 'Hero / Banner', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.hero'], 'section' => 'home.hero', 'icon' => 'image'],
                    ['label' => 'Pencapaian', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.stats'], 'section' => 'home.stats', 'icon' => 'layers'],
                    ['label' => 'Jangkauan Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.distribution'], 'section' => 'home.distribution', 'icon' => 'map-pin'],
                    ['label' => 'Kategori Produk', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.categories'], 'section' => 'home.categories', 'icon' => 'package'],
                    ['label' => 'Berita Terbaru', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.news'], 'section' => 'home.news', 'icon' => 'newspaper'],
                ]],
                ['label' => 'Tentang', 'icon' => 'building', 'children' => [
                    ['label' => 'Tentang Perusahaan', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.company'], 'section' => 'about.company', 'icon' => 'building'],
                    ['label' => 'Profil Perusahaan', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.profile'], 'section' => 'about.profile', 'icon' => 'info'],
                    ['label' => 'Tonggak Sejarah', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.milestones'], 'section' => 'about.milestones', 'icon' => 'clock'],
                    ['label' => 'Profil Produk', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.mkcells'], 'section' => 'about.mkcells', 'icon' => 'package'],
                    ['label' => 'Visi', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.vision'], 'section' => 'about.vision', 'icon' => 'lightbulb'],
                    ['label' => 'Misi', 'route' => 'admin.content.edit', 'params' => ['section' => 'about.missions'], 'section' => 'about.missions', 'icon' => 'flag'],
                ]],
                ['label' => 'Produk', 'icon' => 'package', 'children' => [
                    ['label' => 'Produk Kami', 'route' => 'admin.content.edit', 'params' => ['section' => 'products.hero'], 'section' => 'products.hero', 'icon' => 'package'],
                    ['label' => 'Portofolio Produk', 'route' => 'admin.content.edit', 'params' => ['section' => 'products.portfolio'], 'section' => 'products.portfolio', 'icon' => 'layers'],
                    ['label' => 'Bundling Paket', 'route' => 'admin.content.edit', 'params' => ['section' => 'products.bundles'], 'section' => 'products.bundles', 'icon' => 'package'],
                    ['label' => 'Detail Bundling Paket', 'route' => 'admin.content.bundle.detail.index', 'section' => 'products.bundles.detail', 'icon' => 'eye'],
                    ['label' => 'Kategori Produk', 'route' => 'admin.content.product-category.index', 'section' => 'products.categories', 'icon' => 'layers'],
                    ['label' => 'Layanan Kami', 'route' => 'admin.content.service.index', 'section' => 'products.services', 'icon' => 'wrench'],
                    ['label' => 'Komparasi Produk', 'route' => 'admin.content.comparison.index', 'section' => 'products.comparison', 'icon' => 'layers'],
                ]],
                ['label' => 'Dokumentasi', 'icon' => 'newspaper', 'children' => [
                    ['label' => 'Berita & Artikel', 'route' => 'admin.content.edit', 'params' => ['section' => 'news.hero'], 'section' => 'news.hero', 'icon' => 'newspaper'],
                    ['label' => 'Sorotan', 'route' => 'admin.content.edit', 'params' => ['section' => 'news.highlights'], 'section' => 'news.highlights', 'icon' => 'eye'],
                    ['label' => 'Ruang Publikasi', 'route' => 'admin.content.publication.index', 'section' => 'news.publications', 'icon' => 'newspaper'],
                ]],
                ['label' => 'Kontak & Footer', 'icon' => 'phone', 'children' => [
                    ['label' => 'Informasi Kontak', 'route' => 'admin.content.edit', 'params' => ['section' => 'home.cta'], 'section' => 'home.cta', 'icon' => 'map-pin'],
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
