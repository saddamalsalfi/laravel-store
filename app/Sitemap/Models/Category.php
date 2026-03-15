<?php

namespace App\Sitemap\Models;

use Illuminate\Support\Carbon;
use Spatie\Sitemap\Contracts\Sitemapable;
use Spatie\Sitemap\Tags\Url;
use App\Category\Models\Category as BaseCategory;

class Category extends BaseCategory implements Sitemapable
{
    /**
     * To get the sitemap tag for the category.
     */
    public function toSitemapTag(): Url|string|array
    {
        return $this->toLocalizedSitemapTag(app()->getLocale(), false);
    }

    /**
     * To get the locale specific sitemap tag for the category.
     */
    public function toLocalizedSitemapTag(?string $localeCode = null, bool $localizedRoute = false): Url|string|array
    {
        if (
            ! $this->slug
            || ! $this->status
            || in_array($this->id, $this->rootCategoryIds())
        ) {
            return [];
        }

        $slug = $this->slug;

        if ($localeCode && method_exists($this, 'translate')) {
            $translation = $this->translate($localeCode);

            if ($translation?->slug) {
                $slug = $translation->slug;
            }
        }

        if (! $slug) {
            return [];
        }

        $routeName = $localizedRoute
            ? 'localized.shop.product_or_category.index'
            : 'shop.product_or_category.index';

        $routeParameters = [
            'fallbackPlaceholder' => $slug,
        ];

        if ($localizedRoute) {
            $routeParameters['localeCode'] = $localeCode;
        }

        return Url::create(route($routeName, $routeParameters))
            ->setLastModificationDate(Carbon::create($this->updated_at));
    }

    /**
     * Get root category ids.
     */
    protected function rootCategoryIds(): array
    {
        return core()->getAllChannels()->pluck('root_category_id')->toArray();
    }
}
