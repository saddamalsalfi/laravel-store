<?php

namespace App\Sitemap\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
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
        if (! core()->getConfigData('general.sitemap.settings.enabled')) {
            return;
        }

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

                $singleTag = $this->sanitizeSitemapTagPayload($singleTag);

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
            $sitemapIndex->add($this->buildSitemapEntryUrl($generatedSitemap));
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

    /**
     * Build publicly accessible URL for sitemap chunk via route.
     */
    protected function buildSitemapEntryUrl(string $generatedSitemap): string
    {
        return $this->normalizeSitemapUrl(route('shop.sitemap.file', [
            'path' => ltrim($generatedSitemap, '/'),
        ]));
    }

    /**
     * Normalize sitemap URL payloads (Url|string|array) to avoid exposing "/public".
     */
    protected function sanitizeSitemapTagPayload(Url|string|array $tag): Url|string|array
    {
        if (is_string($tag)) {
            return $this->normalizeSitemapUrl($tag);
        }

        if (is_array($tag)) {
            return array_map(
                fn ($nestedTag) => $this->sanitizeSitemapTagPayload($nestedTag),
                $tag
            );
        }

        $tag->setUrl($this->normalizeSitemapUrl($tag->url));

        foreach ($tag->alternates as $alternate) {
            $alternate->setUrl($this->normalizeSitemapUrl($alternate->url));
        }

        foreach ($tag->images as $image) {
            $image->setUrl($this->normalizeSitemapUrl($image->url));
        }

        return $tag;
    }

    /**
     * Normalize URLs so any leading "/public" path segment is removed.
     */
    protected function normalizeSitemapUrl(string $url): string
    {
        if ($url === '') {
            return $url;
        }

        if ($url === '/public') {
            return '/';
        }

        if (str_starts_with($url, '/public/')) {
            return '/'.ltrim(substr($url, strlen('/public/')), '/');
        }

        if ($url === 'public') {
            return '/';
        }

        if (str_starts_with($url, 'public/')) {
            return '/'.ltrim(substr($url, strlen('public/')), '/');
        }

        $parts = parse_url($url);

        if ($parts === false || ! isset($parts['host'])) {
            return $url;
        }

        $path = $parts['path'] ?? '/';

        if ($path === '/public') {
            $parts['path'] = '/';
        } elseif (str_starts_with($path, '/public/')) {
            $parts['path'] = '/'.ltrim(substr($path, strlen('/public/')), '/');
        } else {
            return $url;
        }

        $authority = $parts['host'];

        if (isset($parts['user'])) {
            $authority = $parts['user']
                .(isset($parts['pass']) ? ':'.$parts['pass'] : '')
                .'@'
                .$authority;
        }

        if (isset($parts['port'])) {
            $authority .= ':'.$parts['port'];
        }

        return ($parts['scheme'] ?? 'https').'://'.$authority
            .($parts['path'] ?? '/')
            .(isset($parts['query']) ? '?'.$parts['query'] : '')
            .(isset($parts['fragment']) ? '#'.$parts['fragment'] : '');
    }
}
