<?php

namespace App\Sitemap\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Support\Collection;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\SitemapIndex;
use Spatie\Sitemap\Tags\Url;
use App\Sitemap\Models\Category;
use App\Sitemap\Models\Page;
use App\Sitemap\Models\Product;
use App\Sitemap\Models\Sitemap as SitemapModel;

class ProcessSitemap implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public SitemapModel $sitemap
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        /**
         * If sitemap is disabled then return.
         */
        if (! core()->getConfigData('general.sitemap.settings.enabled')) {
            return;
        }

        /**
         * If the sitemap is already generated then delete the existing sitemap.
         */
        $this->sitemap->deleteFromStorage();

        $defaultLocale = core()->getCurrentChannel()->default_locale?->code ?: config('app.locale', 'ar');

        $localeCodes = core()->getCurrentChannel()->locales
            ->pluck('code')
            ->filter()
            ->unique()
            ->values();

        if (! $localeCodes->contains($defaultLocale)) {
            $localeCodes->prepend($defaultLocale);
        }

        $defaultSitemap = $this->generateLocaleSitemap($defaultLocale, false);

        $localizedSitemaps = $localeCodes->mapWithKeys(
            fn ($localeCode) => [(string) $localeCode => $this->generateLocaleSitemap((string) $localeCode, true)]
        )->toArray();

        /**
         * Update the sitemap with the generated sitemap index and sitemaps.
         */
        $this->sitemap->update([
            'generated_at' => now(),

            'additional' => array_merge($this->sitemap->additional ?? [], [
                'index'    => $defaultSitemap['index'],
                'sitemaps' => $defaultSitemap['sitemaps'],
                'locales'  => $localizedSitemaps,
            ]),
        ]);
    }

    /**
     * Generate a locale specific sitemap set.
     */
    protected function generateLocaleSitemap(string $localeCode, bool $localizedRoute): array
    {
        $batchProcessed = 0;

        $itemsToBeProcessed = [];

        $generatedSitemaps = [];

        $maxUrlsPerFile = (int) core()->getConfigData('general.sitemap.file_limits.max_url_per_file');

        if ($maxUrlsPerFile < 1) {
            $maxUrlsPerFile = 50000;
        }

        $appendTag = function (Url|string|array $tag) use (&$itemsToBeProcessed, &$generatedSitemaps, &$batchProcessed, $maxUrlsPerFile, $localeCode, $localizedRoute): void {
            $tags = is_array($tag) ? $tag : [$tag];

            foreach ($tags as $singleTag) {
                if (empty($singleTag)) {
                    continue;
                }

                $itemsToBeProcessed[] = $singleTag;

                if (count($itemsToBeProcessed) >= $maxUrlsPerFile) {
                    $generatedSitemaps[] = $this->flushSitemapItems(
                        $itemsToBeProcessed,
                        $localeCode,
                        $localizedRoute,
                        ++$batchProcessed
                    );
                }
            }
        };

        $appendTag($this->resolveHomeTag($localeCode, $localizedRoute));

        Category::query()->chunk(100, function (Collection $items) use ($appendTag, $localeCode, $localizedRoute) {
            foreach ($items as $item) {
                $appendTag($this->resolveItemTag($item, $localeCode, $localizedRoute));
            }
        });

        Product::query()->chunk(100, function (Collection $items) use ($appendTag, $localeCode, $localizedRoute) {
            foreach ($items as $item) {
                $appendTag($this->resolveItemTag($item, $localeCode, $localizedRoute));
            }
        });

        Page::query()->chunk(100, function (Collection $items) use ($appendTag, $localeCode, $localizedRoute) {
            foreach ($items as $item) {
                $appendTag($this->resolveItemTag($item, $localeCode, $localizedRoute));
            }
        });

        if (! empty($itemsToBeProcessed)) {
            $generatedSitemaps[] = $this->flushSitemapItems(
                $itemsToBeProcessed,
                $localeCode,
                $localizedRoute,
                ++$batchProcessed
            );
        }

        $indexPath = $this->buildIndexPath($localeCode, $localizedRoute);

        $sitemapIndex = SitemapIndex::create();

        foreach ($generatedSitemaps as $generatedSitemap) {
            $sitemapIndex->add(url(Storage::url($generatedSitemap)));
        }

        $sitemapIndex->writeToDisk('public', $indexPath);

        return [
            'index'    => $indexPath,
            'sitemaps' => $generatedSitemaps,
        ];
    }

    /**
     * Resolve home URL tag for locale mode.
     */
    protected function resolveHomeTag(string $localeCode, bool $localizedRoute): Url
    {
        $routeName = $localizedRoute
            ? 'localized.shop.home.index'
            : 'shop.home.index';

        $parameters = $localizedRoute
            ? ['localeCode' => $localeCode]
            : [];

        return Url::create(route($routeName, $parameters));
    }

    /**
     * Resolve a sitemap tag from item according to locale mode.
     */
    protected function resolveItemTag(mixed $item, string $localeCode, bool $localizedRoute): Url|string|array
    {
        if (method_exists($item, 'toLocalizedSitemapTag')) {
            return $item->toLocalizedSitemapTag($localeCode, $localizedRoute);
        }

        if (method_exists($item, 'toSitemapTag')) {
            return $item->toSitemapTag();
        }

        return [];
    }

    /**
     * Flush currently collected URL tags into one sitemap file.
     */
    protected function flushSitemapItems(array &$itemsToBeProcessed, string $localeCode, bool $localizedRoute, int $batchProcessed): string
    {
        $sitemap = Sitemap::create();

        foreach ($itemsToBeProcessed as $item) {
            $sitemap->add($item);
        }

        $sitemapFilePath = $this->buildChunkPath($localeCode, $localizedRoute, $batchProcessed);

        $sitemap->writeToDisk('public', $sitemapFilePath);

        $itemsToBeProcessed = [];

        return $sitemapFilePath;
    }

    /**
     * Build sitemap chunk path.
     */
    protected function buildChunkPath(string $localeCode, bool $localizedRoute, int $batchProcessed): string
    {
        $fileName = File::name($this->sitemap->file_name);
        $fileExtension = File::extension($this->sitemap->file_name);
        $suffix = $localizedRoute ? '-'.$localeCode : '';

        return clean_path(
            $this->sitemap->path.'/'.$fileName.$suffix.'-'.$this->sitemap->id.'-'.$batchProcessed.'.'.$fileExtension
        );
    }

    /**
     * Build sitemap index file path.
     */
    protected function buildIndexPath(string $localeCode, bool $localizedRoute): string
    {
        $fileName = File::name($this->sitemap->file_name);
        $fileExtension = File::extension($this->sitemap->file_name);
        $suffix = $localizedRoute ? '-'.$localeCode : '';

        return clean_path($this->sitemap->path.'/'.$fileName.$suffix.'.'.$fileExtension);
    }
}
