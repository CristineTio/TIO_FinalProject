<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;

/**
 * Handles upload + display preparation (resize/crop) of images.
 */
class ImageUploader
{
    /**
     * Moves the uploaded file into public/uploads/{folder}, then crops/resizes it
     * to $width x $height so it's ready for display. Returns the stored relative path.
     */
    public static function store(UploadedFile $file, string $folder, int $width, int $height): string
    {
        $isVercel = getenv('VERCEL') !== false;
        $dir = $isVercel
            ? '/tmp/writable/uploads/' . $folder
            : FCPATH . 'uploads/' . $folder;

        if (! is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $name = $file->getRandomName();
        $file->move($dir, $name);
        $path = $dir . '/' . $name;

        \Config\Services::image('gd')
            ->withFile($path)
            ->fit($width, $height, 'center')
            ->save($path, 85);

        return 'uploads/' . $folder . '/' . $name;
    }

    public static function delete(?string $relative): void
    {
        if (! $relative) {
            return;
        }

        $path = getenv('VERCEL') !== false
            ? '/tmp/writable/' . $relative
            : FCPATH . $relative;

        if (is_file($path)) {
            @unlink($path);
        }
    }
}
