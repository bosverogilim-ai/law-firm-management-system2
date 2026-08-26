<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

/**
 * Storage gateway for confidential uploads — client documents, matter files,
 * expense receipts and applicant resumes.
 *
 * These files live on the "private" disk (storage/app/private), which sits
 * outside the web root. That is what actually enforces access control: the
 * only way to read one is through a controller action that has already
 * checked the caller is entitled to it.
 *
 * Public marketing media (attorney photos, blog images, branding) is a
 * different concern and stays on the "public" disk — see media_url().
 */
class PrivateFiles
{
    public const DISK = 'private';

    /**
     * Where confidential uploads lived before they were moved out of the web
     * root. Reads still fall back here so files uploaded by the previous
     * release keep working; `php artisan uploads:secure` relocates them.
     */
    public const LEGACY_DISK = 'public';

    /** Confidential upload directories, relocated by `uploads:secure`. */
    public const DIRECTORIES = [
        'uploads/client-documents',
        'uploads/repository',
        'uploads/expenses',
        'uploads/applications',
    ];

    public static function store(UploadedFile $file, string $directory): string
    {
        return $file->store($directory, self::DISK);
    }

    /**
     * Resolve which disk currently holds a stored path.
     * Returns null when the file is missing from both disks.
     */
    public static function diskFor(string $path): ?string
    {
        if (Storage::disk(self::DISK)->exists($path)) {
            return self::DISK;
        }
        if (Storage::disk(self::LEGACY_DISK)->exists($path)) {
            return self::LEGACY_DISK;
        }
        return null;
    }

    public static function exists(string $path): bool
    {
        return self::diskFor($path) !== null;
    }

    /**
     * Stream a confidential file to the browser.
     *
     * Callers MUST authorise the request before calling this — it performs no
     * ownership checks of its own.
     */
    public static function download(?string $path, ?string $downloadName = null): Response
    {
        abort_unless($path, 404);

        // Seeded demo records point at bundled template assets under public/assets,
        // which are public files rather than uploads.
        if (str_starts_with($path, 'assets/')) {
            return redirect(asset($path));
        }

        $disk = self::diskFor($path);
        abort_unless($disk, 404);

        return Storage::disk($disk)->download($path, $downloadName);
    }

    public static function delete(?string $path): void
    {
        if (! $path || str_starts_with($path, 'assets/')) {
            return;
        }
        if ($disk = self::diskFor($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
