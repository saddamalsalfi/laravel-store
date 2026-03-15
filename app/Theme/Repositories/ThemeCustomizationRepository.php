<?php

namespace App\Theme\Repositories;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Intervention\Image\ImageManager;
use Stevebauman\Purify\Facades\Purify;
use App\Core\Eloquent\Repository;
use App\Theme\Contracts\ThemeCustomization as ThemeCustomizationContract;
use App\Theme\Models\ThemeCustomization;

class ThemeCustomizationRepository extends Repository
{
    /**
     * Specify model class name.
     */
    public function model(): string
    {
        return ThemeCustomizationContract::class;
    }

    /**
     * Update the specified theme
     *
     * @param  array  $data
     * @param  int  $id
     */
    public function update($data, $id): ThemeCustomizationContract
    {
        $locale = core()->getRequestedLocaleCode();

        $data = $this->expandLocaleData($data, $locale);

        $uploadPayload = $data;

        if ($data['type'] == 'static_content') {
            $config = [
                'HTML.Allowed' => null,
                'HTML.ForbiddenElements' => 'script,iframe,form',
                'CSS.AllowedProperties' => null,
            ];

            foreach (core()->getRequestedChannel()->locales as $channelLocale) {
                $localeCode = $channelLocale->code;

                if (! isset($data[$localeCode]['options'])) {
                    continue;
                }

                $data[$localeCode]['options']['html'] = Purify::config($config)->clean($data[$localeCode]['options']['html'] ?? '');

                $data[$localeCode]['options']['css'] = Purify::config($config)->clean($data[$localeCode]['options']['css'] ?? '');
            }
        }

        if (in_array($data['type'], ['image_carousel'])) {
            foreach (core()->getRequestedChannel()->locales as $channelLocale) {
                unset($data[$channelLocale->code]['options']);
            }
        }

        $theme = parent::update($data, $id);

        if (in_array($data['type'], ['image_carousel'])) {
            $this->uploadImage($uploadPayload, $theme);
        }

        return $theme;
    }

    /**
     * Expand current locale payload to all channel locales.
     */
    protected function expandLocaleData(array $data, string $sourceLocale): array
    {
        $sourceData = $data[$sourceLocale] ?? null;

        if (! is_array($sourceData)) {
            return $data;
        }

        foreach (core()->getRequestedChannel()->locales as $channelLocale) {
            $localeCode = $channelLocale->code;

            if (! isset($data[$localeCode]) || ! is_array($data[$localeCode])) {
                $data[$localeCode] = $sourceData;
            }
        }

        return $data;
    }

    /**
     * Mass update the status of themes in the repository.
     *
     * This method updates multiple records in the database based on the provided
     * theme IDs.
     *
     * @param  int  $themeIds
     * @return int The number of records updated.
     */
    public function massUpdateStatus(array $data, array $themeIds)
    {
        return $this->model->whereIn('id', $themeIds)->update($data);
    }

    /**
     * Upload images
     *
     * @return void|string
     */
    public function uploadImage(array $data, ThemeCustomization $theme)
    {
        if (($data['type'] ?? '') === 'image_carousel') {
            return $this->uploadSharedImageCarousel($data, $theme);
        }

        foreach (core()->getRequestedChannel()->locales as $channelLocale) {
            $locale = $channelLocale->code;

            if (isset($data[$locale]['deleted_sliders'])) {
                foreach ($data[$locale]['deleted_sliders'] as $slider) {
                    Storage::delete(str_replace('storage/', '', $slider['image']));
                }
            }

            if (! isset($data[$locale]['options'])) {
                continue;
            }

            $options = [];

            foreach ($data[$locale]['options'] as $image) {
                if (isset($image['service_icon'])) {
                    $options['services'][] = [
                        'service_icon' => $image['service_icon'],
                        'description' => $image['description'],
                        'title' => $image['title'],
                    ];
                } elseif (($image['image'] ?? null) instanceof UploadedFile) {
                    $uploadedImage = $image['image'];

                    $path = null;

                    $extension = strtolower($uploadedImage->getClientOriginalExtension() ?: 'jpg');

                    if (in_array($extension, ['svg', 'svgz'])) {
                        $path = 'theme/'.$theme->id.'/'.Str::random(40).'.'.$extension;

                        Storage::put($path, $uploadedImage->getContent());
                    } else {
                        try {
                            $manager = new ImageManager;

                            $path = 'theme/'.$theme->id.'/'.Str::random(40).'.webp';

                            Storage::put($path, $manager->make($uploadedImage)->encode('webp'));
                        } catch (\Throwable $e) {
                            Log::warning('Theme image webp conversion failed, storing original image instead.', [
                                'theme_id'  => $theme->id,
                                'locale'    => $locale,
                                'extension' => $extension,
                                'error'     => $e->getMessage(),
                            ]);

                            $path = 'theme/'.$theme->id.'/'.Str::random(40).'.'.$extension;

                            Storage::put($path, $uploadedImage->getContent());
                        }
                    }

                    if (($data['type'] ?? '') == 'static_content') {
                        return Storage::url($path);
                    }

                    $options['images'][] = [
                        'image' => 'storage/'.$path,
                        'link' => $image['link'] ?? null,
                        'title' => $image['title'] ?? null,
                    ];
                } else {
                    $options['images'][] = $image;
                }
            }

            $translatedModel = $theme->translations()->firstOrNew([
                'locale' => $locale,
            ]);

            $translatedModel->options = $options ?? [];
            $translatedModel->theme_customization_id = $theme->id;
            $translatedModel->save();
        }
    }

