<?php

namespace App\Core\ImageCache;

use App\Http\Controllers\Controller as BaseController;
use Closure;
use Illuminate\Http\Response as IlluminateResponse;
use Illuminate\Support\Facades\Config;
use Intervention\Image\ImageManager;

class Controller extends BaseController
{
    /**
     * Cache template.
     *
     * @var string
     */
    protected $template;

    /**
     * Logo.
     *
     * @var string
     */
    const DEFAULT_LOGO = 'images/logo.svg';

    /**
     * Get HTTP response of either original image file or
     * template applied file.
     *
     * @param  string  $template
     * @param  string  $filename
     * @return Illuminate\Http\Response
     */
    public function getResponse($template, $filename)
    {
        switch (strtolower($template)) {
            case 'original':
                return $this->getOriginal($filename);

            case 'download':
                return $this->getDownload($filename);

            default:
                return $this->getImage($template, $filename);
        }
    }

    /**
     * Return original image as file response.
     *
     * @param  string  $filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    protected function getOriginal($filename)
    {
        return response()->file($this->getImagePath($filename));
    }

    /**
     * Return image as download response.
     *
     * @param  string  $filename
     * @return \Symfony\Component\HttpFoundation\BinaryFileResponse
     */
    protected function getDownload($filename)
    {
        return response()->download($this->getImagePath($filename));
    }

    /**
     * Resolve template definition from config.
     *
     * @param  string  $template
     * @return mixed
     */
    protected function getTemplate($template)
    {
        return config("imagecache.templates.{$template}");
    }

    /**
     * Resolve image file path.
     *
     * @param  string  $filename
     * @return string
     */
    protected function getImagePath($filename)
    {
        $publicPath = public_path($filename);

        if (is_file($publicPath)) {
            return $publicPath;
        }

        $storagePath = storage_path('app/public/'.$filename);

        if (is_file($storagePath)) {
            return $storagePath;
        }

        abort(404);
    }

    /**
     * Get HTTP response of template applied image file
     *
     * @param  string  $template
     * @param  string  $filename
     * @return Illuminate\Http\Response
     */
    public function getImage($template, $filename)
    {
        $this->template = $template;

        $cacheTime = $template == 'logo' ? 10080 : config('imagecache.lifetime');

        if ($template == 'logo') {
            $path = bagisto_asset(self::DEFAULT_LOGO);
        } else {
            $template = $this->getTemplate($template);

            $path = $this->getImagePath($filename);
        }

        /**
         * Image manipulation based on callback
         */
        $manager = new ImageManager(Config::get('image'));

        try {
            $content = $manager->cache(function ($image) use ($template, $path) {
                if ($template instanceof Closure) {
                    /**
                     * Build from closure callback template
                     */
                    $template($image->make($path));
                } elseif (is_object($template)) {
                    /**
                     * Build from filter template
                     */
                    $image->make($path)->filter($template);
                } else {
                    $image->make($path);
                }
            }, $cacheTime);
        } catch (\Exception $e) {
            if ($template != 'logo') {
                abort(404);
            }

            $content = '';
        }

        return $this->buildResponse($content);
    }

    /**
     * Builds HTTP response from given image data
     *
     * @param  string  $content
     * @return Illuminate\Http\Response
     */
    protected function buildResponse($content)
    {
        /**
         * Define mime type
         */
        $mime = finfo_buffer(finfo_open(FILEINFO_MIME_TYPE), $content);

        /**
         * Respond with 304 not modified if browser has the image cached
         */
        $eTag = md5($content);

        $notModified = isset($_SERVER['HTTP_IF_NONE_MATCH']) && $_SERVER['HTTP_IF_NONE_MATCH'] == $eTag;

        $content = $notModified ? null : $content;

        $statusCode = $notModified ? 304 : 200;

        $maxAge = ($this->template == 'logo' ? 10080 : config('imagecache.lifetime')) * 60;

        /**
         * Return http response
         */
        return new IlluminateResponse($content, $statusCode, [
            'Content-Type' => $mime,
            'Cache-Control' => 'max-age='.$maxAge.', public',
            'Content-Length' => strlen($content),
            'Etag' => $eTag,
        ]);
    }
}
