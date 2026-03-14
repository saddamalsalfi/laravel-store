<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\ImageManager;
use Intervention\Image\Drivers\Gd\Driver;

class ImageCacheController extends Controller
{
    /**
     * Define the sizes for different templates
     */
    protected $templates = [
        'small' => [110, 110], // Width, Height
        'medium' => [280, 280],
        'large' => [800, 800],
    ];

    /**
     * Handle the image cache request.
     */
    public function handle(Request $request, $template, $path)
    {
        // 1. Verify template exists
        if (!array_key_exists($template, $this->templates)) {
            throw new \Exception('Template not found: ' . $template);
        }

        // 2. Determine original file path
        $disk = Storage::disk(config('filesystems.default'));

        if (!$disk->exists($path)) {
            throw new \Exception('Image not found in disk ' . config('filesystems.default') . ' at path: ' . $path);
        }

        // 3. Setup Intervention Image Manager (v2)
        $manager = new \Intervention\Image\ImageManager(['driver' => 'gd']);

        // 4. Read the image
        $imageContent = $disk->get($path);

        try {
            $image = $manager->make($imageContent);
        } catch (\Exception $e) {
            throw new \Exception('Invalid image file content. Intervention make failed: ' . $e->getMessage());
        }

        // 5. Resize the image
        list($width, $height) = $this->templates[$template];

        $image->resize($width, $height, function ($constraint) {
            $constraint->aspectRatio();
            $constraint->upsize();
        });

        // 6. Encode the image
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if ($extension === 'jpg' || $extension === 'jpeg') {
            $encodedImage = (string) $image->encode('jpg', 85);
            $mime = 'image/jpeg';
        } elseif ($extension === 'png') {
            $encodedImage = (string) $image->encode('png');
            $mime = 'image/png';
        } elseif ($extension === 'gif') {
            $encodedImage = (string) $image->encode('gif');
            $mime = 'image/gif';
        } else {
            // Default to WebP
            $encodedImage = (string) $image->encode('webp', 85);
            $mime = 'image/webp';
        }

        // 7. Save cached version
        $cachePath = public_path("cache/{$template}/{$path}");

        $directory = dirname($cachePath);
        if (!file_exists($directory)) {
            mkdir($directory, 0755, true);
        }

        file_put_contents($cachePath, $encodedImage);

        // 8. Return response
        return response($encodedImage, 200, [
            'Content-Type' => $mime,
            'Cache-Control' => 'max-age=31536000, public',
        ]);
    }
}
