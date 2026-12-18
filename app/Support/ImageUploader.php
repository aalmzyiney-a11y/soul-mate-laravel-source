<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;

/**
 * رفع الصور إلى public/images/uploads مع تصغير وضغط عبر GD إن توفرت.
 * يعيد المسار النسبي داخل public/ مثل images/uploads/xxx.webp
 */
class ImageUploader
{
    public static function store(UploadedFile $file, string $prefix = 'img'): string
    {
        $dir = public_path('images/uploads');
        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $base = Str::slug($prefix) ?: 'img';
        $name = $base.'-'.now()->format('YmdHis').'-'.Str::lower(Str::random(6));

        if (function_exists('imagecreatefromstring') && function_exists('imagescale')) {
            $data = @file_get_contents($file->getRealPath());
            $src = $data !== false ? @imagecreatefromstring($data) : false;

            if ($src !== false) {
                $width = imagesx($src);
                $height = imagesy($src);
                $max = 800;

                if ($width > $max || $height > $max) {
                    $ratio = min($max / $width, $max / $height);
                    $scaled = imagescale($src, max(1, (int) round($width * $ratio)), max(1, (int) round($height * $ratio)));
                    if ($scaled !== false) {
                        imagedestroy($src);
                        $src = $scaled;
                    }
                }

                if (function_exists('imagewebp')) {
                    $relative = 'images/uploads/'.$name.'.webp';
                    if (imagewebp($src, public_path($relative), 82)) {
                        imagedestroy($src);

                        return $relative;
                    }
                }

                $relative = 'images/uploads/'.$name.'.jpg';
                if (imagejpeg($src, public_path($relative), 85)) {
                    imagedestroy($src);

                    return $relative;
                }

                imagedestroy($src);
            }
        }

        // بديل بدون GD: نقل الملف كما هو بامتداد آمن
        $ext = strtolower($file->getClientOriginalExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp', 'gif'], true)) {
            $ext = 'jpg';
        }
        $file->move($dir, $name.'.'.$ext);

        return 'images/uploads/'.$name.'.'.$ext;
    }

    /** حذف صورة مرفوعة فقط — لا يحذف صور البذرة الأصلية أبدًا. */
    public static function delete(?string $relative): void
    {
        if (! $relative || ! str_starts_with($relative, 'images/uploads/')) {
            return;
        }

        $path = public_path($relative);
        if (is_file($path)) {
            @unlink($path);
        }
    }
}
