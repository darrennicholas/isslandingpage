<?php

namespace App\Http\Controllers;

use App\Models\CmsSection;
use App\Rules\SafeUrl;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AdminSeoController extends Controller
{
    /**
     * Show SEO metadata settings for the landing page.
     */
    public function index(Request $request): View
    {
        $data = CmsSection::contentFor('seo.metas', $this->contentLocale());
        $items = CmsSection::seoMetas($data);
        $activePage = (string) $request->query('page', $items[0]['page'] ?? 'home');
        $active = collect($items)->firstWhere('page', $activePage) ?? ($items[0] ?? null);

        return view('admin.seo', compact('items', 'active'));
    }

    /**
     * Update SEO metadata for one page.
     */
    public function update(Request $request): RedirectResponse
    {
        $data = CmsSection::contentFor('seo.metas', $this->contentLocale());
        $items = CmsSection::seoMetas($data);

        $request->validate([
            'page' => ['required', 'string', Rule::in(array_column($items, 'page'))],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:200'],
            'canonical_url' => ['nullable', 'string', 'max:255', new SafeUrl],
            'robots_index' => ['nullable', 'in:0,1'],
        ], [], [
            'meta_title' => 'Judul meta',
            'meta_description' => 'Deskripsi meta',
            'canonical_url' => 'Canonical URL',
        ]);

        $page = (string) $request->input('page');
        $items = collect($items)
            ->map(function (array $item) use ($request, $page): array {
                if ($item['page'] !== $page) {
                    return $item;
                }

                $item['meta_title'] = (string) $request->input('meta_title', '');
                $item['meta_description'] = (string) $request->input('meta_description', '');
                $item['canonical_url'] = (string) $request->input('canonical_url', '');
                $item['robots_index'] = $request->boolean('robots_index') ? '1' : '0';

                return $item;
            })
            ->values()
            ->all();

        $data['items'] = $items;
        CmsSection::query()->updateOrCreate(
            ['key' => CmsSection::storageKey('seo.metas', $this->contentLocale())],
            ['data' => $data],
        );

        return redirect()
            ->route('admin.seo.index', ['page' => $page])
            ->with('status', __('Pengaturan SEO berhasil disimpan.'));
    }

    /**
     * Get the locale selected for CMS content editing.
     */
    private function contentLocale(): string
    {
        $locale = request()->session()->get('cms_content_locale', 'id');

        return in_array($locale, ['id', 'en'], true) ? $locale : 'id';
    }
}
