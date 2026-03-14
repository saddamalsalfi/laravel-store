<?php

namespace App\Shop\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class CategoryTreeResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        $currentLocale = app()->getLocale();

        $defaultLocale = core()->getCurrentChannel()->default_locale?->code ?: config('app.locale', 'ar');

        $categoryUrl = $currentLocale === $defaultLocale
            ? route('shop.product_or_category.index', ['fallbackPlaceholder' => $this->slug], false)
            : route('localized.shop.product_or_category.index', ['localeCode' => $currentLocale, 'fallbackPlaceholder' => $this->slug], false);

        return [
            'id' => $this->id,
            'parent_id' => $this->parent_id,
            'name' => $this->name,
            'slug' => $this->slug,
            'url' => $categoryUrl,
            'status' => $this->status,
            'children' => self::collection($this->children),
        ];
    }
}
