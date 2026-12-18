<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class SafeUrl implements ValidationRule
{
    /**
     * Validate that a URL uses an allowed scheme or is a safe relative/anchor path.
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value)) {
            return;
        }

        $url = trim($value);

        if ($url === '') {
            return;
        }

        if (preg_match('/[\x00-\x1F\x7F\s]/', $url) === 1 || str_contains($url, '\\')) {
            $fail(__('Format URL tidak valid.'));

            return;
        }

        if ($url === '#' || str_starts_with($url, '//')) {
            if ($url === '#') {
                return;
            }

            $fail(__('Format URL tidak valid.'));

            return;
        }

        if (str_starts_with($url, '/') || str_starts_with($url, '#') || str_starts_with($url, '?')) {
            return;
        }

        if (preg_match('/^https?:\/\//i', $url) === 1) {
            $parts = parse_url($url);

            if ($parts === false || empty($parts['host']) || ! in_array(strtolower((string) ($parts['scheme'] ?? '')), ['http', 'https'], true)) {
                $fail(__('Format URL tidak valid.'));
            }

            return;
        }

        if (preg_match('/^(mailto|tel):[^\s]+$/i', $url) === 1) {
            return;
        }

        if (preg_match('/^[a-zA-Z][a-zA-Z0-9+.-]*:/', $url) === 1 || str_contains($url, ':')) {
            $fail(__('Format URL tidak valid. Gunakan http://, https://, mailto:, tel:, path /..., atau #anchor.'));

            return;
        }
    }
}
