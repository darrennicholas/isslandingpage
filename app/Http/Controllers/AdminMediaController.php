<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminMediaController extends Controller
{
    /**
     * Show the media library built from the project's image assets.
     */
    public function index(Request $request): View
    {
        $extensions = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        $viewMarkup = collect(File::allFiles(resource_path('views')))
            ->map(fn ($file): string => File::get($file->getPathname()))
            ->implode("\n");

        $files = collect(File::allFiles(public_path('images')))
            ->filter(fn ($file): bool => in_array(strtolower($file->getExtension()), $extensions, true))
            ->map(function ($file) use ($viewMarkup): array {
                $path = str_replace(public_path().DIRECTORY_SEPARATOR, '', $file->getPathname());
                $imageSize = @getimagesize($file->getPathname());

                return [
                    'path' => str_replace('\\', '/', $path),
                    'name' => $file->getFilename(),
                    'size' => $file->getSize(),
                    'format' => strtoupper($file->getExtension()),
                    'width' => $imageSize[0] ?? null,
                    'height' => $imageSize[1] ?? null,
                    'used' => str_contains($viewMarkup, $file->getFilename()),
                    'modified' => $file->getMTime(),
                ];
            })
            ->sortByDesc('modified')
            ->values();

        $query = trim((string) $request->query('q'));
        $filtered = $query === ''
            ? $files
            : $files->filter(fn (array $file): bool => str_contains(strtolower($file['name']), strtolower($query)));

        $page = Paginator::resolveCurrentPage('page');
        $perPage = 24;
        $items = $filtered->forPage($page, $perPage)->values();

        $paginator = new LengthAwarePaginator($items, $filtered->count(), $perPage, $page, [
            'path' => route('admin.media.index'),
            'query' => $request->query(),
        ]);

        $stats = [
            'total' => $files->count(),
            'size' => $files->sum('size'),
            'formats' => $files->pluck('format')->unique()->count(),
            'used' => $files->where('used', true)->count(),
        ];

        return view('admin.media', compact('files', 'paginator', 'stats', 'query'));
    }

    /**
     * Upload new media into the public image library.
     */
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [], [
            'files' => 'File media',
            'files.*' => 'File media',
        ]);

        $directory = public_path('images/uploads');
        File::ensureDirectoryExists($directory);

        foreach ($request->file('files', []) as $file) {
            $name = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME));
            $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $file->move($directory, ($name ?: 'media').'-'.Str::lower(Str::random(6)).'.'.$extension);
        }

        return redirect()
            ->route('admin.media.index')
            ->with('status', __('Media berhasil diunggah.'));
    }
}
