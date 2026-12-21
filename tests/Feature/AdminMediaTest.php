<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminMediaTest extends TestCase
{
    use RefreshDatabase;

    public function test_upload_uses_the_detected_image_extension(): void
    {
        $admin = User::factory()->admin()->create();
        $name = 'upload-check-'.Str::random(12);
        $directory = public_path('images/uploads');
        $existingFiles = File::isDirectory($directory)
            ? collect(File::files($directory))->map(fn (\SplFileInfo $file): string => $file->getPathname())
            : collect();
        $uploadedFile = null;

        try {
            $this->actingAs($admin)
                ->post('/admin/media', [
                    'files' => [UploadedFile::fake()->image($name.'.jpeg')],
                ])
                ->assertRedirect('/admin/media');

            $uploadedFile = collect(File::files($directory))
                ->first(fn (\SplFileInfo $file): bool => ! $existingFiles->contains($file->getPathname()));

            $this->assertNotNull($uploadedFile);
            $this->assertSame('jpg', $uploadedFile->getExtension());
        } finally {
            if ($uploadedFile !== null) {
                File::delete($uploadedFile->getPathname());
            }
        }
    }
}
