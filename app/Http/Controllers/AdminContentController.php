<?php

namespace App\Http\Controllers;

use App\Models\CmsSection;
use App\Rules\SafeUrl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminContentController extends Controller
{
    /** @var list<string> */
    private array $imagesToDeleteAfterSave = [];

    /**
     * Icons available for mission items.
     *
     * @var list<string>
     */
    private const MISSION_ICONS = [
        'droplet', 'shield-check', 'handshake', 'wrench', 'truck', 'lightbulb',
        'heart-pulse', 'hospital', 'flask', 'users', 'globe', 'package', 'layers',
        'check', 'building', 'flag',
    ];

    /**
     * Contact details shared from the Hubungi Kami editor into Informasi Kontak.
     *
     * @var list<string>
     */
    private const CONTACT_DETAIL_FIELDS = [
        'address', 'phone_label', 'email_label', 'whatsapp_label', 'whatsapp_url',
    ];

    /**
     * Products available in the fixed three-column comparison.
     *
     * @var list<string>
     */
    /**
     * Show the editor for a landing page section.
     */
    public function edit(string $section): View
    {
        $config = $this->sectionConfig($section);
        $data = $this->content($section);

        if ($section === 'contact.reach') {
            $contactInfo = $this->content('contact.info');

            foreach (self::CONTACT_DETAIL_FIELDS as $field) {
                $data[$field] = $contactInfo[$field] ?? $data[$field] ?? '';
            }
        }

        $record = CmsSection::query()->where('key', CmsSection::storageKey($section, $this->contentLocale()))->first();
        $view = match ($section) {
            'home.stats' => 'admin.content.stats',
            'home.distribution' => 'admin.content.distribution',
            'home.categories' => 'admin.content.categories',
            'home.news' => 'admin.content.news',
            'home.cta' => 'admin.content.cta',
            'about.company' => 'admin.content.about-company',
            'about.profile' => 'admin.content.about-profile',
            'about.milestones' => 'admin.content.about-milestones',
            'about.mkcells' => 'admin.content.about-mkcells',
            'about.vision' => 'admin.content.about-vision',
            'about.missions' => 'admin.content.about-missions',
            'products.hero' => 'admin.content.products-hero',
            'products.portfolio' => 'admin.content.products-portfolio',
            'products.categories' => 'admin.content.product-categories',
            'products.services' => 'admin.content.services',
            'products.comparison' => 'admin.content.comparisons',
            'news.hero' => 'admin.content.news-hero',
            'news.highlights' => 'admin.content.news-highlights',
            'news.publications' => 'admin.content.publications',
            'contact.info' => 'admin.content.contact-info',
            'contact.social' => 'admin.content.contact-social',
            'products.bundles' => 'admin.content.products-bundles',
            default => 'admin.content.edit',
        };

        return view($view, compact('section', 'config', 'data', 'record'));
    }

    /**
     * Show the form for creating a category card.
     */
    public function createCategory(): View
    {
        $section = 'home.categories';
        $this->sectionConfig($section);
        abort_unless($section === 'home.categories', 404);

        $data = $this->content($section);
        $cards = CmsSection::categoryCards($data);
        $card = [
            'id' => max(array_column($cards, 'id') ?: [0]) + 1,
            'title' => '',
            'icon' => 'flask',
            'image' => '',
            'description' => '',
            'status' => 'draft',
        ];
        $isCreating = true;

        return view('admin.content.category-edit', compact('section', 'data', 'card', 'isCreating'));
    }

    /**
     * Store a new category card.
     */
    public function storeCategory(Request $request): RedirectResponse
    {
        $section = 'home.categories';
        $config = $this->sectionConfig($section);
        abort_unless($section === 'home.categories', 404);

        $this->validateCategory($request, $config);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $cards = CmsSection::categoryCards($data);
        $id = max(array_column($cards, 'id') ?: [0]) + 1;
        $cardData = $this->categoryCardData($request);
        $cardData['icon'] = 'image';
        $cardData['image'] = $this->categoryImage($request, null) ?? '';
        $cards[] = ['id' => $id] + $cardData;
        $data['cards'] = $cards;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Kategori berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a category card.
     */
    public function editCategory(int $card): View
    {
        $section = 'home.categories';
        $this->sectionConfig($section);
        abort_unless($section === 'home.categories', 404);

        $data = $this->content($section);
        $current = collect(CmsSection::categoryCards($data))->firstWhere('id', $card);
        abort_if($current === null, 404);

        return view('admin.content.category-edit', [
            'section' => $section,
            'data' => $data,
            'card' => $current,
            'isCreating' => false,
        ]);
    }

    /**
     * Update a category card.
     */
    public function updateCategory(Request $request, int $card): RedirectResponse
    {
        $section = 'home.categories';
        $config = $this->sectionConfig($section);
        abort_unless($section === 'home.categories', 404);

        $this->validateCategory($request, $config);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $cards = CmsSection::categoryCards($data);
        $index = collect($cards)->search(fn (array $item): bool => $item['id'] === $card);
        abort_if($index === false, 404);

        $oldIcon = $cards[$index]['icon'] ?? 'image';
        $oldImage = $cards[$index]['image'] ?? null;
        $cards[$index] = ['id' => $card, 'icon' => $oldIcon] + $this->categoryCardData($request);
        $cards[$index]['image'] = $this->categoryImage($request, $oldImage) ?? '';
        $data['cards'] = $cards;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Kategori berhasil diperbarui.'));
    }

    /**
     * Delete a category card.
     */
    public function deleteCategory(int $card): RedirectResponse
    {
        $section = 'home.categories';
        $this->sectionConfig($section);
        abort_unless($section === 'home.categories', 404);

        $data = $this->content($section);
        $cards = CmsSection::categoryCards($data);
        $filtered = array_values(array_filter($cards, fn (array $item): bool => $item['id'] !== $card));
        abort_if(count($filtered) === count($cards), 404);

        $data['cards'] = $filtered;
        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Kategori berhasil dihapus.'));
    }

    /**
     * Validate category card and section fields.
     *
     * @param  array<string, mixed>  $config
     */
    private function validateCategory(Request $request, array $config): void
    {
        $rules = [
            'card.title' => ['required', 'string', 'max:40'],
            'card.description' => ['nullable', 'string', 'max:400'],
            'card.status' => ['required', Rule::in(['published', 'draft'])],
            'card_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        $attributes = [
            'card.title' => 'Judul kategori',
            'card.description' => 'Deskripsi kategori',
            'card.status' => 'Status kategori',
            'card_image' => 'Gambar kategori',
        ];

        foreach ($config['fields'] as $field) {
            $rules["fields.{$field['name']}"] = $this->fieldRules($field);
            $attributes["fields.{$field['name']}"] = $field['label'];
        }

        $request->validate($rules, [], $attributes);
    }

    /**
     * Apply section-level fields from the request.
     *
     * @param  array<string, mixed>  $config
     * @param  array<string, mixed>  $data
     */
    private function applySectionFields(Request $request, array $config, array &$data): void
    {
        foreach ($config['fields'] as $field) {
            $name = $field['name'];

            if ($request->exists("fields.{$name}")) {
                $data[$name] = $request->input("fields.{$name}", '');
            }
        }
    }

    /**
     * Get category card data from the request.
     *
     * @return array<string, string>
     */
    private function categoryCardData(Request $request): array
    {
        return [
            'title' => (string) $request->input('card.title'),
            'description' => (string) $request->input('card.description', ''),
            'status' => (string) $request->input('card.status'),
        ];
    }

    /**
     * Store a replacement category image and remove the old upload.
     */
    private function categoryImage(Request $request, ?string $oldPath): ?string
    {
        $file = $request->file('card_image');

        if ($file === null) {
            return $oldPath;
        }

        $storedPath = $file->store('cms', 'public');

        $this->deleteCmsImageAfterSave($oldPath);

        return 'storage/'.$storedPath;
    }

    /**
     * Show the form for creating a news item.
     */
    public function createNews(): View
    {
        $section = 'home.news';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::newsItems($data);
        $item = [
            'id' => max(array_column($items, 'id') ?: [0]) + 1,
            'title' => '',
            'tag' => '',
            'category' => 'Berita',
            'date' => now()->translatedFormat('d F Y'),
            'image' => '',
            'url' => '',
            'status' => 'draft',
        ];
        $isCreating = true;

        return view('admin.content.news-edit', compact('section', 'data', 'item', 'isCreating'));
    }

    /**
     * Store a new news item.
     */
    public function storeNews(Request $request): RedirectResponse
    {
        $section = 'home.news';
        $config = $this->sectionConfig($section);

        $this->validateNews($request, $config);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $items = CmsSection::newsItems($data);
        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $itemData = $this->newsItemData($request);
        $itemData['image'] = $this->newsImage($request, null) ?? '';
        $items[] = ['id' => $id] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Berita berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a news item.
     */
    public function editNews(int $item): View
    {
        $section = 'home.news';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::newsItems($data))->firstWhere('id', $item);
        abort_if($current === null, 404);

        return view('admin.content.news-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $current,
            'isCreating' => false,
        ]);
    }

    /**
     * Update a news item.
     */
    public function updateNews(Request $request, int $item): RedirectResponse
    {
        $section = 'home.news';
        $config = $this->sectionConfig($section);

        $this->validateNews($request, $config);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $items = CmsSection::newsItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $oldImage = $items[$index]['image'] ?? null;
        $items[$index] = ['id' => $item] + $this->newsItemData($request);
        $items[$index]['image'] = $this->newsImage($request, $oldImage) ?? '';
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Berita berhasil diperbarui.'));
    }

    /**
     * Delete a news item.
     */
    public function deleteNews(int $item): RedirectResponse
    {
        $section = 'home.news';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::newsItems($data);
        $current = collect($items)->firstWhere('id', $item);
        abort_if($current === null, 404);

        if (is_string($current['image'] ?? null) && str_starts_with($current['image'], 'storage/cms/')) {
            $this->deleteCmsImageAfterSave($current['image']);
        }

        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Berita berhasil dihapus.'));
    }

    /**
     * Validate news item and section fields.
     *
     * @param  array<string, mixed>  $config
     */
    private function validateNews(Request $request, array $config): void
    {
        $rules = [
            'item.title' => ['required', 'string', 'max:160'],
            'item.tag' => ['nullable', 'string', 'max:60'],
            'item.category' => ['nullable', 'string', 'max:60'],
            'item.date' => ['nullable', 'string', 'max:60'],
            'item.url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        $attributes = [
            'item.title' => 'Judul berita',
            'item.tag' => 'Tag berita',
            'item.category' => 'Kategori berita',
            'item.date' => 'Tanggal berita',
            'item.url' => 'URL berita',
            'item.status' => 'Status berita',
            'item_image' => 'Gambar berita',
        ];

        foreach ($config['fields'] as $field) {
            $rules["fields.{$field['name']}"] = $this->fieldRules($field);
            $attributes["fields.{$field['name']}"] = $field['label'];
        }

        $request->validate($rules, [], $attributes);
    }

    /**
     * Get news item data from the request.
     *
     * @return array<string, string>
     */
    private function newsItemData(Request $request): array
    {
        return [
            'title' => (string) $request->input('item.title'),
            'tag' => (string) $request->input('item.tag', ''),
            'category' => (string) $request->input('item.category', ''),
            'date' => (string) $request->input('item.date', ''),
            'url' => (string) $request->input('item.url', ''),
            'status' => (string) $request->input('item.status'),
        ];
    }

    /**
     * Store a replacement news image and remove the old upload.
     */
    private function newsImage(Request $request, ?string $oldPath): ?string
    {
        $file = $request->file('item_image');

        if ($file === null) {
            return $oldPath;
        }

        $storedPath = $file->store('cms', 'public');

        $this->deleteCmsImageAfterSave($oldPath);

        return 'storage/'.$storedPath;
    }

    /**
     * Show the combined vision and mission editor.
     */
    public function visionMissions(): View
    {
        $visionSection = 'about.vision';
        $missionSection = 'about.missions';

        $visionConfig = $this->sectionConfig($visionSection);
        $missionConfig = $this->sectionConfig($missionSection);

        $vision = $this->content($visionSection);
        $missionData = $this->content($missionSection);
        $missionItems = CmsSection::missionItems($missionData);
        $missionRecord = CmsSection::query()
            ->where('key', CmsSection::storageKey($missionSection, $this->contentLocale()))
            ->first();

        return view('admin.content.about-vision-missions', [
            'visionSection' => $visionSection,
            'visionConfig' => $visionConfig,
            'vision' => $vision,
            'missionSection' => $missionSection,
            'missionConfig' => $missionConfig,
            'mission' => $missionData,
            'missionItems' => $missionItems,
            'missionRecord' => $missionRecord,
        ]);
    }

    /**
     * Deactivate the milestones section from the landing page.
     */
    public function deactivateMilestones(): RedirectResponse
    {
        $section = 'about.milestones';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $data['status'] = 'inactive';
        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Tonggak Sejarah dinonaktifkan dan disembunyikan dari landing page.'));
    }

    /**
     * Activate the milestones section again on the landing page.
     */
    public function activateMilestones(): RedirectResponse
    {
        $section = 'about.milestones';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $data['status'] = 'published';
        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Tonggak Sejarah berhasil diaktifkan kembali.'));
    }

    /**
     * Show the form for creating a mission item.
     */
    public function createMission(): View
    {
        $section = 'about.missions';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::missionItems($data);
        $item = [
            'id' => max(array_column($items, 'id') ?: [0]) + 1,
            'icon' => 'lightbulb',
            'text' => '',
            'status' => 'draft',
        ];
        $isCreating = true;

        return view('admin.content.mission-edit', compact('section', 'data', 'item', 'isCreating'));
    }

    /**
     * Store a new mission item.
     */
    public function storeMission(Request $request): RedirectResponse
    {
        $section = 'about.missions';
        $config = $this->sectionConfig($section);

        $this->validateMission($request, $config);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $items = CmsSection::missionItems($data);
        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $itemData = $this->missionItemData($request);
        $itemData['icon'] = 'lightbulb';
        $itemData['image'] = $this->missionImage($request, null) ?? '';
        $items[] = ['id' => $id] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.vision-missions')
            ->with('status', __('Butir misi berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a mission item.
     */
    public function editMission(int $item): View
    {
        $section = 'about.missions';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::missionItems($data))->firstWhere('id', $item);
        abort_if($current === null, 404);

        return view('admin.content.mission-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $current,
            'isCreating' => false,
        ]);
    }

    /**
     * Update a mission item.
     */
    public function updateMission(Request $request, int $item): RedirectResponse
    {
        $section = 'about.missions';
        $config = $this->sectionConfig($section);

        $this->validateMission($request, $config);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $items = CmsSection::missionItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $oldIcon = $items[$index]['icon'] ?? 'lightbulb';
        $oldImage = $items[$index]['image'] ?? null;
        $itemData = $this->missionItemData($request);
        $itemData['icon'] = $oldIcon;
        $itemData['image'] = $this->missionImage($request, $oldImage) ?? '';
        $items[$index] = ['id' => $item] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.vision-missions')
            ->with('status', __('Butir misi berhasil diperbarui.'));
    }

    /**
     * Delete a mission item.
     */
    public function deleteMission(int $item): RedirectResponse
    {
        $section = 'about.missions';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::missionItems($data);
        $current = collect($items)->firstWhere('id', $item);
        abort_if($current === null, 404);

        if (is_string($current['image'] ?? null) && str_starts_with($current['image'], 'storage/cms/')) {
            $this->deleteCmsImageAfterSave($current['image']);
        }

        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));
        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.vision-missions')
            ->with('status', __('Butir misi berhasil dihapus.'));
    }

    /**
     * Validate mission item and section fields.
     *
     * @param  array<string, mixed>  $config
     */
    private function validateMission(Request $request, array $config): void
    {
        $rules = [
            'item.text' => ['required', 'string', 'max:500'],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        $attributes = [
            'item.text' => 'Isi butir misi',
            'item.status' => 'Status misi',
            'item_image' => 'Gambar misi',
        ];

        foreach ($config['fields'] as $field) {
            $rules["fields.{$field['name']}"] = $this->fieldRules($field);
            $attributes["fields.{$field['name']}"] = $field['label'];
        }

        $request->validate($rules, [], $attributes);
    }

    /**
     * Get mission item data from the request.
     *
     * @return array<string, string>
     */
    private function missionItemData(Request $request): array
    {
        return [
            'text' => (string) $request->input('item.text'),
            'status' => (string) $request->input('item.status'),
        ];
    }

    /**
     * Store a replacement mission image and remove the old upload.
     */
    private function missionImage(Request $request, ?string $oldPath): ?string
    {
        $file = $request->file('item_image');

        if ($file === null) {
            return $oldPath;
        }

        $storedPath = $file->store('cms', 'public');

        $this->deleteCmsImageAfterSave($oldPath);

        return 'storage/'.$storedPath;
    }

    /**
     * List products used by the comparison section.
     */
    public function comparisonIndex(): View
    {
        $section = 'products.comparison';
        $config = $this->sectionConfig($section);

        $data = $this->content($section);
        $items = $this->comparisonItemsWithCatalog($section, $data);
        $record = CmsSection::query()->where('key', CmsSection::storageKey($section, $this->contentLocale()))->first();
        $products = $this->comparisonProducts();

        return view('admin.content.comparisons', compact('section', 'config', 'data', 'items', 'record', 'products'));
    }

    /**
     * Sync comparison items with every product from the CMS catalog.
     *
     * @param  array<string, mixed>  $data
     * @return list<array<string, mixed>>
     */
    private function comparisonItemsWithCatalog(string $section, array &$data): array
    {
        $catalogProducts = CmsSection::catalogProducts($this->content('products.catalog'));
        $catalogSlugs = array_column($catalogProducts, 'slug');
        $items = array_values(array_filter(
            CmsSection::comparisonItems($data),
            fn (array $item): bool => in_array($item['slug'], $catalogSlugs, true),
        ));
        $existingSlugs = collect($items)->pluck('slug')->all();
        $nextId = max(array_column($items, 'id') ?: [0]) + 1;
        $added = count($items) !== count(CmsSection::comparisonItems($data));
        $defaultItems = collect(config('cms.sections', [])['products.comparison']['defaults']['items'] ?? [])->keyBy('slug');

        foreach ($items as &$item) {
            $default = $defaultItems[$item['slug']] ?? null;

            if ($default === null) {
                continue;
            }

            if (empty($item['features']) && ! empty($default['features'])) {
                $item['features'] = $default['features'];
                $added = true;
            }

            if (empty($item['specs']) && ! empty($default['specs'])) {
                $item['specs'] = $default['specs'];
                $added = true;
            }
        }
        unset($item);

        foreach ($catalogProducts as $product) {
            if (in_array($product['slug'], $existingSlugs, true)) {
                continue;
            }

            $items[] = [
                'id' => $nextId++,
                'slug' => $product['slug'],
                'name' => $product['name'],
                'description' => $product['description'],
                'url' => route('product.show', $product['slug']),
                'image' => $product['image'],
                'status' => $product['status'],
                'features' => [],
                'specs' => [],
            ];
            $existingSlugs[] = $product['slug'];
            $added = true;
        }

        if ($added) {
            $data['items'] = $items;
            $this->saveSection($section, $data);
        }

        return $items;
    }

    /**
     * Show the form for creating a comparison product.
     */
    public function createComparison(): View
    {
        $section = 'products.comparison';
        $this->sectionConfig($section);

        $products = $this->comparisonProducts();
        $slug = (string) array_key_first($products);

        return view('admin.content.comparison-edit', [
            'section' => $section,
            'data' => $this->content($section),
            'item' => [
                'id' => 0,
                'slug' => $slug,
                'name' => $products[$slug]['name'] ?? '',
                'description' => '',
                'url' => $slug !== '' ? route('product.show', $slug) : '',
                'image' => $products[$slug]['image'] ?? '',
                'status' => 'draft',
                'features' => [],
                'specs' => [],
            ],
            'products' => $products,
            'isCreating' => true,
        ]);
    }

    /**
     * Store a new comparison product.
     */
    public function storeComparison(Request $request): RedirectResponse
    {
        $section = 'products.comparison';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::comparisonItems($data);
        $this->validateComparison($request, $items, 0);

        $itemData = $this->comparisonData($request);
        $itemData['features'] = $this->comparisonFeatureImages($request, $itemData['features']);
        $product = $this->comparisonProducts()[$itemData['slug']] ?? null;
        $itemData['image'] = $this->bundleImage($request, null, 'item_image') ?? ($product['image'] ?? '');
        $items[] = ['id' => max(array_column($items, 'id') ?: [0]) + 1] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.comparison.index')
            ->with('status', __('Produk komparasi berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a comparison product.
     */
    public function editComparison(int $item): View
    {
        $section = 'products.comparison';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::comparisonItems($data))->firstWhere('id', $item);
        abort_if($current === null, 404);

        return view('admin.content.comparison-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $current,
            'products' => $this->comparisonProducts(),
            'isCreating' => false,
        ]);
    }

    /**
     * Update a comparison product.
     */
    public function updateComparison(Request $request, int $item): RedirectResponse
    {
        $section = 'products.comparison';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::comparisonItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $this->validateComparison($request, $items, $item);

        $oldImage = $items[$index]['image'] ?? null;
        $itemData = $this->comparisonData($request);
        $itemData['features'] = $this->comparisonFeatureImages($request, $itemData['features'], $items[$index]['features'] ?? []);
        $product = $this->comparisonProducts()[$itemData['slug']] ?? null;
        $itemData['image'] = $this->bundleImage($request, $oldImage, 'item_image') ?: ($product['image'] ?? '');
        $items[$index] = ['id' => $item] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.comparison.index')
            ->with('status', __('Komparasi produk berhasil diperbarui.'));
    }

    /**
     * Delete a comparison product.
     */
    public function deleteComparison(int $item): RedirectResponse
    {
        $section = 'products.comparison';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::comparisonItems($data);
        $current = collect($items)->firstWhere('id', $item);
        abort_if($current === null, 404);

        if (is_string($current['image'] ?? null) && str_starts_with($current['image'], 'storage/cms/')) {
            $this->deleteCmsImageAfterSave($current['image']);
        }

        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.comparison.index')
            ->with('status', __('Komparasi produk berhasil dihapus.'));
    }

    /**
     * Move a comparison product up or down.
     */
    public function moveComparison(int $item, string $direction): RedirectResponse
    {
        $section = 'products.comparison';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::comparisonItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if (isset($items[$target])) {
            [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
            $data['items'] = array_values($items);
            $this->saveSection($section, $data);
        }

        return redirect()
            ->route('admin.content.comparison.index')
            ->with('status', __('Urutan komparasi berhasil diperbarui.'));
    }

    /**
     * Validate comparison item data.
     *
     * @param  list<array<string, mixed>>  $items
     */
    private function validateComparison(Request $request, array $items, int $ignoreId): void
    {
        $request->validate([
            'item.slug' => ['required', 'string', Rule::in(array_keys($this->comparisonProducts()))],
            'item.name' => ['required', 'string', 'max:120'],
            'item.description' => ['nullable', 'string', 'max:1000'],
            'item.url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item.features' => ['nullable', 'array'],
            'item.features.*.title' => ['nullable', 'string', 'max:120'],
            'item.features.*.text' => ['nullable', 'string', 'max:255'],
            'item.features.*.image' => ['nullable', 'string', 'max:255'],
            'feature_images' => ['nullable', 'array'],
            'feature_images.*' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'item.specs' => ['nullable', 'array'],
            'item.specs.*.label' => ['nullable', 'string', 'max:80'],
            'item.specs.*.value' => ['nullable', 'string', 'max:120'],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'item.slug' => 'Produk',
            'item.name' => 'Nama produk',
            'item.description' => 'Deskripsi produk',
            'item.url' => 'URL produk',
            'item.status' => 'Status komparasi',
            'item.features.*.title' => 'Judul fitur',
            'item.features.*.text' => 'Keterangan fitur',
            'feature_images.*' => 'Gambar fitur',
            'item.specs.*.label' => 'Label spesifikasi',
            'item.specs.*.value' => 'Nilai spesifikasi',
            'item_image' => 'Gambar produk',
        ]);

        $slug = (string) $request->input('item.slug');
        $duplicate = collect($items)->contains(fn (array $row): bool => $row['slug'] === $slug && $row['id'] !== $ignoreId);

        if ($duplicate) {
            throw ValidationException::withMessages(['item.slug' => __('Produk ini sudah dipakai pada kolom komparasi lain.')]);
        }
    }

    /**
     * Get comparison item data from the request.
     *
     * @return array<string, mixed>
     */
    private function comparisonData(Request $request): array
    {
        return [
            'slug' => (string) $request->input('item.slug'),
            'name' => (string) $request->input('item.name'),
            'description' => (string) $request->input('item.description', ''),
            'url' => (string) $request->input('item.url', ''),
            'status' => (string) $request->input('item.status'),
            'features' => collect($request->input('item.features', []))
                ->filter(fn ($feature): bool => is_array($feature) && trim((string) ($feature['title'] ?? '')) !== '')
                ->map(fn (array $feature): array => [
                    'image' => (string) ($feature['image'] ?? ''),
                    'title' => trim((string) $feature['title']),
                    'text' => trim((string) ($feature['text'] ?? '')),
                ])
                ->all(),
            'specs' => collect($request->input('item.specs', []))
                ->filter(fn ($spec): bool => is_array($spec) && trim((string) ($spec['label'] ?? '')) !== '')
                ->mapWithKeys(fn (array $spec): array => [
                    trim((string) $spec['label']) => trim((string) ($spec['value'] ?? '')),
                ])
                ->all(),
        ];
    }

    /**
     * Store uploaded comparison feature images and keep existing paths.
     *
     * @param  list<array<string, string>>  $features
     * @param  list<array<string, string>>  $oldFeatures
     * @return list<array<string, string>>
     */
    private function comparisonFeatureImages(Request $request, array $features, array $oldFeatures = []): array
    {
        foreach ($features as $index => &$feature) {
            $oldPath = (string) ($feature['image'] ?: ($oldFeatures[$index]['image'] ?? ''));
            $file = $request->file("feature_images.{$index}");

            if ($file === null) {
                $feature['image'] = $oldPath;

                continue;
            }

            $storedPath = 'storage/'.$file->store('cms', 'public');

            if (str_starts_with($oldPath, 'storage/cms/')) {
                $this->deleteCmsImageAfterSave($oldPath);
            }

            $feature['image'] = $storedPath;
        }

        return $features;
    }

    /**
     * Add config keys that should no longer fall back to static config content.
     *
     * @param  array<string, mixed>  $data
     * @param  list<string>  $candidates
     * @param  list<string>  $configuredSlugs
     */
    private function addHiddenConfigSlugs(array &$data, array $candidates, array $configuredSlugs): void
    {
        $hidden = collect($data['hidden_config_slugs'] ?? [])
            ->map(fn ($slug): string => (string) $slug)
            ->all();

        foreach ($candidates as $candidate) {
            $candidate = trim((string) $candidate);

            if ($candidate !== '' && in_array($candidate, $configuredSlugs, true) && ! in_array($candidate, $hidden, true)) {
                $hidden[] = $candidate;
            }
        }

        if ($hidden !== []) {
            $data['hidden_config_slugs'] = array_values($hidden);
        }
    }

    /**
     * Get products available for the comparison dropdown.
     *
     * @return array<string, array<string, mixed>>
     */
    private function comparisonProducts(): array
    {
        return collect(CmsSection::catalogProducts($this->content('products.catalog')))
            ->mapWithKeys(fn (array $product): array => [
                $product['slug'] => [
                    'name' => $product['name'],
                    'category' => $product['category'],
                    'image' => $product['image'],
                ],
            ])
            ->all();
    }

    /**
     * @return array<string, array<string, string>>
     */
    private function catalogProductOptions(): array
    {
        $categoryNames = collect(CmsSection::productCategories($this->content('products.categories')))
            ->pluck('name', 'slug');

        return collect(CmsSection::catalogProducts($this->content('products.catalog')))
            ->mapWithKeys(fn (array $product): array => [
                $product['slug'] => [
                    'name' => $product['name'],
                    'category' => $categoryNames[$product['category']] ?? $product['category'],
                    'image' => $product['image'],
                    'description' => $product['description'],
                ],
            ])
            ->all();
    }

    /**
     * List news publications managed by the Ruang Publikasi menu.
     */
    public function publicationIndex(): View
    {
        $section = 'news.publications';
        $config = $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::publicationItems($data);
        $record = CmsSection::query()->where('key', CmsSection::storageKey($section, $this->contentLocale()))->first();

        return view('admin.content.publications', compact('section', 'config', 'data', 'items', 'record'));
    }

    /**
     * Show the form for creating a publication.
     */
    public function createPublication(Request $request): View
    {
        $section = 'news.publications';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::publicationItems($data);
        $type = $request->query('type') === 'artikel' ? 'artikel' : 'berita';
        $item = [
            'id' => max(array_column($items, 'id') ?: [0]) + 1,
            'type' => $type,
            'category' => $type === 'artikel' ? 'Artikel' : 'Berita',
            'tag' => '',
            'title' => '',
            'slug' => '',
            'subtitle' => '',
            'excerpt' => '',
            'date' => now()->translatedFormat('d F Y'),
            'event_date' => now()->translatedFormat('d F Y'),
            'location' => '',
            'topic' => '',
            'image' => '',
            'lead' => '',
            'body' => [],
            'status' => 'draft',
        ];

        return view('admin.content.publication-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $item,
            'isCreating' => true,
        ]);
    }

    /**
     * Store a new publication.
     */
    public function storePublication(Request $request): RedirectResponse
    {
        $section = 'news.publications';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::publicationItems($data);
        $this->validatePublication($request, $items);

        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $itemData = $this->publicationData($request);
        $itemData['image'] = $this->bundleImage($request, null, 'item_image') ?? '';
        $items[] = ['id' => $id] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.publication.index')
            ->with('status', __('Publikasi berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a publication.
     */
    public function editPublication(int $item): View
    {
        $section = 'news.publications';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::publicationItems($data))->firstWhere('id', $item);
        abort_if($current === null, 404);

        return view('admin.content.publication-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $current,
            'isCreating' => false,
        ]);
    }

    /**
     * Update a publication.
     */
    public function updatePublication(Request $request, int $item): RedirectResponse
    {
        $section = 'news.publications';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::publicationItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $this->validatePublication($request, $items, $item);

        $oldSlug = (string) ($items[$index]['slug'] ?? '');
        $oldConfigSlug = $items[$index]['config_slug'] ?? null;
        $oldImage = $items[$index]['image'] ?? null;
        $itemData = $this->publicationData($request);
        $itemData['image'] = $this->bundleImage($request, $oldImage, 'item_image') ?? '';

        if ($oldSlug !== '' && $oldSlug !== $itemData['slug'] && array_key_exists($oldSlug, config('news.details', []))) {
            $oldConfigSlug = $oldSlug;
        }

        if (is_string($oldConfigSlug) && $oldConfigSlug !== '') {
            $itemData['config_slug'] = $oldConfigSlug;
        }

        $items[$index] = ['id' => $item] + $itemData;
        $data['items'] = $items;

        if ($oldSlug !== '' && $oldSlug !== $itemData['slug']) {
            $this->migratePublicationSlug($oldSlug, $itemData['slug']);
        }

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.publication.index')
            ->with('status', __('Publikasi berhasil diperbarui.'));
    }

    /**
     * Update highlight references when a publication slug changes.
     */
    private function migratePublicationSlug(string $oldSlug, string $newSlug): void
    {
        $this->updateSectionForAllLocales('news.highlights', function (array $highlightsData) use ($oldSlug, $newSlug): array {
            $slugs = collect(CmsSection::highlightSlugs($highlightsData))
                ->map(fn (string $slug): string => $slug === $oldSlug ? $newSlug : $slug)
                ->unique()
                ->values()
                ->all();

            $highlightsData['highlight_slugs'] = $slugs;
            $highlightsData['highlight_1_slug'] = $slugs[0] ?? '';
            $highlightsData['highlight_2_slug'] = $slugs[1] ?? '';

            return $highlightsData;
        });
    }

    /**
     * Delete a publication.
     */
    public function deletePublication(int $item): RedirectResponse
    {
        $section = 'news.publications';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::publicationItems($data);
        $current = collect($items)->firstWhere('id', $item);
        abort_if($current === null, 404);

        if (is_string($current['image'] ?? null) && str_starts_with($current['image'], 'storage/cms/')) {
            $this->deleteCmsImageAfterSave($current['image']);
        }

        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));
        $this->addHiddenConfigSlugs($data, [$current['slug'] ?? '', $current['config_slug'] ?? ''], array_keys(config('news.details', [])));

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.publication.index')
            ->with('status', __('Publikasi berhasil dihapus.'));
    }

    /**
     * Validate publication data.
     *
     * @param  list<array<string, mixed>>  $items
     */
    private function validatePublication(Request $request, array $items, ?int $ignoreId = null): void
    {
        $request->validate([
            'item.type' => ['required', Rule::in(['berita', 'artikel'])],
            'item.title' => ['required', 'string', 'max:200'],
            'item.slug' => ['required', 'string', 'max:200', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'item.tag' => ['nullable', 'string', 'max:80'],
            'item.subtitle' => ['nullable', 'string', 'max:500'],
            'item.excerpt' => ['nullable', 'string', 'max:500'],
            'item.date' => ['required', 'string', 'max:60'],
            'item.event_date' => ['nullable', 'string', 'max:60'],
            'item.location' => ['nullable', 'string', 'max:160'],
            'item.topic' => ['nullable', 'string', 'max:120'],
            'item.lead' => ['nullable', 'string', 'max:500'],
            'item.body' => ['nullable', 'string', 'max:100000'],
            'item.image_alt' => ['nullable', 'string', 'max:160'],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'item.type' => 'Tipe publikasi',
            'item.title' => 'Judul publikasi',
            'item.slug' => 'Slug publikasi',
            'item.tag' => 'Tag publikasi',
            'item.subtitle' => 'Subjudul publikasi',
            'item.excerpt' => 'Ringkasan publikasi',
            'item.date' => 'Tanggal publikasi',
            'item.event_date' => 'Tanggal kegiatan',
            'item.location' => 'Lokasi',
            'item.topic' => 'Topik',
            'item.lead' => 'Paragraf pembuka',
            'item.body' => 'Isi publikasi',
            'item.image_alt' => 'Alt text gambar sampul',
            'item.status' => 'Status publikasi',
            'item_image' => 'Gambar sampul',
        ]);

        $slug = (string) $request->input('item.slug');
        $duplicate = collect($items)->contains(fn (array $row): bool => $row['slug'] === $slug && $row['id'] !== $ignoreId);

        if ($duplicate) {
            throw ValidationException::withMessages(['item.slug' => __('Slug sudah dipakai publikasi lain.')]);
        }
    }

    /**
     * Get publication data from the request.
     *
     * @return array<string, mixed>
     */
    private function publicationData(Request $request): array
    {
        $body = trim((string) $request->input('item.body', ''));

        return [
            'type' => (string) $request->input('item.type'),
            'category' => $request->input('item.type') === 'artikel' ? 'Artikel' : 'Berita',
            'tag' => (string) $request->input('item.tag', ''),
            'title' => (string) $request->input('item.title'),
            'slug' => (string) $request->input('item.slug'),
            'subtitle' => (string) $request->input('item.subtitle', ''),
            'excerpt' => (string) $request->input('item.excerpt', ''),
            'date' => (string) $request->input('item.date'),
            'event_date' => (string) $request->input('item.event_date', ''),
            'location' => (string) $request->input('item.location', ''),
            'topic' => (string) $request->input('item.topic', ''),
            'lead' => (string) $request->input('item.lead', ''),
            'image_alt' => (string) $request->input('item.image_alt', ''),
            'body' => $body === '' ? '' : CmsSection::sanitizeArticleHtml($body),
            'status' => (string) $request->input('item.status'),
        ];
    }

    /**
     * Upload an image inserted into rich text publication content.
     */
    public function storePublicationImage(Request $request): JsonResponse
    {
        $request->validate([
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'image' => 'Gambar artikel',
        ]);

        $path = $request->file('image')->store('cms', 'public');

        return response()->json([
            'url' => '/storage/'.$path,
        ]);
    }

    /**
     * List services used by the Our Services segment.
     */
    public function serviceIndex(): View
    {
        $section = 'products.services';
        $config = $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::serviceItems($data);
        $record = CmsSection::query()->where('key', CmsSection::storageKey($section, $this->contentLocale()))->first();

        return view('admin.content.services', compact('section', 'config', 'data', 'items', 'record'));
    }

    /**
     * Show the form for creating a service.
     */
    public function createService(): View
    {
        $section = 'products.services';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::serviceItems($data);
        $item = [
            'id' => max(array_column($items, 'id') ?: [0]) + 1,
            'slug' => '',
            'badge' => 'Layanan ISS',
            'eyebrow' => 'INTERSKALA',
            'name' => '',
            'description' => '',
            'detail_title' => '',
            'detail_type' => '',
            'detail_category' => '',
            'detail_provider' => '',
            'detail_description' => '',
            'detail_points' => '',
            'detail_about' => '',
            'related_services' => '',
            'detail_image' => '',
            'image' => '',
            'url' => '/kontak',
            'status' => 'draft',
        ];
        $serviceOptions = collect($items)
            ->map(fn (array $service): array => [
                'slug' => $service['slug'],
                'name' => $service['name'],
                'eyebrow' => $service['eyebrow'],
                'image' => $service['image'],
                'status' => $service['status'],
            ])
            ->values()
            ->all();

        return view('admin.content.service-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $item,
            'serviceOptions' => $serviceOptions,
            'isCreating' => true,
        ]);
    }

    /**
     * Store a new service.
     */
    public function storeService(Request $request): RedirectResponse
    {
        $section = 'products.services';
        $this->sectionConfig($section);

        $this->validateService($request);

        $data = $this->content($section);
        $items = CmsSection::serviceItems($data);
        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $itemData = $this->serviceData($request);
        $itemData['slug'] = $this->uniqueServiceSlug($itemData['slug'], $items);
        $itemData['image'] = $this->bundleImage($request, null, 'item_image') ?? '';
        $itemData['detail_image'] = $this->bundleImage($request, null, 'item_detail_image') ?? '';
        $items[] = ['id' => $id] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.service.index')
            ->with('status', __('Layanan berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a service.
     */
    public function editService(int $item): View
    {
        $section = 'products.services';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $allServices = CmsSection::serviceItems($data);
        $current = collect($allServices)->firstWhere('id', $item);
        abort_if($current === null, 404);
        $serviceOptions = collect($allServices)
            ->reject(fn (array $service): bool => $service['id'] === $item)
            ->map(fn (array $service): array => [
                'slug' => $service['slug'],
                'name' => $service['name'],
                'eyebrow' => $service['eyebrow'],
                'image' => $service['image'],
                'status' => $service['status'],
            ])
            ->values()
            ->all();

        return view('admin.content.service-edit', [
            'section' => $section,
            'data' => $data,
            'serviceOptions' => $serviceOptions,
            'item' => $current,
            'isCreating' => false,
        ]);
    }

    /**
     * Update a service.
     */
    public function updateService(Request $request, int $item): RedirectResponse
    {
        $section = 'products.services';
        $this->sectionConfig($section);

        $this->validateService($request, $item);

        $data = $this->content($section);
        $items = CmsSection::serviceItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $existing = $items[$index];
        $oldSlug = (string) ($existing['slug'] ?? '');
        $oldImage = $existing['image'] ?? null;
        $oldDetailImage = $existing['detail_image'] ?? null;
        $itemData = $this->serviceData($request, $existing);
        $itemData['slug'] = $this->uniqueServiceSlug($itemData['slug'], $items, $item);

        if ($oldSlug !== '' && $oldSlug !== $itemData['slug']) {
            foreach ($items as $relatedIndex => $relatedItem) {
                if ($relatedIndex === $index) {
                    continue;
                }

                $relatedSlugs = collect(preg_split('/[,\r\n]+/', (string) ($relatedItem['related_services'] ?? '')))
                    ->map(fn (string $relatedSlug): string => trim($relatedSlug) === $oldSlug ? $itemData['slug'] : trim($relatedSlug))
                    ->filter()
                    ->unique()
                    ->implode(', ');
                $items[$relatedIndex]['related_services'] = $relatedSlugs;
            }
        }

        $itemData['image'] = $this->bundleImage($request, $oldImage, 'item_image') ?? '';
        $itemData['detail_image'] = $this->bundleImage($request, $oldDetailImage, 'item_detail_image') ?? '';
        $items[$index] = ['id' => $item] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.service.index')
            ->with('status', __('Layanan berhasil diperbarui.'));
    }

    /**
     * Delete a service.
     */
    public function deleteService(int $item): RedirectResponse
    {
        $section = 'products.services';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::serviceItems($data);
        $current = collect($items)->firstWhere('id', $item);
        abort_if($current === null, 404);

        foreach (['image', 'detail_image'] as $imageKey) {
            if (is_string($current[$imageKey] ?? null) && str_starts_with($current[$imageKey], 'storage/cms/')) {
                $this->deleteCmsImageAfterSave($current[$imageKey]);
            }
        }

        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.service.index')
            ->with('status', __('Layanan berhasil dihapus.'));
    }

    /**
     * Move a service up or down.
     */
    public function moveService(int $item, string $direction): RedirectResponse
    {
        $section = 'products.services';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::serviceItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if (isset($items[$target])) {
            [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
            $data['items'] = array_values($items);
            $this->saveSection($section, $data);
        }

        return redirect()
            ->route('admin.content.service.index')
            ->with('status', __('Urutan layanan berhasil diperbarui.'));
    }

    /**
     * Validate service item fields.
     */
    private function validateService(Request $request, ?int $ignoreId = null): void
    {
        $items = CmsSection::serviceItems($this->content('products.services'));
        $serviceSlugs = collect($items)->pluck('slug')->filter()->all();

        $request->validate([
            'item.name' => ['required', 'string', 'max:120'],
            'item.slug' => ['nullable', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'item.badge' => ['nullable', 'string', 'max:80'],
            'item.eyebrow' => ['nullable', 'string', 'max:80'],
            'item.description' => ['nullable', 'string', 'max:500'],
            'item.detail_title' => ['nullable', 'string', 'max:160'],
            'item.detail_type' => ['nullable', 'string', 'max:120'],
            'item.detail_category' => ['nullable', 'string', 'max:120'],
            'item.detail_provider' => ['nullable', 'string', 'max:160'],
            'item.detail_description' => ['nullable', 'string', 'max:1000'],
            'item.detail_points' => ['nullable', 'string', 'max:3000'],
            'item.detail_about' => ['nullable', 'string', 'max:8000'],
            'related_services_present' => ['nullable'],
            'related_services' => ['nullable', 'array'],
            'related_services.*' => ['string', Rule::in($serviceSlugs)],
            'item.url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'item_detail_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'item.name' => 'Nama layanan',
            'item.slug' => 'Slug layanan',
            'item.badge' => 'Badge layanan',
            'item.eyebrow' => 'Kategori layanan',
            'item.description' => 'Deskripsi layanan',
            'item.detail_title' => 'Judul halaman detail layanan',
            'item.detail_type' => 'Jenis layanan',
            'item.detail_category' => 'Kategori layanan',
            'item.detail_provider' => 'Penyedia layanan',
            'item.detail_description' => 'Deskripsi halaman detail layanan',
            'item.detail_points' => 'Ruang lingkup layanan',
            'item.detail_about' => 'Tentang layanan',
            'related_services' => 'Layanan terkait',
            'related_services.*' => 'Layanan terkait',
            'item.url' => 'URL layanan',
            'item.status' => 'Status layanan',
            'item_image' => 'Gambar layanan',
            'item_detail_image' => 'Gambar halaman detail layanan',
        ]);

        $slug = trim((string) $request->input('item.slug', ''));

        if ($slug === '') {
            return;
        }

        $duplicate = collect($items)->contains(fn (array $row): bool => ($row['slug'] ?? '') === $slug
            && ($ignoreId === null || (int) ($row['id'] ?? 0) !== $ignoreId));

        if ($duplicate) {
            throw ValidationException::withMessages(['item.slug' => __('Slug layanan sudah digunakan.')]);
        }
    }

    /**
     * Get service data from the request.
     *
     * @param  array<string, mixed>|null  $existing
     * @return array<string, string>
     */
    private function serviceData(Request $request, ?array $existing = null): array
    {
        $existing ??= [];
        $field = function (string $key, string $default = '') use ($request, $existing): string {
            if ($request->exists("item.{$key}")) {
                return (string) $request->input("item.{$key}", $default);
            }

            return (string) ($existing[$key] ?? $default);
        };
        $name = $field('name');
        $slug = trim($field('slug'));

        if ($slug === '') {
            $slug = trim((string) ($existing['slug'] ?? ''));
        }

        if ($slug === '') {
            $slug = Str::slug($name) ?: 'layanan';
        }

        $relatedServices = $field('related_services');

        if ($request->exists('related_services_present')) {
            $rawRelated = $request->input('related_services', []);
            $relatedServices = collect(is_array($rawRelated) ? $rawRelated : [$rawRelated])
                ->filter(fn ($related): bool => is_string($related) && trim($related) !== '')
                ->map(fn (string $related): string => trim($related))
                ->unique()
                ->implode(', ');
        }

        return [
            'slug' => $slug,
            'badge' => $field('badge', 'Layanan ISS'),
            'eyebrow' => $field('eyebrow', 'INTERSKALA'),
            'name' => $name,
            'description' => $field('description'),
            'detail_title' => $field('detail_title'),
            'detail_type' => $field('detail_type'),
            'detail_category' => $field('detail_category'),
            'detail_provider' => $field('detail_provider'),
            'detail_description' => $field('detail_description'),
            'detail_points' => $field('detail_points'),
            'detail_about' => $field('detail_about'),
            'related_services' => $relatedServices,
            'url' => $field('url', '/kontak'),
            'status' => $field('status'),
        ];
    }

    /**
     * Ensure a service slug is unique among service items.
     *
     * @param  list<array<string, mixed>>  $items
     */
    private function uniqueServiceSlug(string $slug, array $items, ?int $ignoreId = null): string
    {
        $base = trim($slug) !== '' ? trim($slug) : 'layanan';
        $candidate = $base;
        $suffix = 2;
        $taken = collect($items)
            ->reject(fn (array $row): bool => $ignoreId !== null && (int) ($row['id'] ?? 0) === $ignoreId)
            ->pluck('slug')
            ->filter()
            ->all();

        while (in_array($candidate, $taken, true)) {
            $candidate = $base.'-'.$suffix++;
        }

        return $candidate;
    }

    public function productIndex(): View
    {
        $section = 'products.catalog';
        $config = $this->sectionConfig($section);
        $data = $this->content($section);
        $catalogProducts = CmsSection::catalogProducts($data);
        $detailData = $this->content('products.detail');
        $records = CmsSection::productDetailRecords($detailData, $data, $this->content('products.categories'));

        $items = collect($catalogProducts)->map(function (array $product) use ($records): array {
            $record = $records[$product['slug']] ?? [];

            return [
                ...$product,
                'category_name' => $record['category'] ?? $product['category'],
                'status' => $record['status'] ?? $product['status'],
                'source' => $record['source'] ?? 'catalog',
            ];
        })->values()->all();

        return view('admin.content.products', compact('section', 'config', 'data', 'items'));
    }

    public function createProduct(): View
    {
        $this->sectionConfig('products.catalog');
        $categories = collect(CmsSection::productCategories($this->content('products.categories')));
        $detailData = $this->content('products.detail');
        $records = CmsSection::productDetailRecords($detailData, $this->content('products.catalog'), $this->content('products.categories'));

        return view('admin.content.product-edit', [
            'item' => ['id' => 0, 'name' => '', 'slug' => '', 'category' => '', 'brand' => 'MKCELLS', 'description' => '', 'image' => '', 'status' => 'draft'],
            'categories' => $categories,
            'isCreating' => true,
            'detail' => ['slug' => '', 'type' => '', 'specs' => [], 'about' => [], 'related_products' => '', 'status' => 'draft'],
            'detailData' => $detailData,
            'relatedOptions' => $this->productRelatedOptions($records, ''),
            'productId' => null,
        ]);
    }

    public function storeProduct(Request $request): RedirectResponse
    {
        $section = 'products.catalog';
        $this->sectionConfig($section);
        $this->validateProduct($request);
        $this->validateProductDetailInput($request);
        $data = $this->content($section);
        $items = CmsSection::catalogProducts($data);
        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $item = $this->productData($request);
        $item['image'] = $this->bundleImage($request, null, 'item_image') ?? '';
        $items[] = ['id' => $id] + $item;
        $this->normalizeProductConfigSlugs($items, $id);
        $data['items'] = $items;
        $this->saveSection($section, $data);
        $this->saveProductDetailFromRequest($request, $item['slug'], $item['status']);

        return redirect()->route('admin.content.product.index')->with('status', __('Produk berhasil ditambahkan.'));
    }

    public function editProduct(int $item): View
    {
        $this->sectionConfig('products.catalog');
        $data = $this->content('products.catalog');
        $product = collect(CmsSection::catalogProducts($data))->firstWhere('id', $item);
        abort_if($product === null, 404);
        $categories = collect(CmsSection::productCategories($this->content('products.categories')));
        $detailData = $this->content('products.detail');
        $records = CmsSection::productDetailRecords($detailData, $data, $this->content('products.categories'));
        $detail = $records[$product['slug']] ?? [
            'slug' => $product['slug'], 'type' => '', 'specs' => [], 'about' => [], 'related_products' => '', 'status' => $product['status'],
        ];
        $product['status'] = $detail['status'] ?? $product['status'];

        return view('admin.content.product-edit', [
            'item' => $product,
            'categories' => $categories,
            'isCreating' => false,
            'detail' => $detail,
            'detailData' => $detailData,
            'relatedOptions' => $this->productRelatedOptions($records, $product['slug']),
            'productId' => $item,
        ]);
    }

    public function productDetail(int $item): View
    {
        $this->sectionConfig('products.catalog');
        $product = collect(CmsSection::catalogProducts($this->content('products.catalog')))->firstWhere('id', $item);
        abort_if($product === null, 404);
        $category = collect(CmsSection::productCategories($this->content('products.categories')))->firstWhere('slug', $product['category']);

        return view('admin.content.product-detail', ['item' => $product, 'category' => $category['name'] ?? $product['category']]);
    }

    public function updateProduct(Request $request, int $item): RedirectResponse
    {
        $section = 'products.catalog';
        $this->sectionConfig($section);
        $this->validateProduct($request);
        $this->validateProductDetailInput($request);
        $data = $this->content($section);
        $items = CmsSection::catalogProducts($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);
        $product = $this->productData($request);
        $product['image'] = $this->bundleImage($request, $items[$index]['image'] ?? null, 'item_image') ?? '';
        $oldSlug = (string) ($items[$index]['slug'] ?? '');
        $oldConfigSlug = $items[$index]['config_slug'] ?? null;
        $configuredSlugs = array_keys(config('products.details', []));

        if ($oldSlug !== '' && $oldSlug !== $product['slug'] && in_array($oldSlug, $configuredSlugs, true)) {
            $oldConfigSlug = $oldSlug;
        }

        if (is_string($oldConfigSlug) && $oldConfigSlug !== '') {
            $product['config_slug'] = $oldConfigSlug;
        }

        $updated = ['id' => $item] + $product + $items[$index];
        $updated['slug'] = $product['slug'];

        if (isset($product['config_slug'])) {
            $updated['config_slug'] = $product['config_slug'];
        } else {
            unset($updated['config_slug']);
        }

        $items[$index] = $updated;
        $this->normalizeProductConfigSlugs($items, $item);
        $data['items'] = $items;

        if ($oldSlug !== '' && $oldSlug !== $product['slug']) {
            $this->migrateProductSlug($oldSlug, $product['slug']);
        }

        $this->saveSection($section, $data);
        $this->saveProductDetailFromRequest($request, $product['slug'], $product['status']);

        return redirect()->route('admin.content.product.index')->with('status', __('Produk berhasil diperbarui.'));
    }

    /**
     * Keep config_slug claims unique and release stale claims when a slug is reused.
     *
     * @param  list<array<string, mixed>>  $items
     */
    private function normalizeProductConfigSlugs(array &$items, int $currentId): void
    {
        $slugOwners = [];

        foreach ($items as $product) {
            $slug = trim((string) ($product['slug'] ?? ''));

            if ($slug !== '') {
                $slugOwners[$slug] = (int) ($product['id'] ?? 0);
            }
        }

        foreach ($items as &$product) {
            if (! isset($product['config_slug'])) {
                continue;
            }

            $configSlug = trim((string) $product['config_slug']);
            $slug = trim((string) ($product['slug'] ?? ''));
            $productId = (int) ($product['id'] ?? 0);

            if ($configSlug === '') {
                unset($product['config_slug']);

                continue;
            }

            if ($configSlug !== $slug && isset($slugOwners[$configSlug]) && $slugOwners[$configSlug] !== $productId) {
                unset($product['config_slug']);

                continue;
            }

            $product['config_slug'] = $configSlug;
        }
        unset($product);

        $seen = [];
        $order = array_keys($items);
        usort($order, function (int $left, int $right) use ($items, $currentId): int {
            $leftPriority = (int) ($items[$left]['id'] ?? 0) === $currentId ? 0 : 1;
            $rightPriority = (int) ($items[$right]['id'] ?? 0) === $currentId ? 0 : 1;

            return $leftPriority <=> $rightPriority ?: $left <=> $right;
        });

        foreach ($order as $index) {
            if (! isset($items[$index]['config_slug'])) {
                continue;
            }

            $configSlug = (string) $items[$index]['config_slug'];

            if (isset($seen[$configSlug])) {
                unset($items[$index]['config_slug']);

                continue;
            }

            $seen[$configSlug] = true;
        }
    }

    /**
     * Migrate related CMS references when a product slug changes.
     */
    private function migrateProductSlug(string $oldSlug, string $newSlug): void
    {
        $this->updateSectionForAllLocales('products.detail', function (array $detailData) use ($oldSlug, $newSlug): array {
            $products = is_array($detailData['products'] ?? null) ? array_values($detailData['products']) : [];
            $changed = false;

            foreach ($products as &$override) {
                if (! is_array($override)) {
                    continue;
                }

                if (($override['slug'] ?? null) === $oldSlug) {
                    $override['slug'] = $newSlug;
                    $changed = true;
                }

                if (is_string($override['related_products'] ?? null)) {
                    $updated = $this->replaceSlugReference($override['related_products'], $oldSlug, $newSlug);

                    if ($updated !== $override['related_products']) {
                        $override['related_products'] = $updated;
                        $changed = true;
                    }
                }
            }
            unset($override);

            if ($changed) {
                $detailData['products'] = array_values($products);
            }

            return $detailData;
        });

        $this->updateSectionForAllLocales('products.comparison', function (array $comparisonData) use ($oldSlug, $newSlug): array {
            $comparisonItems = CmsSection::comparisonItems($comparisonData);
            $changed = false;

            foreach ($comparisonItems as &$comparisonItem) {
                if (($comparisonItem['slug'] ?? null) === $oldSlug) {
                    $comparisonItem['slug'] = $newSlug;
                    $changed = true;
                }

                $url = (string) ($comparisonItem['url'] ?? '');
                $updatedUrl = $this->replaceProductSlugUrl($url, $oldSlug, $newSlug);

                if ($updatedUrl !== $url) {
                    $comparisonItem['url'] = $updatedUrl;
                    $changed = true;
                }
            }
            unset($comparisonItem);

            if ($changed) {
                $comparisonData['items'] = $comparisonItems;
            }

            return $comparisonData;
        });
    }

    /**
     * Replace a product detail URL that points at the renamed slug.
     */
    private function replaceProductSlugUrl(string $url, string $oldSlug, string $newSlug): string
    {
        $trimmed = trim($url);
        $oldAbsolute = rtrim(url('/'), '/').'/produk/'.$oldSlug;

        if ($trimmed === '/produk/'.$oldSlug) {
            return '/produk/'.$newSlug;
        }

        if ($trimmed === $oldAbsolute) {
            return route('product.show', $newSlug);
        }

        return $url;
    }

    /**
     * Replace a slug inside a comma-separated reference list.
     */
    private function replaceSlugReference(string $value, string $oldSlug, string $newSlug): string
    {
        $parts = preg_split('/\s*,\s*/', trim($value)) ?: [];

        return implode(', ', array_values(array_filter(array_map(
            fn (string $part): string => trim($part) === $oldSlug ? $newSlug : trim($part),
            $parts,
        ), fn (string $part): bool => $part !== '')));
    }

    /**
     * Build related product options for the detail picker.
     *
     * @param  array<string, array<string, mixed>>  $records
     * @return list<array<string, string>>
     */
    private function productRelatedOptions(array $records, string $currentSlug): array
    {
        return collect($records)
            ->reject(fn (array $product, string $slug): bool => $slug === $currentSlug)
            ->map(fn (array $product, string $slug): array => [
                'slug' => $slug,
                'name' => $product['name'],
                'category' => $product['category'],
                'image' => $product['image'] ? asset($product['image']) : '',
                'status' => $product['status'] ?? 'published',
            ])
            ->values()
            ->all();
    }

    /**
     * Validate detail inputs shared by catalog and config-only product editors.
     */
    private function validateProductDetailInput(Request $request): void
    {
        $request->validate([
            'item.type' => ['nullable', 'string', 'max:120'],
            'item.specs' => ['nullable', 'string', 'max:5000'],
            'item.about' => ['nullable', 'string', 'max:10000'],
            'item.related_products' => ['nullable', 'string', 'max:255'],
            'fields.detail_related_eyebrow' => ['nullable', 'string', 'max:80'],
            'fields.detail_related_title_prefix' => ['nullable', 'string', 'max:120'],
            'fields.detail_related_link_label' => ['nullable', 'string', 'max:80'],
        ]);
    }

    /**
     * Save per-product detail override and related-section labels from one request.
     */
    private function saveProductDetailFromRequest(Request $request, string $slug, string $status): void
    {
        $section = 'products.detail';
        $config = $this->sectionConfig($section);
        $hasDetailInput = $request->hasAny(['item.type', 'item.specs', 'item.about', 'item.related_products']);
        $hasGlobalInput = $request->hasAny(['fields.detail_related_eyebrow', 'fields.detail_related_title_prefix', 'fields.detail_related_link_label']);

        if (! $hasDetailInput && ! $hasGlobalInput) {
            return;
        }

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);

        if ($hasDetailInput) {
            $products = is_array($data['products'] ?? null) ? array_values($data['products']) : [];
            $specs = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('item.specs', '')))
                ->map(fn (string $line): string => trim($line))
                ->filter()
                ->values()
                ->all();
            $about = collect(preg_split('/\r\n\r\n|\n\n|\r\r/', trim((string) $request->input('item.about', ''))))
                ->map(fn (string $paragraph): string => trim($paragraph))
                ->filter()
                ->values()
                ->all();
            $override = [
                'slug' => $slug,
                'type' => (string) $request->input('item.type', ''),
                'specs' => $specs,
                'about' => $about,
                'related_products' => (string) $request->input('item.related_products', ''),
                'status' => in_array($status, ['published', 'draft'], true) ? $status : 'published',
            ];
            $index = collect($products)->search(fn ($row): bool => is_array($row) && ($row['slug'] ?? null) === $slug);

            if ($index === false) {
                $products[] = $override;
            } else {
                $products[$index] = $override;
            }

            $data['products'] = array_values($products);
        }

        $this->saveSection($section, $data);
    }

    public function deleteProduct(int $item): RedirectResponse
    {
        $section = 'products.catalog';
        $this->sectionConfig($section);
        $data = $this->content($section);
        $items = CmsSection::catalogProducts($data);
        $product = collect($items)->firstWhere('id', $item);
        abort_if($product === null, 404);
        if (str_starts_with($product['image'], 'storage/cms/')) {
            $this->deleteCmsImageAfterSave($product['image']);
        }
        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));
        $this->addHiddenConfigSlugs($data, [$product['slug'] ?? '', $product['config_slug'] ?? ''], array_keys(config('products.details', [])));
        $this->saveSection($section, $data);

        return redirect()->route('admin.content.product.index')->with('status', __('Produk berhasil dihapus.'));
    }

    /**
     * Redirect the old Detail Portofolio Produk list to Daftar Produk.
     */
    public function productDetailIndex(): RedirectResponse
    {
        return redirect()->route('admin.content.product.index');
    }

    /**
     * Show the editor for one portfolio product detail page.
     */
    public function editProductDetail(string $slug): View|RedirectResponse
    {
        $data = $this->content('products.catalog');
        $catalogProduct = collect(CmsSection::catalogProducts($data))->firstWhere('slug', $slug);

        if ($catalogProduct !== null) {
            return redirect()->route('admin.content.product.edit', ['item' => $catalogProduct['id']]);
        }

        $section = 'products.detail';
        $config = $this->sectionConfig($section);
        $detailData = $this->content($section);
        $items = CmsSection::productDetailRecords(
            $detailData,
            $data,
            $this->content('products.categories'),
        );
        abort_unless(isset($items[$slug]), 404);

        return view('admin.content.product-detail-edit', [
            'section' => $section,
            'config' => $config,
            'data' => $detailData,
            'item' => $items[$slug],
            'items' => $items,
        ]);
    }

    /**
     * Update one product detail content (config-only/legacy endpoint).
     */
    public function updateProductDetail(Request $request, string $slug): RedirectResponse
    {
        $section = 'products.detail';
        $config = $this->sectionConfig($section);
        $data = $this->content($section);
        $items = CmsSection::productDetailRecords(
            $data,
            $this->content('products.catalog'),
            $this->content('products.categories'),
        );
        abort_unless(isset($items[$slug]), 404);

        $this->validateProductDetailInput($request);

        $rules = [
            'item.status' => ['required', Rule::in(['published', 'draft'])],
        ];

        foreach ($config['fields'] as $field) {
            $rules["fields.{$field['name']}"] = $this->fieldRules($field);
        }

        $request->validate($rules);
        $this->saveProductDetailFromRequest($request, $slug, (string) $request->input('item.status'));

        return redirect()
            ->route('admin.content.product-detail.edit', ['slug' => $slug])
            ->with('status', __('Detail portofolio produk berhasil diperbarui.'));
    }

    private function validateProduct(Request $request): void
    {
        $data = $this->content('products.catalog');
        $categorySlugs = collect(CmsSection::productCategories($this->content('products.categories')))->pluck('slug')->all();
        $request->validate([
            'item.name' => ['required', 'string', 'max:120'],
            'item.slug' => ['required', 'string', 'max:120', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'item.category' => ['required', Rule::in($categorySlugs)],
            'item.brand' => ['nullable', 'string', 'max:80'],
            'item.description' => ['required', 'string', 'max:300'],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
        $items = CmsSection::catalogProducts($data);
        $existingProduct = collect($items)->firstWhere('id', (int) $request->route('item'));
        $slug = (string) $request->input('item.slug');

        if (collect($items)->contains(fn (array $row): bool => $row['slug'] === $slug && $row['id'] !== (int) $request->route('item'))) {
            throw ValidationException::withMessages(['item.slug' => __('Slug produk sudah digunakan.')]);
        }
        if ($request->isMethod('post') && ! $request->hasFile('item_image')) {
            throw ValidationException::withMessages(['item_image' => __('Gambar produk wajib diunggah.')]);
        }
    }

    /** @return array<string, string> */
    private function productData(Request $request): array
    {
        return [
            'name' => (string) $request->input('item.name'),
            'slug' => (string) $request->input('item.slug'),
            'category' => (string) $request->input('item.category'),
            'brand' => (string) ($request->input('item.brand') ?: 'MKCELLS'),
            'description' => (string) $request->input('item.description'),
            'status' => (string) $request->input('item.status'),
        ];
    }

    /**
     * List product categories used by the Our Products segment.
     */
    public function productCategoryIndex(): View
    {
        $section = 'products.categories';
        $config = $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::productCategories($data);
        $record = CmsSection::query()->where('key', CmsSection::storageKey($section, $this->contentLocale()))->first();
        $catalogCounts = collect(CmsSection::catalogProducts($this->content('products.catalog')))
            ->where('status', 'published')
            ->countBy('category');
        $counts = collect();
        foreach ($items as $category) {
            $counts[$category['name']] = $catalogCounts[$category['slug']] ?? 0;
        }

        return view('admin.content.product-categories', compact('section', 'config', 'data', 'items', 'record', 'counts'));
    }

    /**
     * Show the form for creating a product category.
     */
    public function createProductCategory(): View
    {
        $section = 'products.categories';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::productCategories($data);
        $item = [
            'id' => max(array_column($items, 'id') ?: [0]) + 1,
            'name' => '',
            'slug' => '',
            'description' => '',
            'icon' => 'grid',
            'status' => 'draft',
        ];

        return view('admin.content.product-category-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $item,
            'isCreating' => true,
        ]);
    }

    /**
     * Store a new product category.
     */
    public function storeProductCategory(Request $request): RedirectResponse
    {
        $section = 'products.categories';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::productCategories($data);
        $this->validateProductCategory($request, $items);

        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $items[] = ['id' => $id] + $this->productCategoryData($request);
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.product-category.index')
            ->with('status', __('Kategori produk berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a product category.
     */
    public function editProductCategory(int $card): View
    {
        $section = 'products.categories';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::productCategories($data))->firstWhere('id', $card);
        abort_if($current === null, 404);

        return view('admin.content.product-category-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $current,
            'isCreating' => false,
        ]);
    }

    /**
     * Update a product category.
     */
    public function updateProductCategory(Request $request, int $card): RedirectResponse
    {
        $section = 'products.categories';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::productCategories($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $card);
        abort_if($index === false, 404);

        $this->validateProductCategory($request, $items, $card);

        $oldSlug = (string) ($items[$index]['slug'] ?? '');
        $itemData = $this->productCategoryData($request);
        $itemData['icon'] = $items[$index]['icon'] ?? 'grid';
        $items[$index] = ['id' => $card] + $itemData;
        $data['items'] = $items;

        if ($oldSlug !== '' && $oldSlug !== $itemData['slug']) {
            $this->migrateCategorySlug($oldSlug, $itemData['slug']);
        }

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.product-category.index')
            ->with('status', __('Kategori produk berhasil diperbarui.'));
    }

    /**
     * Update catalog products when a category slug changes.
     */
    private function migrateCategorySlug(string $oldSlug, string $newSlug): void
    {
        $this->updateSectionForAllLocales('products.catalog', function (array $catalogData) use ($oldSlug, $newSlug): array {
            $catalogItems = CmsSection::catalogProducts($catalogData);
            $changed = false;

            foreach ($catalogItems as &$product) {
                if (($product['category'] ?? null) === $oldSlug) {
                    $product['category'] = $newSlug;
                    $changed = true;
                }
            }
            unset($product);

            if ($changed) {
                $catalogData['items'] = $catalogItems;
            }

            return $catalogData;
        });
    }

    /**
     * Delete a product category.
     */
    public function deleteProductCategory(int $card): RedirectResponse
    {
        $section = 'products.categories';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::productCategories($data);
        $current = collect($items)->firstWhere('id', $card);
        abort_if($current === null, 404);
        $filtered = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $card));

        $data['items'] = $filtered;
        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.product-category.index')
            ->with('status', __('Kategori produk berhasil dihapus.'));
    }

    /**
     * Move a product category up or down.
     */
    public function moveProductCategory(int $card, string $direction): RedirectResponse
    {
        $section = 'products.categories';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::productCategories($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $card);
        abort_if($index === false, 404);

        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if (isset($items[$target])) {
            [$items[$index], $items[$target]] = [$items[$target], $items[$index]];
            $data['items'] = array_values($items);
            $this->saveSection($section, $data);
        }

        return redirect()
            ->route('admin.content.product-category.index')
            ->with('status', __('Urutan kategori berhasil diperbarui.'));
    }

    /**
     * Validate product category data.
     *
     * @param  list<array<string, mixed>>  $items
     */
    private function validateProductCategory(Request $request, array $items, ?int $ignoreId = null): void
    {
        $request->validate([
            'item.name' => ['required', 'string', 'max:80'],
            'item.slug' => ['required', 'string', 'max:80', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/'],
            'item.description' => ['nullable', 'string', 'max:200'],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
        ], [], [
            'item.name' => 'Nama kategori',
            'item.slug' => 'Slug kategori',
            'item.description' => 'Deskripsi kategori',
            'item.status' => 'Status kategori',
        ]);

        $slug = (string) $request->input('item.slug');
        $duplicate = collect($items)->contains(fn (array $row): bool => $row['slug'] === $slug && $row['id'] !== $ignoreId);

        if ($duplicate) {
            throw ValidationException::withMessages(['item.slug' => __('Slug sudah dipakai kategori lain.')]);
        }
    }

    /**
     * Get product category data from the request.
     *
     * @return array<string, string>
     */
    private function productCategoryData(Request $request): array
    {
        return [
            'name' => (string) $request->input('item.name'),
            'slug' => (string) $request->input('item.slug'),
            'description' => (string) $request->input('item.description', ''),
            'icon' => 'grid',
            'status' => (string) $request->input('item.status'),
        ];
    }

    /**
     * Show the form for creating a bundle item.
     */
    public function createBundle(): View
    {
        $section = 'products.bundles';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::bundleItems($data);
        $item = [
            'id' => max(array_column($items, 'id') ?: [0]) + 1,
            'label' => '',
            'description' => '',
            'image' => '',
            'image_alt' => '',
            'url' => '#catalog',
            'category' => 'Hemodialisa',
            'badge' => 'Solusi Hemodialisis',
            'brand' => 'MKCELLS',
            'detail_image' => '',
            'overview_title' => 'Ringkasan Paket',
            'overview_text' => '',
            'features' => '',
            'status' => 'draft',
        ];
        $isCreating = true;
        $discoverProductOptions = $this->catalogProductOptions();

        return view('admin.content.bundle-edit', compact('section', 'data', 'item', 'isCreating', 'discoverProductOptions'));
    }

    /**
     * Store a new bundle item.
     */
    public function storeBundle(Request $request): RedirectResponse
    {
        $section = 'products.bundles';
        $config = $this->sectionConfig($section);

        $this->validateBundle($request, $config);
        $this->validateBundleDetail($request);

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $items = CmsSection::bundleItems($data);
        $id = max(array_column($items, 'id') ?: [0]) + 1;
        $itemData = $this->bundleItemData($request) + $this->bundleDetailData($request);
        $itemData['image'] = $this->bundleImage($request, null) ?? '';
        $itemData['detail_image'] = $this->bundleImage($request, null, 'item_detail_image') ?? '';
        $itemData['detail_logo'] = $this->bundleImage($request, null, 'detail_logo') ?? '';
        $items[] = ['id' => $id] + $itemData;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Bundling berhasil ditambahkan.'));
    }

    /**
     * Show the form for editing a bundle item.
     */
    public function editBundle(int $item): View
    {
        $section = 'products.bundles';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::bundleItems($data))->firstWhere('id', $item);
        abort_if($current === null, 404);

        return view('admin.content.bundle-edit', [
            'section' => $section,
            'data' => $data,
            'item' => $current,
            'isCreating' => false,
            'discoverProductOptions' => $this->catalogProductOptions(),
        ]);
    }

    /**
     * List bundle items whose detail pages can be edited.
     */
    public function bundleDetails(): View
    {
        $section = 'products.bundles';
        $config = $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::bundleItems($data);
        $record = CmsSection::query()->where('key', CmsSection::storageKey($section, $this->contentLocale()))->first();

        return view('admin.content.bundles-detail', compact('section', 'config', 'data', 'items', 'record'));
    }

    /**
     * Show the detail page editor for a bundle item.
     */
    public function editBundleDetail(int $item): View
    {
        $section = 'products.bundles';
        $config = $this->sectionConfig($section);

        $data = $this->content($section);
        $current = collect(CmsSection::bundleItems($data))->firstWhere('id', $item);
        abort_if($current === null, 404);

        return view('admin.content.bundle-detail-edit', [
            'section' => $section,
            'config' => $config,
            'data' => $data,
            'item' => $current,
            'discoverProductOptions' => $this->catalogProductOptions(),
        ]);
    }

    /**
     * Update the detail page content of a bundle item.
     */
    public function updateBundleDetail(Request $request, int $item): RedirectResponse
    {
        $section = 'products.bundles';
        $this->sectionConfig($section);

        $this->validateBundleDetail($request);

        $data = $this->content($section);
        $items = CmsSection::bundleItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $oldDetailImage = $items[$index]['detail_image'] ?? null;
        $oldDetailLogo = $items[$index]['detail_logo'] ?? null;
        $itemData = $this->bundleDetailData($request);
        $itemData['detail_image'] = $this->bundleImage($request, $oldDetailImage, 'item_detail_image') ?? '';
        $itemData['detail_logo'] = $this->bundleImage($request, $oldDetailLogo, 'detail_logo') ?? '';
        $items[$index] = $itemData + $items[$index];
        $items[$index]['id'] = $item;
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.bundle.detail.edit', ['item' => $item])
            ->with('status', __('Detail bundling berhasil diperbarui.'));
    }

    /**
     * Validate bundle detail page fields.
     */
    private function validateBundleDetail(Request $request): void
    {
        $productSlugs = array_keys($this->catalogProductOptions());

        $request->validate([
            'item.category' => ['nullable', 'string', 'max:80'],
            'item.badge' => ['nullable', 'string', 'max:120'],
            'item.brand' => ['nullable', 'string', 'max:80'],
            'item.detail_title' => ['nullable', 'string', 'max:160'],
            'item.detail_description' => ['nullable', 'string', 'max:1000'],
            'item.related_products' => ['nullable', 'string', 'max:255'],
            'item.product_image_label' => ['nullable', 'string', 'max:80'],
            'item.primary_button_label' => ['nullable', 'string', 'max:80'],
            'item.primary_button_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.secondary_button_label' => ['nullable', 'string', 'max:80'],
            'item.secondary_button_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.overview_title' => ['nullable', 'string', 'max:160'],
            'item.overview_text' => ['nullable', 'string', 'max:1000'],
            'item.overview_note' => ['nullable', 'string', 'max:500'],
            'item.compare_eyebrow' => ['nullable', 'string', 'max:80'],
            'item.compare_title' => ['nullable', 'string', 'max:160'],
            'item.compare_text' => ['nullable', 'string', 'max:1000'],
            'item.compare_button_label' => ['nullable', 'string', 'max:80'],
            'item.compare_button_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.discover_eyebrow' => ['nullable', 'string', 'max:80'],
            'item.discover_title' => ['nullable', 'string', 'max:160'],
            'item.discover_link_label' => ['nullable', 'string', 'max:80'],
            'item.discover_link_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.discover_product_1' => ['nullable', 'string', Rule::in($productSlugs)],
            'item.discover_product_2' => ['nullable', 'string', Rule::in($productSlugs)],
            'item.discover_product_3' => ['nullable', 'string', Rule::in($productSlugs)],
            'item.features' => ['nullable', 'string', 'max:2000'],
            'item_detail_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'detail_logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'item.category' => 'Kategori detail',
            'item.badge' => 'Badge detail',
            'item.brand' => 'Merek detail',
            'item.detail_title' => 'Judul detail',
            'item.detail_description' => 'Deskripsi detail',
            'item.related_products' => 'Produk terkait',
            'item.product_image_label' => 'Label gambar produk',
            'item.primary_button_label' => 'Label tombol utama',
            'item.primary_button_url' => 'URL tombol utama',
            'item.secondary_button_label' => 'Label tombol sekunder',
            'item.secondary_button_url' => 'URL tombol sekunder',
            'item.overview_title' => 'Judul ringkasan',
            'item.overview_text' => 'Teks ringkasan',
            'item.overview_note' => 'Catatan ringkasan',
            'item.compare_eyebrow' => 'Teks kecil perbandingan',
            'item.compare_title' => 'Judul perbandingan',
            'item.compare_text' => 'Teks perbandingan',
            'item.compare_button_label' => 'Label tombol perbandingan',
            'item.compare_button_url' => 'URL tombol perbandingan',
            'item.discover_eyebrow' => 'Teks kecil produk lainnya',
            'item.discover_title' => 'Judul produk lainnya',
            'item.discover_link_label' => 'Label tautan produk lainnya',
            'item.discover_link_url' => 'URL tautan produk lainnya',
            'item.discover_product_1' => 'Produk lainnya 1',
            'item.discover_product_2' => 'Produk lainnya 2',
            'item.discover_product_3' => 'Produk lainnya 3',
            'item.features' => 'Daftar isi paket',
            'item_detail_image' => 'Gambar detail bundling',
            'detail_logo' => 'Logo detail bundling',
        ]);
    }

    /**
     * Update a bundle item.
     */
    public function updateBundle(Request $request, int $item): RedirectResponse
    {
        $section = 'products.bundles';
        $config = $this->sectionConfig($section);

        $this->validateBundle($request, $config);

        if ($this->hasBundleDetailInput($request)) {
            $this->validateBundleDetail($request);
        }

        $data = $this->content($section);
        $this->applySectionFields($request, $config, $data);
        $items = CmsSection::bundleItems($data);
        $index = collect($items)->search(fn (array $row): bool => $row['id'] === $item);
        abort_if($index === false, 404);

        $oldImage = $items[$index]['image'] ?? null;
        $itemData = $this->bundleItemData($request);
        $itemData['image'] = $this->bundleImage($request, $oldImage) ?? '';

        if ($this->hasBundleDetailInput($request)) {
            $itemData += $this->bundleDetailData($request);
            $itemData['detail_image'] = $this->bundleImage($request, $items[$index]['detail_image'] ?? null, 'item_detail_image') ?? '';
            $itemData['detail_logo'] = $this->bundleImage($request, $items[$index]['detail_logo'] ?? null, 'detail_logo') ?? '';
        }

        $items[$index] = ['id' => $item] + $itemData + $items[$index];
        $data['items'] = $items;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Bundling berhasil diperbarui.'));
    }

    /**
     * Whether the request includes bundle detail-page fields.
     */
    private function hasBundleDetailInput(Request $request): bool
    {
        if ($request->hasFile('item_detail_image') || $request->hasFile('detail_logo')) {
            return true;
        }

        return $request->hasAny([
            'item.category', 'item.badge', 'item.brand', 'item.detail_title', 'item.detail_description',
            'item.related_products', 'item.product_image_label', 'item.primary_button_label',
            'item.primary_button_url', 'item.secondary_button_label', 'item.secondary_button_url',
            'item.overview_title', 'item.overview_text', 'item.overview_note', 'item.compare_eyebrow',
            'item.compare_title', 'item.compare_text', 'item.compare_button_label', 'item.compare_button_url',
            'item.discover_eyebrow', 'item.discover_title', 'item.discover_link_label', 'item.discover_link_url',
            'item.discover_product_1', 'item.discover_product_2', 'item.discover_product_3', 'item.features',
        ]);
    }

    /**
     * Delete a bundle item.
     */
    public function deleteBundle(int $item): RedirectResponse
    {
        $section = 'products.bundles';
        $this->sectionConfig($section);

        $data = $this->content($section);
        $items = CmsSection::bundleItems($data);
        $current = collect($items)->firstWhere('id', $item);
        abort_if($current === null, 404);

        foreach (['image', 'detail_image', 'detail_logo'] as $imageKey) {
            if (is_string($current[$imageKey] ?? null) && str_starts_with($current[$imageKey], 'storage/cms/')) {
                $this->deleteCmsImageAfterSave($current[$imageKey]);
            }
        }

        $data['items'] = array_values(array_filter($items, fn (array $row): bool => $row['id'] !== $item));

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Bundling berhasil dihapus.'));
    }

    /**
     * Validate bundle item and section fields.
     *
     * @param  array<string, mixed>  $config
     */
    private function validateBundle(Request $request, array $config): void
    {
        $rules = [
            'item.label' => ['required', 'string', 'max:120'],
            'item.description' => ['nullable', 'string', 'max:600'],
            'item.image_alt' => ['nullable', 'string', 'max:160'],
            'item.url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'item.status' => ['required', Rule::in(['published', 'draft'])],
            'item_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
        $attributes = [
            'item.label' => 'Label bundling',
            'item.description' => 'Deskripsi bundling',
            'item.image_alt' => 'Alt text gambar bundling',
            'item.url' => 'URL bundling',
            'item.status' => 'Status bundling',
            'item_image' => 'Gambar bundling',
        ];

        foreach ($config['fields'] as $field) {
            $key = "fields.{$field['name']}";

            if (! $request->exists($key)) {
                continue;
            }

            $rules[$key] = $this->fieldRules($field);
            $attributes[$key] = $field['label'];
        }

        $request->validate($rules, [], $attributes);
    }

    /**
     * Get bundle item data from the request.
     *
     * @return array<string, string>
     */
    private function bundleItemData(Request $request): array
    {
        return [
            'label' => (string) $request->input('item.label'),
            'description' => (string) $request->input('item.description', ''),
            'image_alt' => (string) $request->input('item.image_alt', ''),
            'url' => (string) $request->input('item.url', ''),
            'status' => (string) $request->input('item.status'),
        ];
    }

    /**
     * Get bundle detail page data from the request.
     *
     * @return array<string, string>
     */
    private function bundleDetailData(Request $request): array
    {
        return [
            'category' => (string) $request->input('item.category', 'Hemodialisa'),
            'badge' => (string) $request->input('item.badge', 'Solusi Hemodialisis'),
            'brand' => (string) $request->input('item.brand', 'MKCELLS'),
            'detail_title' => (string) $request->input('item.detail_title', ''),
            'detail_description' => (string) $request->input('item.detail_description', ''),
            'related_products' => (string) $request->input('item.related_products', 'MK-HD2, MK-HD1'),
            'product_image_label' => (string) $request->input('item.product_image_label', 'Product Image'),
            'primary_button_label' => (string) $request->input('item.primary_button_label', 'Lihat produk'),
            'primary_button_url' => (string) $request->input('item.primary_button_url', '/produk/mk-hd2'),
            'secondary_button_label' => (string) $request->input('item.secondary_button_label', 'Contact Sales'),
            'secondary_button_url' => (string) $request->input('item.secondary_button_url', 'https://wa.me/6281113910912'),
            'overview_title' => (string) $request->input('item.overview_title', 'Ringkasan Paket'),
            'overview_text' => (string) $request->input('item.overview_text', ''),
            'overview_note' => (string) $request->input('item.overview_note', ''),
            'compare_eyebrow' => (string) $request->input('item.compare_eyebrow', 'Perbandingan Produk'),
            'compare_title' => (string) $request->input('item.compare_title', 'Masih Mencari Produk yang Paling Sesuai?'),
            'compare_text' => (string) $request->input('item.compare_text', ''),
            'compare_button_label' => (string) $request->input('item.compare_button_label', 'Bandingkan Produk'),
            'compare_button_url' => (string) $request->input('item.compare_button_url', '/produk#product-comparison'),
            'discover_eyebrow' => (string) $request->input('item.discover_eyebrow', 'Produk Lainnya'),
            'discover_title' => (string) $request->input('item.discover_title', 'Produk Hemodialisis Lainnya'),
            'discover_link_label' => (string) $request->input('item.discover_link_label', 'Jelajahi Semua Produk'),
            'discover_link_url' => (string) $request->input('item.discover_link_url', '/produk#catalog'),
            'discover_product_1' => (string) $request->input('item.discover_product_1', ''),
            'discover_product_2' => (string) $request->input('item.discover_product_2', ''),
            'discover_product_3' => (string) $request->input('item.discover_product_3', ''),
            'features' => (string) $request->input('item.features', ''),
        ];
    }

    /**
     * Store a replacement bundle image and remove the old upload.
     */
    private function bundleImage(Request $request, ?string $oldPath, string $input = 'item_image'): ?string
    {
        $file = $request->file($input);

        if ($file === null) {
            return $oldPath;
        }

        $storedPath = $file->store('cms', 'public');

        $this->deleteCmsImageAfterSave($oldPath);

        return 'storage/'.$storedPath;
    }

    /**
     * Show the editor for one configured hero slide.
     */
    public function createSlide(string $section): View
    {
        $this->sectionConfig($section);
        abort_unless($section === 'home.hero', 404);

        $data = $this->content($section);
        $slides = CmsSection::heroSlides($data);
        $slide = max(array_column($slides, 'id') ?: [0]) + 1;
        $currentSlide = ['image' => '', 'alt' => '', 'position' => 'center', 'status' => 'draft'];
        $isCreating = true;

        return view('admin.content.slide-edit', compact('section', 'slide', 'data', 'currentSlide', 'isCreating'));
    }

    /**
     * Store one new hero slide.
     */
    public function storeSlide(Request $request, string $section): RedirectResponse
    {
        $config = $this->sectionConfig($section);
        abort_unless($section === 'home.hero', 404);

        $status = $request->input('fields.status', 'draft');
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        if ($status === 'published') {
            $imageRules[0] = 'required';
        }

        $rules = [
            'fields.alt' => ['nullable', 'string', 'max:160'],
            'fields.status' => ['required', 'in:draft,published'],
            'images.image' => $imageRules,
        ];
        $mainFields = collect($config['fields'])->reject(fn (array $field): bool => str_starts_with($field['name'], 'slide_'));

        foreach ($mainFields as $field) {
            $rules["fields.{$field['name']}"] = $this->fieldRules($field);
        }

        $request->validate($rules);

        $data = $this->content($section);
        $slides = CmsSection::heroSlides($data);
        $slide = max(array_column($slides, 'id') ?: [0]) + 1;
        $image = $request->hasFile('images.image') ? 'storage/'.$request->file('images.image')->store('cms', 'public') : '';
        $content = [];

        foreach ($mainFields as $field) {
            $content[$field['name']] = $request->input("fields.{$field['name']}", '');

            if ($status === 'published') {
                $data[$field['name']] = $content[$field['name']];
            }
        }

        $slides[] = [
            'id' => $slide,
            'image' => $image,
            'alt' => $request->input('fields.alt', ''),
            'position' => 'center',
            'status' => $status,
            'content' => $content,
        ];
        $data['slides'] = $slides;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Slide :slide berhasil ditambahkan.', ['slide' => $slide]));
    }

    /**
     * Show the editor for one configured hero slide.
     */
    public function editSlide(string $section, int $slide): View
    {
        $this->sectionConfig($section);
        abort_unless($section === 'home.hero', 404);

        $data = $this->content($section);
        $currentSlide = collect(CmsSection::heroSlides($data))->firstWhere('id', $slide);
        abort_if($currentSlide === null, 404);
        $data = array_replace($data, $currentSlide['content'] ?? []);

        $isCreating = false;

        return view('admin.content.slide-edit', compact('section', 'slide', 'data', 'currentSlide', 'isCreating'));
    }

    /**
     * Update one configured hero slide.
     */
    public function updateSlide(Request $request, string $section, int $slide): RedirectResponse
    {
        $config = $this->sectionConfig($section);
        abort_unless($section === 'home.hero', 404);

        $data = $this->content($section);
        $slides = CmsSection::heroSlides($data);
        $slideIndex = collect($slides)->search(fn (array $item): bool => $item['id'] === $slide);
        abort_if($slideIndex === false, 404);

        $currentSlide = $slides[$slideIndex];
        $status = $request->input('fields.status', 'draft');
        $imageRules = ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];

        if ($status === 'published' && empty($currentSlide['image'])) {
            $imageRules[0] = 'required';
        }

        $mainFields = collect($config['fields'])->reject(fn (array $field): bool => str_starts_with($field['name'], 'slide_'));
        $rules = [
            'fields.alt' => ['nullable', 'string', 'max:160'],
            'fields.status' => ['required', 'in:draft,published'],
            'images.image' => $imageRules,
        ];

        foreach ($mainFields as $field) {
            $rules["fields.{$field['name']}"] = $this->fieldRules($field);
        }

        $request->validate($rules);

        $oldPath = $currentSlide['image'] ?? null;

        $content = $currentSlide['content'] ?? [];

        foreach ($mainFields as $field) {
            $content[$field['name']] = $request->input("fields.{$field['name']}", '');

            if ($status === 'published') {
                $data[$field['name']] = $content[$field['name']];
            }
        }

        $currentSlide['alt'] = $request->input('fields.alt', '');
        $currentSlide['status'] = $status;
        $currentSlide['content'] = $content;

        if ($request->hasFile('images.image')) {
            $currentSlide['image'] = 'storage/'.$request->file('images.image')->store('cms', 'public');
        }

        $slides[$slideIndex] = $currentSlide;
        $data['slides'] = array_values($slides);

        $this->saveSection($section, $data);

        if ($request->hasFile('images.image') && is_string($oldPath) && str_starts_with($oldPath, 'storage/cms/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $oldPath));
        }

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Slide :slide berhasil disimpan.', ['slide' => $slide]));
    }

    /**
     * Remove one hero slide from the landing page.
     */
    public function deleteSlide(string $section, int $slide): RedirectResponse
    {
        $this->sectionConfig($section);
        abort_unless($section === 'home.hero', 404);

        $data = $this->content($section);
        $slides = CmsSection::heroSlides($data);
        $currentSlide = collect($slides)->firstWhere('id', $slide);
        abort_if($currentSlide === null, 404);
        $data['slides'] = array_values(array_filter($slides, fn (array $item): bool => $item['id'] !== $slide));

        $this->saveSection($section, $data);

        if (is_string($currentSlide['image'] ?? null) && str_starts_with($currentSlide['image'], 'storage/cms/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $currentSlide['image']));
        }

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Slide :slide dihapus dari beranda.', ['slide' => $slide]));
    }

    /**
     * Update a landing page section.
     */
    public function update(Request $request, string $section): RedirectResponse
    {
        $config = $this->sectionConfig($section);

        if ($section === 'home.distribution') {
            return $this->updateDistribution($request, $section, $config);
        }

        $fields = $config['fields'] ?? [];

        $rules = [];
        $attributes = [];

        foreach ($fields as $field) {
            $key = $field['type'] === 'image' ? "images.{$field['name']}" : "fields.{$field['name']}";
            $rules[$key] = $this->fieldRules($field);
            $attributes[$key] = $field['label'];
        }

        if (in_array($section, ['home.news', 'news.highlights'], true)) {
            $publicationSlugs = collect(CmsSection::publicationItems($this->content('news.publications')))
                ->where('status', 'published')
                ->pluck('slug')
                ->map(fn ($slug): string => (string) $slug)
                ->all();

            $listKey = $section === 'home.news' ? 'publication_slugs' : 'highlight_slugs';
            $rules[$listKey] = ['nullable', 'array'];
            $rules["{$listKey}.*"] = ['nullable', 'string', Rule::in($publicationSlugs)];
        }

        $request->validate($rules, [], $attributes);

        $data = $this->content($section);

        foreach ($fields as $field) {
            $name = $field['name'];

            if ($field['type'] === 'image') {
                $file = $request->file("images.{$name}");

                if ($file === null) {
                    continue;
                }

                $oldPath = $data[$name] ?? null;
                $storedPath = $file->store('cms', 'public');

                if (is_string($oldPath) && str_starts_with($oldPath, 'storage/cms/')) {
                    $this->deleteCmsImageAfterSave($oldPath);
                }

                $data[$name] = 'storage/'.$storedPath;

                continue;
            }

            if (! $request->exists("fields.{$name}")) {
                continue;
            }

            $data[$name] = $request->input("fields.{$name}", '');
        }

        if ($section === 'home.news' && $request->exists('publication_slugs')) {
            $data['publication_slugs'] = collect($request->input('publication_slugs', []))
                ->map(fn ($slug): string => trim((string) $slug))
                ->filter(fn (string $slug): bool => $slug !== '')
                ->unique()
                ->values()
                ->all();
        }

        if ($section === 'news.highlights') {
            if ($request->exists('highlight_slugs')) {
                $highlightSlugs = collect($request->input('highlight_slugs', []))
                    ->map(fn ($slug): string => trim((string) $slug))
                    ->filter(fn (string $slug): bool => $slug !== '')
                    ->unique()
                    ->values()
                    ->all();
            } elseif ($request->exists('fields.highlight_1_slug') || $request->exists('fields.highlight_2_slug')) {
                $highlightSlugs = collect([$data['highlight_1_slug'] ?? '', $data['highlight_2_slug'] ?? ''])
                    ->map(fn ($slug): string => trim((string) $slug))
                    ->filter(fn (string $slug): bool => $slug !== '')
                    ->unique()
                    ->values()
                    ->all();
            } else {
                $highlightSlugs = CmsSection::highlightSlugs($data);
            }

            $data['highlight_slugs'] = $highlightSlugs;
            $data['highlight_1_slug'] = $highlightSlugs[0] ?? '';
            $data['highlight_2_slug'] = $highlightSlugs[1] ?? '';
        }

        if ($section === 'contact.reach') {
            $contactInfo = $this->content('contact.info');

            foreach (self::CONTACT_DETAIL_FIELDS as $field) {
                if ($request->exists("fields.{$field}")) {
                    $contactInfo[$field] = (string) $request->input("fields.{$field}", '');
                }

                unset($data[$field]);
            }

            unset($data['phone_url'], $data['email_url'], $data['form_note']);
            $this->saveSection('contact.info', $contactInfo);
        }

        if ($section === 'contact.info') {
            unset($data['phone_url'], $data['email_url'], $data['map_image'], $data['maps_url'], $data['map_image_alt']);
        }

        if ($section === 'contact.social') {
            unset($data['map_link'], $data['map_latitude'], $data['map_longitude']);
        }

        $this->saveSection($section, $data);

        $redirect = in_array($section, ['about.vision', 'about.missions'], true)
            ? redirect()->route('admin.content.vision-missions')
            : redirect()->route('admin.content.edit', array_filter([
                'section' => $section,
                'tab' => $section === 'products.services' && $request->input('tab') === 'detail' ? 'detail' : null,
            ]));

        return $redirect->with('status', __('Konten berhasil disimpan.'));
    }

    /**
     * Update the distribution section, including its map points.
     *
     * @param  array<string, mixed>  $config
     */
    private function updateDistribution(Request $request, string $section, array $config): RedirectResponse
    {
        $fields = $config['fields'] ?? [];

        $rules = [];
        $attributes = [];

        foreach ($fields as $field) {
            $key = $field['type'] === 'image' ? "images.{$field['name']}" : "fields.{$field['name']}";
            $rules[$key] = $this->fieldRules($field);
            $attributes[$key] = $field['label'];
        }

        $rules['points'] = ['required', 'array', 'min:1'];
        $rules['points.*.name'] = ['required', 'string', 'max:60'];
        $rules['points.*.count'] = ['required', 'integer', 'min:0', 'max:100000'];
        $rules['points.*.left'] = ['required', 'numeric', 'min:0', 'max:100'];
        $rules['points.*.top'] = ['required', 'numeric', 'min:0', 'max:100'];

        $request->validate($rules, [], $attributes);

        $data = $this->content($section);

        foreach ($fields as $field) {
            $name = $field['name'];

            if ($field['type'] === 'image') {
                $file = $request->file("images.{$name}");

                if ($file === null) {
                    continue;
                }

                $oldPath = $data[$name] ?? null;
                $storedPath = $file->store('cms', 'public');

                if (is_string($oldPath) && str_starts_with($oldPath, 'storage/cms/')) {
                    $this->deleteCmsImageAfterSave($oldPath);
                }

                $data[$name] = 'storage/'.$storedPath;

                continue;
            }

            if (! $request->exists("fields.{$name}")) {
                continue;
            }

            $data[$name] = $request->input("fields.{$name}", '');
        }

        $usedSlugs = [];
        $points = collect($request->input('points', []))
            ->values()
            ->map(function (array $point, int $index) use (&$usedSlugs): array {
                $baseSlug = Str::slug($point['name']) ?: 'city-'.$index;
                $slug = $baseSlug;
                $suffix = 2;

                while (in_array($slug, $usedSlugs, true)) {
                    $slug = $baseSlug.'-'.$suffix++;
                }

                $usedSlugs[] = $slug;

                return [
                    'slug' => $slug,
                    'name' => $point['name'],
                    'count' => (int) $point['count'],
                    'left' => (float) $point['left'],
                    'top' => (float) $point['top'],
                ];
            })
            ->all();

        $data['points'] = $points;

        $this->saveSection($section, $data);

        return redirect()
            ->route('admin.content.edit', ['section' => $section])
            ->with('status', __('Konten Jangkauan Kami berhasil disimpan.'));
    }

    /**
     * Get a section's content merged with its configured defaults.
     *
     * @return array<string, mixed>
     */
    private function content(string $section): array
    {
        return CmsSection::contentFor($section, $this->contentLocale());
    }

    /**
     * Get the locale selected for CMS content editing.
     */
    private function contentLocale(): string
    {
        $locale = request()->session()->get('cms_content_locale', 'id');

        return in_array($locale, ['id', 'en'], true) ? $locale : 'id';
    }

    /**
     * Persist a section's content.
     *
     * @param  array<string, mixed>  $data
     */
    private function saveSection(string $section, array $data): void
    {
        if ($this->contentLocale() === 'en') {
            $sharedData = CmsSection::contentFor($section, 'id');
            $sharedData = CmsSection::syncSharedFields($sharedData, $data);

            CmsSection::query()->updateOrCreate(
                ['key' => $section],
                ['data' => $sharedData],
            );
        }

        CmsSection::query()->updateOrCreate(
            ['key' => CmsSection::storageKey($section, $this->contentLocale())],
            ['data' => $data],
        );

        foreach (array_unique($this->imagesToDeleteAfterSave) as $path) {
            Storage::disk('public')->delete($path);
        }

        $this->imagesToDeleteAfterSave = [];
    }

    /** Queue a replaced CMS upload for deletion after its content is saved. */
    private function deleteCmsImageAfterSave(mixed $path): void
    {
        if (is_string($path) && str_starts_with($path, 'storage/cms/')) {
            $this->imagesToDeleteAfterSave[] = substr($path, strlen('storage/'));
        }
    }

    /**
     * Update a section's stored content in every CMS locale without touching localized fields.
     *
     * @param  callable(array<string, mixed>): array<string, mixed>  $mutate
     */
    private function updateSectionForAllLocales(string $section, callable $mutate): void
    {
        foreach (['id', 'en'] as $locale) {
            $data = CmsSection::contentFor($section, $locale);
            $updated = $mutate($data);

            if ($updated !== $data) {
                CmsSection::query()->updateOrCreate(
                    ['key' => CmsSection::storageKey($section, $locale)],
                    ['data' => $updated],
                );
            }
        }
    }

    /**
     * Build validation rules for one configurable section field.
     *
     * @param  array<string, mixed>  $field
     * @return list<mixed>
     */
    private function fieldRules(array $field): array
    {
        $rules = $field['rules'] ?? ['nullable', 'string'];

        if ($this->isUrlFieldName((string) $field['name'])) {
            $rules[] = new SafeUrl;
        }

        return $rules;
    }

    /**
     * Whether a configurable field stores a URL/link.
     */
    private function isUrlFieldName(string $name): bool
    {
        return str_ends_with($name, '_url');
    }

    /**
     * Resolve a section configuration or abort.
     *
     * @return array<string, mixed>
     */
    private function sectionConfig(string $section): array
    {
        $config = config('cms.sections', [])[$section] ?? null;

        abort_if($config === null, 404);

        return $config;
    }
}
