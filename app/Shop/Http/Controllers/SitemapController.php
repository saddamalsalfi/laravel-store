<?php

namespace App\Shop\Http\Controllers;

use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Sitemap\Jobs\ProcessSitemap;
use App\Sitemap\Repositories\SitemapRepository;

class SitemapController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(protected SitemapRepository $sitemapRepository) {}

    /**
     * Serve the sitemap index file.
     */
    public function index(): Response
    {
        if (! core()->getConfigData('general.sitemap.settings.enabled')) {
            abort(404);
        }

        $sitemap = $this->sitemapRepository
            ->orderByDesc('generated_at')
            ->orderByDesc('id')
            ->first();

        if (! $sitemap) {
            $sitemap = $this->sitemapRepository->create([
                'file_name' => 'sitemap.xml',
                'path'      => '/',
            ]);
        }

        $indexPath = $this->resolveIndexPath($sitemap);

        if (! $sitemap->generated_at || ! Storage::disk('public')->exists($indexPath)) {
            ProcessSitemap::dispatchSync($sitemap);

            $sitemap->refresh();

            $indexPath = $this->resolveIndexPath($sitemap);
        }

        if ($this->needsLegacyIndexRewrite($indexPath)) {
            ProcessSitemap::dispatchSync($sitemap);

            $sitemap->refresh();

            $indexPath = $this->resolveIndexPath($sitemap);
        }

        if (! Storage::disk('public')->exists($indexPath)) {
            abort(404);
        }

        return response(Storage::disk('public')->get($indexPath), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Serve an individual sitemap xml file via app route to avoid direct /storage restrictions.
     */
    public function file(string $path): Response
    {
        if (! core()->getConfigData('general.sitemap.settings.enabled')) {
            abort(404);
        }

        $path = ltrim($path, '/');

        if (
            $path === ''
            || Str::contains($path, '..')
            || ! Str::endsWith($path, '.xml')
            || ! preg_match('/(^|\/)sitemap[a-z0-9\-_]*\.xml$/i', $path)
        ) {
            abort(404);
        }

        if (! Storage::disk('public')->exists($path)) {
            abort(404);
        }

        return response(Storage::disk('public')->get($path), 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
        ]);
    }

    /**
     * Check if generated sitemap index still uses legacy /storage links.
     */
    protected function needsLegacyIndexRewrite(string $indexPath): bool
    {
        if (! Storage::disk('public')->exists($indexPath)) {
            return false;
        }

        $indexXml = Storage::disk('public')->get($indexPath);

        return Str::contains($indexXml, '/storage/');
    }

    /**
     * Resolve the proper sitemap index file based on route locale mode.
     */
    protected function resolveIndexPath($sitemap): string
    {
        $additional = is_array($sitemap->additional) ? $sitemap->additional : [];

        if (request()->routeIs('localized.shop.sitemap.index')) {
            $localeCode = request()->route('localeCode');

            $localizedIndex = data_get($additional, 'locales.'.$localeCode.'.index');

            if (is_string($localizedIndex) && $localizedIndex !== '') {
                return $localizedIndex;
            }
        }

        $defaultIndex = data_get($additional, 'index');

        if (is_string($defaultIndex) && $defaultIndex !== '') {
            return $defaultIndex;
        }

        return $sitemap->index_file_name;
    }
}
