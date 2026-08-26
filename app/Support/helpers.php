<?php

use Illuminate\Support\Facades\Storage;

if (! function_exists('media_url')) {
    /**
     * Resolve a media path that may either be a bundled template asset
     * (e.g. "assets/images/team/img-1.jpg") or an uploaded file stored on
     * the "public" disk (e.g. "uploads/attorneys/abc.jpg").
     */
    function media_url(?string $path, ?string $fallback = null): ?string
    {
        if (empty($path)) {
            return $fallback ? asset($fallback) : null;
        }
        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            return $path;
        }
        if (str_starts_with($path, 'assets/')) {
            return asset($path);
        }
        // Stored upload on the "public" disk (symlinked at public/storage).
        // Use asset() so the URL matches the current request host/port instead
        // of APP_URL, which breaks images when the served host differs
        // (e.g. `php artisan serve` on :8741 vs APP_URL http://localhost).
        return asset('storage/'.ltrim($path, '/'));
    }
}
