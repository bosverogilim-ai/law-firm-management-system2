<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * Single source of truth for which file extensions this application accepts.
 *
 * Public media lands under public/storage, which Apache serves directly without
 * routing through Laravel, so an uploaded .php/.phtml would be executed rather
 * than downloaded. Every upload rule must therefore carry an explicit `mimes:`
 * allowlist — `file|max:N` alone is not sufficient.
 */
class Uploads
{
    /** Raster images only. Excludes SVG, which can carry inline script (stored XSS). */
    public const IMAGE_MIMES = 'jpg,jpeg,png,gif,webp';

    /** Office/PDF documents plus images, for attachments and receipts. */
    public const DOCUMENT_MIMES = 'pdf,doc,docx,xls,xlsx,ppt,pptx,txt,csv,rtf,odt,jpg,jpeg,png,gif,webp,zip';

    /** Longest edge kept for public images. Full-bleed banners are 1920 wide. */
    public const MAX_IMAGE_EDGE = 1920;

    public const JPEG_QUALITY = 82;

    /** Web-sized photos above this get re-encoded anyway; smaller ones are left alone. */
    public const RECODE_THRESHOLD_BYTES = 400 * 1024;

    public static function imageRules(int $maxKb = 5120): string
    {
        return "nullable|image|mimes:" . self::IMAGE_MIMES . "|max:{$maxKb}";
    }

    public static function documentRules(int $maxKb = 10240, bool $required = false): string
    {
        return ($required ? 'required' : 'nullable')
            . "|file|mimes:" . self::DOCUMENT_MIMES . "|max:{$maxKb}";
    }

    /**
     * Validate and store a public image, throwing ValidationException if the
     * extension isn't allowed.
     *
     * For dynamic field names that a static rules array can't address — the
     * page builder names row uploads rowfile_<index>_<field> at runtime.
     */
    public static function storePublicImage(UploadedFile $file, string $field, string $directory): string
    {
        Validator::make([$field => $file], [$field => self::imageRules()])->validate();

        return self::storeOptimisedImage($file, $directory);
    }

    /**
     * Store a public image, downscaling it to web dimensions first.
     *
     * Staff upload straight from a camera: the homepage once carried a
     * 5020x5504 / 36 MB PNG displayed a few hundred pixels wide, which alone
     * accounted for three quarters of the page. Resizing on the way in is the
     * only thing that stops that recurring — a max: rule caps bytes but not
     * pixels, and a 5 MB hero image is still far too heavy.
     *
     * Photographs are re-encoded as JPEG; images that actually use
     * transparency stay PNG so logos and cut-outs keep their alpha.
     */
    public static function storeOptimisedImage(UploadedFile $file, string $directory, int $maxEdge = self::MAX_IMAGE_EDGE): string
    {
        // Without GD we simply store the original rather than fail the upload.
        if (! function_exists('imagecreatefromstring')) {
            return $file->store($directory, 'public');
        }

        $src = @imagecreatefromstring(file_get_contents($file->getRealPath()));
        if ($src === false) {
            return $file->store($directory, 'public');
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $alpha = self::usesTransparency($src, $w, $h);
        $scale = min(1, $maxEdge / max($w, $h)); // never upscale

        // Already web-sized and not a heavyweight photo: keep the original bytes.
        if ($scale === 1.0 && ($alpha || $file->getSize() <= self::RECODE_THRESHOLD_BYTES)) {
            imagedestroy($src);
            return $file->store($directory, 'public');
        }

        $tw = max(1, (int) round($w * $scale));
        $th = max(1, (int) round($h * $scale));
        $dst = imagecreatetruecolor($tw, $th);

        if ($alpha) {
            imagealphablending($dst, false);
            imagesavealpha($dst, true);
            imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
        } else {
            // Flatten onto white so stray alpha doesn't render black once in JPEG.
            imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
            imagealphablending($dst, true);
        }

        imagecopyresampled($dst, $src, 0, 0, 0, 0, $tw, $th, $w, $h);

        $name = Str::random(40) . ($alpha ? '.png' : '.jpg');
        $relative = trim($directory, '/') . '/' . $name;
        $absolute = Storage::disk('public')->path($relative);
        File::ensureDirectoryExists(dirname($absolute));

        $alpha
            ? imagepng($dst, $absolute, 9)
            : imagejpeg($dst, $absolute, self::JPEG_QUALITY);

        imagedestroy($src);
        imagedestroy($dst);

        return $relative;
    }

    /** True if any pixel is meaningfully transparent (sampled — full scans are slow on big images). */
    protected static function usesTransparency($im, int $w, int $h): bool
    {
        for ($y = 0; $y < $h; $y += 5) {
            for ($x = 0; $x < $w; $x += 5) {
                if (((imagecolorat($im, $x, $y) >> 24) & 0x7F) > 8) {
                    return true;
                }
            }
        }
        return false;
    }
}