    /**
     * Upload image carousel options with one shared image path across locales.
     */
    protected function uploadSharedImageCarousel(array $data, ThemeCustomization $theme): void
    {
        $locales = core()->getRequestedChannel()->locales->pluck('code')->values();

        foreach ($locales as $locale) {
            if (isset($data[$locale]['deleted_sliders'])) {
                foreach ($data[$locale]['deleted_sliders'] as $slider) {
                    Storage::delete(str_replace('storage/', '', $slider['image'] ?? ''));
                }
            }
        }

        $localeOptions = collect($locales)->mapWithKeys(function ($locale) use ($data) {
            return [$locale => collect($data[$locale]['options'] ?? [])->values()->all()];
        });

        $maxItems = $localeOptions->map(fn ($options) => count($options))->max() ?? 0;

        $resolvedImagesByIndex = [];

        for ($index = 0; $index < $maxItems; $index++) {
            $resolvedImage = null;

            foreach ($locales as $locale) {
                $item = $localeOptions[$locale][$index] ?? null;

                $candidateImage = $item['image'] ?? null;

                if ($candidateImage instanceof UploadedFile) {
                    $resolvedImage = $this->storeThemeImageFile($candidateImage, $theme, (string) $locale);

                    break;
                }

                if (is_string($candidateImage) && trim($candidateImage) !== '') {
                    $resolvedImage = $candidateImage;

                    break;
                }
            }

            if ($resolvedImage) {
                $resolvedImagesByIndex[$index] = $resolvedImage;
            }
        }

        foreach ($locales as $locale) {
            $options = [
                'images' => [],
            ];

            for ($index = 0; $index < $maxItems; $index++) {
                if (! isset($resolvedImagesByIndex[$index])) {
                    continue;
                }

                $item = $localeOptions[$locale][$index] ?? [];

                $options['images'][] = [
                    'image' => $resolvedImagesByIndex[$index],
                    'link'  => $item['link'] ?? null,
                    'title' => $item['title'] ?? null,
                ];
            }

            $translatedModel = $theme->translations()->firstOrNew([
                'locale' => $locale,
            ]);

            $translatedModel->options = $options;
            $translatedModel->theme_customization_id = $theme->id;
            $translatedModel->save();
        }
    }

    /**
     * Store one theme image file and return storage path with public prefix.
     */
    protected function storeThemeImageFile(UploadedFile $uploadedImage, ThemeCustomization $theme, string $locale): string
    {
        $path = null;

        $extension = strtolower($uploadedImage->getClientOriginalExtension() ?: 'jpg');

        if (in_array($extension, ['svg', 'svgz'])) {
            $path = 'theme/'.$theme->id.'/'.Str::random(40).'.'.$extension;

            Storage::put($path, $uploadedImage->getContent());

            return 'storage/'.$path;
        }

        try {
            $manager = new ImageManager;

            $path = 'theme/'.$theme->id.'/'.Str::random(40).'.webp';

            Storage::put($path, $manager->make($uploadedImage)->encode('webp'));
        } catch (\Throwable $e) {
            Log::warning('Theme image webp conversion failed, storing original image instead.', [
                'theme_id'  => $theme->id,
                'locale'    => $locale,
                'extension' => $extension,
                'error'     => $e->getMessage(),
            ]);

            $path = 'theme/'.$theme->id.'/'.Str::random(40).'.'.$extension;

            Storage::put($path, $uploadedImage->getContent());
        }

        return 'storage/'.$path;
    }
}
