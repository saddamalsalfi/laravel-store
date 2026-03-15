<?php

namespace App\Sitemap\Models;

use Illuminate\Support\Carbon;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;
use App\CMS\Models\Page as BasePage;

class Page extends BasePage implements Sitemapable
{
    /**
     * To get the sitemap tag for the CMS page.
     */
    public function toSitemapTag(): Url|string|array
    {
        return $this->toLocalizedSitemapTag(app()->getLocale(), false);
    }

    /**
     * To get the locale specific sitemap tag for the CMS page.
     */
    public function toLocalizedSitemapTag(?string $localeCode = null, bool $localizedRoute = false): Url|string|array
    {
        if (! $this->url_key) {
            return [];
        }

        $urlKey = $this->url_key;

        if ($localeCode && method_exists($this, 'translate')) {
            $translation = $this->translate($localeCode);

            if ($translation?->url_key) {
                $urlKey = $translation->url_key;
            }
        }

        if (! $urlKey) {
            return [];
        }

        $routeName = $localizedRoute
            ? 'localized.shop.cms.page'
            : 'shop.cms.page';

        $routeParameters = [
            'slug' => $urlKey,
        ];

        if ($localizedRoute) {
            $routeParameters['localeCode'] = $localeCode;
        }

        return Url::create(route($routeName, $routeParameters))
            ->setLastModificationDate(Carbon::create($this->updated_at));
    }
}
